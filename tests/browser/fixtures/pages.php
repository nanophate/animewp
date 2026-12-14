<?php
/** Disposable browser fixtures; source patterns remain the product under test. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || ! defined( 'ANIMEWP_BROWSER_QA' ) || ! ANIMEWP_BROWSER_QA ) { exit( 1 ); }
wp_set_current_user( 1 );
$pages = array();
$news_id = wp_insert_post( wp_slash( array( 'post_type' => 'post', 'post_status' => 'publish', 'post_title' => 'Browser QA news post', 'post_content' => '<!-- wp:paragraph --><p>Published news belongs in the sample page news list.</p><!-- /wp:paragraph -->' ) ), true );
if ( is_wp_error( $news_id ) ) { WP_CLI::error( 'Cannot create browser news post.' ); }
// A tall portrait exposes unbounded featured images in both the list and the post.
$upload = wp_upload_bits( 'fixture-portrait.webp', null, file_get_contents( get_theme_file_path( 'assets/images/last-tide-mira.webp' ) ) );
if ( $upload['error'] ) { WP_CLI::error( $upload['error'] ); }
$portrait = wp_insert_attachment( array( 'post_mime_type' => 'image/webp', 'post_title' => 'QA portrait', 'post_status' => 'inherit' ), $upload['file'], $news_id, true );
if ( is_wp_error( $portrait ) || ! set_post_thumbnail( $news_id, $portrait ) ) { WP_CLI::error( 'Cannot set the news portrait.' ); }
$pages['news'] = array( 'id' => $news_id, 'title' => 'Browser QA news post', 'url' => get_permalink( $news_id ) );
function animewp_browser_page( $key, $content, $template = 'animewp-canvas' ) {
	$id = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Browser QA ' . $key, 'post_content' => $content, 'meta_input' => array( '_wp_page_template' => $template ) ) ), true );
	if ( is_wp_error( $id ) ) { WP_CLI::error( 'Cannot create browser page.' ); }
	return array( 'id' => $id, 'path' => '/?page_id=' . $id, 'title' => 'Browser QA ' . $key );
}
function animewp_browser_header_page( $key, $header, $body ) {
	$slug = 'qa-' . str_replace( '_', '-', $key );
	$part = wp_insert_post( wp_slash( array( 'post_type' => 'wp_template_part', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => 'Browser QA ' . $key, 'post_content' => $header ) ), true );
	if ( is_wp_error( $part ) ) { WP_CLI::error( 'Cannot create saved header.' ); }
	wp_set_object_terms( $part, 'animewp', 'wp_theme' );
	wp_set_object_terms( $part, 'header', 'wp_template_part_area' );
	$content = '<!-- wp:template-part {"slug":"' . $slug . '","theme":"animewp","tagName":"header"} /--><!-- wp:group {"tagName":"main","layout":{"type":"constrained"}} --><main class="wp-block-group"><!-- wp:post-content /--></main><!-- /wp:group -->';
	$template = wp_insert_post( wp_slash( array( 'post_type' => 'wp_template', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => 'Browser QA layout ' . $key, 'post_content' => $content ) ), true );
	if ( is_wp_error( $template ) ) { WP_CLI::error( 'Cannot create saved header layout.' ); }
	wp_set_object_terms( $template, 'animewp', 'wp_theme' );
	return animewp_browser_page( $key, $body, $slug );
}
$pages['landing'] = animewp_browser_page( 'landing', animewp_pattern_content( 'animewp/page-landing' ), 'animewp-landing' );
foreach ( array( 'basic', 'simple', 'blur', 'drift' ) as $key ) {
	$pages[ $key ] = animewp_browser_page( $key, animewp_pattern_content( 'animewp/page-' . $key ), 'basic' === $key ? 'animewp-canvas' : 'animewp-showcase' );
}
$interaction = <<<'HTML'
<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Interaction checks</h1><!-- /wp:heading -->
<!-- wp:animewp/carousel {"navStyle":"text","label":"QA carousel","prevLabel":"Previous","nextLabel":"Next","autoplay":2} -->
<div class="wp-block-animewp-carousel has-nav-text is-effect-slide has-dots-dots" style="--animewp-carousel-slide:100%" data-autoplay="2" data-prev-label="Previous" data-next-label="Next" data-label="QA carousel" data-pause-label="Pause"><div class="animewp-carousel__track">
<!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph --><p>First slide</p><!-- /wp:paragraph --><!-- wp:html --><label>Keyboard input <input class="qa-input" value="keyboard" /></label><!-- /wp:html --></div><!-- /wp:group -->
<!-- wp:group --><div class="wp-block-group"><!-- wp:paragraph --><p>Second slide</p><!-- /wp:paragraph --><!-- wp:paragraph --><p><a href="#qa-motion">Second slide link</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
</div></div><!-- /wp:animewp/carousel -->
<!-- wp:animewp/video-card {"source":"youtube","url":"https://www.youtube.com/watch?v=dQw4w9WgXcQ","title":"QA video","playLabel":"Play","closeLabel":"Close"} -->
<figure style="--animewp-video-card-ratio:16/9" class="wp-block-animewp-video-card"><a class="animewp-video-card__link" href="https://www.youtube.com/watch?v=dQw4w9WgXcQ" data-provider="youtube" data-video-id="dQw4w9WgXcQ" data-start="0" data-close-label="Close" aria-label="Play QA video"><span class="animewp-video-card__frame"><span class="animewp-video-card__play" aria-hidden="true"></span></span></a><figcaption class="animewp-video-card__caption"><span class="animewp-video-card__title">QA video</span></figcaption></figure><!-- /wp:animewp/video-card -->
<!-- wp:group {"anchor":"qa-motion","animewpMotion":{"entrance":"rise","hover":"lift","loop":"float","parallax":20}} --><div id="qa-motion" class="wp-block-group"><!-- wp:paragraph --><p>Motion remains readable.</p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:spacer {"height":"400px"} --><div style="height:400px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
HTML;
$pages['interaction'] = animewp_browser_page( 'interaction', $interaction );

// Saved Core groups exercise the same Position: Sticky and Motion controls as
// an edited header. An image taller than the fallback token exposes bad offsets.
$header_body = <<<'HTML'
<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">Header layout checks</h1><!-- /wp:heading -->
<!-- wp:paragraph --><p><a href="#qa-header-target">Jump to header target</a></p><!-- /wp:paragraph -->
<!-- wp:spacer {"height":"1000px"} --><div style="height:1000px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
<!-- wp:heading {"anchor":"qa-header-target"} --><h2 class="wp-block-heading" id="qa-header-target">Header target stays visible</h2><!-- /wp:heading -->
<!-- wp:paragraph --><p>Content following an in-page link.</p><!-- /wp:paragraph -->
<!-- wp:spacer {"height":"1200px"} --><div style="height:1200px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->
HTML;
foreach ( array( 'tall' => 144, 'compact' => 44 ) as $variant => $image_height ) {
	$motion = 'compact' === $variant ? ',"animewpMotion":{"scrolled":"shrink"}' : '';
	$header = '<!-- wp:group {"className":"animewp-header qa-sticky-header","style":{"position":{"type":"sticky","top":"0px"},"spacing":{"padding":{"top":"20px","bottom":"20px"},"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"flex","justifyContent":"space-between"}' . $motion . '} -->'
		. '<div class="wp-block-group animewp-header qa-sticky-header" style="margin-top:0;margin-bottom:0;padding-top:20px;padding-bottom:20px">'
		. '<!-- wp:paragraph --><p>Saved sticky header</p><!-- /wp:paragraph -->'
		. '<!-- wp:html --><img id="qa-header-image" src="' . esc_url( get_theme_file_uri( 'assets/images/animewp-character-a.svg' ) ) . '" alt="" width="44" height="' . $image_height . '" style="height:' . $image_height . 'px;width:44px;object-fit:contain" /><!-- /wp:html -->'
		. '</div><!-- /wp:group -->';
	$pages[ 'header_' . $variant ] = animewp_browser_header_page( 'header_' . $variant, $header, $header_body );
}
$distance_header = <<<'HTML'
<!-- wp:group {"className":"animewp-header","style":{"position":{"type":"sticky","top":"0px"}},"layout":{"type":"flex","justifyContent":"space-between"}} --><div class="wp-block-group animewp-header">
<!-- wp:group {"anchor":"qa-scroll-early","animewpMotion":{"scrolled":"show","scrollTrigger":"distance","scrollDistance":240}} --><div class="wp-block-group" id="qa-scroll-early"><!-- wp:paragraph --><p><a href="#qa-header-target">Early navigation</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
<!-- wp:group {"anchor":"qa-scroll-late","animewpMotion":{"scrolled":"show","scrollTrigger":"distance","scrollDistance":720}} --><div class="wp-block-group" id="qa-scroll-late"><!-- wp:paragraph --><p><a href="#qa-header-target">Late navigation</a></p><!-- /wp:paragraph --></div><!-- /wp:group -->
</div><!-- /wp:group -->
HTML;
$pages['header_scroll_distance'] = animewp_browser_header_page( 'header_scroll_distance', $distance_header, $header_body );
$cover = <<<'HTML'
<!-- wp:cover {"anchor":"qa-header-cover","dimRatio":100,"overlayColor":"contrast","minHeight":900,"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" id="qa-header-cover" style="min-height:900px"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-100 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1} --><h1 class="wp-block-heading">The artwork has the title already</h1><!-- /wp:heading --></div></div>
<!-- /wp:cover -->
HTML;
$hero_header = animewp_pattern_content( 'animewp/header-hero' );
$hero_body = '<!-- wp:heading {"anchor":"news"} --><h2 class="wp-block-heading" id="news">News after the artwork</h2><!-- /wp:heading -->' . $header_body;
foreach ( array( 'introduction', 'story', 'staff', 'onair' ) as $anchor ) {
	$hero_body .= '<!-- wp:heading {"anchor":"' . $anchor . '"} --><h2 class="wp-block-heading" id="' . $anchor . '">' . $anchor . '</h2><!-- /wp:heading -->';
}
$pages['header_after_hero'] = animewp_browser_header_page( 'header_after_hero', $hero_header, $cover . $hero_body );
$pages['header_after_hero_missing'] = animewp_browser_header_page( 'header_after_hero_missing', $hero_header, $hero_body );
// Legacy headers still use the first Cover, even when it is nested or late.
// The opt-in mode requires a marked Cover and never silently changes old sites.
$late_intro = '<!-- wp:spacer {"height":"440px"} --><div style="height:440px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->';
$pages['header_after_hero_late'] = animewp_browser_header_page( 'header_after_hero_late', $hero_header, $late_intro . $cover . $hero_body );
$nested_cover = '<!-- wp:group --><div class="wp-block-group">' . $late_intro . $cover . '</div><!-- /wp:group -->';
$pages['header_after_hero_nested_late'] = animewp_browser_header_page( 'header_after_hero_nested_late', $hero_header, $nested_cover . $hero_body );
$explicit_header = str_replace(
	array( 'animewp-header\\u002d\\u002dpetal', 'animewp-header--petal' ),
	array(
		'animewp-header\\u002d\\u002dpetal animewp-header\\u002d\\u002dexplicit\\u002d\\u002dhero',
		'animewp-header--petal animewp-header--explicit-hero',
	),
	$hero_header
);
if ( $explicit_header === $hero_header || false === strpos( $explicit_header, 'animewp-header--explicit-hero' ) ) {
	WP_CLI::error( 'Cannot build the explicit-hero header fixture.' );
}
$marked_cover = str_replace( '"anchor":"qa-header-cover"', '"anchor":"qa-header-cover","className":"animewp-hero-trigger"', $cover );
$marked_cover = str_replace( 'class="wp-block-cover alignfull"', 'class="wp-block-cover alignfull animewp-hero-trigger"', $marked_cover );
$pages['header_explicit_missing'] = animewp_browser_header_page( 'header_explicit_missing', $explicit_header, $nested_cover . $hero_body );
$pages['header_explicit_marked'] = animewp_browser_header_page( 'header_explicit_marked', $explicit_header, $late_intro . $marked_cover . $hero_body );
/* Real saved Core blocks, with author-edited typography and column widths.
 * Keep both block attributes and static HTML in step; no generated template
 * or production database is modified for these disposable browser pages. */
function animewp_browser_replace_first( string $content, string $before, string $after ): string {
	$offset = strpos( $content, $before );
	if ( false === $offset ) {
		WP_CLI::error( 'Design QA fixture drift: expected saved markup was not found.' );
	}
	return substr_replace( $content, $after, $offset, strlen( $before ) );
}
$pages['footer_official'] = animewp_browser_page( 'footer_official', animewp_pattern_content( 'animewp/footer-official' ) );
// The same footer with every sitemap link set to vertical (Typography → 方向),
// and as saved in 2.0.3, before the links carried any writing-mode setting.
$official = animewp_pattern_content( 'animewp/footer-official' );
$pages['footer_official_vertical'] = animewp_browser_page( 'footer_official_vertical', str_replace( array( '"writingMode":"horizontal-tb"', 'writing-mode:horizontal-tb' ), array( '"writingMode":"vertical-rl"', 'writing-mode:vertical-rl' ), $official ) );
$pages['footer_official_unset'] = animewp_browser_page( 'footer_official_unset', str_replace( array( ',"style":{"typography":{"writingMode":"horizontal-tb"}}', ' style="writing-mode:horizontal-tb"' ), '', $official ) );
// A footer saved with the 2.0.3 dark overlay (contrast at 80%, no image).
$pages['footer_official_dark'] = animewp_browser_page( 'footer_official_dark', str_replace( array( '"overlayColor":"base"', 'has-base-background-color', '"textColor":"contrast"', '"iconColor":"contrast"', 'has-contrast-color' ), array( '"overlayColor":"contrast"', 'has-contrast-background-color', '"textColor":"on-contrast"', 'has-on-contrast-color' ), $official ) );
// The Paragraph owns its typography even though the visible words sit in <a>.
// Font Library / Global Styles classes remain available on the Paragraph.
$custom_footer = animewp_browser_replace_first(
	$official,
	'<!-- wp:paragraph {"className":"animewp-footer-official__nav-item","style":{"typography":{"writingMode":"horizontal-tb"}}} -->',
	'<!-- wp:paragraph {"className":"animewp-footer-official__nav-item","fontFamily":"animewp-serif","style":{"typography":{"writingMode":"horizontal-tb","fontSize":"32px","fontWeight":"800","lineHeight":"2","letterSpacing":"0.3em"}}} -->'
);
$custom_footer = animewp_browser_replace_first(
	$custom_footer,
	'<p class="animewp-footer-official__nav-item" style="writing-mode:horizontal-tb">',
	'<p class="animewp-footer-official__nav-item has-animewp-serif-font-family" style="writing-mode:horizontal-tb;font-size:32px;font-weight:800;line-height:2;letter-spacing:0.3em">'
);
foreach ( array( '38' => '70', '62' => '30' ) as $old_width => $new_width ) {
	$custom_footer = animewp_browser_replace_first(
		$custom_footer,
		'<!-- wp:column {"width":"' . $old_width . '%"} -->',
		'<!-- wp:column {"width":"' . $new_width . '%"} -->'
	);
	$custom_footer = animewp_browser_replace_first(
		$custom_footer,
		'<div class="wp-block-column" style="flex-basis:' . $old_width . '%">',
		'<div class="wp-block-column" style="flex-basis:' . $new_width . '%">'
	);
}
$pages['footer_official_customized'] = animewp_browser_page( 'footer_official_customized', $custom_footer );
$pages['story_vertical'] = animewp_browser_page( 'story_vertical', animewp_pattern_content( 'animewp/example-story' ) );
// A user may choose a different Font Library family for this exact heading.
// Preserve both the Core comment attribute and the saved utility class.
$story_custom_font = animewp_pattern_content( 'animewp/example-story' );
$story_custom_font = animewp_browser_replace_first(
	$story_custom_font,
	'<!-- wp:heading {"level":3,"className":"is-style-animewp-short-vertical"} -->',
	'<!-- wp:heading {"level":3,"className":"is-style-animewp-short-vertical","fontFamily":"animewp-serif"} -->'
);
$story_custom_font = animewp_browser_replace_first(
	$story_custom_font,
	'<h3 class="wp-block-heading is-style-animewp-short-vertical">',
	'<h3 class="wp-block-heading is-style-animewp-short-vertical has-animewp-serif-font-family">'
);
$pages['story_vertical_custom_font'] = animewp_browser_page( 'story_vertical_custom_font', $story_custom_font );
$pages['video_card_customized'] = animewp_browser_page( 'video_card_customized', <<<'HTML'
<!-- wp:animewp/video-card {"title":"Custom video card","fontFamily":"animewp-serif","style":{"typography":{"lineHeight":"3","fontSize":"24px","fontWeight":"700","letterSpacing":"0.15em"}}} -->
<figure class="wp-block-animewp-video-card has-animewp-serif-font-family" style="--animewp-video-card-ratio:16/9;line-height:3;font-size:24px;font-weight:700;letter-spacing:0.15em"><span class="animewp-video-card__frame"></span><figcaption class="animewp-video-card__caption"><span class="animewp-video-card__label">LABEL</span><span class="animewp-video-card__title">Custom video card</span></figcaption></figure>
<!-- /wp:animewp/video-card -->
HTML );
// Render real standalone Inserter fragments outside the source footer.
foreach ( array( 'part-footer-vertical-links', 'part-footer-social-icons', 'part-footer-policy-links', 'part-footer-copyright-company', 'part-vertical-story-heading', 'part-petal-movie', 'part-petal-closing' ) as $slug ) {
	$key = str_replace( '-', '_', $slug );
	$pages[ $key ] = animewp_browser_page( $key, animewp_pattern_content( 'animewp/' . $slug ) );
}
// The product is more than the starter pages: every individually insertable
// part, every example, stock layout and plugin pattern must open in Gutenberg,
// survive an actual edit/save/reload, and render with its own content. These
// disposable pages preserve independent wrappers so each pattern is targetable.
$catalog_registry = WP_Block_Patterns_Registry::get_instance();
$catalog_families = array(
	'parts' => array_map( static fn( $name ) => 'animewp/' . $name, array_keys( animewp_component_catalog() ) ),
	'examples' => array(),
	'layouts' => array(),
	'plugin' => array(
		'animewp-blocks/independent-text-groups',
		'animewp-blocks/tilted-heading-upright-body',
	),
);
foreach ( array( 'examples' => 'examples', 'layouts' => 'patterns' ) as $family => $directory ) {
	foreach ( glob( get_theme_file_path( $directory . '/*.php' ) ) as $source ) {
		$data = get_file_data( $source, array( 'slug' => 'Slug' ) );
		if ( ! preg_match( '#^animewp/[a-z0-9-]+$#', $data['slug'] ) ) {
			WP_CLI::error( 'Invalid catalog pattern header: ' . basename( $source ) );
		}
		$catalog_families[ $family ][] = $data['slug'];
	}
}
$catalog_batch_sizes = array( 'parts' => 6, 'examples' => 3, 'layouts' => 4, 'plugin' => 2 );
$pages['catalog'] = array();
foreach ( $catalog_families as $family => $names ) {
	$pages['catalog'][ $family ] = array();
	foreach ( array_chunk( $names, $catalog_batch_sizes[ $family ] ) as $index => $batch ) {
		$contents = '';
		foreach ( $batch as $name ) {
			$definition = $catalog_registry->get_registered( $name );
			if ( ! is_array( $definition ) || empty( $definition['content'] ) ) {
				WP_CLI::error( 'Expected registered catalog pattern missing: ' . $name );
			}
			$fragment = str_starts_with( $name, 'animewp/' ) ? animewp_pattern_content( $name ) : $definition['content'];
			if ( '' === trim( $fragment ) ) {
				WP_CLI::error( 'Empty catalog pattern: ' . $name );
			}
			$label = esc_html( $name );
			$contents .= '<!-- wp:group {"className":"qa-catalog-sample","layout":{"type":"default"}} --><div class="wp-block-group qa-catalog-sample">'
				. '<!-- wp:paragraph {"className":"qa-catalog-label"} --><p class="qa-catalog-label">' . $label . '</p><!-- /wp:paragraph -->'
				. $fragment . '</div><!-- /wp:group -->';
		}
		$key = sprintf( 'catalog_%s_%02d', $family, $index + 1 );
		$pages['catalog'][ $family ][] = array_merge( animewp_browser_page( $key, $contents ), array( 'names' => $batch ) );
	}
}
foreach ( array( 'characters' => 'part-character-static-list', 'cast' => 'part-cast-simple-list' ) as $key => $pattern ) {
	$pages[ 'grid_edit_' . $key ] = animewp_browser_page( 'grid_edit_' . $key, animewp_pattern_content( 'animewp/' . $pattern ) );
	$pages[ 'profile_flex_' . $key ] = animewp_browser_page( 'profile_flex_' . $key, animewp_pattern_content( 'animewp/' . $pattern ) );
}
$pages['carousel_edit_five'] = animewp_browser_page( 'carousel_edit_five', animewp_pattern_content( 'animewp/part-character-carousel' ) );
$pages['block_edit_gallery'] = animewp_browser_page( 'block_edit_gallery', '<!-- wp:paragraph --><p>Insert all eight AnimeWP Blocks after this line.</p><!-- /wp:paragraph -->' );
foreach ( array( 'left', 'right' ) as $side ) {
	$pages[ 'header_' . $side ] = animewp_browser_page( 'header_' . $side, $header_body, 'animewp-' . $side );
}
$template_id = wp_insert_post( wp_slash( array( 'post_type' => 'wp_template', 'post_status' => 'publish', 'post_name' => 'qa-browser', 'post_title' => 'Browser QA template', 'post_content' => '<!-- wp:group {"tagName":"main"} --><main class="wp-block-group"><!-- wp:paragraph --><p>Editable template sentinel.</p><!-- /wp:paragraph --><!-- wp:post-content /--></main><!-- /wp:group -->' ) ), true );
if ( is_wp_error( $template_id ) ) { WP_CLI::error( 'Cannot create browser template.' ); }
wp_set_object_terms( $template_id, 'animewp', 'wp_theme' );
$pages['template'] = array( 'id' => 'animewp//qa-browser' );
file_put_contents( WP_CONTENT_DIR . '/animewp-qa/pages.json', wp_json_encode( $pages, JSON_PRETTY_PRINT ) );
WP_CLI::success( 'Browser fixtures ready.' );
