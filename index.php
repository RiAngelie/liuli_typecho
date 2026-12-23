<?php
/**
 * 琉璃 · Liuli — 为 Typecho 打造的玻璃拟态博客主题
 * 半透明磨砂玻璃卡片、柔和光斑背景，日间通透、夜间沉静。
 *
 * @package 琉璃
 * @author Angelie
 * @version 2.0.0
 */

if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');

$bannerUrl = (string) $this->options->indexBanner;
$bannerDarkUrl = (string) $this->options->indexBannerDark;
$bannerHeight = (int) liuliOption('indexBannerHeight', '300');
$bannerHeight = max(160, min(800, $bannerHeight));
$bannerOpacity = max(0, min(100, (int) liuliOption('bannerOpacity', '50'))) / 100;
$mottoBanner = liuliOption('mottoBanner', liuliOption('motto', '月光避退，天色既明'));
$mottoTyping = liuliOption('mottoTyping', 'off');
$mottoFont = liuliOption('mottoFont', 'playfair');
$mottoQuotes = liuliOption('mottoQuotes', 'show');

$hasBanner = (bool) ($bannerUrl || $bannerDarkUrl);
$heroImage = $hasBanner
    ? ($bannerUrl ? $bannerUrl : $bannerDarkUrl)
    : liuliThemeAssetUrl('img/bg_liuli.jpg');

$siteTitle = (string) $this->options->title;
$siteDesc = trim((string) $this->options->description);
$authorName = liuliOption('authorName', 'Angelie');
$authorAvatar = liuliOption('authorAvatar', 'https://cravatar.cn/avatar/default?d=mp');

// 站点数据（Hero 统计）
$llDb = \Typecho\Db::get();
$llPostCount = (int) ($llDb->fetchObject($llDb->select('COUNT(cid) AS count')->from('table.contents')->where('type = ?', 'post')->where('status = ?', 'publish'))->count ?? 0);
$llCategoryCount = (int) ($llDb->fetchObject($llDb->select('COUNT(mid) AS count')->from('table.metas')->where('type = ?', 'category'))->count ?? 0);
$llCommentCount = (int) ($llDb->fetchObject($llDb->select('COUNT(coid) AS count')->from('table.comments')->where('type = ?', 'comment')->where('status = ?', 'approved'))->count ?? 0);
$llLatest = $llDb->fetchObject($llDb->select('created')->from('table.contents')->where('type = ?', 'post')->where('status = ?', 'publish')->order('created', \Typecho\Db::SORT_DESC)->limit(1));
$llLatestDate = ($llLatest && !empty($llLatest->created)) ? date('m.d', (int) $llLatest->created) : '--.--';
$llLatestYear = ($llLatest && !empty($llLatest->created)) ? date('Y', (int) $llLatest->created) : date('Y');

// “关于”页面链接（若存在）
$llAboutUrl = '';
\Widget\Contents\Page\Rows::alloc()->to($llAboutPages);
while ($llAboutPages->next()) {
    if ((string) $llAboutPages->template === 'page-about.php') {
        $llAboutUrl = (string) $llAboutPages->permalink;
        break;
    }
}

// 分类筛选（指向真实分类归档）
$llCategories = [];
try {
    \Widget\Metas\Category\Rows::alloc()->to($llCats);
    while ($llCats->next()) {
        $llCategories[] = [
            'name' => (string) $llCats->name,
            'count' => (int) $llCats->count,
            'permalink' => (string) $llCats->permalink,
            'current' => $this->is('category', $llCats->slug),
        ];
    }
} catch (\Throwable $e) {
    $llCategories = [];
}
$llCategories = array_slice($llCategories, 0, 6);
$llCurrentArchive = $this->is('index');
?>

<style>
    #home-banner {
        background-image: url('<?php echo liuliCssUrl($heroImage); ?>');
    }
    #home-banner::before {
        background:
            linear-gradient(105deg, rgba(4, 27, 31, 0.88) 0%, rgba(7, 40, 44, 0.62) 43%, rgba(10, 48, 51, 0.2) 75%, rgba(255, 134, 84, 0.16) 100%),
            linear-gradient(0deg, rgba(3, 25, 29, 0.62), transparent 56%),
            rgba(0, 0, 0, <?php echo round($bannerOpacity * 0.42, 3); ?>);
    }
    <?php if ($bannerDarkUrl): ?>
    html.dark #home-banner {
        background-image: url('<?php echo liuliCssUrl($bannerDarkUrl); ?>') !important;
    }
    <?php endif; ?>
</style>

<section id="home-banner" class="ll-hero" aria-label="站点开场" style="min-height: <?php echo $bannerHeight; ?>px;">

    <div class="ll-hero-inner">
        <div class="ll-hero-copy">
            <div class="ll-hero-eyebrow"><span class="ll-dot"></span><?php echo liuliEscape($siteTitle); ?> · Liuli Glass</div>

            <h1 id="home-motto" class="<?php echo $mottoFont == 'sans' ? 'font-sans' : 'font-playfair'; ?>" data-motto-text="<?php echo liuliEscape($mottoBanner); ?>" data-motto-typing="<?php echo liuliEscape($mottoTyping === 'on' ? 'on' : 'off'); ?>" data-motto-quotes="<?php echo liuliEscape($mottoQuotes === 'show' ? 'show' : 'hide'); ?>" aria-live="polite"><?php echo $mottoQuotes == 'show' ? '"' : ''; ?><?php echo liuliEscape($mottoBanner); ?><?php echo $mottoQuotes == 'show' ? '"' : ''; ?></h1>

            <?php if ($siteDesc !== ''): ?>
            <p class="ll-hero-desc"><?php echo liuliEscape($siteDesc); ?></p>
            <?php endif; ?>

            <div class="ll-hero-actions">
                <a class="ll-btn ll-btn-primary" href="#posts">
                    开始阅读
                    <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
                <a class="ll-btn ll-btn-ghost" href="<?php echo $llAboutUrl !== '' ? liuliUrl($llAboutUrl) : '#posts'; ?>">认识作者</a>
            </div>

            <div class="ll-hero-stats" aria-label="站点数据">
                <div class="ll-hero-stat"><strong><?php echo $llPostCount; ?></strong><span>篇文章</span></div>
                <div class="ll-hero-stat"><strong><?php echo $llCategoryCount; ?></strong><span>个分类</span></div>
                <div class="ll-hero-stat"><strong><?php echo $llCommentCount; ?></strong><span>条评论</span></div>
            </div>
        </div>

        <aside class="ll-hero-aside" aria-label="站点状态">
            <div class="ll-mini-card">
                <div class="ll-mini-top"><span class="ll-status-dot"></span>正在营业<span class="ll-mini-no">01</span></div>
                <p class="ll-mini-quote">“把复杂留在代码里，<br>把轻盈放到界面上。”</p>
                <div class="ll-mini-author">
                    <img src="<?php echo liuliUrl($authorAvatar); ?>" alt="">
                    <div><strong><?php echo liuliEscape($authorName); ?></strong><span>独立博客 · 持续书写</span></div>
                </div>
            </div>
            <div class="ll-mini-card ll-mini-meta">
                <span>最新更新</span>
                <strong><?php echo $llLatestDate; ?></strong>
                <small><?php echo $llLatestYear; ?> · 最近的一篇记录</small>
            </div>
        </aside>
    </div>
</section>

<main class="ll-main" id="main-content">
    <section class="ll-page-section" id="posts" aria-labelledby="posts-title">
        <div class="ll-section-head">
            <div>
                <p class="ll-kicker">Latest Stories</p>
                <h2 class="ll-section-title" id="posts-title">最近写下的</h2>
            </div>

            <?php if (!empty($llCategories)): ?>
            <div class="ll-filters" role="group" aria-label="文章分类筛选">
                <a class="ll-filter<?php echo $llCurrentArchive ? ' is-active' : ''; ?>" href="<?php $this->options->siteUrl(); ?>">全部 <span class="ll-filter-count"><?php echo $llPostCount; ?></span></a>
                <?php foreach ($llCategories as $llCat): ?>
                    <a class="ll-filter<?php echo $llCat['current'] ? ' is-active' : ''; ?>" href="<?php echo liuliUrl($llCat['permalink']); ?>"><?php echo liuliEscape($llCat['name']); ?> <span class="ll-filter-count"><?php echo $llCat['count']; ?></span></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="ll-feed-bar">
            <span><strong><?php echo $llPostCount; ?></strong> 篇文章</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8" id="main" role="main">
            <div class="md:col-span-8 lg:col-span-9 min-w-0">
                <div class="ll-feed">
                    <?php
                    $stickyPosts = ((int) $this->_currentPage <= 1) ? liuliStickyPosts() : [];
                    $stickyCids = array_map('intval', array_column($stickyPosts, 'cid'));
                    foreach ($stickyPosts as $stickyPost) {
                        liuliRenderPostCardFromArray($stickyPost, true);
                    }
                    ?>

                    <?php if ($this->have()): ?>
                        <?php $llIndex = 0; ?>
                        <?php while ($this->next()): ?>
                            <?php if (in_array((int) $this->cid, $stickyCids, true)) continue; ?>
                            <?php $llIndex++; ?>
                            <article class="ll-card glass<?php echo $llIndex === 1 && empty($stickyPosts) ? ' ll-card--featured' : ''; ?> group" itemscope itemtype="http://schema.org/BlogPosting">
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
                                        <a itemprop="url" href="<?php $this->permalink(); ?>"><?php if ($this->hidden): ?><?php _e('此内容被密码保护'); ?><?php else: ?><?php $this->title(); ?><?php endif; ?></a>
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
                            <strong>没有找到内容</strong>
                            <span>这里还没有文章，或者内容被隐藏了。</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="flex justify-between items-center py-4 font-medium">
                    <?php $this->pageNav('&laquo; 上一页', '下一页 &raquo;', 3, '...', ['wrapTag' => 'ul', 'wrapClass' => 'pagination', 'itemTag' => 'li', 'currentClass' => 'current']); ?>
                </div>
            </div>

            <aside class="md:col-span-4 lg:col-span-3 min-w-0">
                <?php $this->need('sidebar.php'); ?>
            </aside>
        </div>
    </section>
</main>

<?php $this->need('footer.php'); ?>
