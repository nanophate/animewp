<?php
/**
 * Individually insertable building blocks derived from the theme's own
 * registered patterns. No duplicated markup, styling, or editor-only blocks:
 * one layout source powers full pages, sections, and smaller components.
 *
 * @package animewp
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Part inventory. A path indexes the nested block tree of the registered
 * source pattern. Expected root types make source-generator drift fail closed.
 * All titles and help text are in Japanese, matching the theme's inserter.
 *
 * @return array<string, array<string, mixed>>
 */
function animewp_component_catalog(): array {
	return array(
		'part-heading-pair' => array(
			'title' => __( '英語＋日本語の見出し', 'animewp' ),
			'description' => __( '作品名や各セクションの英語見出しに日本語の補助見出しを添えます。', 'animewp' ),
			'source' => 'animewp/example-story',
			'path' => array( 0, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 750,
		),
		'part-vertical-story-heading' => array(
			'title' => __( '短い見出し（縦書き・横書き）', 'animewp' ),
			'description' => __( 'ストーリーやキャッチコピー向け。最初は縦書きで、狭い画面では横書きになります。「タイポグラフィ → 方向」で「横」にもできます。', 'animewp' ),
			'source' => 'animewp/example-story',
			'path' => array( 0, 1, 0, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 500,
		),
		'part-hero-title-card' => array(
			'title' => __( 'キービジュアルの半透明タイトルカード', 'animewp' ),
			'description' => __( '作品名・キャッチコピー・放送時期をまとめた、色を変えられるガラス風カード。', 'animewp' ),
			'source' => 'animewp/example-key-visual',
			'path' => array( 0, 0, 0, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 720,
		),
		'part-single-cover' => array(
			'title' => __( 'タイトル付きカバー画像1枚', 'animewp' ),
			'description' => __( 'タイトルカードを重ねたカバー画像を1枚だけ追加します。', 'animewp' ),
			'source' => 'animewp/example-key-visual',
			'path' => array( 0, 0, 0 ),
			'block' => 'core/cover',
			'category' => 'animewp-layout-parts',
			'width' => 1200,
		),
		'part-landing-hero' => array(
			'title' => __( 'LPのメイン画像とボタン', 'animewp' ),
			'description' => __( '作品名と2つのボタンを重ねたカバーです。画像を置き換え、ボタンのリンク先をページに合わせます。', 'animewp' ),
			'source' => 'animewp/page-landing',
			'path' => array( 0 ),
			'block' => 'core/cover',
			'category' => 'animewp-layout-parts',
			'width' => 1280,
		),
		'part-intro-image-text' => array(
			'title' => __( '作品紹介：画像と文章の2列', 'animewp' ),
			'description' => __( '画像・見出し・本文・ボタンを左右に並べる組み合わせ。', 'animewp' ),
			'source' => 'animewp/example-introduction',
			'path' => array( 0, 0 ),
			'block' => 'core/columns',
			'category' => 'animewp-layout-parts',
			'width' => 1180,
		),
		'part-story-body' => array(
			'title' => __( 'あらすじ：短い見出しと本文', 'animewp' ),
			'description' => __( '短い見出し（縦書き・横書きを選べます）、あらすじ、各話の開閉カードを組み合わせた本文。', 'animewp' ),
			'source' => 'animewp/example-story',
			'path' => array( 0, 1 ),
			'block' => 'core/columns',
			'category' => 'animewp-layout-parts',
			'width' => 1180,
		),
		'part-episode-details' => array(
			'title' => __( '各話紹介：開閉できるカード', 'animewp' ),
			'description' => __( 'タイトルを押すと本文を開ける各話用カード1件。', 'animewp' ),
			'source' => 'animewp/example-story',
			'path' => array( 0, 1, 1, 2 ),
			'block' => 'core/details',
			'category' => 'animewp-components',
			'width' => 760,
		),
		'part-episode-details-next' => array(
			'title' => __( '各話紹介：2つ目のカード', 'animewp' ),
			'description' => __( '開閉できる各話紹介を別の内容でもう1件追加します。', 'animewp' ),
			'source' => 'animewp/example-story',
			'path' => array( 0, 1, 1, 3 ),
			'block' => 'core/details',
			'category' => 'animewp-components',
			'width' => 760,
		),
		'part-movie-card' => array(
			'title' => __( '映像のカード1枚', 'animewp' ),
			'description' => __( 'ポスター・タイトル・再生操作がまとまった動画カード1件。', 'animewp' ),
			'source' => 'animewp/example-movie',
			'path' => array( 0, 2, 0 ),
			'block' => 'animewp/video-card',
			'category' => 'animewp-components',
			'width' => 720,
		),
		'part-movie-carousel' => array(
			'title' => __( '映像カードのスライダー', 'animewp' ),
			'description' => __( '映像カード3枚を切り替えるカルーセル。背景はページに合わせて編集します。', 'animewp' ),
			'source' => 'animewp/example-movie',
			'path' => array( 0, 2 ),
			'block' => 'animewp/carousel',
			'category' => 'animewp-layout-parts',
			'width' => 1180,
		),
		'part-character-profile' => array(
			'title' => __( 'キャラクター紹介1人分', 'animewp' ),
			'description' => __( '人物画像、名前、声優名、紹介文を2列で表示するプロフィール。', 'animewp' ),
			'source' => 'animewp/example-characters',
			'path' => array( 0, 1, 0 ),
			'block' => 'core/columns',
			'category' => 'animewp-layout-parts',
			'width' => 920,
		),
		'part-character-carousel' => array(
			'title' => __( 'キャラクター切り替え一覧', 'animewp' ),
			'description' => __( '複数の人物紹介をサムネイルで切り替えます。', 'animewp' ),
			'source' => 'animewp/example-characters',
			'path' => array( 0, 1 ),
			'block' => 'animewp/carousel',
			'category' => 'animewp-layout-parts',
			'width' => 1180,
		),
		'part-character-static-card' => array(
			'title' => __( 'キャラクター紹介カード1人分', 'animewp' ),
			'description' => __( '画像・名前・CV・紹介文を1枚に。フレーズや段落も自由に追加できます。', 'animewp' ),
			'source' => 'animewp/example-characters-static',
			'path' => array( 0, 1, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 480,
		),
		'part-character-static-list' => array(
			'title' => __( 'キャラクター紹介：人数に合わせて折り返す一覧', 'animewp' ),
			'description' => __( 'カードを複製して人数を増やすと、自動で次の行に並びます。追加のプラグインは不要です。', 'animewp' ),
			'source' => 'animewp/example-characters-static',
			'path' => array( 0, 1 ),
			'block' => 'core/group',
			'category' => 'animewp-layout-parts',
			'width' => 1180,
		),
		'part-cast-simple-card' => array(
			'title' => __( 'キャスト紹介：画像・名前・CV', 'animewp' ),
			'description' => __( '画像、キャラクター名、声優名を載せるカード1件。必要なら文章も追加できます。', 'animewp' ),
			'source' => 'animewp/example-cast-simple',
			'path' => array( 0, 1, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 480,
		),
		'part-cast-simple-list' => array(
			'title' => __( 'キャスト紹介：人数に合わせて折り返す一覧', 'animewp' ),
			'description' => __( '画像・名前・CVだけのカードを並べ、人数が増えると自動で折り返します。', 'animewp' ),
			'source' => 'animewp/example-cast-simple',
			'path' => array( 0, 1 ),
			'block' => 'core/group',
			'category' => 'animewp-layout-parts',
			'width' => 1180,
		),
		'part-staff-credits' => array(
			'title' => __( 'スタッフ一覧表', 'animewp' ),
			'description' => __( '職種と担当者を並べる、テーマの書体・余白に合わせた表。', 'animewp' ),
			'source' => 'animewp/example-credits',
			'path' => array( 0, 1, 0, 1 ),
			'block' => 'core/table',
			'category' => 'animewp-components',
			'width' => 760,
		),
		'part-cast-credits' => array(
			'title' => __( 'キャスト一覧表', 'animewp' ),
			'description' => __( '役名と出演者を並べる、テーマの書体・余白に合わせた表。', 'animewp' ),
			'source' => 'animewp/example-credits',
			'path' => array( 0, 1, 1, 1 ),
			'block' => 'core/table',
			'category' => 'animewp-components',
			'width' => 760,
		),
		'part-credits-columns' => array(
			'title' => __( 'スタッフ・キャスト2列表', 'animewp' ),
			'description' => __( 'スタッフとキャストの一覧表を左右に並べます。', 'animewp' ),
			'source' => 'animewp/example-credits',
			'path' => array( 0, 1 ),
			'block' => 'core/columns',
			'category' => 'animewp-layout-parts',
			'width' => 1180,
		),
		'part-music-opening' => array(
			'title' => __( '楽曲カード：オープニング', 'animewp' ),
			'description' => __( 'ジャケット画像・曲名・アーティスト・配信リンクをまとめたカード。', 'animewp' ),
			'source' => 'animewp/example-music',
			'path' => array( 0, 1, 0, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 620,
		),
		'part-music-ending' => array(
			'title' => __( '楽曲カード：エンディング', 'animewp' ),
			'description' => __( 'ジャケット画像・曲名・アーティスト・配信リンクのもう1つの例。', 'animewp' ),
			'source' => 'animewp/example-music',
			'path' => array( 0, 1, 1, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 620,
		),
		'part-onair-table' => array(
			'title' => __( '放送・配信の日時一覧', 'animewp' ),
			'description' => __( '放送局・配信サービス・開始日時を編集できる情報表。', 'animewp' ),
			'source' => 'animewp/example-on-air',
			'path' => array( 0, 1, 0 ),
			'block' => 'core/table',
			'category' => 'animewp-components',
			'width' => 760,
		),
		'part-onair-details' => array(
			'title' => __( '放送情報：表・注意書き・ボタン', 'animewp' ),
			'description' => __( '日時の表に注意書きと案内ボタンを添えた組み合わせ。', 'animewp' ),
			'source' => 'animewp/example-on-air',
			'path' => array( 0, 1 ),
			'block' => 'core/group',
			'category' => 'animewp-layout-parts',
			'width' => 960,
		),
		'part-onair-buttons' => array(
			'title' => __( '放送・配信への案内ボタン', 'animewp' ),
			'description' => __( '放送・配信の詳細へ誘導するボタンを1つ追加します。', 'animewp' ),
			'source' => 'animewp/example-on-air',
			'path' => array( 0, 1, 2 ),
			'block' => 'core/buttons',
			'category' => 'animewp-components',
			'width' => 560,
		),
		'part-news-button' => array(
			'title' => __( 'お知らせ一覧へのボタン', 'animewp' ),
			'description' => __( 'お知らせの一覧ページに誘導する輪郭線付きボタン。', 'animewp' ),
			'source' => 'animewp/example-news',
			'path' => array( 0, 2 ),
			'block' => 'core/buttons',
			'category' => 'animewp-components',
			'width' => 560,
		),
		'part-closing-buttons' => array(
			'title' => __( '次の行動への2つのボタン', 'animewp' ),
			'description' => __( '公式SNSと放送・配信情報など、2つの行動を並べます。', 'animewp' ),
			'source' => 'animewp/example-closing',
			'path' => array( 0, 0, 2 ),
			'block' => 'core/buttons',
			'category' => 'animewp-components',
			'width' => 620,
		),
		'part-closing-message' => array(
			'title' => __( '締めくくりの見出しとボタン', 'animewp' ),
			'description' => __( '最後のメッセージと案内ボタンの組み合わせ。背景色は配置先で編集します。', 'animewp' ),
			'source' => 'animewp/example-closing',
			'path' => array( 0, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-layout-parts',
			'width' => 900,
		),
		'part-petal-hero' => array(
			'title' => __( '花びらが舞うキービジュアル', 'animewp' ),
			'description' => __( '花びら・星と切り替わるカバー画像を組み合わせた演出。', 'animewp' ),
			'source' => 'animewp/page-drift',
			'path' => array( 0 ),
			'block' => 'core/group',
			'category' => 'animewp-scene-parts',
			'width' => 1280,
		),
		'part-petal-movie' => array(
			'title' => __( '花びら付き映像セクション', 'animewp' ),
			'description' => __( '淡い花びら装飾と映像のカルーセルを組み合わせます。', 'animewp' ),
			'source' => 'animewp/page-drift',
			'path' => array( 3 ),
			'block' => 'core/group',
			'category' => 'animewp-scene-parts',
			'width' => 1280,
		),
		'part-petal-closing' => array(
			'title' => __( '花びら付きエンディング案内', 'animewp' ),
			'description' => __( '濃い色の最終セクションと控えめな花びらの組み合わせ。', 'animewp' ),
			'source' => 'animewp/page-drift',
			'path' => array( 8 ),
			'block' => 'core/group',
			'category' => 'animewp-scene-parts',
			'width' => 1280,
		),
		'part-header-brand' => array(
			'title' => __( 'ヘッダー用ロゴとサイト名', 'animewp' ),
			'description' => __( 'サイトロゴとサイトタイトルだけを、組み替えられる1つのグループにします。', 'animewp' ),
			'source' => 'animewp/header',
			'path' => array( 0, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-layout-parts',
			'width' => 680,
		),
		'part-header-navigation' => array(
			'title' => __( 'ページ内移動メニュー', 'animewp' ),
			'description' => __( 'お知らせ・ストーリー・スタッフなどへのナビゲーションリンク。', 'animewp' ),
			'source' => 'animewp/header-landing',
			'path' => array( 0, 1 ),
			'block' => 'core/navigation',
			'category' => 'animewp-layout-parts',
			'width' => 1120,
		),
		'part-footer-navigation' => array(
			'title' => __( 'フッター用サイトマップ', 'animewp' ),
			'description' => __( '主要ページへのリンクをまとめたナビゲーション。', 'animewp' ),
			'source' => 'animewp/footer-minimal',
			'path' => array( 0, 1, 0 ),
			'block' => 'core/navigation',
			'category' => 'animewp-layout-parts',
			'width' => 1120,
		),
		'part-footer-details' => array(
			'title' => __( 'フッターの案内・権利表記', 'animewp' ),
			'description' => __( '問い合わせ・権利表記・ページ先頭へのリンクをまとめたグループ。', 'animewp' ),
			'source' => 'animewp/footer-minimal',
			'path' => array( 0, 1, 1 ),
			'block' => 'core/group',
			'category' => 'animewp-layout-parts',
			'width' => 880,
		),
		'part-footer-social' => array(
			'title' => __( 'お知らせ・公式SNSへの案内', 'animewp' ),
			'description' => __( 'お知らせへのボタンです。公式SNSに案内する場合はボタン名とリンク先を変更します。', 'animewp' ),
			'source' => 'animewp/footer-visual',
			'path' => array( 0, 0, 1, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 700,
		),
		'part-footer-brand-line' => array(
			'title' => __( 'ロゴとサイト名の行', 'animewp' ),
			'description' => __( 'サイトアイコンにも使えるロゴとサイト名を横に並べる行。', 'animewp' ),
			'source' => 'animewp/footer-official',
			'path' => array( 0, 0, 0, 0, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 700,
		),
		'part-footer-social-row' => array(
			'title' => __( 'OFFICIAL＋SNSアイコンの行', 'animewp' ),
			'description' => __( 'OFFICIALの見出しと、URLを編集できるSNSアイコンの行。', 'animewp' ),
			'source' => 'animewp/footer-official',
			'path' => array( 0, 0, 0, 0, 1 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 640,
		),
		'part-footer-social-icons' => array(
			'title' => __( 'SNSアイコンだけの行', 'animewp' ),
			'description' => __( 'X・TikTok・YouTube・Instagramのアイコン。実際のURLへの置き換えが必要です。', 'animewp' ),
			'source' => 'animewp/footer-official',
			'path' => array( 0, 0, 0, 0, 1, 1 ),
			'block' => 'core/social-links',
			'category' => 'animewp-components',
			'width' => 640,
		),
		'part-footer-vertical-links' => array(
			'title' => __( 'サイトマップ（縦書き・横書き）', 'animewp' ),
			'description' => __( '編集できるリンク集。最初は横書きで、各リンクの「タイポグラフィ → 方向」で「縦」にすると大画面では縦書きになります。小画面では横並びです。', 'animewp' ),
			'source' => 'animewp/footer-official',
			'path' => array( 0, 0, 0, 1, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-layout-parts',
			'width' => 920,
		),
		'part-footer-bottom-bar' => array(
			'title' => __( '権利・制作・各種リンクの行', 'animewp' ),
			'description' => __( 'コピーライト・制作会社・プライバシーポリシー・ページ先頭リンクの1行。', 'animewp' ),
			'source' => 'animewp/footer-official',
			'path' => array( 0, 0, 1 ),
			'block' => 'core/group',
			'category' => 'animewp-layout-parts',
			'width' => 1100,
		),
		'part-footer-copyright-company' => array(
			'title' => __( 'コピーライトと制作会社', 'animewp' ),
			'description' => __( '権利表記と制作会社名を入力できる横並びの行。', 'animewp' ),
			'source' => 'animewp/footer-official',
			'path' => array( 0, 0, 1, 0 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 720,
		),
		'part-footer-policy-links' => array(
			'title' => __( 'プライバシー・お問い合わせ', 'animewp' ),
			'description' => __( '固定ページへリンクを設定できる案内の行。', 'animewp' ),
			'source' => 'animewp/footer-official',
			'path' => array( 0, 0, 1, 1 ),
			'block' => 'core/group',
			'category' => 'animewp-components',
			'width' => 720,
		),
		'part-footer-top-link' => array(
			'title' => __( 'ページ先頭に戻る', 'animewp' ),
			'description' => __( 'TO TOPのリンクを右側に配置する案内。', 'animewp' ),
			'source' => 'animewp/footer-official',
			'path' => array( 0, 0, 1, 2 ),
			'block' => 'core/paragraph',
			'category' => 'animewp-components',
			'width' => 480,
		),
	);
}

/**
 * Extract a self-contained Core/AnimeWP block, never a parent-bound child
 * such as core/column, core/button or core/navigation-link.
 *
 * @param array<int, array<string, mixed>> $blocks Parsed source blocks.
 * @param array<int, int> $path Index path inside the source.
 * @return array<string, mixed>|null
 */
function animewp_component_node( array $blocks, array $path ): ?array {
	$current = null;
	foreach ( $path as $index ) {
		if ( ! isset( $blocks[ $index ] ) || ! is_array( $blocks[ $index ] ) ) {
			return null;
		}
		$current = $blocks[ $index ];
		$blocks = isset( $current['innerBlocks'] ) && is_array( $current['innerBlocks'] )
			? $current['innerBlocks']
			: array();
	}
	return $current;
}

/**
 * Parse the source as an ordered list of actual top-level blocks.
 *
 * WordPress's parse_blocks() preserves whitespace between neighboring root
 * blocks as freeform (blockName === null) entries. That is valid for rendering,
 * but makes numeric component paths count invisible separators as if they
 * were sections: page-drift's fourth section (Movie) had path [3] pointing
 * at whitespace, and [8] pointed at Characters rather than Closing.
 *
 * Strip only whitespace-only freeform separators, leaving meaningful freeform
 * content and every nested InnerBlocks tree untouched.
 *
 * @param string $markup Serialized WordPress block markup.
 * @return array<int, array<string, mixed>>
 */
function animewp_component_root_blocks( string $markup ): array {
	return array_values(
		array_filter(
			parse_blocks( $markup ),
			static function ( $block ): bool {
				return is_array( $block )
					&& ( null !== ( $block['blockName'] ?? null )
						|| '' !== trim( (string) ( $block['innerHTML'] ?? '' ) ) );
			}
		)
	);
}

/**
 * Return blocks from the registered source. If an example was not registered
 * solely because its container requires AnimeWP Blocks, the theme-owned
 * generated markup can still provide a pure Core fragment (e.g. one Cover or
 * character profile). Never read paths outside the bundled examples folder.
 *
 * @return array<int, array<string, mixed>>
 */
function animewp_component_source_blocks( string $source, $registry ): array {
	$registered = $registry->get_registered( $source );
	if ( is_array( $registered ) && ! empty( $registered['content'] ) ) {
		return animewp_component_root_blocks( $registered['content'] );
	}
	if ( ! preg_match( '/^animewp\\/(example-[a-z0-9-]+|page-[a-z0-9-]+)$/', $source, $match ) ) {
		return array();
	}
	$file = get_theme_file_path( 'examples/' . $match[1] . '.php' );
	if ( ! is_readable( $file ) ) {
		return array();
	}
	ob_start();
	include $file;
	$markup = ob_get_clean();
	return is_string( $markup ) ? animewp_component_root_blocks( $markup ) : array();
}

/** A root can use only Core blocks even when its source page uses extras. */
function animewp_component_blocks_available( array $node, $registry ): bool {
	$type = $node['blockName'] ?? null;
	if ( ! is_string( $type ) || ! $registry->is_registered( $type ) ) {
		return false;
	}
	foreach ( $node['innerBlocks'] ?? array() as $child ) {
		if ( ! is_array( $child ) || ! animewp_component_blocks_available( $child, $registry ) ) {
			return false;
		}
	}
	return true;
}

/** Register fragments after generated sections (init 20) and theme patterns. */
function animewp_register_component_patterns(): void {
	$registry = WP_Block_Patterns_Registry::get_instance();
	$blocks = WP_Block_Type_Registry::get_instance();
	$parsed_sources = array();
	foreach ( animewp_component_catalog() as $slug => $component ) {
		$name = 'animewp/' . $slug;
		if ( $registry->is_registered( $name ) ) {
			continue;
		}
		$source = $component['source'];
		if ( ! array_key_exists( $source, $parsed_sources ) ) {
			$parsed_sources[ $source ] = animewp_component_source_blocks( $source, $registry );
		}
		$node = animewp_component_node( $parsed_sources[ $source ], $component['path'] );
		if ( ! $node || ( $node['blockName'] ?? null ) !== $component['block']
			|| ! animewp_component_blocks_available( $node, $blocks ) ) {
			continue;
		}
		// serialize_block preserves the original generated HTML and nested
		// block attributes, unlike reimplementing a second copy by hand.
		$content = serialize_block( $node );
		if ( '' === trim( $content ) ) {
			continue;
		}
		register_block_pattern(
			$name,
			array(
				'title' => $component['title'],
				'description' => $component['description'],
				'categories' => array( $component['category'] ),
				'content' => $content,
				'viewportWidth' => $component['width'],
				'inserterEnabled' => true,
			)
		);
	}
}
add_action( 'init', 'animewp_register_component_patterns', 25 );

/** Collect the parts people can build with directly from the Blocks inserter. */
function animewp_component_variations(): array {
	$keywords = array(
		'part-landing-hero'          => array( 'hero', 'landing page', 'CTA', 'カバー', 'キービジュアル' ),
		'part-heading-pair'           => array( 'heading', '見出し' ),
		'part-intro-image-text'       => array( 'image text', '作品紹介' ),
		'part-episode-details'        => array( 'episode', 'accordion', '各話' ),
		'part-character-static-card' => array( 'character', 'profile', 'キャラクター', '人物' ),
		'part-character-static-list' => array( 'character grid', 'キャラクター', '人物一覧' ),
		'part-cast-simple-card'       => array( 'cast', 'voice actor', 'キャスト', '声優' ),
		'part-onair-table'            => array( 'broadcast', 'schedule', '放送', '配信' ),
	);
	$registry = WP_Block_Patterns_Registry::get_instance();
	$parts    = array();
	foreach ( $keywords as $slug => $terms ) {
		$pattern = $registry->get_registered( 'animewp/' . $slug );
		if ( ! $pattern ) {
			continue;
		}
		$parts[] = array(
			'name'          => 'animewp-' . $slug,
			'title'         => $pattern['title'],
			'description'   => $pattern['description'],
			'content'       => $pattern['content'],
			'viewportWidth' => $pattern['viewportWidth'],
			'keywords'      => array_merge( array( 'animewp' ), $terms ),
		);
	}
	return $parts;
}

function animewp_component_block_category( array $categories ): array {
	$categories[] = array(
		'slug'  => 'animewp-parts',
		'title' => __( 'AnimeWP パーツ', 'animewp' ),
	);
	return $categories;
}
add_filter( 'block_categories_all', 'animewp_component_block_category' );

function animewp_enqueue_component_variations(): void {
	$parts = wp_json_encode( animewp_component_variations(), JSON_HEX_TAG );
	if ( ! $parts ) {
		return;
	}
	$handle = 'animewp-component-variations';
	wp_enqueue_script(
		$handle,
		get_theme_file_uri( 'assets/js/component-variations.js' ),
		array( 'wp-blocks', 'wp-dom-ready' ),
		wp_get_theme()->get( 'Version' ),
		true
	);
	wp_add_inline_script( $handle, 'window.animewpComponentVariations = ' . $parts . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'animewp_enqueue_component_variations' );
