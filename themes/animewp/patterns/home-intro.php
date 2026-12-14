<?php
/**
 * Title: ホームの導入
 * Slug: animewp/home-intro
 * Categories: animewp-examples
 * Description: ホームにサイト名と紹介用の画像を表示する導入部分です。
 */
?>
<!-- wp:group {"layout":{"type":"default"},"className":"animewp-home-intro","align":"wide"} -->
<div class="wp-block-group alignwide animewp-home-intro">
<!-- wp:columns {"verticalAlignment":"center"} -->
<div class="wp-block-columns are-vertically-aligned-center">
<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
<!-- wp:site-title {"level":1,"isLink":false,"fontFamily":"animewp-serif"} /-->
<!-- wp:site-tagline /-->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#animewp-news">お知らせを読む</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:column -->
<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/last-tide-key-art.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
</div>
<!-- /wp:column -->
</div>
<!-- /wp:columns -->
</div>
<!-- /wp:group -->
