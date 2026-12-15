<?php
/**
 * Color helpers for white labeling.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hex color utilities.
 */
final class Brandify_Lite_Colors {

	/**
	 * @param string $hex Hex color.
	 * @return array{r:int,g:int,b:int}
	 */
	public static function hex_to_rgb( $hex ) {
		$hex = ltrim( (string) $hex, '#' );
		if ( 3 === strlen( $hex ) ) {
			$r = hexdec( substr( $hex, 0, 1 ) . substr( $hex, 0, 1 ) );
			$g = hexdec( substr( $hex, 1, 1 ) . substr( $hex, 1, 1 ) );
			$b = hexdec( substr( $hex, 2, 1 ) . substr( $hex, 2, 1 ) );
		} else {
			$r = hexdec( substr( $hex, 0, 2 ) );
			$g = hexdec( substr( $hex, 2, 2 ) );
			$b = hexdec( substr( $hex, 4, 2 ) );
		}
		return array(
			'r' => (int) $r,
			'g' => (int) $g,
			'b' => (int) $b,
		);
	}

	/**
	 * @param string $hex    Hex color.
	 * @param int    $percent Lighten percent.
	 */
	public static function lighten( $hex, $percent ) {
		$rgb = self::hex_to_rgb( $hex );
		$r   = min( 255, $rgb['r'] + ( 255 - $rgb['r'] ) * ( $percent / 100 ) );
		$g   = min( 255, $rgb['g'] + ( 255 - $rgb['g'] ) * ( $percent / 100 ) );
		$b   = min( 255, $rgb['b'] + ( 255 - $rgb['b'] ) * ( $percent / 100 ) );
		return sprintf( '#%02x%02x%02x', $r, $g, $b );
	}

	/**
	 * @param string $hex    Hex color.
	 * @param int    $percent Darken percent.
	 */
	public static function darken( $hex, $percent ) {
		$rgb = self::hex_to_rgb( $hex );
		$r   = max( 0, $rgb['r'] - ( $rgb['r'] * ( $percent / 100 ) ) );
		$g   = max( 0, $rgb['g'] - ( $rgb['g'] * ( $percent / 100 ) ) );
		$b   = max( 0, $rgb['b'] - ( $rgb['b'] * ( $percent / 100 ) ) );
		return sprintf( '#%02x%02x%02x', $r, $g, $b );
	}

	/**
	 * WCAG contrast text on background.
	 *
	 * @param string $hex Hex color.
	 */
	public static function contrast_text( $hex ) {
		$rgb = self::hex_to_rgb( $hex );
		$r   = $rgb['r'] / 255;
		$g   = $rgb['g'] / 255;
		$b   = $rgb['b'] / 255;
		$r   = ( $r <= 0.03928 ) ? $r / 12.92 : pow( ( $r + 0.055 ) / 1.055, 2.4 );
		$g   = ( $g <= 0.03928 ) ? $g / 12.92 : pow( ( $g + 0.055 ) / 1.055, 2.4 );
		$b   = ( $b <= 0.03928 ) ? $b / 12.92 : pow( ( $b + 0.055 ) / 1.055, 2.4 );
		$lum = 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
		return ( $lum > 0.5 ) ? '#000000' : '#ffffff';
	}
}