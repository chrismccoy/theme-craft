<?php
/**
 * Placeholder image generation for demo content.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Draws and stores demo placeholder images.
 */
class Theme_Craft_Demo_Image {

	/**
	 * Palette, as red/green/blue triplets.
	 */
	private static $palette = [
		'paper'      => [ 230, 228, 220 ],
		'well'       => [ 218, 215, 205 ],
		'plate'      => [ 244, 242, 236 ],
		'ink'        => [ 25, 28, 24 ],
		'graphite'   => [ 108, 112, 104 ],
		'ultra'      => [ 36, 56, 200 ],
		'periwinkle' => [ 151, 164, 255 ],
	];

	/**
	 * Whether image generation is possible on this installation.
	 */
	public static function is_supported() {
		return function_exists( 'imagecreatetruecolor' ) && function_exists( 'imagepng' );
	}

	/**
	 * Allocate a palette colour on an image resource.
	 */
	private static function colour( $image, $name ) {
		$rgb = isset( self::$palette[ $name ] ) ? self::$palette[ $name ] : self::$palette['ink'];

		return imagecolorallocate( $image, $rgb[0], $rgb[1], $rgb[2] );
	}

	/**
	 * Draw one placeholder.
	 */
	public static function render( $width, $height, $seed, $accent = 'ultra' ) {
		if ( ! self::is_supported() ) {
			return false;
		}

		$image = imagecreatetruecolor( $width, $height );

		if ( ! $image ) {
			return false;
		}

		$paper    = self::colour( $image, 'paper' );
		$plate    = self::colour( $image, 'plate' );
		$well     = self::colour( $image, 'well' );
		$ink      = self::colour( $image, 'ink' );
		$graphite = self::colour( $image, 'graphite' );
		$mark     = self::colour( $image, $accent );

		imagefilledrectangle( $image, 0, 0, $width, $height, $paper );

		$band = (int) round( $height * 0.12 );
		imagefilledrectangle( $image, 0, 0, $width, $band, $plate );
		imagefilledrectangle( $image, 0, $band, $width, $band + 1, $well );

		$inset = (int) round( $width * 0.05 );
		imagefilledrectangle( $image, $inset, (int) round( $band * 0.36 ), $inset + (int) round( $width * 0.14 ), (int) round( $band * 0.64 ), $ink );

		$layout = $seed % 4;
		$top    = $band + (int) round( $height * 0.10 );
		$bottom = $height - (int) round( $height * 0.10 );
		$right  = $width - $inset;

		if ( 0 === $layout ) {
			$split = $top + (int) round( ( $bottom - $top ) * 0.46 );

			imagefilledrectangle( $image, $inset, $top, $inset + (int) round( $width * 0.46 ), $split, $ink );
			imagefilledrectangle( $image, $inset, $split + (int) round( $height * 0.05 ), $inset + (int) round( $width * 0.30 ), $split + (int) round( $height * 0.07 ), $graphite );
			imagefilledrectangle( $image, $right - (int) round( $width * 0.30 ), $top, $right, $bottom, $mark );
		} elseif ( 1 === $layout ) {
			$mid = $inset + (int) round( ( $right - $inset ) * 0.58 );

			imagefilledrectangle( $image, $inset, $top, $mid - (int) round( $width * 0.03 ), $bottom, $plate );
			imagefilledrectangle( $image, $inset, $top, $mid - (int) round( $width * 0.03 ), $top + (int) round( $height * 0.04 ), $mark );
			imagefilledrectangle( $image, $mid, $top, $right, $bottom, $ink );
		} elseif ( 2 === $layout ) {
			$columns = 3;
			$gutter  = (int) round( $width * 0.03 );
			$cell    = (int) round( ( ( $right - $inset ) - ( $gutter * ( $columns - 1 ) ) ) / $columns );

			for ( $column = 0; $column < $columns; $column++ ) {
				$x = $inset + ( $column * ( $cell + $gutter ) );

				imagefilledrectangle( $image, $x, $top, $x + $cell, $bottom, $plate );
				imagefilledrectangle( $image, $x, $top, $x + $cell, $top + (int) round( $height * 0.22 ), $well );

				$fill = ( $column === ( $seed % $columns ) ) ? $mark : $graphite;

				imagefilledrectangle( $image, $x + $gutter, $bottom - (int) round( $height * 0.10 ), $x + $cell - $gutter, $bottom - (int) round( $height * 0.07 ), $fill );
			}
		} else {
			$rows   = 4;
			$height_of_row = (int) round( ( $bottom - $top ) / $rows );

			for ( $row = 0; $row < $rows; $row++ ) {
				$y = $top + ( $row * $height_of_row );

				imagefilledrectangle( $image, $inset, $y, $right, $y + 1, $well );
				imagefilledrectangle( $image, $inset, $y + (int) round( $height_of_row * 0.25 ), $inset + (int) round( $width * 0.34 ), $y + (int) round( $height_of_row * 0.45 ), $graphite );
				imagefilledrectangle( $image, $right - (int) round( $width * 0.10 ), $y + (int) round( $height_of_row * 0.25 ), $right, $y + (int) round( $height_of_row * 0.45 ), ( 0 === $row ) ? $mark : $well );
			}
		}

		ob_start();
		imagepng( $image, null, 6 );
		$data = ob_get_clean();

		imagedestroy( $image );

		return $data;
	}

	/**
	 * Draw a placeholder and add it to the media library.
	 */
	public static function create_attachment( $args ) {
		$args = wp_parse_args(
			$args,
			[
				'width'  => 1600,
				'height' => 1200,
				'seed'   => 0,
				'accent' => 'ultra',
				'name'   => 'theme-craft-demo',
				'title'  => '',
				'alt'    => '',
			]
		);

		$data = self::render( (int) $args['width'], (int) $args['height'], (int) $args['seed'], (string) $args['accent'] );

		if ( false === $data ) {
			return new WP_Error(
				'theme_craft_no_gd',
				__( 'The GD image extension is not available, so demo images cannot be generated.', 'theme-craft' )
			);
		}

		$filename = sanitize_file_name( $args['name'] . '.png' );
		$upload   = wp_upload_bits( $filename, null, $data );

		if ( ! empty( $upload['error'] ) ) {
			return new WP_Error( 'theme_craft_upload_failed', $upload['error'] );
		}

		$attachment_id = wp_insert_attachment(
			[
				'post_mime_type' => 'image/png',
				'post_title'     => '' !== $args['title'] ? $args['title'] : $filename,
				'post_content'   => '',
				'post_status'    => 'inherit',
			],
			$upload['file']
		);

		if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
			return new WP_Error( 'theme_craft_attach_failed', __( 'The generated image could not be added to the media library.', 'theme-craft' ) );
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';

		wp_update_attachment_metadata(
			$attachment_id,
			wp_generate_attachment_metadata( $attachment_id, $upload['file'] )
		);

		if ( '' !== $args['alt'] ) {
			update_post_meta( $attachment_id, '_wp_attachment_image_alt', sanitize_text_field( $args['alt'] ) );
		}

		update_post_meta( $attachment_id, '_theme_craft_demo', 1 );

		return (int) $attachment_id;
	}
}
