<?php
/**
 * The component inserter is powered by fragments of already registered
 * WordPress patterns, not duplicate templates or separately maintained HTML.
 * This suite runs inside isolated wp-env (never on the production website).
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 1 );
}
$results = array();
$check = static function ( string $label, bool $condition ) use ( &$results ): void {
	$results[] = array( 'test' => $label, 'pass' => $condition );
};
$registry = WP_Block_Patterns_Registry::get_instance();
$blocks = WP_Block_Type_Registry::get_instance();
$catalog = animewp_component_catalog();
// Snapshot the intended component API independently of production's path
// calculations. Previously a missing source path could be skipped both in
// registration AND in this test, so deleting one component still passed CI.
$expected_slug_set = array(
	'part-heading-pair',
	'part-vertical-story-heading',
	'part-hero-title-card',
	'part-single-cover',
	'part-landing-hero',
	'part-intro-image-text',
	'part-story-body',
	'part-episode-details',
	'part-episode-details-next',
	'part-movie-card',
	'part-movie-carousel',
	'part-character-profile',
	'part-character-carousel',
	'part-character-static-card',
	'part-character-static-list',
	'part-cast-simple-card',
	'part-cast-simple-list',
	'part-staff-credits',
	'part-cast-credits',
	'part-credits-columns',
	'part-music-opening',
	'part-music-ending',
	'part-onair-table',
	'part-onair-details',
	'part-onair-buttons',
	'part-news-button',
	'part-closing-buttons',
	'part-closing-message',
	'part-petal-hero',
	'part-petal-movie',
	'part-petal-closing',
	'part-header-brand',
	'part-header-navigation',
	'part-footer-navigation',
	'part-footer-details',
	'part-footer-social',
	'part-footer-brand-line',
	'part-footer-social-row',
	'part-footer-social-icons',
	'part-footer-vertical-links',
	'part-footer-bottom-bar',
	'part-footer-copyright-company',
	'part-footer-policy-links',
	'part-footer-top-link',
);
$plugin_required = array(
	'part-movie-card',
	'part-movie-carousel',
	'part-character-carousel',
	'part-petal-hero',
	'part-petal-movie',
	'part-petal-closing',
);
$available_all = $blocks->is_registered( 'animewp/carousel' )
	&& $blocks->is_registered( 'animewp/video-card' )
	&& $blocks->is_registered( 'animewp/decoration' )
	&& $blocks->is_registered( 'animewp/backdrop' );
$expected_registered = $available_all ? $expected_slug_set : array_values( array_diff( $expected_slug_set, $plugin_required ) );
$actual_defined = array_keys( $catalog );
$registered = array_values( array_filter( $expected_slug_set, static function ( $slug ) use ( $registry ) {
	return is_array( $registry->get_registered( 'animewp/' . $slug ) );
} ) );
$check( 'the 44 public component slugs remain stable', $actual_defined === $expected_slug_set );
$check( 'every expected component is actually insertable (' . ( $available_all ? 'with' : 'without' ) . ' optional blocks), missing=' . implode( ',', array_diff( $expected_registered, $registered ) ), $registered === $expected_registered );
// Public examples, theme layouts and companion-plugin patterns have a separate
// inventory. Checking only derived component slugs missed examples disappearing
// from the inserter after a generator or dependency change.
$expected_examples = array(
	'contact-page', 'example-cast-simple', 'example-characters-static',
	'example-characters', 'example-closing', 'example-credits',
	'example-introduction', 'example-key-visual', 'example-movie',
	'example-music', 'example-news', 'example-on-air', 'example-story',
	'legal-page', 'page-basic', 'page-blur', 'page-drift', 'page-landing', 'page-simple',
	'style-guide',
);
$examples_requiring_plugin = array(
	'example-characters', 'example-key-visual', 'example-movie',
	'page-blur', 'page-drift', 'page-simple', 'style-guide',
);
$expected_theme_patterns = array(
	'footer-minimal', 'footer-official', 'footer-visual', 'header-glass',
	'header-hero', 'header-landing', 'header-left', 'header-overlay',
	'header-right', 'header', 'home-intro', 'news-index', 'news-latest',
);
$internal_theme_patterns = array( 'news-index', 'news-latest' );
$expected_plugin_patterns = array(
	'animewp-blocks/independent-text-groups',
	'animewp-blocks/tilted-heading-upright-body',
);
$expected_plugin_blocks = array(
	'animewp/backdrop', 'animewp/carousel', 'animewp/decoration',
	'animewp/media', 'animewp/panel', 'animewp/text-group',
	'animewp/video', 'animewp/video-card',
);
$actual_plugin_blocks = array_values( array_filter( $expected_plugin_blocks, static fn( $name ) => $blocks->is_registered( $name ) ) );
$check( 'all eight optional block types are registered together',
	$available_all ? $actual_plugin_blocks === $expected_plugin_blocks : array() === $actual_plugin_blocks
);
$expected_available_examples = $available_all ? $expected_examples : array_values( array_diff( $expected_examples, $examples_requiring_plugin ) );
$actual_available_examples = array_values( array_filter( $expected_examples, static fn( $slug ) => $registry->is_registered( 'animewp/' . $slug ) ) );
$check( 'all 20 example patterns register with correct optional dependencies',
	$expected_available_examples === $actual_available_examples
);
$actual_theme_patterns = array_values( array_filter( $expected_theme_patterns, static fn( $slug ) => $registry->is_registered( 'animewp/' . $slug ) ) );
$check( 'all 13 stock theme patterns remain registered', $actual_theme_patterns === $expected_theme_patterns );
$actual_plugin_patterns = array_values( array_filter( $expected_plugin_patterns, static fn( $name ) => $registry->is_registered( $name ) ) );
$check( 'both optional plugin starter patterns remain registered',
	$available_all ? $actual_plugin_patterns === $expected_plugin_patterns : array() === $actual_plugin_patterns
);
foreach ( array_merge(
	array_map( static fn( $slug ) => 'animewp/' . $slug, $expected_available_examples ),
	array_map( static fn( $slug ) => 'animewp/' . $slug, $expected_theme_patterns ),
	$available_all ? $expected_plugin_patterns : array()
) as $pattern_name ) {
	$definition = $registry->get_registered( $pattern_name );
	$intentionally_hidden = in_array( substr( $pattern_name, strlen( 'animewp/' ) ), $internal_theme_patterns, true );
	$check( 'registered pattern is nonempty and visible as intended ' . $pattern_name,
		is_array( $definition )
		&& '' !== trim( $definition['content'] ?? '' )
		&& ( $intentionally_hidden ? empty( $definition['inserterEnabled'] ) : ! isset( $definition['inserterEnabled'] ) || true === $definition['inserterEnabled'] )
	);
}
// Block-theme templates and template parts are a different editing surface:
// they appear in the Site Editor, not the page Pattern inserter. Keep their
// complete published inventory and referenced pattern dependencies intact.
$expected_theme_templates = array(
	'404', 'animewp-canvas', 'animewp-landing', 'animewp-left',
	'animewp-overlay', 'animewp-right', 'animewp-showcase', 'archive',
	'home', 'index', 'page', 'search', 'single', 'singular',
);
$expected_template_parts = array(
	'comments', 'footer-official', 'footer-visual', 'footer',
	'header-glass', 'header-hero', 'header-landing', 'header-left',
	'header-overlay', 'header-right', 'header',
);
$layout_descriptions = array();
foreach ( get_block_templates( array(), 'wp_template' ) as $template ) {
	if ( 'theme' === $template->source && str_starts_with( $template->slug, 'animewp-' ) ) {
		$layout_descriptions[ $template->slug ] = $template->description;
	}
}
$check( 'six custom layouts have distinct descriptions for the Templates gallery',
	6 === count( array_unique( array_filter( $layout_descriptions ) ) ) );
foreach ( array( 'templates' => $expected_theme_templates, 'parts' => $expected_template_parts ) as $directory => $expected_files ) {
	$paths = glob( get_theme_file_path( $directory . '/*.html' ) );
	$actual_files = array_map( static fn( $path ) => basename( $path, '.html' ), $paths );
	$check( 'all ' . count( $expected_files ) . ' Site Editor ' . $directory . ' remain available', $actual_files === $expected_files );
	foreach ( $paths as $path ) {
		$markup = file_get_contents( $path );
		$parsed = is_string( $markup ) ? animewp_component_root_blocks( $markup ) : array();
		$check( 'Site Editor source parses into real blocks ' . $directory . '/' . basename( $path ),
			! empty( $parsed ) && ! in_array( null, array_column( $parsed, 'blockName' ), true )
		);
		preg_match_all( '/<!--\s+wp:pattern\s+(\{[^}]+\})\s+\/-->/', $markup, $matches );
		foreach ( $matches[1] as $raw_attributes ) {
			$attributes = json_decode( $raw_attributes, true );
			$slug = $attributes['slug'] ?? '';
			$check( 'Site Editor pattern reference resolves ' . $directory . '/' . basename( $path ) . ' ' . $slug,
				is_string( $slug ) && $registry->is_registered( $slug )
			);
		}
	}
}
// Stable source positions: blank lines between full-page sections are *not*
// standalone components. Test semantic targets too: prior to normalization,
// the missing Movie index targeted freeform whitespace while Closing [8]
// silently targeted the Characters section.
$petal_markup = animewp_component_source_blocks( 'animewp/page-drift', $registry );
$movie_root = animewp_component_node( $petal_markup, $catalog['part-petal-movie']['path'] );
$closing_root = animewp_component_node( $petal_markup, $catalog['part-petal-closing']['path'] );
$check( 'page drift has nine real top-level sections', 9 === count( $petal_markup ) );
$check( 'movie fragment extracts the Movie section, not formatting whitespace',
	'core/group' === ( $movie_root['blockName'] ?? null )
	&& false !== strpos( serialize_block( $movie_root ), 'id="movie"' )
);
$check( 'closing fragment extracts the actual Coming Soon section',
	'core/group' === ( $closing_root['blockName'] ?? null )
	&& false !== strpos( serialize_block( $closing_root ), 'COMING SOON' )
);

// Both alternatives must use editable, responsive Core Grid containers, so a
// single Group card can be duplicated directly without adding a new Column.
// Cast cards intentionally start with exactly image, name and CV.
$static_source = animewp_component_source_blocks( 'animewp/example-characters-static', $registry );
$cast_source = animewp_component_source_blocks( 'animewp/example-cast-simple', $registry );
$static_list = animewp_component_node( $static_source, array( 0, 1 ) );
$cast_list = animewp_component_node( $cast_source, array( 0, 1 ) );
$static_card = $static_list['innerBlocks'][0] ?? array();
$cast_card = $cast_list['innerBlocks'][0] ?? array();
$check( 'static characters contain three directly editable Core Grid cards',
	'core/group' === ( $static_list['blockName'] ?? null )
	&& 'grid' === ( $static_list['attrs']['layout']['type'] ?? null )
	&& '280px' === ( $static_list['attrs']['layout']['minimumColumnWidth'] ?? null )
	&& 3 === count( $static_list['innerBlocks'] ?? array() )
	&& 'core/group' === ( $static_card['blockName'] ?? null )
	&& false === strpos( serialize_block( $static_list ), '<!-- wp:animewp/' )
);
$check( 'simple cast contains three directly editable Core Grid cards',
	'core/group' === ( $cast_list['blockName'] ?? null )
	&& 'grid' === ( $cast_list['attrs']['layout']['type'] ?? null )
	&& '280px' === ( $cast_list['attrs']['layout']['minimumColumnWidth'] ?? null )
	&& 3 === count( $cast_list['innerBlocks'] ?? array() )
	&& false === strpos( serialize_block( $cast_list ), '<!-- wp:animewp/' )
);
$check( 'simple cast card is only an image, heading and CV',
	'core/group' === ( $cast_card['blockName'] ?? null )
	&& array( 'core/image', 'core/heading', 'core/paragraph' ) === array_column( $cast_card['innerBlocks'] ?? array(), 'blockName' )
	&& false !== strpos( serialize_block( $cast_card ), 'CV：声優名' )
);
$check( 'both kinds of cards can gain optional blocks after insertion',
	'core/group' === ( $static_card['blockName'] ?? null )
	&& 'core/group' === ( $cast_card['blockName'] ?? null )
	&& ! isset( $static_card['attrs']['templateLock'] )
	&& ! isset( $cast_card['attrs']['templateLock'] )
);

// Five siblings must survive save and re-parse; the auto-filled Grid handles
// visual line breaks regardless of this count or whether cards have extra text.
$five_cards = $static_list;
$closing_markup = array_pop( $five_cards['innerContent'] );
$five_cards['innerBlocks'][] = $static_list['innerBlocks'][0];
$five_cards['innerBlocks'][] = $static_list['innerBlocks'][1];
$five_cards['innerContent'][] = null;
$five_cards['innerContent'][] = null;
$five_cards['innerContent'][] = $closing_markup;
$five_saved = parse_blocks( serialize_block( $five_cards ) );
$check( 'five character cards survive serialization inside the responsive grid',
	'grid' === ( $five_saved[0]['attrs']['layout']['type'] ?? null )
	&& 5 === count( $five_saved[0]['innerBlocks'] ?? array() )
);

// The normalizer must preserve real content; it removes only whitespace-only
// freeform nodes between root blocks, and does not modify nested block trees.
$sample_start = '<!-- wp:paragraph --><p>First</p><!-- /wp:paragraph -->';
$sample_end   = '<!-- wp:paragraph --><p>Second</p><!-- /wp:paragraph -->';
$with_blanks  = animewp_component_root_blocks( $sample_start . "\n\n" . $sample_end );
$with_content = animewp_component_root_blocks( $sample_start . 'VISIBLE FREEFORM TEXT' . $sample_end );
$check( 'root whitespace-only separators do not change component indices',
	2 === count( $with_blanks )
	&& 'core/paragraph' === ( $with_blanks[0]['blockName'] ?? null )
	&& 'core/paragraph' === ( $with_blanks[1]['blockName'] ?? null )
);
$check( 'meaningful freeform content is not removed from imported sources',
	3 === count( $with_content )
	&& null === ( $with_content[1]['blockName'] ?? null )
	&& false !== strpos( $with_content[1]['innerHTML'] ?? '', 'VISIBLE FREEFORM TEXT' )
);

// The complete official footer is the footers-category pattern itself, not a second copy.
$check( '44 reusable parts are defined', 44 === count( $catalog ) );
$check( 'component categories are registered', array_reduce(
	array( 'animewp-components', 'animewp-layout-parts', 'animewp-scene-parts' ),
	static fn ( $pass, $slug ) => $pass && WP_Block_Pattern_Categories_Registry::get_instance()->is_registered( $slug ),
	true
) );
$standalone_roots = array(
	'core/group', 'core/columns', 'core/cover', 'core/details',
	'core/table', 'core/buttons', 'core/navigation', 'core/paragraph', 'core/social-links',
	'animewp/carousel', 'animewp/video-card'
);
$source_cache = array();
$expected_count = 0;
foreach ( $catalog as $slug => $definition ) {
	$registered_name = 'animewp/' . $slug;
	$source_name = $definition['source'];
	if ( ! array_key_exists( $source_name, $source_cache ) ) {
		$source_cache[ $source_name ] = animewp_component_source_blocks( $source_name, $registry );
	}
	$node = animewp_component_node( $source_cache[ $source_name ], $definition['path'] );
	$available = is_array( $node )
		&& ( $node['blockName'] ?? null ) === $definition['block']
		&& animewp_component_blocks_available( $node, $blocks );
	$pattern = $registry->get_registered( $registered_name );
	$check( 'source availability matches inserter ' . $slug, $available === is_array( $pattern ) );
	if ( ! $available ) {
		continue; // Optional AnimeWP Blocks sources are omitted when disabled.
	}
	++$expected_count;
	$check( 'part remains individually insertable ' . $slug, in_array( $definition['block'], $standalone_roots, true )
		&& ! empty( $pattern['inserterEnabled'] )
		&& in_array( $definition['category'], $pattern['categories'] ?? array(), true ) );
	$check( 'part is byte-identical to shared source ' . $slug, $pattern['content'] === serialize_block( $node ) );
	$roundtrip = parse_blocks( $pattern['content'] );
	$check( 'part is a valid self-contained block ' . $slug,
		1 === count( $roundtrip )
		&& $roundtrip[0]['blockName'] === $definition['block']
		&& '' !== trim( serialize_block( $roundtrip[0] ) )
	);
}
// Registered component patterns must also render in isolation: a valid
// serialized tree alone does not guarantee its blocks render on the frontend.
foreach ( $catalog as $slug => $definition ) {
	$pattern = $registry->get_registered( 'animewp/' . $slug );
	if ( ! is_array( $pattern ) ) {
		continue; // Optional plugin blocks may be disabled.
	}
	$check( 'isolated frontend render ' . $slug,
		'' !== trim( do_blocks( $pattern['content'] ) )
	);
}
$check( 'at least the Core-only reusable parts remain available', $expected_count >= 20 );
$check( 'Core-only content remains valid without optional blocks', animewp_component_blocks_available(
	array( 'blockName' => 'core/group', 'innerBlocks' => array(
		array( 'blockName' => 'core/paragraph', 'innerBlocks' => array() ),
	) ),
	$blocks
) );
$check( 'missing plugin dependencies are not offered in the inserter', ! animewp_component_blocks_available(
	array( 'blockName' => 'core/group', 'innerBlocks' => array(
		array( 'blockName' => 'animewp/not-installed', 'innerBlocks' => array() ),
	) ),
	$blocks
) );
$check( 'Core cover can be sourced from a generated plugin-container example',
	is_array( animewp_component_node(
		animewp_component_source_blocks( 'animewp/example-key-visual', $registry ),
		array( 0, 0, 0 )
	) )
);
$official = $registry->get_registered( 'animewp/footer-official' );
$check( 'complete footer pattern is registered for editors', is_array( $official ) && ! empty( $official['content'] ) );
// Theme pattern files can contain leading/trailing formatting whitespace.
// Only actual blocks count toward the independent, editable Cover root.
$footer_tree = is_array( $official ) ? parse_blocks( trim( $official['content'] ) ) : array();
// Light by default like the other parts; palette roles, so color schemes apply.
$check( 'official footer uses an editable Cover background', 1 === count( $footer_tree )
	&& 'core/cover' === ( $footer_tree[0]['blockName'] ?? '' )
	&& 'base' === ( $footer_tree[0]['attrs']['overlayColor'] ?? '' )
	&& 'contrast' === ( $footer_tree[0]['attrs']['textColor'] ?? '' )
	&& ! isset( $footer_tree[0]['attrs']['url'] ) );
$check( 'official footer sitemap uses seven editable Core Paragraph links in a nav landmark, horizontal by default through Typography → 方向',
	is_array( $official )
	&& false !== strpos( $official['content'], '<!-- wp:group {"tagName":"nav"' )
	&& 7 === substr_count( $official['content'], '<!-- wp:paragraph {"className":"animewp-footer-official__nav-item","style":{"typography":{"writingMode":"horizontal-tb"}}}' ) );
$check( 'official footer includes Site Logo and Core Social Icons',
	is_array( $official )
	&& false !== strpos( $official['content'], '<!-- wp:site-logo ' )
	&& false !== strpos( $official['content'], '<!-- wp:social-links ' )
	&& 4 === substr_count( $official['content'], '<!-- wp:social-link ' ) );
$check( 'official footer includes legal and production placeholders',
	is_array( $official )
	&& false !== strpos( $official['content'], '制作会社名' )
	&& false !== strpos( $official['content'], 'プライバシーポリシー' ) );
// Keep the latest-news Query Loop isolated from the page's main query. This
// guards against accidentally reverting the explicit post-only source pattern.
$news_latest = $registry->get_registered( 'animewp/news-latest' );
$news_tree   = is_array( $news_latest ) ? parse_blocks( trim( $news_latest['content'] ) ) : array();
$news_query  = $news_tree[0]['attrs']['query'] ?? array();
$check( 'latest news is an independent post-only Query Loop',
	'core/query' === ( $news_tree[0]['blockName'] ?? null )
	&& 'post' === ( $news_query['postType'] ?? null )
	&& false === ( $news_query['inherit'] ?? null )
	&& 3 === ( $news_query['perPage'] ?? null )
);
$check( 'official footer remains a single reusable parsed block', 1 === count( $footer_tree )
	&& '' !== trim( serialize_block( $footer_tree[0] ) ) );
$check( 'invalid nested path fails closed', null === animewp_component_node(
	array( array( 'blockName' => 'core/group', 'innerBlocks' => array() ) ),
	array( 0, 55 )
) );
$home = $registry->get_registered( 'animewp/home-intro' );
$check( 'home introduction is available in the inserter', is_array( $home )
	&& ( ! isset( $home['inserterEnabled'] ) || true === $home['inserterEnabled'] ) );
WP_CLI::line( wp_json_encode( array( 'registered' => $expected_count, 'results' => $results ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) );
foreach ( $results as $result ) {
	if ( ! $result['pass'] ) {
		WP_CLI::halt( 1 );
	}
}
