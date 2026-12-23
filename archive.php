<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');

$llArchiveEyebrow = 'Archive';
if ($this->is('category')) {
    $llArchiveEyebrow = 'Category';
} elseif ($this->is('tag')) {
    $llArchiveEyebrow = 'Tag';
} elseif ($this->is('search')) {
    $llArchiveEyebrow = 'Search';
} elseif ($this->is('author')) {
    $llArchiveEyebrow = 'Author';
}
$llArchiveDesc = '';
if ($this->is('category')) {
    $llArchiveDesc = trim((string) $this->getDescription());
}
?>

<section class="ll-page-hero ll-page-hero--plain" aria-label="归档头部">
    <div class="ll-page-hero-inner">
        <span class="ll-page-hero-eyebrow"><span class="ll-dot" aria-hidden="true"></span><?php echo liuliEscape($llArchiveEyebrow); ?></span>
        <h1>
            <?php $this->archiveTitle([
                'category' => _t('分类： %s'),
                'search'   => _t('包含关键字 %s 的文章'),
                'tag'      => _t('标签： %s'),
                'author'   => _t('%s 发布的文章')
            ], '', ''); ?>
        </h1>
        <?php if ($llArchiveDesc !== ''): ?>
            <p class="ll-page-hero-sub"><?php echo liuliEscape($llArchiveDesc); ?></p>
        <?php endif; ?>
        <div class="ll-page-hero-meta">
            <span>
                <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h10"/></svg>
                共 <?php echo (int) $this->getTotal(); ?> 篇
            </span>
        </div>
    </div>
</section>

<main class="ll-page-main" id="main-content">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-8" id="main" role="main">
        <div class="md:col-span-8 lg:col-span-9 min-w-0">
            <div class="ll-feed">
                <?php if ($this->have()): ?>
                    <?php while ($this->next()): ?>
                        <article class="ll-card glass group" itemscope itemtype="http://schema.org/BlogPosting">
                            <div class="ll-card-cover" aria-hidden="true" style="background-image: url('<?php echo liuliCssUrl(getPostThumb($this)); ?>');">
                                <?php if ($this->hidden): ?><span class="ll-card-badge">加密</span><?php endif; ?>
                            </div>

                            <div class="ll-card-body">
                                <div class="ll-card-topline">
                                    <span class="ll-card-cat"><?php $this->category(' · '); ?></span>
                                    <span class="ll-sep" aria-hidden="true">•</span>
                                    <time class="ll-card-date" datetime="<?php $this->date('c'); ?>"><?php $this->date('Y.m.d'); ?></time>
                                </div>

                                <h2 class="ll-card-title">
                                    <a itemprop="url" href="<?php $this->permalink() ?>"><?php if ($this->hidden): ?><?php _e('此内容被密码保护'); ?><?php else: ?><?php $this->title(); ?><?php endif; ?></a>
                                </h2>

                                <div class="ll-card-excerpt post-content">
                                    <?php
                                    if ($this->hidden) {
                                        _e('请输入密码访问');
                                    } elseif ($this->fields->custom_excerpt) {
                                        echo liuliEscape($this->fields->custom_excerpt);
                                    } else {
                                        $this->excerpt(96, '...');
                                    }
                                    ?>
                                </div>

                                <div class="ll-card-foot">
                                    <div class="ll-card-tags">
                                        <?php foreach (array_slice($this->tags, 0, 2) as $llTag): ?>
                                            <a class="ll-card-tag" href="<?php echo liuliUrl($llTag['permalink']); ?>">#<?php echo liuliEscape($llTag['name']); ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                    <a class="ll-read-link" href="<?php $this->permalink(); ?>" aria-label="<?php $this->title(); ?>">
                                        阅读全文
                                        <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="ll-empty glass">
                        <strong>空空如也</strong>
                        <span>没有找到相关内容，换个关键词搜搜看吧？</span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="ll-pager">
                <?php $this->pageNav('&laquo; 上一页', '下一页 &raquo;', 3, '...', ['wrapTag' => 'ul', 'wrapClass' => 'pagination', 'itemTag' => 'li', 'currentClass' => 'current']); ?>
            </div>
        </div>

        <aside class="md:col-span-4 lg:col-span-3 min-w-0">
            <?php $this->need('sidebar.php'); ?>
        </aside>
    </div>
</main>

<?php $this->need('footer.php'); ?>
