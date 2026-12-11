<?php
namespace FML;

/**
 * WP-CLI commands for Flickr Media Library (loaded only under WP-CLI).
 */
class FMLCLI
{
	/**
	 * Create or refresh fml_photo posts from Flickr photos.
	 *
	 * Prints one post ID per line, in input order. Refreshing re-reads the
	 * Flickr data and rebuilds the caption from the photo's caption template.
	 *
	 * ## OPTIONS
	 *
	 * <photo>...
	 * : Flickr photo ID or photo page URL.
	 *
	 * [--reset-caption]
	 * : Replace the photo's caption template with the current default
	 * (post_excerpt_default) before rebuilding the caption.
	 *
	 * [--refresh]
	 * : Fetch the photo's data from Flickr again (title, description, EXIF)
	 * instead of using FML's cached copy.
	 *
	 * ## EXAMPLES
	 *
	 *     wp fml import 55691773421 https://www.flickr.com/photos/tychay/55703048619/
	 *
	 * @when after_wp_load
	 */
	public function import( $args, $assoc_args ) {
		$reset   = \WP_CLI\Utils\get_flag_value( $assoc_args, 'reset-caption', false );
		$refresh = \WP_CLI\Utils\get_flag_value( $assoc_args, 'refresh', false );
		$failed = 0;
		foreach ( $args as $arg ) {
			$flickr_id = $arg;
			if ( preg_match( FML::REGEX_FLICKR_PHOTO_URL, $arg, $matches ) ) {
				$flickr_id = $matches[1];
			}
			if ( !ctype_digit( (string) $flickr_id ) ) {
				\WP_CLI::warning( "not a Flickr photo id or URL: $arg" );
				$failed++;
				continue;
			}
			$result  = FML::create_media_from_flickr_id( $flickr_id );
			$post_id = is_object( $result ) ? $result->ID : $result;
			if ( !$post_id || is_wp_error( $post_id ) ) {
				\WP_CLI::warning( "import failed: $arg" );
				$failed++;
				continue;
			}
			if ( $refresh && !FML::update_flickr_post( $post_id, true ) ) {
				\WP_CLI::warning( "refresh failed: $arg" );
				$failed++;
				continue;
			}
			if ( $reset ) {
				FML::caption_update( $post_id, FML::get_instance()->settings['post_excerpt_default'] );
			} else {
				FML::caption_update( $post_id );
			}
			\WP_CLI::line( $post_id );
		}
		if ( $failed ) {
			\WP_CLI::error( "$failed of " . count( $args ) . " failed" );
		}
	}
}
