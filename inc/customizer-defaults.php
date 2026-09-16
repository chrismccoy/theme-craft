<?php
/**
 * Customizer schema and seeded defaults.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the full Customizer schema, grouped by section.
 */
function theme_craft_setting_schema() {
	$schema = [

		'theme_craft_identity'     => [
			'title'       => __( 'Identity & footer', 'theme-craft' ),
			'description' => __( 'The wordmark suffix, the footer blurb and the colophon line. The copyright year and site name are generated automatically.', 'theme-craft' ),
			'settings'    => [
				'mark_suffix'      => [ 'text', '®', __( 'Wordmark suffix', 'theme-craft' ) ],
				'footer_blurb'     => [ 'html', 'Twelve WordPress themes, built in the block editor, sold under one license. Made in Lisbon since 2021.', __( 'Footer blurb', 'theme-craft' ) ],
				'footer_col2_title' => [ 'text', 'Catalog', __( 'Footer column 1 heading', 'theme-craft' ) ],
				'footer_col3_title' => [ 'text', 'Support', __( 'Footer column 2 heading', 'theme-craft' ) ],
				'colophon_2'       => [ 'text', 'GPL licensed', __( 'Colophon item 2', 'theme-craft' ) ],
				'colophon_3'       => [ 'text', 'Set in Fraunces, Archivo & Martian Mono', __( 'Colophon item 3', 'theme-craft' ) ],
				'currency_symbol'  => [ 'text', '$', __( 'Currency symbol', 'theme-craft' ) ],
				'currency_code'    => [ 'text', 'USD', __( 'Currency code, used in structured data', 'theme-craft' ) ],
				'price_free_label' => [ 'text', 'Free', __( 'Label shown instead of a price on free items', 'theme-craft' ) ],
			],
		],

		'theme_craft_header'       => [
			'title'       => __( 'Header', 'theme-craft' ),
			'description' => __( 'The button at the end of the primary navigation. Single posts replace it with their own buy or download link; the 404 and Downloads templates have their own pairs in their sections.', 'theme-craft' ),
			'settings'    => [
				'header_cta_text' => [ 'text', 'Buy the catalog — $199', __( 'Button label', 'theme-craft' ) ],
				'header_cta_url'  => [ 'url', '#', __( 'Button link', 'theme-craft' ) ],
			],
		],

		'theme_craft_home'         => [
			'title'       => __( 'Home — hero & catalogue', 'theme-craft' ),
			'description' => __( 'The opening screen and the filter bar beneath it.', 'theme-craft' ),
			'settings'    => [
				'hero_eyebrow'       => [ 'text', 'Catalog No. 12 — Aug 2026', __( 'Eyebrow', 'theme-craft' ) ],
				'hero_line1'         => [ 'text', 'Twelve', __( 'Headline, first word', 'theme-craft' ) ],
				'hero_line2'         => [ 'text', 'themes', __( 'Headline, second word', 'theme-craft' ) ],
				'hero_line3'         => [ 'text', 'for the block editor.', __( 'Headline, italic line', 'theme-craft' ) ],
				'hero_lede'          => [ 'html', 'Each one ships under 50 KB of CSS, real content instead of lorem, a pattern library, and the Figma file. Buy a single license, or take the whole catalog.', __( 'Standfirst', 'theme-craft' ) ],
				'hero_cta1_text'     => [ 'text', 'Browse the catalog', __( 'Primary button label', 'theme-craft' ) ],
				'hero_cta1_url'      => [ 'url', '#catalog', __( 'Primary button link', 'theme-craft' ) ],
				'hero_cta2_text'     => [ 'text', "How they're built", __( 'Secondary button label', 'theme-craft' ) ],
				'hero_cta2_url'      => [ 'url', '#', __( 'Secondary button link', 'theme-craft' ) ],
				'hero_stat1_value'   => [ 'text', '12', __( 'Statistic 1 — figure', 'theme-craft' ) ],
				'hero_stat1_unit'    => [ 'text', '', __( 'Statistic 1 — unit', 'theme-craft' ) ],
				'hero_stat1_label'   => [ 'text', 'Themes', __( 'Statistic 1 — label', 'theme-craft' ) ],
				'hero_stat2_value'   => [ 'text', '48', __( 'Statistic 2 — figure', 'theme-craft' ) ],
				'hero_stat2_unit'    => [ 'text', 'KB', __( 'Statistic 2 — unit', 'theme-craft' ) ],
				'hero_stat2_label'   => [ 'text', 'Avg CSS', __( 'Statistic 2 — label', 'theme-craft' ) ],
				'hero_stat3_value'   => [ 'text', '12,400', __( 'Statistic 3 — figure', 'theme-craft' ) ],
				'hero_stat3_unit'    => [ 'text', '', __( 'Statistic 3 — unit', 'theme-craft' ) ],
				'hero_stat3_label'   => [ 'text', 'Licenses sold', __( 'Statistic 3 — label', 'theme-craft' ) ],
				'hero_stat4_value'   => [ 'text', '4.9', __( 'Statistic 4 — figure', 'theme-craft' ) ],
				'hero_stat4_unit'    => [ 'text', '', __( 'Statistic 4 — unit', 'theme-craft' ) ],
				'hero_stat4_label'   => [ 'text', 'Rating / 312', __( 'Statistic 4 — label', 'theme-craft' ) ],
				'featured_label'     => [ 'text', 'Newest', __( 'Featured card label, followed by its date', 'theme-craft' ) ],
				'filter_group_label' => [ 'text', 'Filter catalog by use', __( 'Filter bar accessible label', 'theme-craft' ) ],
				'filter_all_label'   => [ 'text', 'All', __( 'First filter label, followed by the total count', 'theme-craft' ) ],
				'search_field_label' => [ 'text', 'Search themes by name', __( 'Catalogue search — accessible label', 'theme-craft' ) ],
				'search_placeholder' => [ 'text', 'Search by name…', __( 'Catalogue search — placeholder', 'theme-craft' ) ],
				'empty_title'        => [ 'text', 'Nothing under that name', __( 'No results — heading', 'theme-craft' ) ],
				'empty_body'         => [ 'text', 'Clear the search or pick another use', __( 'No results — body', 'theme-craft' ) ],
			],
		],

		'theme_craft_bundle'       => [
			'title'       => __( 'Home — bundle panel', 'theme-craft' ),
			'description' => __( 'The dark panel that closes the home page. Leave the heading empty to remove the panel entirely.', 'theme-craft' ),
			'settings'    => [
				'bundle_eyebrow'    => [ 'text', 'The whole catalog', __( 'Eyebrow', 'theme-craft' ) ],
				'bundle_title_1'    => [ 'text', 'Twelve licenses,', __( 'Heading, first line', 'theme-craft' ) ],
				'bundle_title_2'    => [ 'text', 'one line on the invoice.', __( 'Heading, italic line', 'theme-craft' ) ],
				'bundle_body'       => [ 'html', 'Every theme in the catalog, every theme released next year, on unlimited sites. Figma files and child themes included. Fourteen days to change your mind.', __( 'Body', 'theme-craft' ) ],
				'bundle_price'      => [ 'text', '$199', __( 'Price', 'theme-craft' ) ],
				'bundle_price_note' => [ 'text', 'once', __( 'Price suffix', 'theme-craft' ) ],
				'bundle_compare'    => [ 'text', 'Separately $812', __( 'Comparison line', 'theme-craft' ) ],
				'bundle_cta1_text'  => [ 'text', 'Buy the catalog', __( 'Primary button label', 'theme-craft' ) ],
				'bundle_cta1_url'   => [ 'url', '#', __( 'Primary button link', 'theme-craft' ) ],
				'bundle_cta2_text'  => [ 'text', 'Already bought? Downloads', __( 'Secondary button label', 'theme-craft' ) ],
				'bundle_cta2_url'   => [ 'url', '#', __( 'Secondary button link', 'theme-craft' ) ],
				'bundle_badge_1'    => [ 'text', 'GPL', __( 'Badge 1', 'theme-craft' ) ],
				'bundle_badge_2'    => [ 'text', 'Unlimited sites', __( 'Badge 2', 'theme-craft' ) ],
				'bundle_badge_3'    => [ 'text', 'Lifetime updates', __( 'Badge 3', 'theme-craft' ) ],
			],
		],

		'theme_craft_single'       => [
			'title'       => __( 'Single item', 'theme-craft' ),
			'description' => __( 'Fixed copy on the single view. Everything specific to one item — price, version, datasheet, changelog — is edited on the post itself.', 'theme-craft' ),
			'settings'    => [
				'single_back_label'      => [ 'text', '← Back to the catalog', __( 'Back link label', 'theme-craft' ) ],
				'single_preview_label'   => [ 'text', 'Live preview ↗', __( 'Preview button label', 'theme-craft' ) ],
				'decisions_eyebrow'      => [ 'text', "How it's built", __( 'Build section — eyebrow', 'theme-craft' ) ],
				'decisions_title_1'      => [ 'text', 'Three decisions', __( 'Build section — heading', 'theme-craft' ) ],
				'decisions_title_2'      => [ 'text', 'you inherit.', __( 'Build section — italic line', 'theme-craft' ) ],
				'included_eyebrow'       => [ 'text', 'In the download', __( 'Contents section — eyebrow', 'theme-craft' ) ],
				'included_title_1'       => [ 'text', 'Everything,', __( 'Contents section — heading', 'theme-craft' ) ],
				'included_title_2'       => [ 'text', 'in one zip.', __( 'Contents section — italic line', 'theme-craft' ) ],
				'included_body'          => [ 'html', '4.2 MB. Parent theme, child theme, patterns, and the file the designer worked in.', __( 'Contents section — body', 'theme-craft' ) ],
				'license_eyebrow'        => [ 'text', 'License', __( 'License panel — eyebrow', 'theme-craft' ) ],
				'license_title_prefix'   => [ 'text', 'Buy', __( 'License panel — heading prefix, followed by the item name', 'theme-craft' ) ],
				'license_title_2'        => [ 'text', 'once.', __( 'License panel — italic line', 'theme-craft' ) ],
				'license_body'           => [ 'html', 'Use it on as many sites as you like, yours or your clients\'. Updates never expire. Fourteen days to change your mind.', __( 'License panel — body', 'theme-craft' ) ],
				'license_price_note'     => [ 'text', '+ VAT where it applies', __( 'License panel — price suffix', 'theme-craft' ) ],
				'license_badge_1'        => [ 'text', 'GPL', __( 'License panel — badge 1', 'theme-craft' ) ],
				'license_badge_2'        => [ 'text', 'Unlimited sites', __( 'License panel — badge 2', 'theme-craft' ) ],
				'license_badge_3'        => [ 'text', 'Checkout by Lemon Squeezy', __( 'License panel — badge 3', 'theme-craft' ) ],
				'license_downloads_note' => [ 'html', 'Already own it? Your zip is in <a href="#">downloads</a>.', __( 'License panel — closing note', 'theme-craft' ) ],
				'changelog_eyebrow'      => [ 'text', 'Changelog', __( 'Changelog — eyebrow', 'theme-craft' ) ],
				'changelog_more_text'    => [ 'text', 'Read the full changelog', __( 'Changelog — link label', 'theme-craft' ) ],
				'buybar_preview_label'   => [ 'text', 'Preview', __( 'Mobile bar — secondary label', 'theme-craft' ) ],
				'related_title'          => [ 'text', 'Related', __( 'Related items — heading', 'theme-craft' ) ],
			],
		],

		'theme_craft_page'         => [
			'title'       => __( 'Pages', 'theme-craft' ),
			'description' => __( 'The sticky index beside page content. Assign the Page Index menu under Menus to populate it.', 'theme-craft' ),
			'settings'    => [
				'page_index_title' => [ 'text', 'On this site', __( 'Index heading', 'theme-craft' ) ],
			],
		],

		'theme_craft_archives'     => [
			'title'       => __( 'Archives', 'theme-craft' ),
			'description' => __( 'Date, category and tag views.', 'theme-craft' ),
			'settings'    => [
				'archive_eyebrow'      => [ 'text', 'Date archive', __( 'Date archive — eyebrow', 'theme-craft' ) ],
				'archive_year_title'   => [ 'text', 'Browse by year', __( 'Date archive — year index heading', 'theme-craft' ) ],
				'archive_col_1'        => [ 'text', 'Date', __( 'Ledger column 1', 'theme-craft' ) ],
				'archive_col_2'        => [ 'text', 'Preview', __( 'Ledger column 2', 'theme-craft' ) ],
				'archive_col_3'        => [ 'text', 'Theme', __( 'Ledger column 3', 'theme-craft' ) ],
				'archive_col_4'        => [ 'text', 'Event', __( 'Ledger column 4', 'theme-craft' ) ],
				'archive_col_5'        => [ 'text', 'Price', __( 'Ledger column 5', 'theme-craft' ) ],
				'category_eyebrow'     => [ 'text', 'Category', __( 'Category — eyebrow', 'theme-craft' ) ],
				'category_also_title'  => [ 'text', 'Also in this category', __( 'Category — sibling list heading', 'theme-craft' ) ],
				'category_stat1_label' => [ 'text', 'Themes', __( 'Category — statistic 1 label', 'theme-craft' ) ],
				'category_stat2_label' => [ 'text', 'Avg price', __( 'Category — statistic 2 label', 'theme-craft' ) ],
				'category_stat3_label' => [ 'text', 'Rating', __( 'Category — statistic 3 label', 'theme-craft' ) ],
				'tag_eyebrow'          => [ 'text', 'Tag', __( 'Tag — eyebrow', 'theme-craft' ) ],
				'tag_index_title'      => [ 'text', 'Every tag in the catalog, sized by how many themes carry it', __( 'Tag — index heading', 'theme-craft' ) ],
				'tag_clear_label'      => [ 'text', 'Clear this tag', __( 'Tag — clear button label', 'theme-craft' ) ],
			],
		],

		'theme_craft_search'       => [
			'title'       => __( 'Search', 'theme-craft' ),
			'description' => __( 'The search view and its suggestion chips. Leave a suggestion empty to drop it.', 'theme-craft' ),
			'settings'    => [
				'search_eyebrow'      => [ 'text', 'Search the catalog', __( 'Eyebrow', 'theme-craft' ) ],
				'search_input_label'  => [ 'text', 'Search themes by name, use or feature', __( 'Field accessible label', 'theme-craft' ) ],
				'search_input_hint'   => [ 'text', 'Type a name…', __( 'Field placeholder', 'theme-craft' ) ],
				'search_hint'         => [ 'text', 'Press / to jump to the field', __( 'Keyboard hint', 'theme-craft' ) ],
				'search_try_label'    => [ 'text', 'Try', __( 'Suggestions label', 'theme-craft' ) ],
				'search_suggestion_1' => [ 'text', 'portfolio', __( 'Suggestion 1', 'theme-craft' ) ],
				'search_suggestion_2' => [ 'text', 'woocommerce', __( 'Suggestion 2', 'theme-craft' ) ],
				'search_suggestion_3' => [ 'text', 'editorial', __( 'Suggestion 3', 'theme-craft' ) ],
				'search_suggestion_4' => [ 'text', 'dark mode', __( 'Suggestion 4', 'theme-craft' ) ],
				'search_empty_title'  => [ 'text', 'Nothing matches', __( 'No results — heading, followed by the query', 'theme-craft' ) ],
				'search_empty_body'   => [ 'html', 'Search by what the site is for — shop, portfolio, docs — or by a theme name.', __( 'No results — body', 'theme-craft' ) ],
				'search_clear_label'  => [ 'text', 'Clear the search', __( 'No results — primary button', 'theme-craft' ) ],
				'search_browse_label' => [ 'text', 'Browse all twelve', __( 'No results — secondary button', 'theme-craft' ) ],
				'search_browse_url'   => [ 'url', '', __( 'No results — secondary button link. Defaults to the home page.', 'theme-craft' ) ],
			],
		],

		'theme_craft_error'        => [
			'title'       => __( '404 page', 'theme-craft' ),
			'description' => __( 'The recommended list shows the three most recent items; retitle it to match.', 'theme-craft' ),
			'settings'    => [
				'error_eyebrow'           => [ 'text', 'Error 404', __( 'Eyebrow', 'theme-craft' ) ],
				'error_title_1'           => [ 'text', 'Nothing', __( 'Headline, first word', 'theme-craft' ) ],
				'error_title_2'           => [ 'text', 'here', __( 'Headline, second word', 'theme-craft' ) ],
				'error_lede'              => [ 'html', 'That address doesn\'t match anything in the catalog. Items get renamed when they\'re rewritten.', __( 'Standfirst', 'theme-craft' ) ],
				'error_search_label'      => [ 'text', 'Search the catalog instead', __( 'Search field label', 'theme-craft' ) ],
				'error_search_hint'       => [ 'text', 'business, shop, portfolio…', __( 'Search field placeholder', 'theme-craft' ) ],
				'error_search_button'     => [ 'text', 'Search', __( 'Search button label', 'theme-craft' ) ],
				'error_cta_text'          => [ 'text', 'Back to the catalog', __( 'Header button label', 'theme-craft' ) ],
				'error_cta_url'           => [ 'url', '', __( 'Header button link. Defaults to the home page.', 'theme-craft' ) ],
				'error_link1_text'        => [ 'text', 'All twelve themes', __( 'Link 1 label', 'theme-craft' ) ],
				'error_link1_url'         => [ 'url', '', __( 'Link 1 URL. Defaults to the home page.', 'theme-craft' ) ],
				'error_link2_text'        => [ 'text', 'Tell us what broke', __( 'Link 2 label', 'theme-craft' ) ],
				'error_link2_url'         => [ 'url', '#', __( 'Link 2 URL', 'theme-craft' ) ],
				'error_recommended_title' => [ 'text', 'Most visited this week', __( 'Recommended list heading', 'theme-craft' ) ],
			],
		],

		'theme_craft_contact'      => [
			'title'       => __( 'Contact template', 'theme-craft' ),
			'description' => __( 'Applies to any page using the Contact template.', 'theme-craft' ),
			'settings'    => [
				'contact_recipient'       => [ 'email', '', __( 'Send messages to. Defaults to the site admin address.', 'theme-craft' ) ],
				'contact_name_label'      => [ 'text', 'Your name', __( 'Name field label', 'theme-craft' ) ],
				'contact_name_hint'       => [ 'text', 'Jane Cooper', __( 'Name field placeholder', 'theme-craft' ) ],
				'contact_email_label'     => [ 'text', 'Email address', __( 'Email field label', 'theme-craft' ) ],
				'contact_email_hint'      => [ 'text', 'jane@company.com', __( 'Email field placeholder', 'theme-craft' ) ],
				'contact_topic_label'     => [ 'text', "What's it about", __( 'Topic field label', 'theme-craft' ) ],
				'contact_topics'          => [ 'lines', "A question before buying\nSomething is broken\nLicense or invoice\nCustom work", __( 'Topic options, one per line', 'theme-craft' ) ],
				'contact_item_label'      => [ 'text', 'Which theme', __( 'Item field label', 'theme-craft' ) ],
				'contact_item_default'    => [ 'text', 'Not about a specific theme', __( 'Item field — first option', 'theme-craft' ) ],
				'contact_message_label'   => [ 'text', 'Your message', __( 'Message field label', 'theme-craft' ) ],
				'contact_message_hint'    => [ 'text', 'What are you trying to do, and what happened instead?', __( 'Message field placeholder', 'theme-craft' ) ],
				'contact_note_left'       => [ 'text', "Include your site URL if something's broken", __( 'Note beneath message, left', 'theme-craft' ) ],
				'contact_note_right'      => [ 'text', 'No newsletter, no list', __( 'Note beneath message, right', 'theme-craft' ) ],
				'contact_consent_text'    => [ 'html', 'I agree to the <a href="#">privacy policy</a>. Your message is stored until it\'s answered, then deleted.', __( 'Consent checkbox text', 'theme-craft' ) ],
				'contact_submit_label'    => [ 'text', 'Send message', __( 'Submit button label', 'theme-craft' ) ],
				'contact_error_text'      => [ 'text', 'Add your email address and a message, then send again.', __( 'Validation message', 'theme-craft' ) ],
				'contact_sent_eyebrow'    => [ 'text', 'Sent', __( 'Success — eyebrow', 'theme-craft' ) ],
				'contact_sent_title_1'    => [ 'text', 'Message sent.', __( 'Success — heading', 'theme-craft' ) ],
				'contact_sent_title_2'    => [ 'text', 'Check your inbox.', __( 'Success — italic line', 'theme-craft' ) ],
				'contact_sent_body'       => [ 'html', 'A copy is on its way to you. If the reply hasn\'t arrived in a day, write again — it got lost.', __( 'Success — body', 'theme-craft' ) ],
				'contact_again_label'     => [ 'text', 'Write another message', __( 'Success — reset button', 'theme-craft' ) ],
				'contact_direct_eyebrow'  => [ 'text', 'Direct', __( 'Direct panel — eyebrow', 'theme-craft' ) ],
				'contact_direct_title_1'  => [ 'text', 'Prefer email?', __( 'Direct panel — heading', 'theme-craft' ) ],
				'contact_direct_title_2'  => [ 'text', 'So do we.', __( 'Direct panel — italic line', 'theme-craft' ) ],
				'contact_support_label'   => [ 'text', 'Support', __( 'Direct panel — row 1 label', 'theme-craft' ) ],
				'contact_support_email'   => [ 'email', '', __( 'Direct panel — row 1 address', 'theme-craft' ) ],
				'contact_sales_label'     => [ 'text', 'Sales', __( 'Direct panel — row 2 label', 'theme-craft' ) ],
				'contact_sales_email'     => [ 'email', '', __( 'Direct panel — row 2 address', 'theme-craft' ) ],
				'contact_timezone_label'  => [ 'text', 'Time zone', __( 'Direct panel — row 3 label', 'theme-craft' ) ],
				'contact_timezone_value'  => [ 'text', 'GMT+1 · Lisbon', __( 'Direct panel — row 3 value', 'theme-craft' ) ],
				'contact_quote'           => [ 'html', '“I answer every email myself. If you don\'t hear back within a day, send it again — it got lost, not ignored.”', __( 'Direct panel — quote', 'theme-craft' ) ],
				'contact_signer'          => [ 'text', 'Fris', __( 'Direct panel — signature', 'theme-craft' ) ],
				'contact_signer_role'     => [ 'text', 'Founder', __( 'Direct panel — signature role', 'theme-craft' ) ],
				'contact_quick_eyebrow'   => [ 'text', 'Faster than writing', __( 'Quick links — eyebrow', 'theme-craft' ) ],
				'contact_custom_title'    => [ 'text', 'Custom work', __( 'Custom work card — heading', 'theme-craft' ) ],
				'contact_custom_body'     => [ 'html', 'We take two custom builds a month.', __( 'Custom work card — body', 'theme-craft' ) ],
				'contact_custom_cta_text' => [ 'text', 'See what that involves', __( 'Custom work card — button', 'theme-craft' ) ],
				'contact_custom_cta_url'  => [ 'url', '#', __( 'Custom work card — link', 'theme-craft' ) ],
			],
		],

		'theme_craft_downloads'    => [
			'title'       => __( 'Downloads template', 'theme-craft' ),
			'description' => __( 'The library view. Every block here disappears when its heading is left empty, and the layout reflows to suit.', 'theme-craft' ),
			'settings'    => [
				'downloads_cta_text'      => [ 'text', 'Sign out', __( 'Header button label', 'theme-craft' ) ],
				'downloads_cta_url'       => [ 'url', '#', __( 'Header button link', 'theme-craft' ) ],
				'downloads_eyebrow'       => [ 'text', 'Your library', __( 'Eyebrow', 'theme-craft' ) ],
				'downloads_lede'          => [ 'html', 'Downloads never expire, and every past version stays available.', __( 'Standfirst', 'theme-craft' ) ],
				'downloads_panel_title'   => [ 'text', '', __( 'Side panel — heading. Empty removes the panel.', 'theme-craft' ) ],
				'downloads_panel_body'    => [ 'html', '', __( 'Side panel — body', 'theme-craft' ) ],
				'downloads_panel_rows'    => [ 'lines', '', __( 'Side panel — rows, one "Label | Value" per line', 'theme-craft' ) ],
				'downloads_panel_cta_text' => [ 'text', '', __( 'Side panel — button label', 'theme-craft' ) ],
				'downloads_panel_cta_url' => [ 'url', '', __( 'Side panel — button link', 'theme-craft' ) ],
				'downloads_count_text'    => [ 'text', '%d in the catalog', __( 'Count line. %d is replaced with the number of items.', 'theme-craft' ) ],
				'downloads_browse_text'   => [ 'text', 'Browse the catalog', __( 'Browse link label', 'theme-craft' ) ],
				'downloads_browse_url'    => [ 'url', '', __( 'Browse link URL. Defaults to the home page.', 'theme-craft' ) ],
				'downloads_upsell_title'  => [ 'text', '', __( 'Upsell card — heading. Empty removes the card.', 'theme-craft' ) ],
				'downloads_upsell_body'   => [ 'html', '', __( 'Upsell card — body', 'theme-craft' ) ],
				'downloads_upsell_cta_text' => [ 'text', '', __( 'Upsell card — button label', 'theme-craft' ) ],
				'downloads_upsell_cta_url' => [ 'url', '', __( 'Upsell card — button link', 'theme-craft' ) ],
				'downloads_footer_body'   => [ 'html', '', __( 'Closing strip — body. Empty removes the strip.', 'theme-craft' ) ],
				'downloads_footer_cta_text' => [ 'text', '', __( 'Closing strip — button label', 'theme-craft' ) ],
				'downloads_footer_cta_url' => [ 'url', '', __( 'Closing strip — button link', 'theme-craft' ) ],
			],
		],

		'theme_craft_running_head' => [
			'title'       => __( 'Running heads', 'theme-craft' ),
			'description' => __( 'The strip beneath the header on each view. One "Label | Value" per line, four lines at most; leave a field empty to hide the strip. Tokens: {count} total items, {found} items in this view, {title} current title, {date} published date, {updated} modified date, {query} search query, {reading} reading time, {uri} requested address, {year} current year.', 'theme-craft' ),
			'settings'    => [
				'head_home'      => [ 'lines', "Template | index.php\nCatalog | {count} themes\nRevised | {updated}\nAvg CSS | 48 KB", __( 'Home', 'theme-craft' ) ],
				'head_single'    => [ 'lines', "Template | single.php\nItem | {title}\nVersion | {version}\nCSS | {css}", __( 'Single item', 'theme-craft' ) ],
				'head_page'      => [ 'lines', "Template | page.php\nPage | {title}\nReading time | {reading}\nLast edited | {updated}", __( 'Page', 'theme-craft' ) ],
				'head_archive'   => [ 'lines', "Template | archive.php\nPeriod | {title}\nEntries | {found}\nCatalog since | {year}", __( 'Date archive', 'theme-craft' ) ],
				'head_category'  => [ 'lines', "Template | category.php\nCategory | {title}\nShowing | {found} themes\nAvg price | {avgprice}", __( 'Category', 'theme-craft' ) ],
				'head_tag'       => [ 'lines', "Template | tag.php\nTag | {title}\nShowing | {found} themes\nTags in use | {tagcount}", __( 'Tag', 'theme-craft' ) ],
				'head_search'    => [ 'lines', "Template | search.php\nQuery | {query}\nFound | {found} themes\nSearching | {count} themes", __( 'Search', 'theme-craft' ) ],
				'head_error'     => [ 'lines', "Template | 404.php\nStatus | 404\nRequested | {uri}\nCatalog | {count} themes", __( '404', 'theme-craft' ) ],
				'head_contact'   => [ 'lines', "Template | page-contact.php\nReplies in | 2 hours\nHours | Mon–Fri, GMT+1\nAnswered by | Fris", __( 'Contact', 'theme-craft' ) ],
				'head_downloads' => [ 'lines', "Template | page-downloads.php\nCatalog | {count} themes\nLicense | GPL\nUpdated | {updated}", __( 'Downloads', 'theme-craft' ) ],
			],
		],

		'theme_craft_notes'        => [
			'title'       => __( 'Colophon notes', 'theme-craft' ),
			'description' => __( 'The small ruled note that closes several views. Inline markup is allowed. Leave a field empty to hide its note.', 'theme-craft' ),
			'settings'    => [
				'note_single'    => [ 'html', 'Renders through <code>single.php</code> — the loop calls <code>the_title()</code> and <code>the_content()</code>, with price and version stored as post meta.', __( 'Single item', 'theme-craft' ) ],
				'note_page'      => [ 'html', 'Renders through <code>page.php</code> — body from <code>the_content()</code>, index from a nav menu.', __( 'Page', 'theme-craft' ) ],
				'note_archive'   => [ 'html', 'Renders through <code>archive.php</code> — heading from <code>get_the_date()</code> rather than <code>get_the_archive_title()</code>, which would prefix it with “Month:”.', __( 'Date archive', 'theme-craft' ) ],
				'note_category'  => [ 'html', 'Renders through <code>category.php</code> — heading from <code>single_cat_title()</code>, the paragraph from <code>category_description()</code>.', __( 'Category', 'theme-craft' ) ],
				'note_tag'       => [ 'html', 'Renders through <code>tag.php</code> — heading from <code>single_tag_title()</code>, the index sized by post counts.', __( 'Tag', 'theme-craft' ) ],
				'note_search'    => [ 'html', 'Renders through <code>search.php</code> — query from <code>get_search_query()</code>, relevance from a weighted field score.', __( 'Search', 'theme-craft' ) ],
				'note_error'     => [ 'html', 'Renders through <code>404.php</code> — keep the header and footer, swap the middle.', __( '404', 'theme-craft' ) ],
				'note_downloads' => [ 'html', 'Renders through <code>template-downloads.php</code> — one card per catalogue item, free items link to the file and paid items to checkout.', __( 'Downloads', 'theme-craft' ) ],
			],
		],
	];

	/**
	 * Filter the Customizer schema.
	 */
	return apply_filters( 'theme_craft_setting_schema', $schema );
}

/**
 * Get the sanitiser callback name for a control type.
 */
function theme_craft_sanitiser_for( $type ) {
	$map = [
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'lines'    => 'sanitize_textarea_field',
		'html'     => 'wp_kses_post',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
	];

	return isset( $map[ $type ] ) ? $map[ $type ] : 'sanitize_text_field';
}

/**
 * Get every default value as a flat map.
 */
function theme_craft_default_mods() {
	static $defaults = null;

	if ( null !== $defaults ) {
		return $defaults;
	}

	$defaults = [];

	foreach ( theme_craft_setting_schema() as $section ) {
		foreach ( $section['settings'] as $id => $setting ) {
			$defaults[ $id ] = $setting[1];
		}
	}

	return $defaults;
}

/**
 * Write any missing default into the stored theme mods on activation.
 */
function theme_craft_seed_defaults() {
	$stored  = get_theme_mods();
	$stored  = is_array( $stored ) ? $stored : [];
	$changed = false;

	foreach ( theme_craft_default_mods() as $id => $default ) {
		if ( '' === $default || array_key_exists( $id, $stored ) ) {
			continue;
		}

		set_theme_mod( $id, $default );

		$changed = true;
	}

	if ( $changed ) {
		theme_craft_flush_caches();
	}
}
