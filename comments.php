<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>

<div id="comments" class="glass">
    <?php liuliApplyCommentPagination(); ?>
    <?php $this->comments()->to($comments); ?>

    <?php if ($comments->have()): ?>
        <h3 class="ll-comments-head">
            <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><path d="M17 8h2a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-2v4l-4-4H9a2 2 0 0 1-1.4-.6L11 14h4a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2v4l.6-.6Z"/></svg>
            <strong><?php $this->commentsNum(_t('暂无评论'), _t('仅有 1 条评论'), _t('已有 %d 条评论')); ?></strong>
        </h3>

        <?php $comments->listComments(); ?>

        <div class="ll-comment-pager">
            <?php $comments->pageNav('&laquo;', '&raquo;', 3, '...', array('wrapTag' => 'ul', 'wrapClass' => 'comment-pagination', 'itemTag' => 'li', 'currentClass' => 'current')); ?>
        </div>
    <?php endif; ?>

    <?php if($this->allow('comment')): ?>
        <div id="<?php $this->respondId(); ?>" class="respond">
            <div class="cancel-comment-reply">
                <?php $comments->cancelReply(); ?>
            </div>

            <h3 id="response" class="ll-respond-title">
                <?php _e('添加新评论'); ?>
            </h3>

            <?php $llCommentNotice = liuliCommentFormErrorNotice(); ?>
            <form method="post" action="<?php $this->commentUrl() ?>" id="comment-form" role="form" class="ll-form-stack">
                <div id="comment-form-notice" class="liuli-form-notice" role="alert" aria-live="polite"<?php if ($llCommentNotice === ''): ?> hidden<?php endif; ?>><?php echo liuliEscape($llCommentNotice); ?></div>

                <?php if($this->user->hasLogin()): ?>
                    <p class="ll-login-note">
                        <?php _e('登录身份: '); ?>
                        <a href="<?php $this->options->profileUrl(); ?>"><?php $this->user->screenName(); ?></a>.
                        <a href="<?php $this->options->logoutUrl(); ?>" title="Logout"><?php _e('退出'); ?> &raquo;</a>
                    </p>
                <?php else: ?>
                    <div class="ll-form-grid">
                        <div>
                            <label for="author" class="ll-field-label"><?php _e('称呼'); ?> <span class="ll-required">*</span></label>
                            <input type="text" name="author" id="author" class="ll-input" value="<?php $this->remember('author'); ?>" autocomplete="name" required />
                        </div>
                        <div>
                            <label for="mail" class="ll-field-label"><?php _e('邮箱'); ?> <?php if ($this->options->commentsRequireMail): ?><span class="ll-required">*</span><?php endif; ?></label>
                            <input type="email" name="mail" id="mail" class="ll-input" value="<?php $this->remember('mail'); ?>" autocomplete="email" <?php if ($this->options->commentsRequireMail): ?>required<?php endif; ?> />
                        </div>
                        <div>
                            <label for="url" class="ll-field-label"><?php _e('网站'); ?> <?php if ($this->options->commentsRequireURL): ?><span class="ll-required">*</span><?php endif; ?></label>
                            <input type="url" name="url" id="url" class="ll-input" placeholder="https://" value="<?php $this->remember('url'); ?>" autocomplete="url" <?php if ($this->options->commentsRequireURL): ?>required<?php endif; ?> />
                        </div>
                    </div>
                <?php endif; ?>

                <div>
                    <label for="textarea" class="ll-field-label"><?php _e('内容'); ?> <span class="ll-required">*</span></label>
                    <textarea rows="5" name="text" id="textarea" class="ll-input" required><?php echo liuliEscape(liuliCommentRememberText()); ?></textarea>
                </div>

                <?php liuliRenderCommentCaptcha($this); ?>

                <div class="ll-form-actions">
                    <button type="submit" class="ll-btn ll-btn-accent">
                        <?php _e('提交评论'); ?>
                    </button>
                </div>
            </form>
        </div>
    <?php else: ?>
        <div class="ll-comments-closed">
            <?php _e('评论已关闭'); ?>
        </div>
    <?php endif; ?>
</div>

<?php liuliCommentCaptchaFooter($this); ?>

<script data-liuli-rerun="true">
(function () {
    window.LiuliTheme = window.LiuliTheme || {};
    window.LiuliTheme.initCommentForm = function () {
    const form = document.getElementById('comment-form');
    if (!form) {
        return;
    }
    if (form.dataset.liuliCommentReady === 'true') {
        return;
    }
    form.dataset.liuliCommentReady = 'true';

    const notice = document.getElementById('comment-form-notice');
    const showNotice = function (message) {
        if (!notice) {
            return;
        }

        notice.textContent = message;
        notice.style.display = 'block';
        notice.style.border = '1px solid rgba(244, 63, 94, 0.28)';
        notice.style.background = 'rgba(244, 63, 94, 0.1)';
        notice.style.color = document.documentElement.classList.contains('dark') ? '#fda4af' : '#9f1239';
        notice.style.borderRadius = '0.75rem';
        notice.style.padding = '0.875rem 1rem';
        notice.style.boxShadow = '0 10px 30px rgba(244, 63, 94, 0.08)';
        notice.hidden = false;
        notice.classList.remove('hidden');
        notice.scrollIntoView({ behavior: 'smooth', block: 'center' });
    };

    const clearNotice = function () {
        if (notice) {
            notice.textContent = '';
            notice.hidden = true;
            notice.style.display = 'none';
            notice.classList.add('hidden');
        }
    };

    form.addEventListener('submit', function (event) {
        clearNotice();

        const localInput = form.querySelector('input[name="liuli_local_captcha"]');
        if (localInput) {
            const value = localInput.value.trim();
            const question = form.querySelector('[data-liuli-local-question]');
            const match = question ? question.textContent.match(/(\d+)\s*\+\s*(\d+)/) : null;
            const expected = match ? Number(match[1]) + Number(match[2]) : null;

            if (value === '') {
                event.preventDefault();
                showNotice('请先完成算术验证码。');
                localInput.focus();
                return;
            }

            if (!/^\d+$/.test(value) || (expected !== null && Number(value) !== expected)) {
                event.preventDefault();
                showNotice('验证码答案不正确，请重新计算后再提交。');
                localInput.focus();
                localInput.select();
                return;
            }
        }

        const turnstile = form.querySelector('.cf-turnstile');
        if (turnstile) {
            const response = form.querySelector('input[name="cf-turnstile-response"]');
            if (!response || response.value.trim() === '') {
                event.preventDefault();
                showNotice('请先完成人机验证。');
            }
        }
    });
    };

    window.LiuliTheme.initCommentForm();
})();
</script>
