<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<?php $thumbUrl = getPostThumb($this); ?>
<section class="ll-page-hero" aria-label="页面头部" style="background-image: url('<?php echo liuliCssUrl($thumbUrl); ?>');">
    <div class="ll-page-hero-inner">
        <span class="ll-page-hero-eyebrow"><span class="ll-dot" aria-hidden="true"></span>Page</span>
        <h1><?php $this->title() ?></h1>
        <?php if ($this->fields->subtitle): ?>
            <p class="ll-page-hero-sub"><?php echo liuliEscape($this->fields->subtitle); ?></p>
        <?php endif; ?>
    </div>
</section>

<main class="ll-page-main" id="main-content">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8" id="main" role="main">
        <div class="md:col-span-8 lg:col-span-9 min-w-0">
            <article class="ll-article glass" itemscope itemtype="http://schema.org/BlogPosting">
                <div class="ll-article-body">
                    <div class="post-content prose prose-teal dark:prose-invert max-w-none <?php echo liuliOption('postFont', 'sans') == 'sans' ? 'font-sans' : 'font-serif'; ?>" data-liuli-reading data-liuli-latex="<?php echo liuliLatexEnabled($this) ? 'on' : 'off'; ?>">
                        <?php echo liuliRenderPostContent($this); ?>
                    </div>
                </div>
            </article>

            <?php $this->need('comments.php'); ?>
        </div>

        <aside class="md:col-span-4 lg:col-span-3 min-w-0">
            <?php $this->need('sidebar.php'); ?>
        </aside>
    </div>
</main>

<?php $this->need('footer.php'); ?>
