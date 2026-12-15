<?php
/**
 * Curated Google Fonts catalog + admin dropdown preview.
 *
 * @package Brandify_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whitelist of families loadable from fonts.googleapis.com (no API key).
 */
class Brandify_Lite_Google_Fonts {

	/**
	 * Family name => label (sorted for display).
	 *
	 * @return array<string,string>
	 */
	public static function catalog() {
		$fonts = array(
			'ABeeZee'                 => 'ABeeZee',
			'Abel'                    => 'Abel',
			'Abril Fatface'           => 'Abril Fatface',
			'Alegreya'                => 'Alegreya',
			'Alegreya Sans'           => 'Alegreya Sans',
			'Almarai'                 => 'Almarai',
			'Amatic SC'               => 'Amatic SC',
			'Anton'                   => 'Anton',
			'Archivo'                 => 'Archivo',
			'Archivo Narrow'          => 'Archivo Narrow',
			'Arimo'                   => 'Arimo',
			'Arvo'                    => 'Arvo',
			'Barlow'                  => 'Barlow',
			'Barlow Condensed'        => 'Barlow Condensed',
			'Be Vietnam Pro'          => 'Be Vietnam Pro',
			'Bitter'                  => 'Bitter',
			'Bree Serif'              => 'Bree Serif',
			'Cabin'                   => 'Cabin',
			'Cairo'                   => 'Cairo',
			'Cantarell'               => 'Cantarell',
			'Cardo'                   => 'Cardo',
			'Catamaran'               => 'Catamaran',
			'Caveat'                  => 'Caveat',
			'Chivo'                   => 'Chivo',
			'Comfortaa'               => 'Comfortaa',
			'Commissioner'            => 'Commissioner',
			'Cormorant'               => 'Cormorant',
			'Cormorant Garamond'      => 'Cormorant Garamond',
			'Crimson Pro'             => 'Crimson Pro',
			'Crimson Text'            => 'Crimson Text',
			'DM Sans'                 => 'DM Sans',
			'DM Serif Display'        => 'DM Serif Display',
			'Dancing Script'          => 'Dancing Script',
			'Domine'                  => 'Domine',
			'Dosis'                   => 'Dosis',
			'EB Garamond'             => 'EB Garamond',
			'Exo 2'                   => 'Exo 2',
			'Fira Sans'               => 'Fira Sans',
			'Fira Sans Condensed'     => 'Fira Sans Condensed',
			'Fjalla One'              => 'Fjalla One',
			'Figtree'                 => 'Figtree',
			'Frank Ruhl Libre'        => 'Frank Ruhl Libre',
			'Gothic A1'               => 'Gothic A1',
			'Heebo'                   => 'Heebo',
			'IBM Plex Sans'           => 'IBM Plex Sans',
			'IBM Plex Serif'          => 'IBM Plex Serif',
			'Inconsolata'             => 'Inconsolata',
			'Inter'                   => 'Inter',
			'Josefin Sans'            => 'Josefin Sans',
			'Jost'                    => 'Jost',
			'Kanit'                   => 'Kanit',
			'Karla'                   => 'Karla',
			'Lato'                    => 'Lato',
			'Lexend'                  => 'Lexend',
			'Libre Baskerville'       => 'Libre Baskerville',
			'Libre Franklin'          => 'Libre Franklin',
			'Lilita One'              => 'Lilita One',
			'Lobster'                 => 'Lobster',
			'Lora'                    => 'Lora',
			'M PLUS 1p'               => 'M PLUS 1p',
			'Manrope'                 => 'Manrope',
			'Martel'                  => 'Martel',
			'Merriweather'            => 'Merriweather',
			'Merriweather Sans'       => 'Merriweather Sans',
			'Montserrat'              => 'Montserrat',
			'Mulish'                  => 'Mulish',
			'Nanum Gothic'            => 'Nanum Gothic',
			'Noto Sans'               => 'Noto Sans',
			'Noto Serif'              => 'Noto Serif',
			'Nunito'                  => 'Nunito',
			'Nunito Sans'             => 'Nunito Sans',
			'Open Sans'               => 'Open Sans',
			'Oswald'                  => 'Oswald',
			'Outfit'                  => 'Outfit',
			'Overpass'                => 'Overpass',
			'Oxygen'                  => 'Oxygen',
			'Pacifico'                => 'Pacifico',
			'Playfair Display'        => 'Playfair Display',
			'Plus Jakarta Sans'       => 'Plus Jakarta Sans',
			'Poppins'                 => 'Poppins',
			'Prompt'                  => 'Prompt',
			'PT Sans'                 => 'PT Sans',
			'PT Serif'                => 'PT Serif',
			'Public Sans'             => 'Public Sans',
			'Quicksand'               => 'Quicksand',
			'Raleway'                 => 'Raleway',
			'Red Hat Display'         => 'Red Hat Display',
			'Roboto'                  => 'Roboto',
			'Roboto Condensed'        => 'Roboto Condensed',
			'Roboto Mono'             => 'Roboto Mono',
			'Roboto Slab'             => 'Roboto Slab',
			'Rubik'                   => 'Rubik',
			'Saira'                   => 'Saira',
			'Schibsted Grotesk'       => 'Schibsted Grotesk',
			'Signika'                 => 'Signika',
			'Source Code Pro'         => 'Source Code Pro',
			'Source Sans 3'           => 'Source Sans 3',
			'Source Serif 4'          => 'Source Serif 4',
			'Space Grotesk'           => 'Space Grotesk',
			'Spectral'                => 'Spectral',
			'Syne'                    => 'Syne',
			'Teko'                    => 'Teko',
			'Titillium Web'           => 'Titillium Web',
			'Ubuntu'                  => 'Ubuntu',
			'Urbanist'                => 'Urbanist',
			'Varela Round'            => 'Varela Round',
			'Work Sans'               => 'Work Sans',
			'Yanone Kaffeesatz'       => 'Yanone Kaffeesatz',
			'Zilla Slab'              => 'Zilla Slab',
		);

		asort( $fonts, SORT_NATURAL | SORT_FLAG_CASE );

		return $fonts;
	}

	/**
	 * @param string $family Google Font family name.
	 */
	public static function is_allowed( $family ) {
		$catalog = self::catalog();
		return isset( $catalog[ $family ] );
	}

	/**
	 * Build a CSS2 stylesheet URL for one or more families (frontend enqueue).
	 *
	 * @param string|array<int,string> $families Family name(s).
	 */
	public static function stylesheet_url( $families ) {
		if ( is_string( $families ) ) {
			$families = array( $families );
		}

		$params = array();
		foreach ( $families as $family ) {
			if ( ! self::is_allowed( $family ) ) {
				continue;
			}
			$params[] = 'family=' . rawurlencode( $family ) . ':wght@400;600;700';
		}

		if ( empty( $params ) ) {
			return '';
		}

		return 'https://fonts.googleapis.com/css2?' . implode( '&', $params ) . '&display=swap';
	}

	/**
	 * Render font `<select>` with preview-friendly markup.
	 *
	 * @param array<string,mixed> $args Field args.
	 */
	public static function render_select( $args ) {
		$args = wp_parse_args(
			$args,
			array(
				'name'     => 'google_font',
				'id'       => '',
				'selected' => 'Inter',
				'class'    => 'brandify-lite-google-font-select',
			)
		);

		$fonts    = self::catalog();
		$selected = (string) $args['selected'];
		if ( ! isset( $fonts[ $selected ] ) ) {
			$selected = 'Inter';
		}

		$id_attr = '';
		if ( ! empty( $args['id'] ) ) {
			$id_attr = ' id="' . esc_attr( $args['id'] ) . '"';
		}

		$classes = esc_attr( $args['class'] );

		echo '<div class="brandify-lite-google-font-control">';
		echo '<select name="' . esc_attr( $args['name'] ) . '" class="' . $classes . '"' . $id_attr . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		foreach ( $fonts as $slug => $option_label ) {
			printf(
				'<option value="%1$s" data-font-family="%1$s" %2$s>%3$s</option>',
				esc_attr( $slug ),
				selected( $selected, $slug, false ),
				esc_html( $option_label )
			);
		}
		echo '</select>';
		echo '</div>';
	}

	/**
	 * Enqueue batched preview loader on Brandify settings screens.
	 */
	public static function enqueue_admin_preview() {
		wp_enqueue_script(
			'brandify-lite-google-fonts-admin',
			BRANDIFY_LITE_PLUGIN_URL . 'assets/js/google-fonts-admin.js',
			array( 'jquery' ),
			BRANDIFY_LITE_VERSION,
			true
		);

		wp_localize_script(
			'brandify-lite-google-fonts-admin',
			'brandifyLiteGoogleFonts',
			array(
				'families'  => array_keys( self::catalog() ),
				'batchSize' => 10,
				'cssBase'   => 'https://fonts.googleapis.com/css2',
			)
		);
	}
}