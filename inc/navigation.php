<?php
/**
 * Navigation walker.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Emits bare anchors instead of list items.
 */
class Theme_Craft_Nav_Walker extends Walker_Nav_Menu {

	/**
	 * Anchor classes per variant and state.
	 */
	private $variants = [
		'primary' => [
			'base'    => 'font-mono text-spec uppercase focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-ultra',
			'current' => 'text-ink',
			'default' => 'text-graphite transition-colors hover:text-ink',
		],
		'pill'    => [
			'base'    => 'rounded px-3.5 py-2 text-left font-mono text-spec uppercase',
			'current' => 'border border-ink bg-ink text-plate',
			'default' => 'border border-transparent text-graphite transition hover:border-rule hover:text-ink',
		],
	];

	/**
	 * Open a sub-level.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		unset( $output, $depth, $args );
	}

	/**
	 * Close a sub-level.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {
		unset( $output, $depth, $args );
	}

	/**
	 * Render one menu item as a bare anchor.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$variant = ( isset( $args->theme_craft_variant ) && isset( $this->variants[ $args->theme_craft_variant ] ) )
			? $args->theme_craft_variant
			: 'primary';

		$classes = isset( $item->classes ) ? (array) $item->classes : [];
		$is_current = in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current_page_item', $classes, true )
			|| ( isset( $item->current ) && $item->current );

		$style = $this->variants[ $variant ];
		$link_classes = $style['base'] . ' ' . ( $is_current ? $style['current'] : $style['default'] );

		$extra = array_filter(
			$classes,
			static function ( $class ) {
				return '' !== $class && 0 !== strpos( $class, 'menu-item' ) && 0 !== strpos( $class, 'current' ) && 0 !== strpos( $class, 'page-item' ) && 0 !== strpos( $class, 'page_item' );
			}
		);

		if ( ! empty( $extra ) ) {
			$link_classes .= ' ' . implode( ' ', $extra );
		}

		$atts = [
			'title'  => ! empty( $item->attr_title ) ? $item->attr_title : '',
			'target' => ! empty( $item->target ) ? $item->target : '',
			'rel'    => ! empty( $item->xfn ) ? $item->xfn : '',
			'href'   => ! empty( $item->url ) ? $item->url : '',
			'class'  => $link_classes,
		];

		if ( $is_current ) {
			$atts['aria-current'] = 'page';
		}

		if ( '_blank' === $atts['target'] && '' === $atts['rel'] ) {
			$atts['rel'] = 'noopener noreferrer';
		}

		$atts = apply_filters( 'nav_menu_link_attributes', $atts, $item, $args, $depth );

		$attributes = '';

		foreach ( $atts as $attr => $value ) {
			if ( '' === $value || false === $value ) {
				continue;
			}

			$value       = ( 'href' === $attr ) ? esc_url( $value ) : esc_attr( $value );
			$attributes .= ' ' . esc_attr( $attr ) . '="' . $value . '"';
		}

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$title = apply_filters( 'nav_menu_item_title', $title, $item, $args, $depth );

		$link  = '<a' . $attributes . '>';
		$link .= isset( $args->link_before ) ? $args->link_before : '';
		$link .= esc_html( $title );
		$link .= isset( $args->link_after ) ? $args->link_after : '';
		$link .= '</a>';

		$output .= $link;
	}

	/**
	 * Close a menu item.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {
		unset( $output, $data_object, $depth, $args );
	}
}

/**
 * Apply the design's link treatment to the two footer menus.
 */
function theme_craft_footer_link_attributes( $atts, $item, $args ) {
	unset( $item );

	$footer_locations = [ 'footer-catalog', 'footer-support' ];

	if ( ! isset( $args->theme_location ) || ! in_array( $args->theme_location, $footer_locations, true ) ) {
		return $atts;
	}

	$classes = 'underline decoration-well decoration-1 underline-offset-[3px] transition-colors hover:decoration-ultra focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ultra';

	$atts['class'] = isset( $atts['class'] ) && '' !== $atts['class']
		? $atts['class'] . ' ' . $classes
		: $classes;

	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'theme_craft_footer_link_attributes', 10, 3 );
