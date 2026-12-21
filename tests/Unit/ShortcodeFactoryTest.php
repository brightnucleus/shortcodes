<?php
/**
 * Shortcode factory argument binding.
 *
 * @package BrightNucleus\Shortcode
 */

namespace BrightNucleus\Shortcode;

use BrightNucleus\Config\Config;
use BrightNucleus\Config\ConfigInterface;
use BrightNucleus\Dependency\DependencyManagerInterface;
use BrightNucleus\Shortcode\Exception\FailedToInstantiateObject;
use BrightNucleus\View\ViewBuilder;
use PHPUnit\Framework\TestCase;

/**
 * Test the real configuration and construction paths without WordPress hooks.
 *
 * @covers \BrightNucleus\Shortcode\ShortcodeManager
 * @uses \BrightNucleus\Shortcode\Shortcode
 * @uses \BrightNucleus\Shortcode\ShortcodeAttsParser
 * @uses \BrightNucleus\Shortcode\ShortcodeUI
 * @uses \BrightNucleus\Shortcode\Exception\FailedToInstantiateObject
 */
final class ShortcodeFactoryTest extends TestCase {

	/**
	 * Build one configured tag through the manager's normal initialization.
	 *
	 * @param array                           $settings     Settings for the tag.
	 * @param DependencyManagerInterface|null $dependencies Assets to inject.
	 * @param ViewBuilder|null                $views        Views to inject.
	 * @param object|null                     $injector     External injector.
	 * @return ShortcodeInterface
	 */
	private function build( array $settings, $dependencies = null, $views = null, $injector = null ) {
		$config  = new Config( [ 'notice' => $settings ] );
		$manager = new class( $config, $dependencies, $views ) extends ShortcodeManager {
			/** Stop just before WordPress registration. */
			public function build() {
				$this->init_shortcodes();
				return $this->shortcodes[0];
			}
		};
		if ( $injector ) {
			$manager->with_injector( $injector );
		}
		return $manager->build();
	}

	/** Different parameter names must receive the default constructor order. */
	public function test_custom_factories_receive_positional_arguments() {
		$assets = $this->createMock( DependencyManagerInterface::class );
		$views  = new ViewBuilder();
		$calls  = [];
		$tag    = $this->build(
			[
				'view'               => 'notice-view',
				'ui'                 => [ 'label' => 'Notice' ],
				'custom_atts_parser' => static function ( ConfigInterface $options ) use ( &$calls ) {
					self::assertSame( 'notice-view', $options->getKey( 'view' ) );
					$parser  = new ShortcodeAttsParser( $options );
					$calls[] = $parser;
					return $parser;
				},
				'custom_class'       => static function ( $name, $options, $parser, $scripts, $builder ) use ( &$calls ) {
					$calls[] = [ $name, $options->getKey( 'view' ), $parser, $scripts, $builder ];
					return new Shortcode( $name, $options, $parser, $scripts, $builder );
				},
				'custom_ui'          => static function ( $name, $options, $scripts ) use ( &$calls ) {
					$calls[] = [ $name, $options->getAll(), $scripts ];
					return new ShortcodeUI( $name, $options, $scripts );
				},
			],
			$assets,
			$views
		);

		self::assertSame( 'notice', $tag->get_tag() );
		self::assertCount( 3, $calls );
		self::assertSame( [ 'notice', 'notice-view', $calls[0], $assets, $views ], $calls[1] );
		self::assertSame( [ 'notice', [ 'label' => 'Notice' ], $assets ], $calls[2] );
	}

	/** Existing PHP 8 factories can reorder named parameters and collect remaining keys. */
	public function test_named_factory_keeps_reordered_and_variadic_arguments() {
		$tag = $this->build(
			[
				'custom_class' => static function ( ConfigInterface $config, $shortcode_tag, ...$rest ) {
					self::assertSame( [ 'atts_parser', 'dependencies', 'view_builder' ], array_keys( $rest ) );
					return new Shortcode( $shortcode_tag, $config, ...$rest );
				},
			]
		);
		self::assertSame( 'notice', $tag->get_tag() );
	}

	/** An invokable factory can use every parameter by name in a different order. */
	public function test_reordered_named_factory() {
		$factory = new class() {
			/**
			 * Build the shortcode with the configuration first.
			 *
			 * @param ConfigInterface                 $config        Shortcode settings.
			 * @param string                          $shortcode_tag Registered name.
			 * @param ShortcodeAttsParserInterface    $atts_parser   Parser for attributes.
			 * @param DependencyManagerInterface|null $dependencies  Assets to enqueue.
			 * @param ViewBuilder                     $view_builder  View builder.
			 * @return Shortcode
			 */
			public function __invoke( ConfigInterface $config, $shortcode_tag, $atts_parser, $dependencies, $view_builder ) {
				return new Shortcode( $shortcode_tag, $config, $atts_parser, $dependencies, $view_builder );
			}
		};
		$tag     = $this->build( [ 'custom_class' => $factory ] );
		self::assertSame( 'notice', $tag->get_tag() );
	}

	/** PHP passes named arguments through to dynamic factory methods. */
	public function test_magic_factory_keeps_argument_names() {
		$factory = new class() {
			/**
			 * Forward a dynamic method call to the parser.
			 *
			 * @param string $name Method name.
			 * @param array  $args Arguments passed to the method.
			 * @return ShortcodeAttsParser
			 */
			public function __call( $name, $args ) {
				return new ShortcodeAttsParser( $args['config'] );
			}
		};
		$tag     = $this->build( [ 'custom_atts_parser' => [ $factory, 'make' ] ] );
		self::assertSame( 'notice', $tag->get_tag() );
	}

	/** A factory can accept just the first argument and return a class name for Invoker. */
	public function test_class_name_returned_by_factory_keeps_named_constructor_arguments() {
		$tag = $this->build(
			[
				'custom_class' => static function ( $shortcode_tag ) {
					self::assertSame( 'notice', $shortcode_tag );
					return Shortcode::class;
				},
			]
		);
		self::assertSame( 'notice', $tag->get_tag() );
	}

	/** Subclasses can already pass positional arguments followed by named ones. */
	public function test_mixed_arguments_from_subclass_keep_named_keys() {
		$manager = new class( new Config( [] ) ) extends ShortcodeManager {
			/** Pass the tag positionally and the rest by name. */
			public function build_shortcode() {
				$config = new Config( [] );
				return $this->instantiate(
					ShortcodeInterface::class,
					static fn( $tag, ...$args ) => new Shortcode( $tag, ...$args ),
					[
						'notice',
						'atts_parser' => new ShortcodeAttsParser( $config ),
						'config'      => $config,
					]
				);
			}
		};
		self::assertSame( 'notice', $manager->build_shortcode()->get_tag() );
	}

	/** An external injector must get the complete argument maps, including nulls. */
	public function test_external_injector_receives_named_arguments() {
		$injector = new class() {
			/**
			 * Calls indexed by the requested class.
			 *
			 * @var array
			 */
			public $calls = [];

			/**
			 * Record arguments before passing them to the constructor.
			 *
			 * @param string $type Class to create.
			 * @param array  $args Constructor arguments.
			 * @return object
			 */
			public function make( $type, $args ) {
				$this->calls[ $type ] = $args;
				return new $type( ...$args );
			}
		};
		$tag      = $this->build(
			[
				'custom_class' => Shortcode::class,
				'ui'           => [ 'label' => 'Notice' ],
			],
			null,
			null,
			$injector
		);

		self::assertSame( 'notice', $tag->get_tag() );
		self::assertSame( [ 'config' ], array_keys( $injector->calls[ ShortcodeAttsParser::class ] ) );
		$args = $injector->calls[ Shortcode::class ];
		self::assertSame( [ 'shortcode_tag', 'config', 'atts_parser', 'dependencies', 'view_builder' ], array_keys( $args ) );
		self::assertNull( $args['dependencies'] );
		self::assertInstanceOf( ViewBuilder::class, $args['view_builder'] );
		$ui = $injector->calls[ ShortcodeUI::class ];
		self::assertSame( [ 'shortcode_tag', 'config', 'dependencies' ], array_keys( $ui ) );
		self::assertSame( [ 'label' => 'Notice' ], $ui['config']->getAll() );
	}

	/** A factory failure must keep its cause and never trigger a second call. */
	public function test_factory_exception_is_preserved() {
		$calls = 0;
		$cause = new \RuntimeException( 'Factory failed' );
		try {
			$this->build(
				[
					'custom_atts_parser' => static function ( $options ) use ( &$calls, $cause ) {
						++$calls;
						self::assertInstanceOf( ConfigInterface::class, $options );
						throw $cause;
					},
				]
			);
			self::fail( 'Expected a wrapped factory exception.' );
		} catch ( FailedToInstantiateObject $error ) {
			self::assertSame( $cause, $error->getPrevious() );
			self::assertSame( 1, $calls );
		}
	}

	/** Invalid results must not cause another error while formatting the exception. */
	public function test_invalid_factory_results_report_the_received_type() {
		$results = [
			'stdClass' => new \stdClass(),
			'array'    => [],
		];
		foreach ( $results as $type => $result ) {
			try {
				$this->build( [ 'custom_atts_parser' => static fn() => $result ] );
				self::fail( 'Expected a rejected parser.' );
			} catch ( FailedToInstantiateObject $error ) {
				self::assertStringContainsString( ShortcodeAttsParserInterface::class, $error->getMessage() );
				self::assertStringContainsString( 'got "' . $type . '"', $error->getMessage() );
			}
		}
	}
}
