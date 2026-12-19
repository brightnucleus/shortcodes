<?php
/**
 * Show what the shortcode passes to a view.
 *
 * @package BrightNucleus\Shortcode
 */

if ( isset( $context['color'], $context['size'] ) ) {
	printf( '<p class="%s %s">', esc_attr( $context['color'] ), esc_attr( $context['size'] ) );
} else {
	echo '<p>';
}
echo esc_html( $context[0] ?? '' );
echo '</p>';
