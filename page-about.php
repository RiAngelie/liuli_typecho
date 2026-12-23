<?php
/**
 * 关于
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
$authorName = liuliOption('authorName', 'Angelie');
$authorAvatar = liuliOption('authorAvatar', 'https://cravatar.cn/avatar/default?d=mp');
$authorMotto = liuliOption('motto', '月光避退，天色既明');
$mottoFont = liuliOption('mottoFont', 'playfair');
$mottoQuotes = liuliOption('mottoQuotes', 'show');
$aboutBanner = liuliCssUrl(getPostThumb($this));
?>

<main class="ll-page-main" id="main-content">
    <article class="ll-profile-card glass" itemscope itemtype="http://schema.org/ProfilePage">

        <div class="ll-profile-banner" style="background-image: url('<?php echo $aboutBanner; ?>');">
            <h1 class="<?php echo $mottoFont == 'sans' ? 'font-sans' : 'font-playfair italic'; ?>">
                <?php if ($this->fields->subtitle): ?>
                    <?php echo liuliEscape($this->fields->subtitle); ?>
                <?php else: ?>
                    <?php echo $mottoQuotes == 'show' ? '“' : ''; ?><?php echo liuliEscape($authorMotto); ?><?php echo $mottoQuotes == 'show' ? '”' : ''; ?>
                <?php endif; ?>
            </h1>
        </div>

        <div class="ll-profile-body">
            <img class="ll-profile-avatar" src="<?php echo liuliUrl($authorAvatar); ?>" alt="<?php echo liuliEscape($authorName); ?>" />

            <div class="ll-profile-main">
                <h2 class="ll-profile-name"><?php echo liuliEscape($authorName); ?></h2>

                <div class="ll-profile-socials">
                    <?php if ($this->options->githubUrl): ?>
                    <a href="<?php echo liuliUrl($this->options->githubUrl); ?>" target="_blank" rel="noopener noreferrer">
                        <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><path d="M9 19c-4.3 1.4-4.3-2.5-6-3m12 5v-3.5c0-1 .1-1.4-.5-2 2.8-.3 4.5-1.8 4.5-5 0-1-.4-2-1-2.7.3-1 .3-2-.1-3 0 0-1 0-2.7 1.3a9.4 9.4 0 0 0-5 0C8.5 3.8 7.5 3.8 7.5 3.8c-.4 1-.4 2-.1 3-.6.7-1 1.7-1 2.7 0 3.2 1.7 4.7 4.5 5-.5.5-.5 1-.5 1.8V21"/></svg>
                        GitHub
                    </a>
                    <?php endif; ?>

                    <?php if ($this->options->socialInstagram): ?>
                    <a href="<?php echo liuliUrl($this->options->socialInstagram); ?>" target="_blank" rel="noopener noreferrer">
                        <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                        Instagram
                    </a>
                    <?php endif; ?>

                    <?php if ($this->options->socialTwitter): ?>
                    <a href="<?php echo liuliUrl($this->options->socialTwitter); ?>" target="_blank" rel="noopener noreferrer">
                        <svg class="ll-ico ll-ico-sm" fill="currentColor" stroke="none" aria-hidden="true" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        Twitter
                    </a>
                    <?php endif; ?>

                    <?php if ($this->options->socialTelegram): ?>
                    <a href="<?php echo liuliUrl($this->options->socialTelegram); ?>" target="_blank" rel="noopener noreferrer">
                        <svg class="ll-ico ll-ico-sm" fill="currentColor" stroke="none" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.94z"/></svg>
                        Telegram
                    </a>
                    <?php endif; ?>

                    <?php if ($this->options->socialEmail): ?>
                    <a href="<?php echo liuliMailto($this->options->socialEmail); ?>">
                        <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                        Email
                    </a>
                    <?php endif; ?>
                </div>

                <div class="post-content prose prose-teal dark:prose-invert max-w-none <?php echo liuliOption('postFont', 'serif') == 'serif' ? 'font-serif' : 'font-sans'; ?>" data-liuli-reading data-liuli-latex="<?php echo liuliLatexEnabled($this) ? 'on' : 'off'; ?>">
                    <?php echo liuliRenderPostContent($this); ?>
                </div>
            </div>
        </div>
    </article>

    <?php $this->need('comments.php'); ?>
</main>

<?php $this->need('footer.php'); ?>
