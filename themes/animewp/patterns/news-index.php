<?php
/**
 * Title: ページ送り付きの記事一覧
 * Slug: animewp/news-index
 * Categories: animewp-examples
 * Inserter: no
 * Description: 日付・タイトル・カテゴリーとページ送りを表示する記事一覧です。アーカイブや検索結果で使います。
 */
?>
<!-- wp:query {"queryId":0,"query":{"perPage":10,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"animewp-news-query"} -->
<div class="wp-block-query animewp-news-query"><!-- wp:post-template {"className":"animewp-news-list"} -->
<!-- wp:group {"className":"animewp-index-row","layout":{"type":"default"}} -->
<div class="wp-block-group animewp-index-row"><!-- wp:group {"style":{"spacing":{"blockGap":"0.5rem"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"1rem"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:post-date {"format":"Y.m.d"} /-->
<!-- wp:post-terms {"term":"category"} /--></div>
<!-- /wp:group -->
<!-- wp:post-title {"isLink":true,"level":2,"fontSize":"lead"} /--></div>
<!-- /wp:group -->
<!-- wp:post-featured-image {"isLink":true,"sizeSlug":"medium","aspectRatio":"16/9","scale":"cover"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->
<!-- wp:query-pagination-numbers /-->
<!-- wp:query-pagination-next /-->

<!-- /wp:query-pagination -->
<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p>表示できるお知らせはありません。</p>
<!-- /wp:paragraph -->

<!-- /wp:query-no-results -->
</div>
<!-- /wp:query -->
