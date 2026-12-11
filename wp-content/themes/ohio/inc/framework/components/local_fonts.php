<?php

/**
 * Self-hosted Google Fonts
 *
 * When "Load Google Fonts Locally" is on, the Google Fonts stylesheet and font files are downloaded
 * once to the WordPress fonts folder and served from the site, so visitors' browsers never contact
 * Google (GDPR). Each font combination gets its own CSS file named by a hash of the Google URL, so
 * changing fonts simply creates a new set on first use.
 */
class OhioLocalFonts {

	const SUBDIR = 'ohio';
	const STATUS_OPTION = 'ohio_local_fonts_status';
	const VERSION_OPTION = 'ohio_local_fonts_version';
	const RESET_ACTION = 'ohio_local_fonts_reset';

	// A modern browser user agent makes Google return compact woff2 files with unicode-range subsets
	const USER_AGENT = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/130.0.0.0 Safari/537.36';

	/**
	 * Is the option on (and Google Fonts the selected font source)
	 */
	static public function is_enabled() {
		return OhioOptions::get_global( 'page_font_type', 'google_fonts' ) == 'google_fonts'
			&& (bool) OhioOptions::get_global( 'page_local_google_fonts', false );
	}

	/**
	 * Folder and URL where the fonts are stored
	 */
	static public function get_dir() {
		if ( function_exists( 'wp_get_font_dir' ) ) {
			$font_dir = wp_get_font_dir();
			$base_path = $font_dir['basedir'];
			$base_url = $font_dir['baseurl'];
		} else {
			$upload_dir = wp_upload_dir();
			$base_path = $upload_dir['basedir'] . '/fonts';
			$base_url = $upload_dir['baseurl'] . '/fonts';
		}

		return [
			'path' => trailingslashit( $base_path ) . self::SUBDIR,
			'url' => set_url_scheme( trailingslashit( $base_url ) . self::SUBDIR )
		];
	}

	/**
	 * Local stylesheet URL for a Google Fonts URL, downloading the fonts on first use.
	 * Returns false when the local copy isn't available, so the caller falls back to Google.
	 */
	static public function get_local_url( $google_url ) {
		// The version changes on "Re-download fonts", so new file names and retry/lock keys are used afterwards
		$hash = substr( md5( $google_url . '|' . get_option( self::VERSION_OPTION, 1 ) ), 0, 12 );
		$dir = self::get_dir();
		$css_name = 'fonts-' . $hash . '.css';

		if ( file_exists( $dir['path'] . '/' . $css_name ) ) {
			return $dir['url'] . '/' . $css_name;
		}

		// Don't retry a failed download on every page view, and don't download the same set twice in parallel
		if ( get_transient( 'ohio_local_fonts_retry_' . $hash ) || get_transient( 'ohio_local_fonts_lock_' . $hash ) ) {
			return false;
		}
		set_transient( 'ohio_local_fonts_lock_' . $hash, 1, MINUTE_IN_SECONDS );

		$result = self::download( $google_url, $dir['path'] . '/' . $css_name );

		delete_transient( 'ohio_local_fonts_lock_' . $hash );

		if ( is_wp_error( $result ) ) {
			set_transient( 'ohio_local_fonts_retry_' . $hash, 1, HOUR_IN_SECONDS );
			update_option( self::STATUS_OPTION, [
				'error' => $result->get_error_message(),
				'time' => time()
			], false );
			return false;
		}

		update_option( self::STATUS_OPTION, [ 'error' => '', 'time' => time() ], false );

		return $dir['url'] . '/' . $css_name;
	}

	/**
	 * Fetch the Google stylesheet, download every font file it references and save a local stylesheet
	 */
	static protected function download( $google_url, $css_path ) {
		if ( strpos( $google_url, '//' ) === 0 ) {
			$google_url = 'https:' . $google_url;
		}

		$response = wp_remote_get( $google_url, [
			'timeout' => 15,
			'user-agent' => self::USER_AGENT
		] );

		if ( is_wp_error( $response ) ) {
			return $response;
		}
		if ( wp_remote_retrieve_response_code( $response ) != 200 ) {
			return new WP_Error( 'ohio_local_fonts', sprintf( __( 'Google Fonts returned HTTP %s.', 'ohio' ), wp_remote_retrieve_response_code( $response ) ) );
		}

		$css = wp_remote_retrieve_body( $response );
		if ( ! preg_match_all( '#url\((https://fonts\.gstatic\.com/[^)\s\'"]+)\)#', $css, $matches ) ) {
			return new WP_Error( 'ohio_local_fonts', __( 'No font files found in the Google Fonts stylesheet.', 'ohio' ) );
		}

		$files_dir = dirname( $css_path ) . '/files';
		if ( ! wp_mkdir_p( $files_dir ) ) {
			return new WP_Error( 'ohio_local_fonts', sprintf( __( 'Could not create the folder %s.', 'ohio' ), $files_dir ) );
		}

		foreach ( array_unique( $matches[1] ) as $font_url ) {
			// e.g. https://fonts.gstatic.com/s/roboto/v30/KFOmCnqEu92Fr1Mu4mxK.woff2 → roboto-v30-KFOmCnqEu92Fr1Mu4mxK.woff2
			$path = ltrim( (string) wp_parse_url( $font_url, PHP_URL_PATH ), '/' );
			$file_name = sanitize_file_name( str_replace( '/', '-', preg_replace( '#^s/#', '', $path ) ) );
			$file_path = $files_dir . '/' . $file_name;

			if ( ! file_exists( $file_path ) ) {
				$font_response = wp_remote_get( $font_url, [ 'timeout' => 15 ] );

				if ( is_wp_error( $font_response ) ) {
					return $font_response;
				}
				if ( wp_remote_retrieve_response_code( $font_response ) != 200 ) {
					return new WP_Error( 'ohio_local_fonts', sprintf( __( 'Could not download %s.', 'ohio' ), $font_url ) );
				}
				if ( false === file_put_contents( $file_path, wp_remote_retrieve_body( $font_response ) ) ) {
					return new WP_Error( 'ohio_local_fonts', sprintf( __( 'Could not write %s.', 'ohio' ), $file_path ) );
				}
			}

			// Relative to the stylesheet, so the fonts keep working if the site URL changes
			$css = str_replace( $font_url, 'files/' . $file_name, $css );
		}

		if ( false === file_put_contents( $css_path, $css ) ) {
			return new WP_Error( 'ohio_local_fonts', sprintf( __( 'Could not write %s.', 'ohio' ), $css_path ) );
		}

		return true;
	}

	/**
	 * Number of downloaded font sets
	 */
	static public function count_sets() {
		$files = glob( self::get_dir()['path'] . '/fonts-*.css' );
		return $files ? count( $files ) : 0;
	}

	/**
	 * Last download error, or empty string
	 */
	static public function get_error() {
		$status = get_option( self::STATUS_OPTION, [] );
		return ! empty( $status['error'] ) ? $status['error'] : '';
	}

	/**
	 * Remove all downloaded fonts; they are downloaded again on the next page view
	 */
	static public function reset() {
		$dir = self::get_dir()['path'];

		foreach ( array_merge( (array) glob( $dir . '/fonts-*.css' ), (array) glob( $dir . '/files/*' ) ) as $file ) {
			if ( $file && is_file( $file ) ) {
				wp_delete_file( $file );
			}
		}

		delete_option( self::STATUS_OPTION );
		update_option( self::VERSION_OPTION, (int) get_option( self::VERSION_OPTION, 1 ) + 1 );
	}

	/**
	 * URL for the "Re-download fonts" action
	 */
	static public function get_reset_url() {
		return wp_nonce_url( admin_url( 'admin-post.php?action=' . self::RESET_ACTION ), self::RESET_ACTION );
	}

	static public function handle_reset() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'ohio' ) );
		}
		check_admin_referer( self::RESET_ACTION );

		self::reset();

		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url() );
		exit;
	}
}

add_action( 'admin_post_' . OhioLocalFonts::RESET_ACTION, [ 'OhioLocalFonts', 'handle_reset' ] );
