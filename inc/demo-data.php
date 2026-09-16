<?php
/**
 * Demo content data.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the categories the demo creates.
 */
function theme_craft_demo_categories() {
	return [
		'business'  => [
			'name'        => 'Business',
			'description' => 'Themes for companies that need to look expensive without the enterprise invoice. Pricing, case studies, careers and docs are patterns, not custom work.',
		],
		'portfolio' => [
			'name'        => 'Portfolio',
			'description' => 'Themes built around pictures: galleries, studios and practices where the work has to carry the page.',
		],
		'shop'      => [
			'name'        => 'Shop',
			'description' => 'Storefront themes, cart to checkout, built to stay out of the way of the products.',
		],
		'editorial' => [
			'name'        => 'Editorial',
			'description' => 'Themes for people who write at length: magazines, essays, documentation and newsletters.',
		],
	];
}

/**
 * Get the tags the demo creates.
 */
function theme_craft_demo_tags() {
	return [
		'fast'        => 'fast',
		'fse'         => 'fse',
		'dark-mode'   => 'dark-mode',
		'minimal'     => 'minimal',
		'editorial'   => 'editorial',
		'woocommerce' => 'woocommerce',
		'one-page'    => 'one-page',
		'brutalist'   => 'brutalist',
	];
}

/**
 * Get the fifty catalog items.
 */
function theme_craft_demo_items() {
	return [
		[ 'Launchpad', 'Product launches and waitlists', 'business', [ 'one-page', 'fast' ], 89 ],
		[ 'Founder', 'Startups and SaaS landing pages', 'business', [ 'fast', 'fse' ], 79 ],
		[ 'Atelier', 'Portfolios with big pictures', 'portfolio', [ 'minimal', 'fast' ], 59 ],
		[ 'Paper', 'Long-form writing and magazines', 'editorial', [ 'minimal', 'dark-mode' ], 49 ],
		[ 'Bodega', 'Shops, cart to checkout', 'shop', [ 'woocommerce', 'fse' ], 89 ],
		[ 'North', 'Agencies and consultancies', 'business', [ 'fast', 'one-page' ], 69 ],
		[ 'Forma', 'Architecture and design studios', 'portfolio', [ 'minimal', 'fse' ], 59 ],
		[ 'Meridian', 'Professional services and law', 'business', [ 'fse', 'dark-mode' ], 69 ],
		[ 'Ledger', 'Fintech and B2B software', 'business', [ 'fse', 'fast' ], 79 ],
		[ 'Quarto', 'Books, essays and newsletters', 'editorial', [ 'minimal', 'editorial' ], 49 ],
		[ 'Plinth', 'Galleries and exhibitions', 'portfolio', [ 'minimal', 'brutalist' ], 59 ],
		[ 'Margin', 'Documentation and handbooks', 'editorial', [ 'minimal', 'fast' ], 59 ],
		[ 'Signal', 'Developer tools and APIs', 'business', [ 'dark-mode', 'fast' ], 79 ],
		[ 'Cargo', 'Logistics and industrial', 'business', [ 'fse', 'one-page' ], 69 ],
		[ 'Bench', 'Furniture and homeware shops', 'shop', [ 'woocommerce', 'minimal' ], 89 ],
		[ 'Aperture', 'Photographers and film', 'portfolio', [ 'dark-mode', 'minimal' ], 59 ],
		[ 'Column', 'News and current affairs', 'editorial', [ 'editorial', 'fast' ], 69 ],
		[ 'Tessellate', 'Tiling, stone and surfaces', 'shop', [ 'woocommerce', 'fse' ], 79 ],
		[ 'Vantage', 'Property and estate agents', 'business', [ 'fse', 'fast' ], 79 ],
		[ 'Kiosk', 'Small shops and market stalls', 'shop', [ 'woocommerce', 'one-page' ], 49 ],
		[ 'Folio', 'Designers and illustrators', 'portfolio', [ 'minimal', 'fast' ], 59 ],
		[ 'Broadsheet', 'Independent newspapers', 'editorial', [ 'editorial', 'brutalist' ], 69 ],
		[ 'Anchor', 'Charities and foundations', 'business', [ 'fse', 'minimal' ], 0 ],
		[ 'Gantry', 'Construction and engineering', 'business', [ 'fast', 'one-page' ], 69 ],
		[ 'Preserve', 'Food producers and farms', 'shop', [ 'woocommerce', 'editorial' ], 79 ],
		[ 'Cadence', 'Musicians and labels', 'portfolio', [ 'dark-mode', 'fast' ], 59 ],
		[ 'Almanac', 'Yearbooks and annual reports', 'editorial', [ 'editorial', 'minimal' ], 59 ],
		[ 'Verso', 'Publishers and imprints', 'editorial', [ 'editorial', 'fse' ], 69 ],
		[ 'Lumen', 'Lighting and interiors', 'shop', [ 'woocommerce', 'minimal' ], 79 ],
		[ 'Parcel', 'Subscription boxes', 'shop', [ 'woocommerce', 'one-page' ], 69 ],
		[ 'Studio', 'Creative agencies', 'portfolio', [ 'fast', 'fse' ], 69 ],
		[ 'Practice', 'Clinics and health services', 'business', [ 'fse', 'minimal' ], 69 ],
		[ 'Terrace', 'Restaurants and cafés', 'business', [ 'one-page', 'fast' ], 59 ],
		[ 'Index', 'Directories and listings', 'editorial', [ 'fast', 'fse' ], 79 ],
		[ 'Marque', 'Brand and identity studios', 'portfolio', [ 'brutalist', 'dark-mode' ], 69 ],
		[ 'Provision', 'Grocers and delis', 'shop', [ 'woocommerce', 'editorial' ], 79 ],
		[ 'Beacon', 'Conferences and events', 'business', [ 'one-page', 'fse' ], 59 ],
		[ 'Chapter', 'Courses and education', 'editorial', [ 'editorial', 'fast' ], 79 ],
		[ 'Loom', 'Textiles and craft shops', 'shop', [ 'woocommerce', 'minimal' ], 69 ],
		[ 'Prospect', 'Investment and advisory', 'business', [ 'fse', 'dark-mode' ], 89 ],
		[ 'Sable', 'Fashion and apparel', 'shop', [ 'woocommerce', 'dark-mode' ], 89 ],
		[ 'Rostrum', 'Speakers and coaching', 'business', [ 'one-page', 'minimal' ], 0 ],
		[ 'Etch', 'Printmakers and typography', 'portfolio', [ 'brutalist', 'minimal' ], 59 ],
		[ 'Coastline', 'Travel and hospitality', 'business', [ 'fast', 'fse' ], 69 ],
		[ 'Register', 'Membership organisations', 'business', [ 'fse', 'fast' ], 79 ],
		[ 'Digest', 'Newsletters and roundups', 'editorial', [ 'editorial', 'minimal' ], 49 ],
		[ 'Workshop', 'Makers and repair shops', 'shop', [ 'woocommerce', 'brutalist' ], 59 ],
		[ 'Solstice', 'Wellbeing and retreats', 'business', [ 'minimal', 'one-page' ], 59 ],
		[ 'Archive', 'Museums and collections', 'portfolio', [ 'editorial', 'fse' ], 79 ],
		[ 'Threshold', 'Doors, windows and trade', 'shop', [ 'woocommerce', 'fast' ], 0 ],
	];
}

/**
 * Get the pages the demo creates.
 */
function theme_craft_demo_pages() {
	return [
		[
			'slug'     => 'about',
			'title'    => 'About',
			'template' => '',
			'eyebrow'  => 'About',
			'lede'     => 'We started in 2021 with one theme and no advertising budget. Fifty themes later that has not changed: people find us because a site they liked turned out to be running one of ours.',
			'content'  => "<!-- wp:heading -->\n<h2>How we build</h2>\n<!-- /wp:heading -->\n\n<!-- wp:paragraph -->\n<p>We design in the browser, in <code>theme.json</code>. There is no page builder to license, no custom-field plugin to keep alive, and no framework whose next major version becomes your problem. If WordPress can do it, we use WordPress.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Every pattern is hand-written and tested with a keyboard and a screen reader before it ships. Themes score 95 or better on Lighthouse out of the box, on the demo content you actually get — not on an empty install.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:paragraph -->\n<p>Demos ship with real copy. Lorem ipsum hides the moment a design breaks, which is usually the moment a headline runs to three lines.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:heading -->\n<h2>What you get</h2>\n<!-- /wp:heading -->\n\n<!-- wp:list -->\n<ul><li>Built for the current WordPress block editor</li><li>GPL licensed, use on unlimited sites</li><li>One-click demo import from the dashboard</li><li>Design file and child theme in every download</li><li>No trackers, no phone-home</li></ul>\n<!-- /wp:list -->\n\n<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\"><p>We run our own themes. If it is not fast enough for us, it does not ship.</p><cite>Fris, Founder</cite></blockquote>\n<!-- /wp:quote -->",
			'stats'    => [
				[ 'value' => '12,400', 'unit' => '', 'label' => 'Licenses sold' ],
				[ 'value' => '4.9', 'unit' => '', 'label' => 'Average rating' ],
				[ 'value' => '48', 'unit' => 'KB', 'label' => 'Average CSS' ],
				[ 'value' => '0', 'unit' => '', 'label' => 'Page builders' ],
			],
		],
		[
			'slug'     => 'contact',
			'title'    => 'Ask us anything',
			'template' => 'template-pages/template-contact.php',
			'eyebrow'  => 'Contact',
			'lede'     => 'Pre-sales questions, license edge cases, bug reports, custom work. One person reads all of it, usually within two hours on a weekday.',
			'content'  => '',
			'stats'    => [],
		],
		[
			'slug'     => 'downloads',
			'title'    => 'Downloads',
			'template' => 'template-pages/template-downloads.php',
			'eyebrow'  => 'Your library',
			'lede'     => 'Every theme in the catalogue. Downloads never expire, and every past version stays available.',
			'content'  => '',
			'stats'    => [],
		],
	];
}

/**
 * Get the quick links used by the Contact template.
 */
function theme_craft_demo_quicklinks() {
	return [
		[ 'label' => 'Setup guides and documentation', 'url' => '/about/' ],
		[ 'label' => 'The license covers unlimited sites', 'url' => '/about/' ],
		[ 'label' => 'Re-download a theme or an old version', 'url' => '/downloads/' ],
		[ 'label' => 'Refunds within fourteen days', 'url' => '/about/' ],
	];
}

/**
 * Build the full field set for one catalogue item.
 */
function theme_craft_demo_item_fields( $index, $record ) {
	list( $name, $subtitle, $category, $tags, $price ) = $record;

	$slug     = sanitize_title( $name );
	$is_free  = ( 0 === (int) $price );
	$major    = 1 + ( $index % 3 );
	$minor    = $index % 7;
	$patch    = $index % 4;
	$version  = sprintf( 'v%d.%d.%d', $major, $minor, $patch );
	$css      = 38 + ( $index % 17 );
	$patterns = 24 + ( ( $index * 3 ) % 30 );
	$light    = 95 + ( $index % 5 );
	$rating   = number_format( 4.4 + ( ( $index % 6 ) / 10 ), 1 );
	$ratings  = 60 + ( $index * 13 ) % 340;
	$zip      = number_format( 2.4 + ( ( $index % 9 ) * 0.3 ), 1 );

	$published = gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( 3 + ( $index * 14 ) ) . ' days' ) );

	$categories = theme_craft_demo_categories();
	$label      = isset( $categories[ $category ] ) ? $categories[ $category ]['name'] : ucfirst( $category );

	return [
		'title'     => $name,
		'slug'      => $slug,
		'published' => $published,
		'category'  => $category,
		'tags'      => $tags,
		'content'   => '',
		'meta'      => [
			'pricing_type'    => $is_free ? 'free' : 'paid',
			'price'           => $is_free ? '' : '$' . (int) $price,
			'purchase_url'    => $is_free ? '' : 'https://example.com/checkout/' . $slug . '/',
			'download_url'    => $is_free ? 'https://example.com/download/' . $slug . '.zip' : '',
			'zip_size'        => $zip . ' MB',
			'demo_url'        => 'https://' . $slug . '.example.com/',
			'preview_url'     => 'https://' . $slug . '.example.com/preview/',
			'subtitle'        => $subtitle,
			'eyebrow'         => $label . ' · ' . ucfirst( str_replace( '-', ' ', $tags[0] ) ),
			'lede'            => sprintf(
				'A block-first theme for %s. Pricing tables, a changelog, docs and a careers page are all patterns you drop in.',
				strtolower( $subtitle )
			),
			'version'         => $version,
			'css_size'        => $css . ' KB',
			'pattern_count'   => $patterns . ' patterns',
			'lighthouse'      => 'LH ' . $light,
			'rating'          => $rating,
			'rating_count'    => (string) $ratings,
			'event_type'      => ( 0 === $index % 5 ) ? 'released' : 'updated',
			'badge'           => ( 0 === $index % 6 ) ? 'Update ready' : '',
			'preview_domain'  => $slug . '.example.com / pricing',
			'preview_dims'    => '1440 × 900',
			'changelog_url'   => 'https://example.com/changelog/' . $slug . '/',
			'child_theme_url' => 'https://example.com/download/' . $slug . '-child.zip',
			'figma_url'       => 'https://example.com/design/' . $slug . '/',
			'datasheet'       => [
				[ 'label' => 'CSS payload', 'value' => $css . ' KB, no jQuery' ],
				[ 'label' => 'Patterns', 'value' => $patterns . ' across 12 templates' ],
				[ 'label' => 'Lighthouse', 'value' => $light . ' / 100 / 100 / 100' ],
				[ 'label' => 'Style variations', 'value' => ( 2 + ( $index % 4 ) ) . ', incl. Editorial Dark' ],
				[ 'label' => 'Requires', 'value' => 'WordPress 6.6+' ],
				[ 'label' => 'Rating', 'value' => $rating . ' from ' . $ratings . ' buyers' ],
			],
			'decisions'       => [
				[
					'kicker' => 'Block editor only',
					'title'  => 'No page builder',
					'body'   => 'Everything is a pattern in <code>theme.json</code>. Nothing breaks when a plugin licence lapses.',
				],
				[
					'kicker' => $css . ' KB of CSS',
					'title'  => 'Nothing to strip',
					'body'   => 'No framework, no jQuery, no icon font. The theme loads what the page actually uses.',
				],
				[
					'kicker' => 'Real content',
					'title'  => 'Import and edit',
					'body'   => 'The demo ships with written copy, not lorem. Change the words, keep the rhythm.',
				],
			],
			'included'        => [
				[ 'label' => 'Full site editing, theme.json v3', 'badge' => 'Core' ],
				[ 'label' => 'Light and dark style variations', 'badge' => 'Core' ],
				[ 'label' => 'Child theme, ready to edit', 'badge' => 'Zip' ],
				[ 'label' => 'Design file, components mapped', 'badge' => 'Zip' ],
				[ 'label' => 'One-click demo import', 'badge' => 'Setup' ],
				[ 'label' => 'Documentation and a setup video', 'badge' => 'Setup' ],
				[ 'label' => 'Translation ready, POT included', 'badge' => 'i18n' ],
				[ 'label' => 'No external fonts or trackers', 'badge' => 'GDPR' ],
			],
			'changelog'       => [
				[
					'version' => $version,
					'date'    => gmdate( 'M j, Y', strtotime( $published ) ),
					'note'    => 'Header no longer overlaps on mobile Safari. Added the pricing toggle pattern.',
				],
				[
					'version' => sprintf( 'v%d.%d.0', $major, max( 0, $minor - 1 ) ),
					'date'    => gmdate( 'M j, Y', strtotime( $published . ' -38 days' ) ),
					'note'    => 'New style variation, Editorial Dark. Five patterns added.',
				],
				[
					'version' => sprintf( 'v%d.%d.2', $major, max( 0, $minor - 2 ) ),
					'date'    => gmdate( 'M j, Y', strtotime( $published . ' -74 days' ) ),
					'note'    => 'Cut 6 KB of unused CSS. Fixed focus order in the mobile menu.',
				],
			],
		],
	];
}
