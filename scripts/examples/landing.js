/**
 * One complete, plugin-free landing page. Each named section is a movable
 * Core block and the anchors match the existing landing template's menu.
 */
'use strict';
const sections = require( './_sections' );

module.exports = ( helpers ) => {
	const { b, image } = helpers;
	const { label, paragraph, section } = sections( helpers, { fullPage: true } );
	const named = ( name ) => ( { metadata: { name } } );
	const group = ( blocks, attributes = {} ) => b( 'core/group', { layout: { type: 'default' }, ...attributes }, blocks );
	const spacing = ( blockGap ) => ( { style: { spacing: { blockGap } } } );
	const heading = ( content, level = 2, extra = {} ) =>
		b( 'core/heading', { content, level, className: 'is-style-animewp-display', ...extra } );
	const title = ( english, japanese ) =>
		group( [ label( english ), heading( japanese ) ], spacing( 'var:preset|spacing|20' ) );
	const column = ( blocks, attributes ) => b( 'core/column', attributes, blocks );
	const row = ( columns, attributes = {} ) =>
		b( 'core/columns', { align: 'wide', ...spacing( 'var:preset|spacing|50' ), ...attributes }, columns );
	const band = ( name, blocks, attributes = {} ) =>
		section( blocks, 'plain', { ...named( name ), ...attributes } );
	const button = ( text, url, extra = {} ) => b( 'core/button', { text, url, ...extra } );
	const buttons = ( ...items ) => b( 'core/buttons', spacing( 'var:preset|spacing|20' ), items );
	const art = ( file, alt, aspectRatio, className ) =>
		b( 'core/image', { url: image( 'last-tide-' + file + '.webp' ), alt, aspectRatio, scale: 'cover', sizeSlug: 'full', className } );

	const hero = b( 'core/cover', {
		...named( 'メインビジュアル・作品名とボタン' ),
		align: 'full', url: image( 'last-tide-key-art.webp' ), alt: '',
		focalPoint: { x: 0.65, y: 0.5 }, minHeight: 78, minHeightUnit: 'vh', layout: { type: 'constrained' },
		dimRatio: 100, customGradient: 'linear-gradient(90deg,rgba(5,19,26,0.94) 0%,rgba(5,19,26,0.65) 46%,rgba(5,19,26,0.16) 100%)',
		style: { spacing: { padding: {
			top: 'var:preset|spacing|60', bottom: 'var:preset|spacing|60',
			left: 'var(--wp--style--root--padding-left)', right: 'var(--wp--style--root--padding-right)',
		} } },
	}, [
		group( [
			label( 'THE LAST TIDE' ),
			heading( '潮の残響', 1, { fontSize: 'xxx-large' } ),
			paragraph( '十二年に一度、海は失くしたものを返す。<br>今度、戻ってきたのは声だった。', { fontSize: 'lead' } ),
			buttons(
				button( '放送・配信', '#onair', { backgroundColor: 'base', textColor: 'contrast' } ),
				button( '作品紹介', '#introduction', { className: 'is-style-outline', style: { color: { text: '#ffffff' } } } )
			),
		], { align: 'wide', layout: { type: 'constrained', contentSize: '36rem', justifyContent: 'left' }, ...spacing( 'var:preset|spacing|30' ) } ),
	] );

	const introduction = band( '作品紹介', [
		row( [
			column( [ art( 'radio-room', '海図と古い受信機が並ぶ、港の無線室', '4/3' ) ], { width: '50%' } ),
			column( [
				title( 'Introduction', '海の底から届く声。' ),
				paragraph( '記録係のミラが故郷の港で拾ったのは、十二年前に沈んだ船からの救難信号。雑音の向こうで、誰かが彼女の名前を呼んでいた。', { fontSize: 'lead' } ),
				paragraph( '古い海図を手がかりに、三人が町の記憶をたどる。全六話のオリジナルアニメーション。' ),
				buttons( button( '各話のあらすじ', '#story', { className: 'is-style-outline' } ) ),
			] ),
		], { verticalAlignment: 'center' } ),
	], { anchor: 'introduction' } );

	const profile = ( file, name, role, copy ) =>
		group( [
			art( file, name, '4/5', 'is-style-animewp-portrait-crop' ),
			group( [ label( role ), heading( name, 3 ), paragraph( copy ) ], spacing( 'var:preset|spacing|20' ) ),
		], { ...named( name ), className: 'animewp-profile-card', ...spacing( 'var:preset|spacing|30' ) } );
	const characters = band( 'キャラクター', [
		title( 'Characters', '登場人物' ),
		b( 'core/group', {
			...named( '人物カード一覧' ), align: 'wide', className: 'animewp-profile-grid',
			layout: { type: 'grid', minimumColumnWidth: '285px' }, ...spacing( 'var:preset|spacing|40' ),
		}, [
			profile( 'mira', 'ミラ・ヴェイル', 'Radio archivist', '無線の音だけで船を聞き分ける記録係。古いテープには、ずっと忘れたかった声が残っている。' ),
			profile( 'ren', '伊藤 蓮', 'Harbor mechanic', '港じゅうの船を修理してきた整備士。十二年前に戻らなかった船のことも覚えている。' ),
			profile( 'mara', 'マラ・レイエス', 'Cartographer', '引退した地図職人。彼女の海図にだけ、今は存在しない航路が描かれている。' ),
		] ),
	], { anchor: 'characters', backgroundColor: 'surface' } );

	const episode = ( summary, copy ) =>
		b( 'core/details', { summary, className: 'is-style-animewp-details' }, [ paragraph( copy ) ] );
	const cells = ( tag, ...values ) => ( { cells: values.map( ( content ) => ( { content, tag } ) ) } );
	const episodes = band( '各話紹介と放送・配信', [
		row( [
			column( [
				title( 'Story', '各話のあらすじ' ),
				episode( '第1話　帰ってきた信号', '無線室の整理を頼まれ、港へ帰ってきたミラ。深夜、電源を切ったはずの受信機が鳴り出す。' ),
				episode( '第2話　海図の余白', '蓮とミラは、マラが保管していた海図を頼りに、岬の先の古い観測所へ向かう。' ),
				episode( '第3話　潮の記憶', '観測所の録音テープに残っていたのは、町の記録が途絶えた夜の会話だった。' ),
			], { ...named( '各話のあらすじ' ), anchor: 'story' } ),
			column( [
				title( 'On air', '放送・配信' ),
				b( 'core/table', {
					hasFixedLayout: false, className: 'is-style-stripes',
					head: [ cells( 'th', '放送局・サービス', '放送・配信日時' ) ],
					body: [ cells( 'td', 'みなとテレビ', '毎週金曜 21:00' ), cells( 'td', '灯台シアター', '毎週金曜 22:00' ) ],
				} ),
				paragraph( '放送・配信日時は変更になる場合があります。', { className: 'is-style-animewp-caption' } ),
			], { ...named( '放送・配信' ), anchor: 'onair' } ),
		] ),
	] );
	const credits = band( 'スタッフ・キャスト', [
		row( [
			column( [ title( 'Staff', 'スタッフ' ), paragraph( '監督　山岸 凪<br>脚本　夏目 汐<br>制作　灯台スタジオ' ) ] ),
			column( [ title( 'Cast', 'キャスト' ), paragraph( 'ミラ　朝倉 澪<br>蓮　　風見 岳<br>マラ　遠野 泉' ) ] ),
		] ),
	], { anchor: 'staff', backgroundColor: 'contrast', textColor: 'on-contrast' } );
	const news = band( 'お知らせ・最新の投稿', [
		title( 'News', 'お知らせ' ),
		b( 'core/pattern', { slug: 'animewp/news-latest' } ),
	], { anchor: 'news' } );
	return {
		slug: 'page-landing', title: '見本ページ：イラストで魅せる作品LP',
		description: '架空の作品「潮の残響」の1ページサイト。画像、各話紹介、放送表、最新の投稿を標準ブロックだけで編集できます。',
		categories: [ 'animewp-example-pages' ], viewportWidth: 1280,
		blocks: [ hero, introduction, characters, episodes, credits, news ],
	};
};
