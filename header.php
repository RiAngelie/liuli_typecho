<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<?php
$llAuthorName = liuliOption('authorName', 'Angelie');
$llAuthorAvatar = liuliOption('authorAvatar', 'https://cravatar.cn/avatar/default?d=mp');
$llFavicon = liuliVersionedAssetUrl(liuliThemeAssetUrl('img/favicon.png'));
?>
<!DOCTYPE html>
<html lang="zh-CN" class="antialiased" data-liuli-palette="<?php echo liuliEscape(liuliThemePalette()); ?>">

<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0d363b">
    <title><?php $this->archiveTitle(array(
            'category'  =>  _t('分类 %s 下的文章'),
            'search'    =>  _t('包含关键字 %s 的文章'),
            'tag'       =>  _t('标签 %s 下的文章'),
            'author'    =>  _t('%s 发布的文章')
        ), '', ' - '); ?><?php $this->options->title(); ?></title>

    <link rel="stylesheet" href="<?php echo liuliEscape(liuliVersionedAssetUrl(liuliTailwindCssUrl())); ?>">
    <link rel="stylesheet" href="<?php echo liuliEscape(liuliVersionedAssetUrl(liuliThemeAssetUrl('style.css'))); ?>">
    <link rel="icon" href="<?php echo liuliEscape($llFavicon); ?>" type="image/png">

    <script>
        (function () {
            var root = document.documentElement;
            var saved = null;
            try { saved = localStorage.getItem('theme'); } catch (e) {}
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (saved !== 'light' && prefersDark)) {
                root.classList.add('dark');
            } else {
                root.classList.remove('dark');
            }
        })();

        function toggleTheme() {
            var html = document.documentElement;
            var next = html.classList.contains('dark') ? 'light' : 'dark';
            html.classList.toggle('dark', next === 'dark');
            try { localStorage.theme = next; } catch (e) {}
            var btn = document.querySelector('.theme-toggle-btn');
            if (btn) {
                btn.setAttribute('aria-label', next === 'dark' ? '切换到浅色模式' : '切换到深色模式');
                btn.setAttribute('title', next === 'dark' ? '切换到浅色模式' : '切换到深色模式');
            }
        }
    </script>

    <?php if ($this->options->customHeadCode): ?>
        <?php $this->options->customHeadCode(); ?>
    <?php endif; ?>

    <?php $this->header(); ?>
</head>

<body class="min-h-screen flex flex-col">

    <div class="ambient" aria-hidden="true">
        <span class="orb orb-a"></span>
        <span class="orb orb-b"></span>
        <span class="orb orb-c"></span>
    </div>

    <a class="ll-skip" href="#main-content">跳到正文</a>

    <div class="ll-nav-wrap">
        <div class="ll-shell">
            <header id="header" class="ll-navbar" aria-label="主导航">
                <a class="ll-brand" href="<?php $this->options->siteUrl(); ?>" aria-label="<?php $this->options->title(); ?> 首页">
                    <img class="ll-brand-avatar" src="<?php echo liuliUrl($llAuthorAvatar); ?>" alt="">
                    <span class="ll-brand-name"><?php $this->options->title(); ?><span class="ll-brand-dot">.</span></span>
                </a>

                <nav class="ll-nav-links" aria-label="页面导航">
                    <a href="<?php $this->options->siteUrl(); ?>" class="<?php if ($this->is('index')): ?>text-teal liuli-nav-active<?php endif; ?>"><?php _e('首页'); ?></a>
                    <?php \Widget\Contents\Page\Rows::alloc()->to($pages); ?>
                    <?php while ($pages->next()): ?>
                        <a href="<?php $pages->permalink(); ?>" class="<?php if ($this->is('page', $pages->slug)): ?>text-teal liuli-nav-active<?php endif; ?>"><?php $pages->title(); ?></a>
                    <?php endwhile; ?>
                </nav>

                <div class="ll-nav-actions">
                    <button type="button" onclick="toggleTheme()" class="ll-icon-btn theme-toggle-btn" aria-label="切换深色模式" title="切换深色模式">
                        <svg class="ll-ico ll-ico-moon" aria-hidden="true" viewBox="0 0 24 24"><path d="M20.5 15.2A8.7 8.7 0 0 1 8.8 3.5 8.7 8.7 0 1 0 20.5 15.2Z"/></svg>
                        <svg class="ll-ico ll-ico-sun" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"/></svg>
                    </button>
                    <button type="button" id="mobile-menu-open" class="ll-icon-btn ll-menu-btn" aria-label="打开菜单">
                        <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </button>
                </div>
            </header>
        </div>
    </div>

    <div id="mobile-drawer" class="hidden">
        <div id="drawer-overlay" class="opacity-0"></div>
        <div id="drawer-panel" class="translate-x-full">
            <div class="ll-drawer-head">
                <span><?php $this->options->title(); ?></span>
                <button type="button" id="mobile-menu-close" class="ll-icon-btn" aria-label="关闭菜单">
                    <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>
            <nav class="ll-drawer-nav" aria-label="移动端导航">
                <a href="<?php $this->options->siteUrl(); ?>" class="<?php if ($this->is('index')): ?>text-teal border-teal liuli-nav-active<?php endif; ?>"><?php _e('首页'); ?></a>
                <?php \Widget\Contents\Page\Rows::alloc()->to($pages); ?>
                <?php while ($pages->next()): ?>
                    <a href="<?php $pages->permalink(); ?>" class="<?php if ($this->is('page', $pages->slug)): ?>text-teal border-teal liuli-nav-active<?php endif; ?>"><?php $pages->title(); ?></a>
                <?php endwhile; ?>
            </nav>
            <div class="ll-drawer-foot">
                <p style="margin:0;">&copy; <?php echo date('Y'); ?> <?php $this->options->title(); ?></p>
                <p style="margin:4px 0 0;">Theme 琉璃 by Angelie</p>
            </div>
        </div>
    </div>

    <div id="liuli-pjax-container" class="contents">
