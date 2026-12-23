<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>

</div><!-- /#liuli-pjax-container -->

<?php
$llFooterAvatar = liuliOption('authorAvatar', 'https://cravatar.cn/avatar/default?d=mp');
?>
<div class="ll-footer-wrap">
    <div class="ll-shell">
        <footer class="ll-footer glass" aria-label="页脚">
            <div class="ll-footer-brand">
                <img src="<?php echo liuliUrl($llFooterAvatar); ?>" alt="">
                <span><?php $this->options->title(); ?><span class="ll-brand-dot">.</span></span>
            </div>

            <p class="ll-footer-copy">
                &copy; <?php echo date('Y'); ?>
                <a href="<?php $this->options->siteUrl(); ?>"><?php $this->options->title(); ?></a>
                <?php if ($this->options->icpNum): ?>
                    <span aria-hidden="true">·</span>
                    <a href="<?php echo liuliUrl($this->options->icpUrl ? $this->options->icpUrl : 'https://beian.miit.gov.cn/'); ?>" target="_blank" rel="noopener noreferrer"><?php $this->options->icpNum(); ?></a>
                <?php endif; ?>
            </p>

            <?php if ($this->options->rssFeed || $this->options->siteStatusUrl): ?>
                <nav class="ll-footer-links" aria-label="页脚链接">
                    <?php if ($this->options->rssFeed): ?>
                        <a href="<?php echo liuliUrl($this->options->rssFeed); ?>" target="_blank" rel="noopener noreferrer">
                            <svg class="ll-ico ll-ico-sm" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 11a8 8 0 0 1 8 8M5 5a14 14 0 0 1 14 14"/><circle cx="6" cy="18" r="1" fill="currentColor" stroke="none"/></svg>
                            RSS
                        </a>
                    <?php endif; ?>
                    <?php if ($this->options->siteStatusUrl): ?>
                        <a href="<?php echo liuliUrl($this->options->siteStatusUrl); ?>" target="_blank" rel="noopener noreferrer">
                            <span class="ll-footer-dot" aria-hidden="true"></span>
                            Status
                        </a>
                    <?php endif; ?>
                </nav>
            <?php endif; ?>

            <p class="ll-footer-credit">
                Powered by <a href="https://typecho.org" target="_blank" rel="noopener noreferrer">Typecho</a>
                <span aria-hidden="true">·</span>
                Theme <strong>琉璃</strong> by <a href="<?php $this->options->siteUrl(); ?>">Angelie</a>
            </p>
        </footer>
    </div>
</div>

<?php $this->footer(); ?>

<button id="back-to-top" type="button" class="fixed bottom-8 right-8 z-50 opacity-0 pointer-events-none translate-y-5" aria-label="返回顶部">
    <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
</button>

<?php $fancyboxAssets = liuliFancyboxAssets(); ?>
<?php $contentAssets = liuliContentAssets(); ?>
<?php if (liuliPjaxEnabled()): ?>
<script>
    window.LiuliPjaxConfig = {
        enabled: true,
        container: '#liuli-pjax-container',
        excludes: <?php echo json_encode(liuliPjaxExcludePaths(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
        assetVersion: <?php echo json_encode(liuliThemeVersion(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
        fancybox: <?php echo json_encode($fancyboxAssets, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
        watermark: <?php echo json_encode(liuliWatermarkConfig(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
        content: <?php echo json_encode($contentAssets, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
    };
</script>
<script src="<?php echo liuliEscape(liuliVersionedAssetUrl(liuliPjaxScriptUrl())); ?>" defer></script>
<?php else: ?>
<script>
    window.LiuliPjaxConfig = {
        enabled: false,
        assetVersion: <?php echo json_encode(liuliThemeVersion(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
        fancybox: <?php echo json_encode($fancyboxAssets, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
        watermark: <?php echo json_encode(liuliWatermarkConfig(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>,
        content: <?php echo json_encode($contentAssets, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
    };
</script>
<script src="<?php echo liuliEscape(liuliVersionedAssetUrl(liuliPjaxScriptUrl())); ?>" defer></script>
<?php endif; ?>

</body>
</html>
