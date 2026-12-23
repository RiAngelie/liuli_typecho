<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<?php
$thumbUrl = getPostThumb($this);
$postContentData = liuliRenderPostContentWithToc($this);
$tocTitle = liuliOption('tocTitle', '目录');
$hasToc = !empty($postContentData['toc']);
$tocCount = (int) ($postContentData['count'] ?? 0);
?>

<section class="ll-page-hero" aria-label="文章头部" style="background-image: url('<?php echo liuliCssUrl($thumbUrl); ?>');">
    <div class="ll-page-hero-inner">
        <span class="ll-page-hero-eyebrow">
            <span class="ll-dot" aria-hidden="true"></span>
            <?php $this->category(' · '); ?>
        </span>

        <h1 itemprop="headline"><?php $this->title() ?></h1>

        <div class="ll-page-hero-meta">
            <span>
                <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/><path d="M12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7Z"/></svg>
                <a href="<?php $this->author->permalink(); ?>"><?php $this->author(); ?></a>
            </span>
            <span>
                <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M8 3v4M16 3v4M4 9h16"/><rect x="3" y="5" width="18" height="16" rx="3"/></svg>
                <time datetime="<?php $this->date('c'); ?>"><?php $this->date('Y.m.d'); ?></time>
            </span>
            <span>
                <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M21 12c0 4.4-4.03 8-9 8a9.9 9.9 0 0 1-4.3-.95L3 20l1.4-3.7C3.5 15 3 13.6 3 12c0-4.4 4.03-8 9-8s9 3.6 9 8Z"/></svg>
                <a href="<?php $this->permalink(); ?>#comments"><?php $this->commentsNum('暂无评论', '1 条评论', '%d 条评论'); ?></a>
            </span>
        </div>
    </div>
</section>

<div class="liuli-post-shell<?php echo $hasToc ? ' liuli-post-shell--toc' : ''; ?>">
    <?php if ($hasToc): ?>
    <aside class="liuli-toc-slot">
        <nav class="liuli-toc-rail" aria-label="<?php echo liuliEscape($tocTitle); ?>" data-liuli-toc data-liuli-toc-view="rail">
            <div class="liuli-toc-head">
                <div class="liuli-toc-head-main">
                    <span class="liuli-toc-icon" aria-hidden="true">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"></path></svg>
                    </span>
                    <div>
                        <p class="liuli-toc-kicker">On this page</p>
                        <p class="liuli-toc-heading"><?php echo liuliEscape($tocTitle); ?></p>
                    </div>
                </div>
                <span class="liuli-toc-count" data-liuli-toc-count aria-label="章节数量"><?php echo $tocCount; ?></span>
            </div>

            <div class="liuli-toc-progress-meta">
                <span>阅读进度</span>
                <strong data-liuli-toc-percent>0%</strong>
            </div>
            <div class="liuli-toc-progress" aria-hidden="true"><span data-liuli-toc-progress></span></div>

            <div class="liuli-toc-track" data-liuli-toc-track>
                <span class="liuli-toc-track-line" aria-hidden="true"><span class="liuli-toc-track-fill" data-liuli-toc-fill></span></span>
                <?php echo $postContentData['toc']; ?>
            </div>
        </nav>
    </aside>
    <?php endif; ?>

    <main class="liuli-post-main ll-page-main">
        <div class="liuli-post-grid grid grid-cols-1 md:grid-cols-12 gap-8" id="main" role="main">
            <div class="liuli-post-primary md:col-span-8 lg:col-span-9 min-w-0">
                <article class="ll-article glass" itemscope itemtype="http://schema.org/BlogPosting">
                    <?php if ($hasToc): ?>
                    <details class="liuli-toc-inline" data-liuli-toc data-liuli-toc-view="inline" open>
                        <summary class="liuli-toc-inline-summary">
                            <svg class="liuli-toc-inline-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"></path></svg>
                            <span class="liuli-toc-inline-title"><?php echo liuliEscape($tocTitle); ?></span>
                            <span class="liuli-toc-count" data-liuli-toc-count aria-label="章节数量"><?php echo $tocCount; ?></span>
                            <svg class="liuli-toc-inline-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 9l6 6 6-6"></path></svg>
                        </summary>
                        <div class="liuli-toc-inline-body">
                            <?php echo $postContentData['toc']; ?>
                        </div>
                    </details>
                    <?php endif; ?>

                    <div class="ll-article-body">
                        <div class="post-content prose prose-teal dark:prose-invert max-w-none <?php echo liuliOption('postFont', 'sans') == 'sans' ? 'font-sans' : 'font-serif'; ?>" data-liuli-reading data-liuli-latex="<?php echo liuliLatexEnabled($this) ? 'on' : 'off'; ?>">
                            <?php echo $postContentData['content']; ?>
                        </div>
                    </div>

                    <?php if (count($this->tags)): ?>
                    <div class="ll-article-tags">
                        <?php foreach ($this->tags as $tag): ?>
                            <a class="ll-tag" href="<?php echo liuliUrl($tag['permalink']); ?>"><?php echo liuliEscape($tag['name']); ?></a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </article>

                <?php $this->need('comments.php'); ?>
            </div>

            <aside class="liuli-post-sidebar md:col-span-4 lg:col-span-3 min-w-0">
                <?php $this->need('sidebar.php'); ?>
            </aside>
        </div>
    </main>
</div>

<?php $this->need('footer.php'); ?>
