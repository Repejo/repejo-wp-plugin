<?php
/**
 * Injects the donor id into the page <head> as a <meta> tag so the Repejo
 * checkout component already present on the page can read it.
 *
 * The plugin renders no checkout itself. It only resolves the id from the
 * pretty URL /sida/<id> (via the `repejo_id` query var that {@see Rewrite}
 * populates) and exposes it for the front-end component to read.
 *
 * Contract for the front-end component:
 *
 *   <meta name="repejo-telemarketing-id" content="<id>">
 *
 * @package Repejo\WpPlugin
 */

declare(strict_types=1);

namespace Repejo\WpPlugin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class MetaTag {

	/** The <meta name="..."> the front-end component reads the id from. */
	public const META_NAME = 'repejo-telemarketing-id';

	public function register(): void {
		add_action( 'wp_head', array( $this, 'render' ), 1 );
	}

	public function render(): void {
		$id = sanitize_text_field( (string) get_query_var( Rewrite::QUERY_VAR, '' ) );
		if ( '' === $id ) {
			return;
		}

		printf(
			'<meta name="%s" content="%s" />' . "\n",
			esc_attr( self::META_NAME ),
			esc_attr( $id )
		);
	}
}
