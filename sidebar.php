<?php
$authorName = liuliOption('authorName', 'Angelie');
$authorAvatar = liuliOption('authorAvatar', 'https://cravatar.cn/avatar/default?d=mp');
$authorMotto = liuliOption('motto', '月光避退，天色既明');
$mottoQuotes = liuliOption('mottoQuotes', 'show');
$sidebarModuleLimit = liuliSidebarModuleLimit();
$sidebarModules = array_slice(liuliSidebarModules(), 0, $sidebarModuleLimit);
$sidebarModuleCount = min($sidebarModuleLimit, count($sidebarModules));
$sidebarOptions = \Typecho\Widget::widget('Widget_Options');
$sidebarDb = \Typecho\Db::get();
?>
<aside class="ll-sidebar liuli-sidebar" data-module-limit="<?php echo $sidebarModuleLimit; ?>" aria-label="侧边栏">

    <section class="ll-side-card glass" data-sidebar-base>
        <h2 class="ll-side-title"><span>关于作者</span><span class="ll-side-label">About</span></h2>

        <div class="ll-author-head">
            <img class="ll-author-avatar" src="<?php echo liuliUrl($authorAvatar); ?>" alt="<?php echo liuliEscape($authorName); ?>" />
            <div style="min-width:0;">
                <p class="ll-author-name"><?php echo liuliEscape($authorName); ?></p>
                <p class="ll-author-handle"><?php echo liuliEscape($this->options->title); ?> · 独立博客</p>
            </div>
        </div>

        <p class="ll-author-bio"><?php echo $mottoQuotes == 'show' ? '"' : ''; ?><?php echo liuliEscape($authorMotto); ?><?php echo $mottoQuotes == 'show' ? '"' : ''; ?></p>

        <?php if ($this->options->githubUrl || $this->options->socialBilibili || $this->options->socialDiscord || $this->options->socialWechat || $this->options->socialTwitter || $this->options->socialTelegram || $this->options->socialInstagram || $this->options->socialEmail || $this->options->rssFeed): ?>
        <div class="ll-author-socials">
            <?php if ($this->options->githubUrl): ?>
                <a class="ll-social-btn" href="<?php echo liuliUrl($this->options->githubUrl); ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub" title="GitHub">
                    <svg class="ll-ico ll-ico-sm" fill="currentColor" stroke="none" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.531 1.032 1.531 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z"/></svg>
                </a>
            <?php endif; ?>

            <?php if ($this->options->socialBilibili): ?>
                <a class="ll-social-btn" href="<?php echo liuliUrl($this->options->socialBilibili); ?>" target="_blank" rel="noopener noreferrer" aria-label="Bilibili" title="Bilibili">
                    <svg class="ll-ico ll-ico-sm" fill="currentColor" stroke="none" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.813 4.653h.854c1.51.054 2.769.578 3.773 1.574 1.004.995 1.524 2.249 1.56 3.76v7.36c-.036 1.51-.556 2.769-1.56 3.765-1.004.995-2.263 1.519-3.773 1.573H5.334c-1.51-.054-2.769-.578-3.773-1.573-1.004-.996-1.524-2.254-1.56-3.765V10.01c.036-1.51.556-2.765 1.56-3.76 1.004-.996 2.263-1.52 3.773-1.574h.774l-1.174-1.12a1.233 1.233 0 0 1-.373-.906c0-.356.124-.658.373-.907l.027-.027c.267-.24.58-.36.94-.36a1.238 1.238 0 0 1 .92.387l3.627 3.44c.066.08.113.147.14.2h3.36c.093-.08.154-.14.18-.18l3.626-3.44a1.233 1.233 0 0 1 .92-.387c.36 0 .673.12.94.36l.027.027c.249.249.373.551.373.907 0 .355-.124.657-.373.906l-1.16 1.12zM5.334 7.427c-.73.026-1.334.28-1.814.76-.48.48-.733 1.084-.76 1.813v7.36c.026.73.28 1.334.76 1.814.48.48 1.084.733 1.814.76h13.332c.73-.027 1.334-.28 1.814-.76.48-.48.733-1.084.76-1.814V10c-.027-.73-.28-1.333-.76-1.813-.48-.48-1.084-.734-1.814-.76H5.334zm1.12 2.893c.31.027.567.147.773.36.207.213.313.467.32.76v1.813a1.16 1.16 0 0 1-.32.773c-.206.214-.463.333-.773.36-.311-.027-.568-.146-.773-.36a1.166 1.166 0 0 1-.32-.773V11.44c.007-.293.113-.547.32-.76.205-.213.462-.333.773-.36zm11.093 0c.307.027.564.147.773.36.21.213.317.467.32.76v1.813c-.003.31-.11.567-.32.773-.21.207-.466.327-.773.36-.31-.027-.567-.146-.773-.36a1.163 1.163 0 0 1-.32-.773V11.44c.006-.293.113-.547.32-.76.206-.213.463-.333.773-.36z"/></svg>
                </a>
            <?php endif; ?>

            <?php if ($this->options->socialDiscord): ?>
                <a class="ll-social-btn" href="<?php echo liuliUrl($this->options->socialDiscord); ?>" target="_blank" rel="noopener noreferrer" aria-label="Discord" title="Discord">
                    <svg class="ll-ico ll-ico-sm" fill="currentColor" stroke="none" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028 14.09 14.09 0 0 0 1.226-1.994.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.419-2.157 2.419zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.419-2.157 2.419z"/></svg>
                </a>
            <?php endif; ?>

            <?php if ($this->options->socialWechat): ?>
                <div class="ll-social-qr">
                    <button type="button" class="ll-social-btn" aria-label="微信二维码" title="微信">
                        <svg class="ll-ico ll-ico-sm" fill="currentColor" stroke="none" viewBox="0 0 24 24" aria-hidden="true"><path d="M8.225 3c-4.321 0-7.825 3.037-7.825 6.784 0 2.115 1.115 3.999 2.853 5.253-.166.582-.693 2.12-.733 2.215-.044.103.003.212.105.253.035.014.073.018.11.011.135-.027 1.831-.418 2.585-.624.893.307 1.871.476 2.905.476.242 0 .479-.011.713-.031-.247-.63-.384-1.313-.384-2.022 0-3.411 3.111-6.175 6.949-6.175.228 0 .452.011.673.031C15.19 5.378 12.046 3 8.225 3zm-2.88 3.731c.454 0 .823.369.823.823 0 .454-.369.823-.823.823-.454 0-.823-.369-.823-.823 0-.454.369-.823.823-.823zm5.761 0c.454 0 .823.369.823.823 0 .454-.369.823-.823.823-.454 0-.823-.369-.823-.823 0-.454.369-.823.823-.823zm7.042 3.858c-3.327 0-6.023 2.399-6.023 5.358s2.696 5.358 6.023 5.358c.795 0 1.547-.138 2.234-.383.58.158 1.884.459 1.987.48.104.021.21-.035.251-.137a.203.203 0 0 0 .01-.115c-.03-.105-.436-1.288-.564-1.736 1.337-.965 2.195-2.414 2.195-4.041.001-2.959-2.695-5.358-6.023-5.358zm-2.209 3.275c.349 0 .633.284.633.633s-.284.633-.633.633-.633-.284-.633-.633.284-.633.633-.633zm4.417 0c.349 0 .633.284.633.633s-.284.633-.633.633-.633-.284-.633-.633.284-.633.633-.633z"/></svg>
                    </button>
                    <div class="ll-social-qr-pop">
                        <img src="<?php echo liuliUrl($this->options->socialWechat); ?>" alt="微信二维码" />
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($this->options->socialTwitter): ?>
                <a class="ll-social-btn" href="<?php echo liuliUrl($this->options->socialTwitter); ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter / X" title="Twitter / X">
                    <svg class="ll-ico ll-ico-sm" fill="currentColor" stroke="none" viewBox="0 0 24 24" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
            <?php endif; ?>

            <?php if ($this->options->socialTelegram): ?>
                <a class="ll-social-btn" href="<?php echo liuliUrl($this->options->socialTelegram); ?>" target="_blank" rel="noopener noreferrer" aria-label="Telegram" title="Telegram">
                    <svg class="ll-ico ll-ico-sm" fill="currentColor" stroke="none" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.295-.6.295-.002 0-.003 0-.005 0l.213-3.054 5.56-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.64-.203-.658-.64.135-.954l11.566-4.458c.538-.196 1.006.128.832.94z"/></svg>
                </a>
            <?php endif; ?>

            <?php if ($this->options->socialInstagram): ?>
                <a class="ll-social-btn" href="<?php echo liuliUrl($this->options->socialInstagram); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                    <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                </a>
            <?php endif; ?>

            <?php if ($this->options->socialEmail): ?>
                <a class="ll-social-btn" href="<?php echo liuliMailto($this->options->socialEmail); ?>" aria-label="Email" title="Email">
                    <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                </a>
            <?php endif; ?>

            <?php if ($this->options->rssFeed): ?>
                <a class="ll-social-btn" href="<?php echo liuliUrl($this->options->rssFeed); ?>" target="_blank" rel="noopener noreferrer" aria-label="RSS" title="RSS">
                    <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><path d="M5 11a8 8 0 0 1 8 8M5 5a14 14 0 0 1 14 14"/><circle cx="6" cy="18" r="1" fill="currentColor" stroke="none"/></svg>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($this->options->sidebarLinks): ?>
            <div class="ll-side-links">
                <?php
                    $links = explode("\n", $this->options->sidebarLinks);
                    foreach ($links as $link):
                        $link = trim($link);
                        if (empty($link)) continue;
                        $parts = explode('|', $link);
                        if (count($parts) >= 2):
                ?>
                    <a href="<?php echo liuliUrl(trim($parts[1])); ?>" target="_blank" rel="noopener noreferrer">
                        <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><path d="M13.828 10.172a4 4 0 0 0-5.656 0l-4 4a4 4 0 1 0 5.656 5.656l1.102-1.101m-.758-4.899a4 4 0 0 0 5.656 0l4-4a4 4 0 0 0-5.656-5.656l-1.1 1.1"/></svg>
                        <?php echo htmlspecialchars(trim($parts[0])); ?>
                    </a>
                <?php endif; endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <section class="ll-side-card glass">
        <h2 class="ll-side-title"><span>搜索</span><span class="ll-side-label">Search</span></h2>
        <form method="post" action="<?php $this->options->siteUrl(); ?>" class="ll-search-form" role="search">
            <label class="sr-only" for="sidebar-search">搜索文章</label>
            <input class="ll-search-input" id="sidebar-search" type="text" name="s" placeholder="<?php _e('搜索文章、标签…'); ?>" autocomplete="off" required />
            <button type="submit" class="ll-search-submit" aria-label="提交搜索">
                <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
            </button>
        </form>
    </section>

    <?php if ($sidebarModuleCount > 0): ?>
        <div class="ll-side-modules" data-sidebar-modules>
            <?php if (in_array('stats', $sidebarModules, true)): ?>
                <?php
                $sidebarPosts = $sidebarDb->fetchObject($sidebarDb->select('COUNT(cid) AS count')->from('table.contents')->where('type = ?', 'post')->where('status = ?', 'publish'));
                $sidebarComments = $sidebarDb->fetchObject($sidebarDb->select('COUNT(coid) AS count')->from('table.comments')->where('type = ?', 'comment')->where('status = ?', 'approved'));
                $sidebarLastPost = $sidebarDb->fetchObject($sidebarDb->select('modified')->from('table.contents')->where('type = ?', 'post')->where('status = ?', 'publish')->order('modified', \Typecho\Db::SORT_DESC)->limit(1));
                ?>
                <section class="ll-side-card glass" data-sidebar-module>
                    <h2 class="ll-side-title"><span>站点概览</span><span class="ll-side-label">Stats</span></h2>
                    <dl class="ll-stat-grid">
                        <div><dt>文章</dt><dd><?php echo (int) ($sidebarPosts->count ?? 0); ?></dd></div>
                        <div><dt>评论</dt><dd><?php echo (int) ($sidebarComments->count ?? 0); ?></dd></div>
                    </dl>
                    <?php if ($sidebarLastPost && !empty($sidebarLastPost->modified)): ?>
                        <p class="ll-side-note">最后更新 <?php echo date('Y-m-d', (int) $sidebarLastPost->modified); ?></p>
                    <?php endif; ?>
                </section>
            <?php endif; ?>

            <?php if (in_array('comments', $sidebarModules, true)): ?>
                <?php
                $sidebarRecentComments = $sidebarDb->fetchAll(
                    $sidebarDb->select(
                        'table.comments.coid',
                        'table.comments.cid',
                        'table.comments.author',
                        'table.comments.text',
                        'table.contents.title',
                        'table.contents.slug',
                        'table.contents.type',
                        'table.contents.created'
                    )
                        ->from('table.comments')
                        ->join('table.contents', 'table.comments.cid = table.contents.cid')
                        ->where('table.comments.type = ?', 'comment')
                        ->where('table.comments.status = ?', 'approved')
                        ->where('table.contents.status = ?', 'publish')
                        ->order('table.comments.created', \Typecho\Db::SORT_DESC)
                        ->limit(4)
                );
                ?>
                <?php if ($sidebarRecentComments): ?>
                    <section class="ll-side-card glass" data-sidebar-module>
                        <h2 class="ll-side-title"><span>最近评论</span><span class="ll-side-label">Replies</span></h2>
                        <?php foreach ($sidebarRecentComments as $sidebarComment): ?>
                            <?php $sidebarCommentUrl = liuliContentPermalink($sidebarComment) . '#comment-' . (int) $sidebarComment['coid']; ?>
                            <a class="ll-recent-comment" href="<?php echo liuliUrl($sidebarCommentUrl); ?>">
                                <span class="ll-recent-comment-top">
                                    <span class="ll-recent-comment-author"><?php echo liuliEscape($sidebarComment['author']); ?></span>
                                    <span class="ll-recent-comment-id">#<?php echo (int) $sidebarComment['coid']; ?></span>
                                </span>
                                <span class="ll-recent-comment-text"><?php echo liuliEscape(liuliMailPlainText((string) $sidebarComment['text'])); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </section>
                <?php endif; ?>
            <?php endif; ?>

            <?php foreach (['categories' => ['category', '分类目录', 'Topics'], 'tags' => ['tag', '标签', 'Tags']] as $sidebarMetaModule => $sidebarMetaConfig): ?>
                <?php if (!in_array($sidebarMetaModule, $sidebarModules, true)) continue; ?>
                <?php
                $sidebarMetaRows = $sidebarDb->fetchAll(
                    $sidebarDb->select('mid', 'name', 'slug')->from('table.metas')->where('type = ?', $sidebarMetaConfig[0])->order('order', \Typecho\Db::SORT_ASC)->limit(12)
                );
                ?>
                <?php if ($sidebarMetaRows): ?>
                    <section class="ll-side-card glass" data-sidebar-module>
                        <h2 class="ll-side-title"><span><?php echo $sidebarMetaConfig[1]; ?></span><span class="ll-side-label"><?php echo $sidebarMetaConfig[2]; ?></span></h2>
                        <div class="ll-tag-cloud">
                            <?php foreach ($sidebarMetaRows as $sidebarMetaRow): ?>
                                <?php $sidebarMetaPath = \Typecho\Router::url($sidebarMetaConfig[0], ['mid' => (int) $sidebarMetaRow['mid'], 'slug' => (string) $sidebarMetaRow['slug']]); ?>
                                <a class="ll-tag-btn" href="<?php echo liuliUrl(\Typecho\Common::url($sidebarMetaPath, $sidebarOptions->index)); ?>"><?php echo liuliEscape($sidebarMetaRow['name']); ?></a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</aside>
