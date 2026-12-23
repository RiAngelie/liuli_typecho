<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<main class="ll-page-main ll-page-main--404" id="main-content">
    <div class="ll-404 glass">
        <p class="ll-404-code" aria-hidden="true">404</p>
        <h2><?php _e('这一页躲进了雾里'); ?></h2>
        <p><?php _e('你寻找的页面消失了。检查一下链接，或者直接回到主页吧。'); ?></p>

        <form method="post" action="<?php $this->options->siteUrl(); ?>" class="ll-search-heroform" role="search">
            <label class="sr-only" for="ll-404-search"><?php _e('搜索看看...'); ?></label>
            <input id="ll-404-search" class="ll-input" type="text" name="s" placeholder="<?php _e('搜索看看...'); ?>" autofocus />
            <button type="submit" class="ll-search-submit" aria-label="<?php _e('搜索'); ?>">
                <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            </button>
        </form>

        <a class="ll-btn ll-btn-accent" href="<?php $this->options->siteUrl(); ?>">
            <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><path d="M3 12l2-2 7-7 7 7M5 10v10a1 1 0 0 0 1 1h3m10-11 2 2m-2-2v10a1 1 0 0 1-1 1h-3m-6 0a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1m-6 0h6"/></svg>
            <?php _e('返回首页'); ?>
        </a>
    </div>
</main>

<?php $this->need('footer.php'); ?>
