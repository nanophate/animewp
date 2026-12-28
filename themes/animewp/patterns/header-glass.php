<?php
/**
 * Title: ヘッダー：透ける上部メニュー
 * Slug: animewp/header-glass
 * Categories: animewp-headers
 * Block Types: core/template-part/header
 * Description: 作品紹介ページの各セクションへ移動する上部メニューです。リンク先のHTMLアンカーを合わせて使います。
 */
?>
<!-- wp:group {"align":"full","className":"animewp-header animewp-header\u002d\u002dglass","style":{"spacing":{"padding":{"top":"clamp(14px, 2vw, 20px)","right":"max(var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002droot\u002d\u002dpadding-right), calc((100% - var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002dglobal\u002d\u002dwide-size)) / 2))","bottom":"clamp(14px, 2vw, 20px)","left":"max(var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002droot\u002d\u002dpadding-left), calc((100% - var(\u002d\u002dwp\u002d\u002dstyle\u002d\u002dglobal\u002d\u002dwide-size)) / 2))"},"blockGap":"clamp(16px, 2vw, 24px)","margin":{"top":"0","bottom":"0"}}},"layout":{"justifyContent":"space-between","flexWrap":"wrap","type":"flex"}} -->
<div class="wp-block-group alignfull animewp-header animewp-header--glass" id="top" style="margin-top:0;margin-bottom:0;padding-top:clamp(14px, 2vw, 20px);padding-right:max(var(--wp--style--root--padding-right), calc((100% - var(--wp--style--global--wide-size)) / 2));padding-bottom:clamp(14px, 2vw, 20px);padding-left:max(var(--wp--style--root--padding-left), calc((100% - var(--wp--style--global--wide-size)) / 2))"><!-- wp:group {"className":"animewp-brand","style":{"spacing":{"blockGap":"12px"}},"layout":{"type":"flex"}} -->
<div class="wp-block-group animewp-brand"><!-- wp:site-logo {"width":42} /-->

<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"style":{"spacing":{"blockGap":"clamp(18px, 1.875vw, 24px)"}},"layout":{"type":"flex","justifyContent":"right"}} -->
<!-- wp:navigation-link {"label":"お知らせ","url":"#news","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"作品紹介","url":"#introduction","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"ストーリー","url":"#story","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"スタッフ・キャスト","url":"#staff","kind":"custom","isTopLevelLink":true} /-->

<!-- wp:navigation-link {"label":"放送・配信","url":"#onair","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation --></div>
<!-- /wp:group -->
