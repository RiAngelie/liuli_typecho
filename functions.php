<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

\Widget\Feedback::pluginHandle()->comment = 'liuliVerifyCommentCaptcha';
\Widget\Feedback::pluginHandle()->finishComment = 'liuliHandleCommentMailNotification';
\Widget\Comments\Edit::pluginHandle()->finishComment = 'liuliHandleCommentMailNotification';
\Widget\Comments\Edit::pluginHandle()->mark = 'liuliHandleCommentStatusMailNotification';
register_shutdown_function('liuliMaybeRunAutoBackup');

function themeConfig($form)
{
    liuliConfigAdminAssets($form);
    liuliConfigBackupTools($form);
    liuliConfigSection($form, '基础资料', '作者信息、阅读字体与默认文章缩略图。');

    // 基础设置
    
    $authorName = new \Typecho\Widget\Helper\Form\Element\Text('authorName', null, 'Angelie', _t('作者显示姓名'), _t('侧边栏名片的名字'));
    $form->addInput($authorName);

    $authorAvatar = new \Typecho\Widget\Helper\Form\Element\Text('authorAvatar', null, 'https://cravatar.cn/avatar/default?d=mp', _t('作者头像 URL'), _t('侧栏名片的圆角头像'));
    $form->addInput($authorAvatar);

    $postFont = new \Typecho\Widget\Helper\Form\Element\Radio('postFont',
        array('sans' => _t('无衬线体 (Sans-serif)'), 'serif' => _t('衬线体 (Serif)')),
        'sans', _t('文章正文字体'), _t('选择正文阅读字体。'));
    $form->addInput($postFont);

    $defaultThumb = new \Typecho\Widget\Helper\Form\Element\Text(
        'defaultThumb',
        NULL,
        NULL,
        _t('默认文章缩略图'),
        _t('填入图片 URL。当文章没有设置“自定义头图”，且正文中也没有任何图片时，显示这张图片。')
    );
    $form->addInput($defaultThumb);

    liuliConfigSection($form, '主题配色', '选择全站强调色预设。页面背景继续使用中性色，避免配色过度单一。');

    $colorScheme = new \Typecho\Widget\Helper\Form\Element\Select(
        'colorScheme',
        array(
            'miku' => _t('初音青 (#39C5BB)'),
            'sakura' => _t('樱花粉 (#E85D8F)'),
            'amber' => _t('琥珀金 (#D68A24)'),
            'iris' => _t('鸢尾蓝 (#5B7CDB)'),
            'forest' => _t('森林绿 (#2F9E67)')
        ),
        'miku',
        _t('预制主题配色'),
        _t('控制链接、按钮、边框、进度条和光晕等全站强调色。')
    );
    $form->addInput($colorScheme);

    liuliConfigSection($form, '静态资源', '选择 Tailwind CSS 与 Fancybox 的加载来源。默认使用主题内置本地资源。');

    $assetSourceOptions = array(
        'local' => _t('本地主题文件'),
        'custom' => _t('自建 CDN（预留）')
    );

    $tailwindAssetSource = new \Typecho\Widget\Helper\Form\Element\Select(
        'tailwindAssetSource',
        $assetSourceOptions,
        'local',
        _t('Tailwind CSS 来源'),
        _t('建议保持本地。自建 CDN 选择后需填写下方 CSS/JS URL 方可生效。')
    );
    $form->addInput($tailwindAssetSource);

    $tailwindCustomUrl = new \Typecho\Widget\Helper\Form\Element\Text(
        'tailwindCustomUrl',
        NULL,
        NULL,
        _t('自建 Tailwind CSS URL'),
        _t('预留给你自己的 CDN，留空时自动回退本地文件。')
    );
    $form->addInput($tailwindCustomUrl);

    $fancyboxAssetSource = new \Typecho\Widget\Helper\Form\Element\Select(
        'fancyboxAssetSource',
        $assetSourceOptions,
        'local',
        _t('Fancybox 来源'),
        _t('画廊页使用。自建 CDN 选择后需填写下方 CSS/JS URL 方可生效。')
    );
    $form->addInput($fancyboxAssetSource);

    $fancyboxCustomCssUrl = new \Typecho\Widget\Helper\Form\Element\Text(
        'fancyboxCustomCssUrl',
        NULL,
        NULL,
        _t('自建 Fancybox CSS URL'),
        _t('预留给你自己的 CDN，留空时自动回退本地文件。')
    );
    $form->addInput($fancyboxCustomCssUrl);

    $fancyboxCustomJsUrl = new \Typecho\Widget\Helper\Form\Element\Text(
        'fancyboxCustomJsUrl',
        NULL,
        NULL,
        _t('自建 Fancybox JS URL'),
        _t('预留给你自己的 CDN，留空时自动回退本地文件。')
    );
    $form->addInput($fancyboxCustomJsUrl);

    liuliConfigSection($form, '内容增强', '控制正文图片懒加载、代码高亮与 LaTeX 渲染。相关资源均默认从主题本地加载。');

    $lazyLoadEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'lazyLoadEnabled',
        array('on' => _t('开启 LazyLoad'), 'off' => _t('关闭 LazyLoad')),
        'on',
        _t('正文媒体懒加载'),
        _t('开启后会为文章正文中的图片与 iframe 添加原生 loading="lazy"，并在 PJAX 后重新初始化。')
    );
    $form->addInput($lazyLoadEnabled);

    $codeHighlightEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'codeHighlightEnabled',
        array('on' => _t('开启代码高亮'), 'off' => _t('关闭代码高亮')),
        'on',
        _t('代码高亮'),
        _t('使用主题内置 Highlight.js 高亮正文代码块，并提供复制按钮。')
    );
    $form->addInput($codeHighlightEnabled);

    $latexDefaultEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'latexDefaultEnabled',
        array('off' => _t('默认关闭'), 'on' => _t('默认开启')),
        'off',
        _t('LaTeX 默认状态'),
        _t('默认关闭更稳妥。可在每篇文章或独立页的自定义字段中单独修改。')
    );
    $form->addInput($latexDefaultEnabled);

    liuliConfigSection($form, '文章目录', '自动提取文章正文中的标题，在宽屏文章左侧生成悬浮目录栏，窄屏时显示为正文顶部的折叠目录。');

    $tocEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'tocEnabled',
        array('on' => _t('显示文章目录'), 'off' => _t('不显示文章目录')),
        'on',
        _t('文章目录'),
        _t('开启后，文章页会自动为 H2-H4 标题生成锚点，并在宽屏文章左侧显示悬浮目录栏；正文没有符合条件的标题时不显示。')
    );
    $form->addInput($tocEnabled);

    $tocTitle = new \Typecho\Widget\Helper\Form\Element\Text(
        'tocTitle',
        NULL,
        '目录',
        _t('目录标题'),
        _t('显示在目录栏和折叠目录顶部的标题文字，默认“目录”。')
    );
    $form->addInput($tocTitle);

    $tocDepth = new \Typecho\Widget\Helper\Form\Element\Select(
        'tocDepth',
        array(
            '2' => _t('仅 H2'),
            '3' => _t('H2 - H3'),
            '4' => _t('H2 - H4')
        ),
        '3',
        _t('目录包含的标题层级'),
        _t('控制左侧目录栏与窄屏折叠目录收录的标题层级，默认收录 H2 与 H3；层级越深，目录越长。')
    );
    $form->addInput($tocDepth);

    liuliConfigSection($form, 'PJAX 全局无刷新', '控制站内链接的无刷新切换。后台、动作地址和表单提交会自动避开。');

    $pjaxEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'pjaxEnabled',
        array('on' => _t('开启 PJAX'), 'off' => _t('关闭 PJAX')),
        'on',
        _t('PJAX 无刷新'),
        _t('开启后会拦截普通站内链接，仅替换主题内容区域，并在失败时自动回退为普通跳转。')
    );
    $form->addInput($pjaxEnabled);

    $pjaxExcludePaths = new \Typecho\Widget\Helper\Form\Element\Textarea(
        'pjaxExcludePaths',
        NULL,
        "/admin/\n/action/\n/install.php\n/index.php/action/",
        _t('PJAX 排除路径'),
        _t('一行一个路径片段。链接中包含这些片段时不会使用 PJAX，适合后台、动作地址、下载页或特殊页面。')
    );
    $form->addInput($pjaxExcludePaths);

    // Banner与座右铭设置
    liuliConfigSection($form, '首页 Banner 与座右铭', '控制首页座右铭样式和 Banner 展示效果。');

    $mottoBanner = new \Typecho\Widget\Helper\Form\Element\Text('mottoBanner', null, '月光避退，天色既明', _t('Banner 文本'), _t('显示在首页 Banner 中，默认与座右铭一致'));
    $form->addInput($mottoBanner);

    $mottoTyping = new \Typecho\Widget\Helper\Form\Element\Radio(
        'mottoTyping',
        array('off' => _t('关闭打字动画'), 'on' => _t('开启打字动画')),
        'off',
        _t('Banner 打字动画'),
        _t('控制首页 Banner 座右铭逐字出现的效果。仅使用自定义 Banner 文本，不会请求外部接口。')
    );
    $form->addInput($mottoTyping);

    $motto = new \Typecho\Widget\Helper\Form\Element\Text('motto', null, '月光避退，天色既明', _t('座右铭'), _t('显示在侧栏名片中'));
    $form->addInput($motto);

    $mottoFont = new \Typecho\Widget\Helper\Form\Element\Radio('mottoFont',
        array('playfair' => _t('衬线体 (Playfair Display)'), 'sans' => _t('无衬线体 (默认字体)')),
        'playfair', _t('座右铭字体'), _t('关于页和部分区域的座右铭字体风格。'));
    $form->addInput($mottoFont);
    
    $mottoQuotes = new \Typecho\Widget\Helper\Form\Element\Radio('mottoQuotes',
        array('show' => _t('显示双引号'), 'hide' => _t('隐藏双引号')),
        'show', _t('座右铭双引号装饰'), _t('在座右铭两侧包裹双引号。'));
    $form->addInput($mottoQuotes);

    $indexBanner = new \Typecho\Widget\Helper\Form\Element\Text(
        'indexBanner',
        NULL,
        NULL,
        _t('首页 Banner 图片 (日间/默认)'),
        _t('填入图片 URL。如果只用一张图，请填在这里。')
    );
    $form->addInput($indexBanner);

    $indexBannerDark = new \Typecho\Widget\Helper\Form\Element\Text(
        'indexBannerDark',
        NULL,
        NULL,
        _t('首页 Banner 图片 (夜间模式)'),
        _t('填入夜间模式下的图片 URL。如果留空，夜间模式将沿用上面的默认图。')
    );
    $form->addInput($indexBannerDark);

    $indexBannerHeight = new \Typecho\Widget\Helper\Form\Element\Text(
        'indexBannerHeight',
        NULL,
        '300',
        _t('首页 Banner 高度 (px)'),
        _t('填入纯数字（如 300 或 450），单位为像素。默认值为 300。')
    );
    $form->addInput($indexBannerHeight);

    $bannerOpacity = new \Typecho\Widget\Helper\Form\Element\Text(
        'bannerOpacity', 
        NULL, 
        '50', 
        _t('首页 Banner 遮罩透明度'), 
        _t('填入 0-100 的数字。数字越大遮罩越深（越黑），50 代表 50% 透明度。')
    );
    $form->addInput($bannerOpacity);

    // 侧边栏与自定义链接
    liuliConfigSection($form, '社交链接与侧边栏', '维护个人主页、社交账号和侧边栏自定义链接。');

    $githubUrl = new \Typecho\Widget\Helper\Form\Element\Text('githubUrl', null, '', _t('GitHub 链接'), _t('填写完整 URL，留空则不显示该图标。'));
    $form->addInput($githubUrl);

    $socialTwitter = new \Typecho\Widget\Helper\Form\Element\Text('socialTwitter', NULL, NULL, _t('Twitter/X 链接'), _t('填写完整 URL，留空则不显示该图标。'));
    $form->addInput($socialTwitter);
    
    $socialTelegram = new \Typecho\Widget\Helper\Form\Element\Text('socialTelegram', NULL, NULL, _t('Telegram 链接'), _t('填写完整 URL，留空则不显示该图标。'));
    $form->addInput($socialTelegram);

    $socialEmail = new \Typecho\Widget\Helper\Form\Element\Text('socialEmail', NULL, NULL, _t('Email 邮箱地址'), _t('填写邮箱地址，留空则不显示该图标。'));
    $form->addInput($socialEmail);
    
    $socialDiscord = new \Typecho\Widget\Helper\Form\Element\Text('socialDiscord', NULL, NULL, _t('Discord 链接'), _t('填写 Discord 邀请链接。'));
    $form->addInput($socialDiscord);

    $socialInstagram = new \Typecho\Widget\Helper\Form\Element\Text('socialInstagram', NULL, NULL, _t('Instagram 链接'), _t('填写完整 URL。'));
    $form->addInput($socialInstagram);

    $socialBilibili = new \Typecho\Widget\Helper\Form\Element\Text('socialBilibili', NULL, NULL, _t('Bilibili 链接'), _t('填写个人主页 URL。'));
    $form->addInput($socialBilibili);

    $socialWechat = new \Typecho\Widget\Helper\Form\Element\Text('socialWechat', NULL, NULL, _t('微信二维码 URL'), _t('填入你的微信二维码图片链接。'));
    $form->addInput($socialWechat);

    $sidebarLinks = new \Typecho\Widget\Helper\Form\Element\Textarea('sidebarLinks', NULL, NULL, _t('侧边栏自定义超链接'), _t('一行一个链接，格式为：名称|链接。例如：<br><code>链接名称|https://example.com</code><br>留空则不显示。'));
    $form->addInput($sidebarLinks);

    liuliConfigSection($form, '侧栏模块', '选择首页右侧显示的辅助模块。模块数量会根据首页每页文章数自动限制，移动端不强制裁剪。');

    $sidebarModules = new \Typecho\Widget\Helper\Form\Element\Checkbox(
        'sidebarModules',
        array(
            'stats' => _t('站点统计'),
            'comments' => _t('最近评论'),
            'categories' => _t('分类目录'),
            'tags' => _t('标签')
        ),
        array('stats', 'comments', 'categories'),
        _t('启用侧栏模块'),
        _t('默认开启站点统计、最近评论和分类目录；标签数量较多时建议保持关闭。')
    );
    $form->addInput($sidebarModules);

    liuliConfigSection($form, 'GitHub 项目卡片', '在文章正文中使用 [github url="https://github.com/用户/仓库"] 插入项目卡片，数据会自动缓存 6 小时。');

    $githubToken = new \Typecho\Widget\Helper\Form\Element\Text(
        'githubToken',
        NULL,
        NULL,
        _t('GitHub Token'),
        _t('可选。填写 Personal Access Token 可提高 GitHub API 请求限额；仅服务端调用，不会输出到页面。')
    );
    $form->addInput($githubToken);

    liuliConfigSection($form, '图片署名', '使用 SVG 覆盖层显示署名，并在浏览器中将水印合成到 Fancybox 下载文件。');

    $imageWatermarkEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'imageWatermarkEnabled',
        array('off' => _t('关闭'), 'on' => _t('开启')),
        'off',
        _t('图片署名'),
        _t('应用于文章正文和画廊图片。页面覆盖不修改原图；下载时使用 Canvas 合成带水印文件。若图片来自外部站点且未提供 CORS，浏览器无法合成水印，将改为下载原图。')
    );
    $form->addInput($imageWatermarkEnabled);

    $imageWatermarkText = new \Typecho\Widget\Helper\Form\Element\Text(
        'imageWatermarkText',
        NULL,
        NULL,
        _t('署名文字'),
        _t('留空时使用站点名称。建议保持简短，过长文字会在 SVG 和下载图片中自动压缩。')
    );
    $form->addInput($imageWatermarkText);

    $imageWatermarkPosition = new \Typecho\Widget\Helper\Form\Element\Select(
        'imageWatermarkPosition',
        array(
            'bottom-right' => _t('右下角'),
            'bottom-left' => _t('左下角'),
            'top-right' => _t('右上角'),
            'top-left' => _t('左上角')
        ),
        'bottom-right',
        _t('署名位置'),
        _t('页面覆盖和下载文件使用相同位置。')
    );
    $form->addInput($imageWatermarkPosition);

    $imageWatermarkOpacity = new \Typecho\Widget\Helper\Form\Element\Select(
        'imageWatermarkOpacity',
        array(
            '0.14' => _t('轻（14%）'),
            '0.2' => _t('标准（20%）'),
            '0.3' => _t('明显（30%）')
        ),
        '0.2',
        _t('署名透明度'),
        _t('透明度只影响页面覆盖和下载合成层，不会改变原图。')
    );
    $form->addInput($imageWatermarkOpacity);

    //页脚部分
    liuliConfigSection($form, '页脚与站点信息', '备案、RSS 与状态页等链接。');

    $icpNum = new \Typecho\Widget\Helper\Form\Element\Text('icpNum', NULL, NULL, _t('ICP 备案号'), _t('例如：XICP备xxxxxx号。填写后会自动在页脚显示并链接到工信部，留空则隐藏。'));
    $form->addInput($icpNum);

    $icpUrl = new \Typecho\Widget\Helper\Form\Element\Text('icpUrl', NULL, 'https://beian.miit.gov.cn/', _t('ICP备案链接地址'), _t('默认指向工信部官网。'));
    $form->addInput($icpUrl);

    $rssFeed = new \Typecho\Widget\Helper\Form\Element\Text('rssFeed', NULL, NULL, _t('RSS Feed URL'), _t('填入你的 RSS 订阅链接（通常是 /feed），留空则不显示。'));
    $form->addInput($rssFeed);

    $siteStatusUrl = new \Typecho\Widget\Helper\Form\Element\Text('siteStatusUrl', NULL, NULL, _t('Status 页面 URL'), _t('填入你的监控页或状态页链接，留空则页脚不显示 Status 按钮。'));
    $form->addInput($siteStatusUrl);

    liuliConfigSection($form, '自定义代码', '放置额外的 Head 代码。');

    $customHeadCode = new \Typecho\Widget\Helper\Form\Element\Textarea(
        'customHeadCode', 
        NULL, 
        NULL, 
        _t('自定义头部代码 (CSS/JS)'), 
        _t('在这里填入你的自定义 CSS (需包含 &lt;style&gt; 标签) 或 JS 脚本 (需包含 &lt;script&gt; 标签)，代码会输出在 &lt;head&gt; 标签结束前。')
    );
    $form->addInput($customHeadCode);

    liuliConfigSection($form, '评论与安全', '访客评论验证码与后续评论通知。');

    $commentCaptchaMode = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentCaptchaMode',
        array(
            'off' => _t('关闭验证码'),
            'turnstile' => _t('Cloudflare Turnstile'),
            'local' => _t('本地算术验证码')
        ),
        'off',
        _t('评论验证码'),
        _t('选择访客评论提交时使用的验证码方式。已登录作者无需验证码。')
    );
    $form->addInput($commentCaptchaMode);

    $turnstileSiteKey = new \Typecho\Widget\Helper\Form\Element\Text(
        'turnstileSiteKey',
        NULL,
        NULL,
        _t('Turnstile Site Key'),
        _t('Cloudflare Turnstile 的站点密钥，选择 Turnstile 时必填。')
    );
    $form->addInput($turnstileSiteKey);

    $turnstileSecretKey = new \Typecho\Widget\Helper\Form\Element\Text(
        'turnstileSecretKey',
        NULL,
        NULL,
        _t('Turnstile Secret Key'),
        _t('Cloudflare Turnstile 的服务端密钥，选择 Turnstile 时必填。')
    );
    $form->addInput($turnstileSecretKey);

    $commentPaginationEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentPaginationEnabled',
        array('on' => _t('开启评论分页'), 'off' => _t('沿用 Typecho 全局设置')),
        'on',
        _t('评论分页'),
        _t('建议开启。评论较多时只渲染当前页，明显降低移动端首屏压力。')
    );
    $form->addInput($commentPaginationEnabled);

    $commentPaginationSize = new \Typecho\Widget\Helper\Form\Element\Text(
        'commentPaginationSize',
        NULL,
        '20',
        _t('每页评论数'),
        _t('建议 10-30。过大仍会增加移动端渲染压力。')
    );
    $form->addInput($commentPaginationSize);

    $commentPaginationDisplay = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentPaginationDisplay',
        array('last' => _t('默认显示最后一页'), 'first' => _t('默认显示第一页')),
        'last',
        _t('默认评论页'),
        _t('最后一页更适合新评论优先可见；第一页更适合从头阅读长讨论。')
    );
    $form->addInput($commentPaginationDisplay);

    liuliConfigSection($form, '评论邮件提醒', '通过 SMTP 发送评论与回复通知，可自定义标题和正文模板。');

    $commentMailEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentMailEnabled',
        array('off' => _t('关闭'), 'on' => _t('开启')),
        'off',
        _t('评论邮件提醒'),
        _t('开启后根据下方规则向博主和评论者发送通知。')
    );
    $form->addInput($commentMailEnabled);

    $commentMailOwnerStatuses = new \Typecho\Widget\Helper\Form\Element\Checkbox(
        'commentMailOwnerStatuses',
        array(
            'none' => _t('不发送任何状态通知'),
            'approved' => _t('提醒已通过评论'),
            'waiting' => _t('提醒待审核评论'),
            'spam' => _t('提醒垃圾评论')
        ),
        array('approved', 'waiting'),
        _t('博主提醒设置'),
        _t('该选项仅针对博主，访客只发送已通过的评论。')
    );
    $form->addInput($commentMailOwnerStatuses);

    $commentMailNotifyOwner = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentMailNotifyOwner',
        array('off' => _t('关闭'), 'on' => _t('开启')),
        'on',
        _t('有评论及回复时通知博主'),
        _t('新评论、新回复或后台审核状态符合上方设置时，向文章作者邮箱发送邮件。')
    );
    $form->addInput($commentMailNotifyOwner);

    $commentMailNotifyReplied = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentMailNotifyReplied',
        array('off' => _t('关闭'), 'on' => _t('开启')),
        'on',
        _t('评论被回复时通知评论者'),
        _t('仅当新回复为已通过状态时通知被回复的评论者。')
    );
    $form->addInput($commentMailNotifyReplied);

    $commentMailNotifySelf = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentMailNotifySelf',
        array('off' => _t('关闭'), 'on' => _t('开启')),
        'off',
        _t('自己回复自己的评论时也通知'),
        _t('同时针对博主和访客。关闭后，同邮箱或同用户 ID 的自我回复不再发送通知。')
    );
    $form->addInput($commentMailNotifySelf);

    $commentMailLogEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentMailLogEnabled',
        array('off' => _t('关闭'), 'on' => _t('开启')),
        'off',
        _t('记录邮件发送日志'),
        _t('日志写入 usr/uploads/liuli-mail.log。发送失败不会阻止评论提交。')
    );
    $form->addInput($commentMailLogEnabled);

    liuliConfigSection($form, 'SMTP 发件设置', '配置 SMTP 服务器、认证与发件人信息。');

    $commentMailSmtpHost = new \Typecho\Widget\Helper\Form\Element\Text('commentMailSmtpHost', NULL, NULL, _t('SMTP 服务器'), _t('例如 smtp.example.com。'));
    $form->addInput($commentMailSmtpHost);

    $commentMailSmtpPort = new \Typecho\Widget\Helper\Form\Element\Text('commentMailSmtpPort', NULL, '465', _t('SMTP 端口'), _t('常见端口：465(SSL)、587(STARTTLS)、25(None/STARTTLS)。'));
    $form->addInput($commentMailSmtpPort);

    $commentMailSmtpSecure = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentMailSmtpSecure',
        array('ssl' => _t('SSL/TLS'), 'tls' => _t('STARTTLS'), 'none' => _t('无加密')),
        'ssl',
        _t('SMTP 加密方式'),
        _t('请按邮件服务商提供的配置选择。')
    );
    $form->addInput($commentMailSmtpSecure);

    $commentMailSmtpAuth = new \Typecho\Widget\Helper\Form\Element\Radio(
        'commentMailSmtpAuth',
        array('on' => _t('需要登录认证'), 'off' => _t('无需认证')),
        'on',
        _t('SMTP 认证'),
        _t('大多数邮件服务商需要开启认证。')
    );
    $form->addInput($commentMailSmtpAuth);

    $commentMailSmtpUser = new \Typecho\Widget\Helper\Form\Element\Text('commentMailSmtpUser', NULL, NULL, _t('SMTP 用户名'), _t('通常是完整邮箱地址。'));
    $form->addInput($commentMailSmtpUser);

    $commentMailSmtpPass = new \Typecho\Widget\Helper\Form\Element\Password('commentMailSmtpPass', NULL, NULL, _t('SMTP 密码/授权码'), _t('推荐使用邮箱服务商提供的应用授权码。'));
    $form->addInput($commentMailSmtpPass);

    $commentMailFromName = new \Typecho\Widget\Helper\Form\Element\Text('commentMailFromName', NULL, NULL, _t('发件人名称'), _t('留空时使用站点标题。'));
    $form->addInput($commentMailFromName);

    $commentMailFromEmail = new \Typecho\Widget\Helper\Form\Element\Text('commentMailFromEmail', NULL, NULL, _t('发件人邮箱'), _t('通常需要与 SMTP 用户名一致或同域。'));
    $form->addInput($commentMailFromEmail);

    $commentMailReplyTo = new \Typecho\Widget\Helper\Form\Element\Text('commentMailReplyTo', NULL, NULL, _t('回复到邮箱'), _t('留空时使用发件人邮箱。'));
    $form->addInput($commentMailReplyTo);

    $commentMailTimeout = new \Typecho\Widget\Helper\Form\Element\Text('commentMailTimeout', NULL, '10', _t('SMTP 超时秒数'), _t('建议 5-30 秒。'));
    $form->addInput($commentMailTimeout);

    $autoBackupStatus = liuliRuntimeOption('liuliAutoBackupLastStatus', '尚未执行');
    liuliConfigSection(
        $form,
        '自动备份邮件',
        '按设置间隔生成 Typecho 兼容数据备份，并通过上方 SMTP 配置发送到指定邮箱。最近状态：' . $autoBackupStatus
    );

    $autoBackupEnabled = new \Typecho\Widget\Helper\Form\Element\Radio(
        'autoBackupEnabled',
        array('off' => _t('关闭'), 'on' => _t('开启')),
        'off',
        _t('自动备份'),
        _t('启用后由前台或后台访问触发检查，到达间隔才执行，不依赖服务器 Cron。')
    );
    $form->addInput($autoBackupEnabled);

    $autoBackupIntervalHours = new \Typecho\Widget\Helper\Form\Element\Text(
        'autoBackupIntervalHours',
        NULL,
        '24',
        _t('备份间隔（小时）'),
        _t('最小 1 小时。建议生产环境设置为 24、72 或 168。')
    );
    $form->addInput($autoBackupIntervalHours);

    $autoBackupRecipients = new \Typecho\Widget\Helper\Form\Element\Textarea(
        'autoBackupRecipients',
        NULL,
        NULL,
        _t('备份收件邮箱'),
        _t('一行一个邮箱地址，或用英文逗号分隔。留空则不会发送。')
    );
    $form->addInput($autoBackupRecipients);

    $autoBackupSubject = new \Typecho\Widget\Helper\Form\Element\Text(
        'autoBackupSubject',
        NULL,
        '[{site}] Typecho 自动备份 {date}',
        _t('备份邮件标题'),
        _t('支持变量：{site}、{date}、{time}、{file}、{size}。')
    );
    $form->addInput($autoBackupSubject);

    $autoBackupTemplate = new \Typecho\Widget\Helper\Form\Element\Textarea(
        'autoBackupTemplate',
        NULL,
        liuliDefaultBackupMailTemplate(),
        _t('备份邮件正文模板'),
        _t('支持 HTML 与变量：{site}、{date}、{time}、{file}、{size}。')
    );
    $form->addInput($autoBackupTemplate);

    liuliConfigSection($form, '邮件模板', '标题和正文支持变量：{site}、{title}、{author}、{mail}、{status}、{text}、{permalink}、{parent_author}、{parent_text}、{time}。');

    $commentMailOwnerSubject = new \Typecho\Widget\Helper\Form\Element\Text(
        'commentMailOwnerSubject',
        NULL,
        '[{title}] 一文有新的评论',
        _t('博主接收邮件标题'),
        _t('用于发送给文章作者。')
    );
    $form->addInput($commentMailOwnerSubject);

    $commentMailVisitorSubject = new \Typecho\Widget\Helper\Form\Element\Text(
        'commentMailVisitorSubject',
        NULL,
        '您在 [{title}] 的评论有新的回复',
        _t('访客接收邮件标题'),
        _t('用于发送给被回复的评论者。')
    );
    $form->addInput($commentMailVisitorSubject);

    $commentMailOwnerTemplate = new \Typecho\Widget\Helper\Form\Element\Textarea(
        'commentMailOwnerTemplate',
        NULL,
        liuliDefaultOwnerMailTemplate(),
        _t('博主接收邮件正文模板'),
        _t('支持 HTML；变量会自动转义并替换。')
    );
    $form->addInput($commentMailOwnerTemplate);

    $commentMailVisitorTemplate = new \Typecho\Widget\Helper\Form\Element\Textarea(
        'commentMailVisitorTemplate',
        NULL,
        liuliDefaultVisitorMailTemplate(),
        _t('访客接收邮件正文模板'),
        _t('支持 HTML；变量会自动转义并替换。')
    );
    $form->addInput($commentMailVisitorTemplate);

    liuliConfigAdminEnhancements($form);
}

function liuliConfigAdminAssets($form): void {
    $style = new \Typecho\Widget\Helper\Layout('style');
    $style->html(<<<'CSS'
.liuli-config-section,
.liuli-backup-card {
    margin: 24px 0 14px;
    padding: 18px 20px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #f8fafc;
}

form.liuli-config-form {
    position: relative;
    padding-left: 214px;
}

.liuli-config-nav {
    position: fixed;
    /* Keep the floating panel below Typecho's page tabs (which end around 138px). */
    top: clamp(148px, 14vh, 168px);
    left: max(12px, calc(50% - 390px));
    z-index: 20;
    width: 188px;
    max-height: calc(100vh - 172px);
    overflow-y: auto;
    overscroll-behavior: contain;
    padding: 12px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    background: #ffffff;
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.06);
    scrollbar-width: thin;
}

.liuli-config-nav strong {
    display: block;
    margin-bottom: 8px;
    color: #111827;
    font-size: 13px;
}

.liuli-config-nav a {
    display: block;
    padding: 7px 8px;
    border-left: 2px solid transparent;
    color: #6b7280;
    font-size: 12px;
    line-height: 1.45;
    text-decoration: none;
}

.liuli-config-nav a:hover,
.liuli-config-nav a.is-active {
    border-left-color: #0f766e;
    background: #f0fdfa;
    color: #0f766e;
}

.liuli-config-nav-toggle {
    display: none;
}

.liuli-config-submit {
    position: sticky;
    bottom: 12px;
    z-index: 5;
    margin-top: 16px !important;
    padding: 12px 14px !important;
    border: 1px solid #d1d5db !important;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.94);
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.12);
    backdrop-filter: blur(10px);
}

@media (max-width: 900px) {
    form.liuli-config-form {
        padding-left: 0;
    }

    .liuli-config-nav {
        position: relative;
        top: auto;
        left: auto;
        z-index: 5;
        width: auto;
        max-height: none;
        overflow-y: visible;
        margin: 0 0 16px;
        padding: 8px;
    }

    .liuli-config-nav strong {
        margin: 0 0 5px;
    }

    .liuli-config-nav-toggle {
        display: flex;
        width: 100%;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 9px 10px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background: #ffffff;
        color: #374151;
        font-size: 13px;
        text-align: left;
    }

    .liuli-config-nav nav {
        display: none;
        max-height: 280px;
        margin-top: 8px;
        overflow-y: auto;
        border-top: 1px solid #e5e7eb;
    }

    .liuli-config-nav a {
        border-left: 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .liuli-config-nav.is-open nav {
        display: block;
    }

    .liuli-config-submit {
        bottom: 0;
        margin-left: -8px !important;
        margin-right: -8px !important;
        border-radius: 8px 8px 0 0;
    }
}
.liuli-config-section h3,
.liuli-backup-card h3 {
    margin: 0 0 6px;
    font-size: 16px;
    line-height: 1.4;
    color: #111827;
}
.liuli-config-section p,
.liuli-backup-card p {
    margin: 0;
    color: #6b7280;
    line-height: 1.7;
}
.liuli-backup-card {
    background: #fff7ed;
    border-color: rgba(249, 115, 22, 0.22);
}
.liuli-backup-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    margin-top: 12px;
}
.liuli-backup-pill {
    display: inline-flex;
    align-items: center;
    min-height: 28px;
    padding: 0 10px;
    border-radius: 999px;
    background: #ffffff;
    border: 1px solid rgba(20, 184, 166, 0.22);
    color: #0f766e;
    font-size: 13px;
}
.liuli-backup-pill {
    border-color: rgba(249, 115, 22, 0.22);
    color: #c2410c;
}
.liuli-backup-status {
    margin-top: 12px;
    color: #374151;
}
.liuli-backup-check {
    display: inline-flex;
    gap: 6px;
    align-items: center;
    color: #4b5563;
}
.liuli-backup-file {
    display: none;
}
CSS);
    $form->addItem($style);
}

function liuliConfigSection($form, string $title, string $description): void {
    static $sectionIndex = 0;
    $sectionIndex++;
    $section = new \Typecho\Widget\Helper\Layout('div', [
        'class' => 'liuli-config-section',
        'id' => 'liuli-config-section-' . $sectionIndex,
        'data-nav-label' => $title
    ]);
    $section->html(
        '<h3>' . liuliEscape($title) . '</h3>' .
        '<p>' . liuliEscape($description) . '</p>'
    );
    $form->addItem($section);
}

function liuliConfigAdminEnhancements($form): void {
    $script = new \Typecho\Widget\Helper\Layout('script');
    $script->html(<<<'JS'
(function () {
    function init() {
        var form = document.querySelector('form.liuli-config-form') || document.querySelector('form');
        if (!form || form.dataset.liuliConfigReady === 'true') {
            return;
        }

        var sections = Array.prototype.slice.call(form.querySelectorAll('.liuli-config-section'));
        if (!sections.length) {
            return;
        }

        form.dataset.liuliConfigReady = 'true';
        form.classList.add('liuli-config-form');

        var nav = document.createElement('aside');
        nav.className = 'liuli-config-nav';
        nav.setAttribute('aria-label', '设置分组导航');
        nav.innerHTML = '<strong>设置导航</strong><button type="button" class="liuli-config-nav-toggle" aria-expanded="false">选择设置分组<span aria-hidden="true">⌄</span></button><nav></nav>';
        var navList = nav.querySelector('nav');
        var navToggle = nav.querySelector('.liuli-config-nav-toggle');

        if (navToggle) {
            navToggle.addEventListener('click', function () {
                var isOpen = nav.classList.toggle('is-open');
                navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }

        sections.forEach(function (section, index) {
            var id = section.id || ('liuli-config-section-' + (index + 1));
            section.id = id;
            var link = document.createElement('a');
            link.href = '#' + id;
            link.textContent = section.getAttribute('data-nav-label') || ('分组 ' + (index + 1));
            link.addEventListener('click', function (event) {
                event.preventDefault();
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
                history.replaceState(null, '', '#' + id);
                nav.classList.remove('is-open');
                if (navToggle) {
                    navToggle.setAttribute('aria-expanded', 'false');
                    navToggle.firstChild.textContent = link.textContent;
                }
            });
            navList.appendChild(link);
        });

        form.insertBefore(nav, form.firstChild);
        var submit = form.querySelector('.typecho-option-submit');
        if (submit) {
            submit.classList.add('liuli-config-submit');
        }

        var links = Array.prototype.slice.call(nav.querySelectorAll('a'));
        if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    links.forEach(function (link) {
                        link.classList.toggle('is-active', link.getAttribute('href') === '#' + entry.target.id);
                    });
                    if (navToggle) {
                        var activeLink = links.filter(function (link) {
                            return link.classList.contains('is-active');
                        })[0];
                        if (activeLink) {
                            navToggle.firstChild.textContent = activeLink.textContent;
                        }
                    }
                });
            }, { rootMargin: '-18% 0px -68% 0px', threshold: 0 });
            sections.forEach(function (section) { observer.observe(section); });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        window.setTimeout(init, 0);
    }
})();
JS);
    $form->addItem($script);
}

function liuliThemeVersion(): string {
    $indexFile = __DIR__ . '/index.php';
    if (is_file($indexFile) && preg_match('/@version\s+([^\s]+)/', (string) file_get_contents($indexFile), $matches)) {
        return trim($matches[1]);
    }

    return '0.0.0';
}

function liuliVersionedAssetUrl(string $url): string {
    if (preg_match('/[?&]v=/i', $url)) {
        return $url;
    }

    $version = rawurlencode(liuliThemeVersion());
    $fragment = '';
    $fragmentPosition = strpos($url, '#');

    if ($fragmentPosition !== false) {
        $fragment = substr($url, $fragmentPosition);
        $url = substr($url, 0, $fragmentPosition);
    }

    $separator = strpos($url, '?') === false ? '?' : '&';

    return $url . $separator . 'v=' . $version . $fragment;
}

function liuliConfigBackupTools($form): void {
    $version = liuliThemeVersion();
    $fields = [
        'authorName',
        'authorAvatar',
        'postFont',
        'defaultThumb',
        'colorScheme',
        'tailwindAssetSource',
        'tailwindCustomUrl',
        'fancyboxAssetSource',
        'fancyboxCustomCssUrl',
        'fancyboxCustomJsUrl',
        'lazyLoadEnabled',
        'codeHighlightEnabled',
        'latexDefaultEnabled',
        'tocEnabled',
        'tocTitle',
        'tocDepth',
        'pjaxEnabled',
        'pjaxExcludePaths',
        'mottoBanner',
        'mottoTyping',
        'motto',
        'mottoFont',
        'mottoQuotes',
        'indexBanner',
        'indexBannerDark',
        'indexBannerHeight',
        'bannerOpacity',
        'githubUrl',
        'githubToken',
        'socialTwitter',
        'socialTelegram',
        'socialEmail',
        'socialDiscord',
        'socialInstagram',
        'socialBilibili',
        'socialWechat',
        'sidebarLinks',
        'sidebarModules',
        'imageWatermarkEnabled',
        'imageWatermarkText',
        'imageWatermarkPosition',
        'imageWatermarkOpacity',
        'icpNum',
        'icpUrl',
        'rssFeed',
        'siteStatusUrl',
        'customHeadCode',
        'commentCaptchaMode',
        'turnstileSiteKey',
        'turnstileSecretKey',
        'commentPaginationEnabled',
        'commentPaginationSize',
        'commentPaginationDisplay',
        'commentMailEnabled',
        'commentMailOwnerStatuses',
        'commentMailNotifyOwner',
        'commentMailNotifyReplied',
        'commentMailNotifySelf',
        'commentMailLogEnabled',
        'commentMailSmtpHost',
        'commentMailSmtpPort',
        'commentMailSmtpSecure',
        'commentMailSmtpAuth',
        'commentMailSmtpUser',
        'commentMailSmtpPass',
        'commentMailFromName',
        'commentMailFromEmail',
        'commentMailReplyTo',
        'commentMailTimeout',
        'autoBackupEnabled',
        'autoBackupIntervalHours',
        'autoBackupRecipients',
        'autoBackupSubject',
        'autoBackupTemplate',
        'commentMailOwnerSubject',
        'commentMailVisitorSubject',
        'commentMailOwnerTemplate',
        'commentMailVisitorTemplate'
    ];
    $fieldsJson = json_encode($fields, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $card = new \Typecho\Widget\Helper\Layout('div', [
        'class' => 'liuli-backup-card',
        'data-theme-version' => $version,
        'data-fields' => liuliEscape($fieldsJson)
    ]);
    $card->html(
        '<h3>配置备份</h3>' .
        '<p>导出为 JSON，导入后需要点击页面底部保存设置。</p>' .
        '<div class="liuli-backup-row">' .
            '<span class="liuli-backup-pill">仅处理当前设置表单</span>' .
            '<button type="button" class="btn" id="liuli-export-config">导出当前配置</button>' .
            '<button type="button" class="btn" id="liuli-import-config">导入配置 JSON</button>' .
            '<label class="liuli-backup-check"><input type="checkbox" id="liuli-include-secrets"> 包含敏感密钥</label>' .
            '<input type="file" class="liuli-backup-file" id="liuli-config-file" accept="application/json,.json">' .
        '</div>' .
        '<div class="liuli-backup-status" id="liuli-backup-status">默认不会导出 Turnstile Secret Key。</div>' .
        '<script>
(function () {
    var card = document.querySelector(".liuli-backup-card");
    var exportButton = document.getElementById("liuli-export-config");
    var importButton = document.getElementById("liuli-import-config");
    var includeSecrets = document.getElementById("liuli-include-secrets");
    var fileInput = document.getElementById("liuli-config-file");
    var status = document.getElementById("liuli-backup-status");
    var form = card ? card.closest("form") : null;
    if (!card || !form || !exportButton || !importButton || !fileInput || !status) {
        return;
    }

    var fields = [];
    try {
        fields = JSON.parse(card.getAttribute("data-fields") || "[]");
    } catch (error) {
        status.textContent = "配置字段读取失败。";
        return;
    }

    function fieldSelector(name) {
        return "[name=\"" + name + "\"]";
    }

    function readField(name) {
        var controls = Array.prototype.slice.call(form.querySelectorAll(fieldSelector(name)));
        if (!controls.length) {
            return null;
        }

        if (controls[0].type === "radio") {
            var checked = controls.find(function (control) { return control.checked; });
            return checked ? checked.value : "";
        }

        if (controls[0].type === "checkbox" && controls.length > 1) {
            return controls.filter(function (control) { return control.checked; }).map(function (control) { return control.value; });
        }

        if (controls[0].type === "checkbox") {
            return controls[0].checked;
        }

        return controls[0].value || "";
    }

    function writeField(name, value) {
        var controls = Array.prototype.slice.call(form.querySelectorAll(fieldSelector(name)));
        if (!controls.length) {
            return false;
        }

        if (controls[0].type === "radio") {
            controls.forEach(function (control) {
                control.checked = String(control.value) === String(value);
                control.dispatchEvent(new Event("change", { bubbles: true }));
            });
            return true;
        }

        if (controls[0].type === "checkbox" && controls.length > 1) {
            var values = Array.isArray(value) ? value.map(String) : [String(value)];
            controls.forEach(function (control) {
                control.checked = values.indexOf(String(control.value)) !== -1;
                control.dispatchEvent(new Event("change", { bubbles: true }));
            });
            return true;
        }

        if (controls[0].type === "checkbox") {
            controls[0].checked = Boolean(value);
            controls[0].dispatchEvent(new Event("change", { bubbles: true }));
            return true;
        }

        controls[0].value = value == null ? "" : String(value);
        controls[0].dispatchEvent(new Event("input", { bubbles: true }));
        controls[0].dispatchEvent(new Event("change", { bubbles: true }));
        return true;
    }

    function downloadJson(data) {
        var blob = new Blob([JSON.stringify(data, null, 2)], { type: "application/json" });
        var url = URL.createObjectURL(blob);
        var link = document.createElement("a");
        var date = new Date().toISOString().slice(0, 10);
        link.href = url;
        link.download = "liuli-config-" + date + ".json";
        document.body.appendChild(link);
        link.click();
        link.remove();
        URL.revokeObjectURL(url);
    }

    exportButton.addEventListener("click", function () {
        var settings = {};
        fields.forEach(function (name) {
            if ((name === "turnstileSecretKey" || name === "commentMailSmtpPass") && (!includeSecrets || !includeSecrets.checked)) {
                return;
            }
            settings[name] = readField(name);
        });

        downloadJson({
            theme: "liuli",
            version: card.getAttribute("data-theme-version") || "",
            exportedAt: new Date().toISOString(),
            settings: settings
        });

        status.textContent = includeSecrets && includeSecrets.checked
            ? "已导出配置，请妥善保存包含密钥的文件。"
            : "已导出配置，敏感密钥未包含在文件中。";
    });

    importButton.addEventListener("click", function () {
        fileInput.value = "";
        fileInput.click();
    });

    fileInput.addEventListener("change", function () {
        var file = fileInput.files && fileInput.files[0];
        if (!file) {
            return;
        }

        file.text()
            .then(function (text) {
                var parsed = JSON.parse(text);
                var settings = parsed && parsed.settings ? parsed.settings : parsed;
                if (!settings || typeof settings !== "object") {
                    throw new Error("文件内容不是可识别的配置 JSON");
                }

                var changed = 0;
                fields.forEach(function (name) {
                    if (Object.prototype.hasOwnProperty.call(settings, name) && writeField(name, settings[name])) {
                        changed++;
                    }
                });

                status.textContent = "已导入 " + changed + " 项到表单，请检查后点击保存设置。";
            })
            .catch(function (error) {
                status.textContent = "导入失败：" + error.message;
            });
    });
})();
</script>'
    );
    $form->addItem($card);
}

function themeFields($layout) {
    $editorScript = strtolower((string) ($_SERVER['SCRIPT_NAME'] ?? $_SERVER['PHP_SELF'] ?? ''));
    $isPageEditor = substr($editorScript, -14) === 'write-page.php';
    $isPostEditor = substr($editorScript, -14) === 'write-post.php';
    $showPostFields = $isPostEditor || (!$isPageEditor && !$isPostEditor);
    $showPageFields = $isPageEditor || (!$isPageEditor && !$isPostEditor);
    $advancedClass = 'typecho-option liuli-theme-field-advanced-item';
    $fieldNames = $showPageFields && !$showPostFields
        ? array('thumb', 'subtitle', 'enableLatex')
        : ($showPostFields && !$showPageFields ? array('thumb', 'custom_excerpt', 'stickyPost', 'enableLatex') : array('thumb', 'custom_excerpt', 'stickyPost', 'subtitle', 'enableLatex'));
    $summaryText = $showPageFields && !$showPostFields
        ? '头图、副标题和 LaTeX'
        : ($showPostFields && !$showPageFields ? '头图、摘要、置顶和 LaTeX' : '头图、摘要、置顶、副标题和 LaTeX');
    $fieldNamesJson = json_encode($fieldNames, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $advancedScript = <<<HTML
<script>
(function () {
    function init() {
        var names = {$fieldNamesJson};
        var items = names.map(function (name) {
            var input = document.querySelector('[name="fields[' + name + ']"]');
            return input ? input.closest('li.field') : null;
        }).filter(function (item) { return item; });
        if (!items.length || document.querySelector('details.liuli-theme-fields-advanced')) {
            return;
        }

        var details = document.createElement('details');
        details.className = 'liuli-theme-fields-advanced';
        var summary = document.createElement('summary');
        summary.className = 'liuli-theme-fields-summary';
        summary.innerHTML = '<strong>高级选项</strong><span>{$summaryText}</span>';
        details.appendChild(summary);
        items[0].parentNode.insertBefore(details, items[0]);
        items.forEach(function (item) { details.appendChild(item); });

        var style = document.createElement('style');
        style.textContent = '.liuli-theme-fields-advanced{margin:12px 0;border:1px solid #e5e7eb;border-radius:8px;background:#fff}.liuli-theme-fields-summary{display:flex;justify-content:space-between;gap:12px;padding:12px 14px;cursor:pointer}.liuli-theme-fields-summary span{color:#6b7280;font-size:12px}.liuli-theme-fields-advanced[open]{padding-bottom:8px}.liuli-theme-fields-advanced[open] .liuli-theme-fields-summary{border-bottom:1px solid #e5e7eb;margin-bottom:8px}';
        document.head.appendChild(style);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init, { once: true });
    } else {
        window.setTimeout(init, 0);
    }
})();
</script>
HTML;

    $thumb = new \Typecho\Widget\Helper\Form\Element\Text(
        'thumb', 
        NULL, 
        NULL, 
        _t('自定义头图/缩略图 (可选)'), 
        _t('填入图片 URL。留空时系统将尝试抓取文章内的第一张图片作为封面图。无图片时，使用后台设置的默认展示图。') . $advancedScript
    );
    $thumb->class = $advancedClass;
    $layout->addItem($thumb);

    if ($showPostFields) {
        $custom_excerpt = new \Typecho\Widget\Helper\Form\Element\Textarea(
            'custom_excerpt',
            NULL,
            NULL,
            _t('自定义摘要'),
            _t('输入这篇文章的精简摘要。留空时首页将自动截取文章正文的前 30 个字。')
        );
        $custom_excerpt->class = $advancedClass;
        $layout->addItem($custom_excerpt);
    }

    if ($showPostFields) {
        $stickyPost = new \Typecho\Widget\Helper\Form\Element\Radio(
            'stickyPost',
            array('off' => _t('不置顶'), 'on' => _t('首页置顶')),
            'off',
            _t('首页置顶'),
            _t('开启后会在首页第一页顶部显示红标【置顶】，多篇置顶文章按发布时间从新到旧排序。')
        );
        $stickyPost->class = $advancedClass;
        $layout->addItem($stickyPost);
    }

    if ($showPageFields) {
        $subtitle = new \Typecho\Widget\Helper\Form\Element\Text(
            'subtitle',
            NULL,
            NULL,
            _t('页面副标题'),
            _t('显示在页面大标题下方的说明文字。留空则在部分模板下显示默认文案。')
        );
        $subtitle->class = $advancedClass;
        $layout->addItem($subtitle);
    }

    $enableLatex = new \Typecho\Widget\Helper\Form\Element\Radio(
        'enableLatex',
        array(
            'default' => _t('跟随主题默认'),
            'on' => _t('启用 LaTeX'),
            'off' => _t('禁用 LaTeX')
        ),
        'default',
        _t('LaTeX 解析'),
        _t('仅影响当前文章或独立页。启用后支持 $...$、$$...$$、\\(...\\) 与 \\[...\\]。')
    );
    $enableLatex->class = $advancedClass;
    $layout->addItem($enableLatex);
}

function liuliEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function liuliOption(string $name, $default = '') {
    $options = \Typecho\Widget::widget('Widget_Options');
    $value = $options->{$name};
    return $value === null || $value === '' ? $default : $value;
}

function liuliSidebarModules(): array {
    $value = liuliOption('sidebarModules', ['stats', 'comments', 'categories']);
    if (is_array($value)) {
        $modules = $value;
    } else {
        $modules = preg_split('/[\s,|]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY);
    }

    $allowed = ['stats', 'comments', 'categories', 'tags'];
    return array_values(array_unique(array_intersect($allowed, array_map('strval', $modules ?: []))));
}

function liuliSidebarModuleLimit(): int {
    $options = \Typecho\Widget::widget('Widget_Options');
    $pageSize = (int) ($options->postsPageSize ?: 5);
    $pageSize = max(1, min(30, $pageSize));

    return max(2, min(6, (int) ceil($pageSize / 2) + 1));
}

function liuliWatermarkConfig(): array {
    $options = \Typecho\Widget::widget('Widget_Options');
    $position = (string) liuliOption('imageWatermarkPosition', 'bottom-right');
    $opacity = (float) liuliOption('imageWatermarkOpacity', '0.2');
    $allowedPositions = ['bottom-right', 'bottom-left', 'top-right', 'top-left'];

    if (!in_array($position, $allowedPositions, true)) {
        $position = 'bottom-right';
    }

    return [
        'enabled' => (string) liuliOption('imageWatermarkEnabled', 'off') === 'on',
        'text' => trim((string) liuliOption('imageWatermarkText', (string) ($options->title ?: '琉璃'))),
        'position' => $position,
        'opacity' => max(0.08, min(0.5, $opacity))
    ];
}

function liuliThemePalette(): string {
    $palette = (string) liuliOption('colorScheme', 'miku');
    return in_array($palette, ['miku', 'sakura', 'amber', 'iris', 'forest'], true) ? $palette : 'miku';
}

function liuliUrl($value, string $fallback = '#') {
    $url = trim((string) $value);
    if ($url === '') {
        return liuliEscape($fallback);
    }

    if (preg_match('/^[a-z][a-z0-9+.-]*:/i', $url)) {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if (!in_array($scheme, ['http', 'https', 'mailto'], true)) {
            return liuliEscape($fallback);
        }
    }

    return liuliEscape($url);
}

function liuliStickyPosts(int $limit = 20): array {
    $db = \Typecho\Db::get();
    $options = \Typecho\Widget::widget('Widget_Options');
    $rows = $db->fetchAll(
        $db->select('table.contents.*')
            ->from('table.contents')
            ->join('table.fields', 'table.contents.cid = table.fields.cid')
            ->where('table.contents.type = ?', 'post')
            ->where('table.contents.status = ?', 'publish')
            ->where('table.contents.created < ?', $options->time)
            ->where('table.fields.name = ?', 'stickyPost')
            ->where('table.fields.str_value = ?', 'on')
            ->order('table.contents.created', \Typecho\Db::SORT_DESC)
            ->limit($limit)
    );

    foreach ($rows as &$row) {
        $row['fields'] = liuliContentFields((int) $row['cid']);
    }
    unset($row);

    return $rows;
}

function liuliContentFields(int $cid): array {
    if ($cid <= 0) {
        return [];
    }

    $db = \Typecho\Db::get();
    $rows = $db->fetchAll($db->select()->from('table.fields')->where('cid = ?', $cid));
    $fields = [];

    foreach ($rows as $row) {
        $type = (string) ($row['type'] ?? 'str');
        $fields[$row['name']] = $type === 'json'
            ? json_decode((string) $row['str_value'], true)
            : ($row[$type . '_value'] ?? null);
    }

    return $fields;
}

function liuliContentIsProtected(array $content): bool {
    $password = (string) ($content['password'] ?? '');
    if ($password === '') {
        return false;
    }

    $cid = (int) ($content['cid'] ?? 0);
    if ($cid > 0 && $password === (string) \Typecho\Cookie::get('protectPassword_' . $cid)) {
        return false;
    }

    $user = \Widget\User::alloc();
    if ((int) ($content['authorId'] ?? 0) === (int) $user->uid || $user->pass('editor', true)) {
        return false;
    }

    return true;
}

function liuliContentTitle(array $content): string {
    return liuliContentIsProtected($content)
        ? (string) _t('此内容被密码保护')
        : (string) ($content['title'] ?? '');
}

function liuliContentThumb(array $content): string {
    $fields = $content['fields'] ?? [];
    if (!liuliContentIsProtected($content) && !empty($fields['thumb'])) {
        return (string) $fields['thumb'];
    }

    if (!liuliContentIsProtected($content) && preg_match_all('/<img\b[^>]*?\bsrc=[\'"]([^\'"]+)[\'"][^>]*>/i', (string) ($content['text'] ?? ''), $matches) && isset($matches[1][0])) {
        return $matches[1][0];
    }

    $defaultThumb = \Typecho\Widget::widget('Widget_Options')->defaultThumb;
    if (!empty($defaultThumb)) {
        return (string) $defaultThumb;
    }

    return Helper::options()->themeUrl . '/img/bg_liuli.jpg';
}

function liuliContentExcerpt(array $content, int $length = 90): string {
    if (liuliContentIsProtected($content)) {
        return (string) _t('请输入密码访问');
    }

    $fields = $content['fields'] ?? [];
    if (!empty($fields['custom_excerpt'])) {
        return (string) $fields['custom_excerpt'];
    }

    $text = preg_replace('/\[github\b[^\]]*\]/i', ' ', (string) ($content['text'] ?? ''));
    $text = strip_tags((string) $text);
    $text = preg_replace('/\s+/u', ' ', $text);
    $text = trim((string) $text);
    if (function_exists('mb_substr')) {
        return mb_strlen($text, 'UTF-8') > $length ? mb_substr($text, 0, $length, 'UTF-8') . '...' : $text;
    }

    return strlen($text) > $length ? substr($text, 0, $length) . '...' : $text;
}

function liuliRenderPostCardFromArray(array $post, bool $sticky = false): void {
    $permalink = liuliContentPermalink($post);
    $title = liuliEscape(liuliContentTitle($post));
    $thumb = liuliCssUrl(liuliContentThumb($post));
    $created = (int) ($post['created'] ?? time());
    $excerpt = liuliEscape(liuliContentExcerpt($post, 100));
    ?>
    <article class="ll-card ll-card--featured glass group" itemscope itemtype="http://schema.org/BlogPosting">
        <div class="ll-card-cover" aria-hidden="true" style="background-image: url('<?php echo $thumb; ?>');">
            <?php if ($sticky): ?><span class="ll-card-badge ll-card-badge--sticky">置顶</span><?php endif; ?>
        </div>

        <div class="ll-card-body">
            <div class="ll-card-topline">
                <span class="ll-card-cat">精选</span>
                <span class="ll-sep" aria-hidden="true">•</span>
                <time class="ll-card-date" datetime="<?php echo date('c', $created); ?>"><?php echo date('Y.m.d', $created); ?></time>
            </div>
            <h2 class="ll-card-title">
                <a itemprop="url" href="<?php echo liuliUrl($permalink); ?>"><?php echo $title; ?></a>
            </h2>
            <div class="ll-card-excerpt post-content">
                <?php echo $excerpt; ?>
            </div>
            <div class="ll-card-foot">
                <div class="ll-card-tags">
                    <?php if ($sticky): ?><span class="ll-card-tag">置顶</span><?php endif; ?>
                </div>
                <a class="ll-read-link" href="<?php echo liuliUrl($permalink); ?>">
                    阅读全文
                    <svg class="ll-ico ll-ico-sm" aria-hidden="true" viewBox="0 0 24 24"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </a>
            </div>
        </div>
    </article>
    <?php
}

function liuliCssUrl($value, string $fallback = '') {
    $url = trim((string) $value);
    if ($url === '') {
        $url = $fallback;
    }

    $url = preg_replace('/[\x00-\x1F\x7F\'"()\\\\]/', '', $url);
    return liuliUrl($url, $fallback);
}

function liuliColor($value, string $fallback) {
    $color = trim((string) $value);
    if (preg_match('/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i', $color)) {
        return $color;
    }

    return $fallback;
}

function liuliMailto($value) {
    $email = trim((string) $value);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return '#';
    }

    return 'mailto:' . liuliEscape($email);
}

function liuliThemeAssetUrl(string $path): string {
    $options = \Typecho\Widget::widget('Widget_Options');
    return rtrim((string) $options->themeUrl, '/') . '/' . ltrim($path, '/');
}

function liuliAssetExternalUrl($value, string $fallback): string {
    $url = trim((string) $value);
    if ($url !== '' && preg_match('/^https?:\/\//i', $url)) {
        return $url;
    }

    return $fallback;
}

function liuliTailwindCssUrl(): string {
    $options = \Typecho\Widget::widget('Widget_Options');
    $source = (string) ($options->tailwindAssetSource ?: 'local');
    $local = liuliThemeAssetUrl('assets/css/tailwind.css');

    switch ($source) {
        case 'custom':
            return liuliAssetExternalUrl($options->tailwindCustomUrl, $local);
        case 'local':
        default:
            return $local;
    }
}

function liuliFancyboxAssets(): array {
    $options = \Typecho\Widget::widget('Widget_Options');
    $source = (string) ($options->fancyboxAssetSource ?: 'local');
    $local = [
        'css' => liuliThemeAssetUrl('assets/vendor/fancybox/fancybox.css'),
        'js' => liuliThemeAssetUrl('assets/vendor/fancybox/fancybox.umd.js')
    ];

    switch ($source) {
        case 'custom':
            return [
                'css' => liuliAssetExternalUrl($options->fancyboxCustomCssUrl, $local['css']),
                'js' => liuliAssetExternalUrl($options->fancyboxCustomJsUrl, $local['js'])
            ];
        case 'local':
        default:
            return $local;
    }
}

function liuliPjaxEnabled(): bool {
    $options = \Typecho\Widget::widget('Widget_Options');
    return (string) ($options->pjaxEnabled ?: 'on') === 'on';
}

function liuliPjaxExcludePaths(): array {
    $options = \Typecho\Widget::widget('Widget_Options');
    $raw = trim((string) ($options->pjaxExcludePaths ?: "/admin/\n/action/\n/install.php\n/index.php/action/"));
    $paths = preg_split('/\r\n|\r|\n/', $raw);
    $paths = array_map('trim', is_array($paths) ? $paths : []);
    $paths = array_values(array_filter($paths, static function ($path) {
        return $path !== '';
    }));

    return $paths;
}

function liuliPjaxScriptUrl(): string {
    return liuliThemeAssetUrl('assets/js/liuli-pjax.js');
}

function liuliLazyLoadEnabled(): bool {
    $options = \Typecho\Widget::widget('Widget_Options');
    return (string) ($options->lazyLoadEnabled ?: 'on') === 'on';
}

function liuliCodeHighlightEnabled(): bool {
    $options = \Typecho\Widget::widget('Widget_Options');
    return (string) ($options->codeHighlightEnabled ?: 'on') === 'on';
}

function liuliContentAssets(): array {
    return [
        'lazyLoad' => liuliLazyLoadEnabled(),
        'highlight' => [
            'enabled' => liuliCodeHighlightEnabled(),
            'js' => liuliThemeAssetUrl('assets/vendor/highlight/highlight.min.js')
        ],
        'latex' => [
            'css' => liuliThemeAssetUrl('assets/vendor/katex/katex.min.css'),
            'js' => liuliThemeAssetUrl('assets/vendor/katex/katex.min.js'),
            'autoRenderJs' => liuliThemeAssetUrl('assets/vendor/katex/contrib/auto-render.min.js')
        ]
    ];
}

function liuliLatexEnabled($archive): bool {
    $options = \Typecho\Widget::widget('Widget_Options');
    $field = 'default';

    if (isset($archive->fields) && isset($archive->fields->enableLatex)) {
        $field = (string) $archive->fields->enableLatex;
    }

    if ($field === 'on') {
        return true;
    }

    if ($field === 'off') {
        return false;
    }

    return (string) ($options->latexDefaultEnabled ?: 'off') === 'on';
}

function liuliTocEnabled(): bool {
    $options = \Typecho\Widget::widget('Widget_Options');
    return (string) ($options->tocEnabled ?: 'on') === 'on';
}

function liuliTocMaxDepth(): int {
    $options = \Typecho\Widget::widget('Widget_Options');
    $depth = (int) ($options->tocDepth ?: 3);
    return max(2, min(4, $depth));
}

function liuliParseGithubRepoUrl(string $url): ?array {
    $parts = parse_url(trim($url));
    if (!is_array($parts) || empty($parts['host']) || empty($parts['path'])) {
        return null;
    }

    $scheme = strtolower((string) ($parts['scheme'] ?? ''));
    $host = strtolower((string) $parts['host']);
    if (!in_array($scheme, ['http', 'https'], true) || !in_array($host, ['github.com', 'www.github.com'], true)) {
        return null;
    }

    $segments = preg_split('#/+#', trim((string) $parts['path'], '/')) ?: [];
    if (count($segments) < 2) {
        return null;
    }

    $owner = $segments[0];
    $repo = (string) preg_replace('/\.git$/i', '', $segments[1]);
    if (!preg_match('/^[A-Za-z0-9](?:[A-Za-z0-9-]{0,37}[A-Za-z0-9])?$/', $owner)) {
        return null;
    }
    if (!preg_match('/^[A-Za-z0-9._-]{1,100}$/', $repo) || $repo === '.' || $repo === '..') {
        return null;
    }

    return [
        'owner' => $owner,
        'repo' => $repo,
        'url' => 'https://github.com/' . $owner . '/' . $repo
    ];
}

function liuliGithubCacheKey(string $owner, string $repo): string {
    return 'liuli_gh_' . substr(md5(strtolower($owner . '/' . $repo)), 0, 20);
}

function liuliGithubCacheGet(string $key): ?array {
    try {
        $db = \Typecho\Db::get();
        $row = $db->fetchRow($db->select('value')->from('table.options')->where('name = ?', $key)->limit(1));
        if (!is_array($row)) {
            return null;
        }
        $payload = json_decode((string) ($row['value'] ?? ''), true);
        if (!is_array($payload) || (int) ($payload['expires'] ?? 0) < time()) {
            return null;
        }
        return ['data' => is_array($payload['data'] ?? null) ? $payload['data'] : null];
    } catch (\Throwable $e) {
        return null;
    }
}

function liuliGithubCacheSet(string $key, ?array $data, int $ttl): void {
    try {
        $db = \Typecho\Db::get();
        $value = json_encode(['expires' => time() + $ttl, 'data' => $data], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if ($value === false) {
            return;
        }
        $exists = $db->fetchRow($db->select('name')->from('table.options')->where('name = ?', $key)->limit(1));
        if (is_array($exists)) {
            $db->query($db->update('table.options')->rows(['value' => $value])->where('name = ?', $key));
            return;
        }
        $db->query($db->insert('table.options')->rows(['name' => $key, 'user' => 0, 'value' => $value]));
    } catch (\Throwable $e) {
        return;
    }
}

function liuliGithubHttpGet(string $url, array $headers): ?string {
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        if ($ch === false) {
            return null;
        }
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_TIMEOUT => 4,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_FOLLOWLOCATION => false
        ]);
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return $status >= 200 && $status < 300 && is_string($body) ? $body : null;
    }

    if (!ini_get('allow_url_fopen')) {
        return null;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => implode("\r\n", $headers),
            'timeout' => 4,
            'ignore_errors' => false
        ]
    ]);
    $body = @file_get_contents($url, false, $context);
    return is_string($body) && $body !== '' ? $body : null;
}

function liuliGithubApiFetch(string $owner, string $repo): ?array {
    $headers = [
        'Accept: application/vnd.github+json',
        'User-Agent: Liuli-Typecho-Theme',
        'X-GitHub-Api-Version: 2022-11-28'
    ];
    $token = trim((string) liuliOption('githubToken', ''));
    if ($token !== '') {
        $headers[] = 'Authorization: Bearer ' . $token;
    }

    $url = 'https://api.github.com/repos/' . rawurlencode($owner) . '/' . rawurlencode($repo);
    $body = liuliGithubHttpGet($url, $headers);
    if ($body === null) {
        return null;
    }

    $data = json_decode($body, true);
    if (!is_array($data) || empty($data['full_name']) || isset($data['message'])) {
        return null;
    }
    return $data;
}

function liuliGithubRepoData(string $owner, string $repo): ?array {
    $key = liuliGithubCacheKey($owner, $repo);
    $cached = liuliGithubCacheGet($key);
    if ($cached !== null) {
        return $cached['data'];
    }

    $data = liuliGithubApiFetch($owner, $repo);
    if ($data === null) {
        liuliGithubCacheSet($key, null, 600);
        return null;
    }

    $normalized = [
        'full_name' => (string) ($data['full_name'] ?? ($owner . '/' . $repo)),
        'description' => trim((string) ($data['description'] ?? '')),
        'language' => trim((string) ($data['language'] ?? '')),
        'stargazers_count' => (int) ($data['stargazers_count'] ?? 0),
        'forks_count' => (int) ($data['forks_count'] ?? 0),
        'pushed_at' => (string) ($data['pushed_at'] ?? ($data['updated_at'] ?? ''))
    ];
    liuliGithubCacheSet($key, $normalized, 21600);

    return $normalized;
}

function liuliGithubFormatCount(int $count): string {
    $count = max(0, $count);
    if ($count >= 1000000) {
        return rtrim(rtrim(number_format($count / 1000000, 1, '.', ''), '0'), '.') . 'm';
    }
    if ($count >= 1000) {
        return rtrim(rtrim(number_format($count / 1000, 1, '.', ''), '0'), '.') . 'k';
    }
    return (string) $count;
}

function liuliGithubRelativeTime(string $datetime): string {
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return '';
    }

    $diff = time() - $timestamp;
    if ($diff >= 86400 * 365) {
        return date('Y-m-d', $timestamp) . ' 更新';
    }
    if ($diff >= 86400 * 30) {
        return max(1, (int) floor($diff / (86400 * 30))) . ' 个月前更新';
    }
    if ($diff >= 86400) {
        return max(1, (int) floor($diff / 86400)) . ' 天前更新';
    }
    if ($diff >= 3600) {
        return max(1, (int) floor($diff / 3600)) . ' 小时前更新';
    }
    if ($diff >= 60) {
        return max(1, (int) floor($diff / 60)) . ' 分钟前更新';
    }
    return '刚刚更新';
}

function liuliGithubCardMetaHtml(array $data): string {
    $items = '';
    $language = trim((string) ($data['language'] ?? ''));
    if ($language !== '') {
        $items .= '<span class="ll-gh-stat"><span class="ll-gh-dot" aria-hidden="true"></span>' . liuliEscape($language) . '</span>';
    }

    $starIcon = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2L12 17.3 6.4 20.2l1.1-6.2L3 9.6l6.2-.9L12 3Z"/></svg>';
    $forkIcon = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="5" r="2.2"/><circle cx="18" cy="5" r="2.2"/><circle cx="12" cy="19" r="2.2"/><path d="M7.6 6.8 11 16.9M16.4 6.8 13 16.9"/></svg>';
    $items .= '<span class="ll-gh-stat" title="Stars">' . $starIcon . liuliEscape(liuliGithubFormatCount((int) ($data['stargazers_count'] ?? 0))) . '</span>';
    $items .= '<span class="ll-gh-stat" title="Forks">' . $forkIcon . liuliEscape(liuliGithubFormatCount((int) ($data['forks_count'] ?? 0))) . '</span>';

    $updated = liuliGithubRelativeTime((string) ($data['pushed_at'] ?? ''));
    if ($updated !== '') {
        $items .= '<span class="ll-gh-updated">' . liuliEscape($updated) . '</span>';
    }

    return '<span class="ll-gh-meta">' . $items . '</span>';
}

function liuliRenderGithubCard(string $url): string {
    $repo = liuliParseGithubRepoUrl($url);
    if ($repo === null) {
        return '';
    }

    $owner = $repo['owner'];
    $name = $repo['repo'];
    $data = liuliGithubRepoData($owner, $name);
    if ($data !== null && strpos((string) $data['full_name'], '/') !== false) {
        [$owner, $name] = explode('/', (string) $data['full_name'], 2);
    }

    $description = $data !== null ? trim((string) $data['description']) : '';
    if ($description === '') {
        $description = '在 GitHub 上查看该项目';
    }
    if (function_exists('mb_substr') && mb_strlen($description, 'UTF-8') > 180) {
        $description = mb_substr($description, 0, 180, 'UTF-8') . '…';
    }

    $badge = $data !== null ? '公开仓库' : 'GitHub';
    $githubIcon = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .5C5.73.5.63 5.6.63 11.88c0 5.03 3.26 9.29 7.79 10.79.57.1.78-.25.78-.55 0-.27-.01-1.17-.02-2.12-3.17.69-3.84-1.34-3.84-1.34-.52-1.31-1.27-1.66-1.27-1.66-1.03-.71.08-.69.08-.69 1.14.08 1.75 1.17 1.75 1.17 1.02 1.75 2.67 1.24 3.32.95.1-.74.4-1.24.72-1.53-2.53-.29-5.2-1.27-5.2-5.64 0-1.25.45-2.27 1.17-3.07-.12-.29-.51-1.45.11-3.02 0 0 .96-.31 3.14 1.17a10.9 10.9 0 0 1 5.72 0c2.18-1.48 3.14-1.17 3.14-1.17.62 1.57.23 2.73.11 3.02.73.8 1.17 1.82 1.17 3.07 0 4.38-2.68 5.34-5.22 5.63.41.35.77 1.05.77 2.12 0 1.53-.01 2.77-.01 3.15 0 .3.2.66.79.55a11.38 11.38 0 0 0 7.78-10.79C23.37 5.6 18.27.5 12 .5Z"/></svg>';
    $arrowIcon = '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7M9 7h8v8"/></svg>';

    ob_start();
    ?>
<a class="ll-gh-card" href="<?php echo liuliEscape($repo['url']); ?>" target="_blank" rel="noopener noreferrer nofollow" aria-label="<?php echo liuliEscape($owner . ' / ' . $name . ' GitHub 项目'); ?>">
    <span class="ll-gh-icon" aria-hidden="true"><?php echo $githubIcon; ?></span>
    <span class="ll-gh-main">
        <span class="ll-gh-title-row">
            <span class="ll-gh-repo"><span class="ll-gh-owner"><?php echo liuliEscape($owner); ?></span><span class="ll-gh-slash">/</span><?php echo liuliEscape($name); ?></span>
            <span class="ll-gh-badge"><?php echo liuliEscape($badge); ?></span>
        </span>
        <span class="ll-gh-desc"><?php echo liuliEscape($description); ?></span>
        <?php echo $data !== null ? liuliGithubCardMetaHtml($data) : ''; ?>
    </span>
    <span class="ll-gh-go" aria-hidden="true"><?php echo $arrowIcon; ?></span>
</a>
    <?php
    return trim((string) ob_get_clean());
}

function liuliRenderGithubShortcodes(string $html): string {
    if (stripos($html, '[github') === false) {
        return $html;
    }

    $quote = '(?:"|\'|&quot;|&#0*34;|&#x0*22;)?';
    $urlPattern = '(https?:\/\/[^\s"\'\]&<]+)';
    $attribute = '\[github\s+url=' . $quote . $urlPattern . $quote . '\s*\]';

    $html = (string) preg_replace_callback(
        '/<p>\s*' . $attribute . '\s*<\/p>/i',
        static function (array $matches): string {
            return liuliRenderGithubCard($matches[1]);
        },
        $html
    );

    return (string) preg_replace_callback(
        '/' . $attribute . '/i',
        static function (array $matches): string {
            return liuliRenderGithubCard($matches[1]);
        },
        $html
    );
}

function liuliRenderPostContent($archive): string {
    $data = liuliRenderPostContentData($archive, false);
    return $data['content'];
}

function liuliRenderPostContentWithToc($archive): array {
    return liuliRenderPostContentData($archive, true);
}

function liuliRenderPostContentData($archive, bool $withToc = false): array {
    ob_start();
    $archive->content();
    $html = (string) ob_get_clean();

    return liuliPreparePostContentData($html, $withToc);
}

function liuliPreparePostContent(string $html): string {
    $data = liuliPreparePostContentData($html, false);
    return $data['content'];
}

function liuliPreparePostContentData(string $html, bool $withToc = false): array {
    $html = liuliRenderGithubShortcodes($html);
    $buildToc = $withToc && liuliTocEnabled();
    $applyLazyLoad = liuliLazyLoadEnabled();

    if (!$buildToc && !$applyLazyLoad) {
        return ['content' => $html, 'toc' => '', 'count' => 0];
    }

    if (!class_exists('DOMDocument')) {
        $tocHtml = '';
        $tocCount = 0;
        if ($buildToc) {
            $tocResult = liuliApplyTocFallback($html);
            $html = $tocResult['content'];
            $tocHtml = $tocResult['toc'];
            $tocCount = $tocResult['count'];
        }
        if ($applyLazyLoad) {
            $html = liuliApplyNativeLazyLoad($html);
        }

        return ['content' => $html, 'toc' => $tocHtml, 'count' => $tocCount];
    }

    $document = new \DOMDocument('1.0', 'UTF-8');
    $previousErrors = libxml_use_internal_errors(true);
    $loaded = $document->loadHTML(
        '<?xml encoding="UTF-8"><div id="liuli-content-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previousErrors);

    if (!$loaded) {
        return ['content' => $html, 'toc' => '', 'count' => 0];
    }

    $root = $document->getElementById('liuli-content-root');
    if (!$root) {
        return ['content' => $html, 'toc' => '', 'count' => 0];
    }

    $tocHtml = '';
    $tocCount = 0;
    if ($buildToc) {
        $tocResult = liuliBuildTocFromDom($root);
        $tocHtml = $tocResult['toc'];
        $tocCount = $tocResult['count'];
    }

    if ($applyLazyLoad) {
        liuliApplyLazyLoadToDom($root);
    }

    $result = '';
    foreach ($root->childNodes as $child) {
        $result .= $document->saveHTML($child);
    }

    return ['content' => $result, 'toc' => $tocHtml, 'count' => $tocCount];
}

function liuliBuildTocFromDom(\DOMElement $root): array {
    $maxDepth = liuliTocMaxDepth();
    $usedIds = [];

    foreach ($root->getElementsByTagName('*') as $element) {
        if ($element instanceof \DOMElement && $element->hasAttribute('id')) {
            $existingId = $element->getAttribute('id');
            if ($existingId !== '') {
                $usedIds[$existingId] = true;
            }
        }
    }

    $headings = [];
    foreach ($root->getElementsByTagName('*') as $element) {
        if (!($element instanceof \DOMElement)) {
            continue;
        }

        $tag = strtolower($element->tagName);
        if (!in_array($tag, ['h2', 'h3', 'h4'], true)) {
            continue;
        }

        $level = (int) substr($tag, 1);
        if ($level > $maxDepth) {
            continue;
        }

        if (liuliTocShouldSkipHeading($element, $root)) {
            continue;
        }

        $text = trim((string) preg_replace('/\s+/u', ' ', $element->textContent));
        if ($text === '') {
            continue;
        }

        $id = trim($element->getAttribute('id'));
        if ($id === '') {
            $id = liuliGenerateHeadingId($text, $usedIds);
            $element->setAttribute('id', $id);
        } else {
            $usedIds[$id] = true;
        }

        $headings[] = [
            'level' => $level,
            'id' => $id,
            'text' => $text
        ];
    }

    return [
        'toc' => liuliRenderTocList($headings),
        'count' => count($headings)
    ];
}

function liuliTocShouldSkipHeading(\DOMElement $heading, \DOMElement $root): bool {
    $node = $heading;
    while ($node && $node !== $root) {
        if ($node instanceof \DOMElement) {
            if ($node->hasAttribute('data-no-toc') || $node->hasAttribute('data-toc-ignore')) {
                return true;
            }

            $class = ' ' . preg_replace('/\s+/', ' ', trim($node->getAttribute('class'))) . ' ';
            if (strpos($class, ' no-toc ') !== false || strpos($class, ' liuli-no-toc ') !== false) {
                return true;
            }
        }
        $node = $node->parentNode;
    }

    return false;
}

function liuliGenerateHeadingId(string $text, array &$usedIds): string {
    $slug = function_exists('mb_strtolower') ? mb_strtolower($text, 'UTF-8') : strtolower($text);
    $slug = (string) preg_replace('/[^\p{L}\p{N}]+/u', '-', $slug);
    $slug = trim($slug, '-');
    if ($slug === '') {
        $slug = 'section';
    }
    $slug = function_exists('mb_substr') ? mb_substr($slug, 0, 48, 'UTF-8') : substr($slug, 0, 48);
    $slug = trim($slug, '-');
    if ($slug === '') {
        $slug = 'section';
    }

    $base = 'sec-' . $slug;
    $id = $base;
    $index = 2;
    while (isset($usedIds[$id])) {
        $id = $base . '-' . $index;
        $index++;
    }
    $usedIds[$id] = true;

    return $id;
}

function liuliRenderTocList(array $headings): string {
    if (!$headings) {
        return '';
    }

    $html = '<ol class="liuli-toc-list">';

    foreach ($headings as $heading) {
        $level = max(2, min(4, (int) $heading['level']));
        $html .= '<li class="liuli-toc-item liuli-toc-level-' . $level . '">';
        $html .= '<a class="liuli-toc-link" href="#' . liuliEscape(rawurlencode((string) $heading['id'])) . '">' . liuliEscape((string) $heading['text']) . '</a>';
        $html .= '</li>';
    }

    return $html . '</ol>';
}

function liuliApplyTocFallback(string $html): array {
    $maxDepth = liuliTocMaxDepth();
    $headings = [];
    $usedIds = [];

    if (preg_match_all('/\sid\s*=\s*(["\'])(.*?)\1/is', $html, $idMatches)) {
        foreach ($idMatches[2] as $existingId) {
            $decodedId = html_entity_decode((string) $existingId, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($decodedId !== '') {
                $usedIds[$decodedId] = true;
            }
        }
    }

    $pattern = '/<h([2-4])(\s[^>]*)?>(.*?)<\/h\1>/is';
    $content = (string) preg_replace_callback($pattern, function ($matches) use ($maxDepth, &$headings, &$usedIds) {
        $level = (int) $matches[1];
        $attributes = (string) ($matches[2] ?? '');
        $inner = (string) ($matches[3] ?? '');

        $skipHeading = (bool) preg_match('/\b(?:data-no-toc|data-toc-ignore)\b/i', $attributes);
        if (!$skipHeading && preg_match('/\bclass\s*=\s*(["\'])(.*?)\1/is', $attributes, $classMatch)) {
            $class = ' ' . preg_replace('/\s+/', ' ', trim((string) $classMatch[2])) . ' ';
            $skipHeading = strpos($class, ' no-toc ') !== false || strpos($class, ' liuli-no-toc ') !== false;
        }

        if ($level > $maxDepth || $skipHeading) {
            return $matches[0];
        }

        $text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($inner), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
        if ($text === '') {
            return $matches[0];
        }

        $id = '';
        if (preg_match('/\bid\s*=\s*(["\'])(.*?)\1/is', $attributes, $idMatch)) {
            $id = trim(html_entity_decode((string) $idMatch[2], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        if ($id === '') {
            $id = liuliGenerateHeadingId($text, $usedIds);
            $attributes .= ' id="' . liuliEscape($id) . '"';
            $result = '<h' . $level . $attributes . '>' . $inner . '</h' . $level . '>';
        } else {
            $usedIds[$id] = true;
            $result = $matches[0];
        }

        $headings[] = [
            'level' => $level,
            'id' => $id,
            'text' => $text
        ];

        return $result;
    }, $html);

    return [
        'content' => $content,
        'toc' => liuliRenderTocList($headings),
        'count' => count($headings)
    ];
}

function liuliApplyLazyLoadToDom(\DOMElement $root): void {
    foreach (['img', 'iframe'] as $tag) {
        foreach ($root->getElementsByTagName($tag) as $node) {
            if ($node->hasAttribute('data-no-lazy')) {
                continue;
            }

            if (!$node->hasAttribute('loading')) {
                $node->setAttribute('loading', 'lazy');
            }
            if ($tag === 'img' && !$node->hasAttribute('decoding')) {
                $node->setAttribute('decoding', 'async');
            }

            $classes = preg_split('/\s+/u', trim($node->getAttribute('class')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            if (!in_array('liuli-lazy-media', $classes, true)) {
                $classes[] = 'liuli-lazy-media';
                $node->setAttribute('class', implode(' ', $classes));
            }
        }
    }
}

function liuliApplyNativeLazyLoad(string $html): string {
    if ($html === '' || !class_exists('DOMDocument')) {
        return $html;
    }

    $document = new \DOMDocument('1.0', 'UTF-8');
    $previousErrors = libxml_use_internal_errors(true);
    $loaded = $document->loadHTML(
        '<?xml encoding="UTF-8"><div id="liuli-content-root">' . $html . '</div>',
        LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
    );
    libxml_clear_errors();
    libxml_use_internal_errors($previousErrors);

    if (!$loaded) {
        return $html;
    }

    $root = $document->getElementById('liuli-content-root');
    if (!$root) {
        return $html;
    }

    liuliApplyLazyLoadToDom($root);

    $result = '';
    foreach ($root->childNodes as $child) {
        $result .= $document->saveHTML($child);
    }

    return $result;
}

function liuliApplyCommentPagination(): void {
    $options = \Typecho\Widget::widget('Widget_Options');
    if ((string) ($options->commentPaginationEnabled ?: 'on') !== 'on') {
        return;
    }

    $size = (int) ($options->commentPaginationSize ?: 20);
    $size = max(5, min(50, $size));
    $display = (string) ($options->commentPaginationDisplay ?: 'last');

    $options->commentsPageBreak = 1;
    $options->commentsPageSize = $size;
    $options->commentsPageDisplay = $display === 'first' ? 'first' : 'last';
}

function liuliLinkify($html) {
    return preg_replace_callback(
        '~(?<!["\'>=])(https?://[^\s<]+)~i',
        function ($matches) {
            $url = rtrim($matches[1], '.,;:!?)]}');
            $tail = substr($matches[1], strlen($url));
            $safeUrl = liuliUrl($url);
            return '<a href="' . $safeUrl . '" target="_blank" rel="noopener noreferrer nofollow">' . liuliEscape($url) . '</a>' . liuliEscape($tail);
        },
        $html
    );
}

function liuliCaptchaMode(): string {
    $options = \Typecho\Widget::widget('Widget_Options');
    $mode = (string) ($options->commentCaptchaMode ?: 'off');

    return in_array($mode, ['off', 'turnstile', 'local'], true) ? $mode : 'off';
}

function liuliCommentCaptchaRequired($archive = null): bool {
    if (\Widget\User::alloc()->hasLogin()) {
        return false;
    }

    if ($archive && method_exists($archive, 'allow') && !$archive->allow('comment')) {
        return false;
    }

    return liuliCaptchaMode() !== 'off';
}

function liuliCaptchaSecret(): string {
    $options = \Typecho\Widget::widget('Widget_Options');
    return defined('__TYPECHO_SECURE_KEY__') ? __TYPECHO_SECURE_KEY__ : (string) $options->title;
}

function liuliCaptchaSign(string $payload): string {
    return hash_hmac('sha256', $payload, liuliCaptchaSecret());
}

function liuliLocalCaptchaChallenge(): array {
    $left = random_int(2, 9);
    $right = random_int(2, 9);
    $expires = time() + 600;
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    $payload = implode('|', [$left, $right, $expires, hash('sha256', $ip)]);
    $token = base64_encode($payload . '|' . liuliCaptchaSign($payload));

    return [$left, $right, $token];
}

function liuliVerifyLocalCaptchaToken(string $token, int $answer): bool {
    $decoded = base64_decode($token, true);
    if ($decoded === false) {
        return false;
    }

    $parts = explode('|', $decoded);
    if (count($parts) !== 5) {
        return false;
    }

    [$left, $right, $expires, $ipHash, $signature] = $parts;
    $payload = implode('|', [$left, $right, $expires, $ipHash]);
    if (!hash_equals(liuliCaptchaSign($payload), $signature)) {
        return false;
    }

    if ((int) $expires < time()) {
        return false;
    }

    $currentIpHash = hash('sha256', $_SERVER['REMOTE_ADDR'] ?? '');
    if (!hash_equals($currentIpHash, $ipHash)) {
        return false;
    }

    return ((int) $left + (int) $right) === $answer;
}

function liuliRenderCommentCaptcha($archive): void {
    if (!liuliCommentCaptchaRequired($archive)) {
        return;
    }

    $mode = liuliCaptchaMode();
    $options = \Typecho\Widget::widget('Widget_Options');
    ?>
    <div class="liuli-captcha">
        <label>
            <?php _e('验证'); ?> <span class="ll-required">*</span>
        </label>

        <?php if ($mode === 'turnstile'): ?>
            <?php if ($options->turnstileSiteKey): ?>
                <div class="cf-turnstile" data-sitekey="<?php echo liuliEscape($options->turnstileSiteKey); ?>" data-theme="auto"></div>
            <?php else: ?>
                <p class="ll-form-hint ll-form-hint--error"><?php _e('Turnstile Site Key 尚未配置。'); ?></p>
            <?php endif; ?>
        <?php elseif ($mode === 'local'): ?>
            <?php [$left, $right, $token] = liuliLocalCaptchaChallenge(); ?>
            <div class="ll-captcha-row" data-liuli-captcha-mode="local">
                <span class="ll-captcha-question" data-liuli-local-question>
                    <?php echo liuliEscape($left . ' + ' . $right . ' ='); ?>
                </span>
                <input type="hidden" name="liuli_local_captcha_token" value="<?php echo liuliEscape($token); ?>" />
                <input
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    name="liuli_local_captcha"
                    class="ll-input ll-captcha-input"
                    autocomplete="off"
                    required
                />
            </div>
        <?php endif; ?>
    </div>
    <?php
}

function liuliCommentCaptchaFooter($archive): void {
    if (!liuliCommentCaptchaRequired($archive) || liuliCaptchaMode() !== 'turnstile') {
        return;
    }

    $options = \Typecho\Widget::widget('Widget_Options');
    if (!$options->turnstileSiteKey) {
        return;
    }

    echo '<script>window.liuliTurnstileLoaded=function(){if(window.LiuliTheme&&typeof window.LiuliTheme.initTurnstile==="function"){window.LiuliTheme.initTurnstile(document);}};</script>' . PHP_EOL;
    echo '<script src="https://challenges.cloudflare.com/turnstile/v0/api.js?onload=liuliTurnstileLoaded&amp;render=explicit" async defer data-liuli-turnstile-api="true"></script>' . PHP_EOL;
}

function liuliCommentFormErrorMessages(): array {
    return [
        'captcha_empty' => _t('请先完成算术验证码。'),
        'captcha_wrong' => _t('验证码答案不正确，请重新计算后再提交。'),
        'turnstile_config' => _t('人机验证尚未正确配置，请联系站长。'),
        'turnstile_empty' => _t('请先完成人机验证。'),
        'turnstile_failed' => _t('人机验证失败，请重试。')
    ];
}

/**
 * 校验失败时不做整页报错：回到评论表单并显示行内提示。
 */
function liuliCommentFormErrorRedirect(string $code): void {
    \Typecho\Cookie::set('ll_comment_error', $code, 0);

    // 核心只在 filter 抛出异常时才写入正文 Cookie；这里提前跳转，需要自己保存草稿。
    $draft = isset($_POST['text']) ? (string) $_POST['text'] : '';
    if ($draft !== '') {
        \Typecho\Cookie::set('__typecho_remember_text', $draft, 0);
    }

    $options = \Typecho\Widget::widget('Widget_Options');
    $target = (string) $options->siteUrl;
    $referer = (string) \Typecho\Request::getInstance()->getReferer();

    if ($referer !== '') {
        $parts = parse_url($referer);
        $siteHost = (string) parse_url((string) $options->siteUrl, PHP_URL_HOST);
        if (
            !empty($parts['host'])
            && !empty($parts['scheme'])
            && in_array(strtolower($parts['scheme']), ['http', 'https'], true)
            && strcasecmp($parts['host'], $siteHost) === 0
        ) {
            $target = $referer;
        }
    }

    $hashPos = strpos($target, '#');
    if ($hashPos !== false) {
        $target = substr($target, 0, $hashPos);
    }

    \Typecho\Response::getInstance()
        ->setStatus(302)
        ->setHeader('Location', $target . '#comment-form')
        ->respond();
}

/**
 * 读取并消费一次性的评论表单错误码，返回可展示的提示文本。
 */
function liuliCommentFormErrorNotice(): string {
    $code = (string) \Typecho\Cookie::get('ll_comment_error', '');
    if ($code === '') {
        return '';
    }

    \Typecho\Cookie::delete('ll_comment_error');

    $messages = liuliCommentFormErrorMessages();
    return $messages[$code] ?? '';
}

/**
 * 评论提交失败后回填正文。Typecho 核心会把正文写进 __typecho_remember_text，
 * 但 Archive::remember() 只放行 author/mail/url，这里补上正文的读取。
 */
function liuliCommentRememberText(): string {
    $text = (string) \Typecho\Cookie::get('__typecho_remember_text', '');
    if ($text !== '') {
        \Typecho\Cookie::delete('__typecho_remember_text');
    }

    return $text;
}

function liuliVerifyCommentCaptcha($comment, $content = null) {
    if (!liuliCommentCaptchaRequired($content)) {
        return $comment;
    }

    $mode = liuliCaptchaMode();
    if ($mode === 'local') {
        $input = trim((string) ($_POST['liuli_local_captcha'] ?? ''));
        $token = trim((string) ($_POST['liuli_local_captcha_token'] ?? ''));

        if ($input === '') {
            liuliCommentFormErrorRedirect('captcha_empty');
            return $comment;
        }

        if (!ctype_digit($input) || !liuliVerifyLocalCaptchaToken($token, (int) $input)) {
            liuliCommentFormErrorRedirect('captcha_wrong');
            return $comment;
        }

        return $comment;
    }

    if ($mode === 'turnstile') {
        $options = \Typecho\Widget::widget('Widget_Options');
        $secret = trim((string) $options->turnstileSecretKey);
        $token = trim((string) ($_POST['cf-turnstile-response'] ?? ''));

        if ($secret === '') {
            liuliCommentFormErrorRedirect('turnstile_config');
            return $comment;
        }

        if ($token === '') {
            liuliCommentFormErrorRedirect('turnstile_empty');
            return $comment;
        }

        if (!liuliVerifyTurnstileToken($secret, $token)) {
            liuliCommentFormErrorRedirect('turnstile_failed');
            return $comment;
        }
    }

    return $comment;
}

function liuliVerifyTurnstileToken(string $secret, string $token): bool {
    $params = [
        'secret' => $secret,
        'response' => $token,
        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? ''
    ];
    $payload = http_build_query($params);
    $endpoint = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    if (function_exists('curl_init')) {
        $ch = curl_init($endpoint);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8
        ]);
        $response = curl_exec($ch);
        curl_close($ch);
    } else {
        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'timeout' => 8
            ]
        ]);

        $response = @file_get_contents($endpoint, false, $context);
    }
    if ($response === false) {
        return false;
    }

    $data = json_decode($response, true);
    return is_array($data) && !empty($data['success']);
}

function liuliDefaultOwnerMailTemplate(): string {
    return <<<HTML
<p>文章 <strong>{title}</strong> 收到新的评论。</p>
<p><strong>评论者：</strong>{author} ({mail})</p>
<p><strong>状态：</strong>{status}</p>
<blockquote>{text}</blockquote>
<p><a href="{permalink}">查看评论</a></p>
HTML;
}

function liuliDefaultVisitorMailTemplate(): string {
    return <<<HTML
<p>您在 <strong>{title}</strong> 的评论有新的回复。</p>
<p><strong>{author}</strong> 回复：</p>
<blockquote>{text}</blockquote>
<p><strong>您原来的评论：</strong></p>
<blockquote>{parent_text}</blockquote>
<p><a href="{permalink}">查看回复</a></p>
HTML;
}

function liuliMailEnabled(): bool {
    $options = \Typecho\Widget::widget('Widget_Options');
    return (string) ($options->commentMailEnabled ?: 'off') === 'on';
}

function liuliHandleCommentMailNotification($commentWidget): void {
    if (!liuliMailEnabled()) {
        return;
    }

    try {
        $comment = liuliMailCurrentComment($commentWidget);
        if (!$comment || ($comment['type'] ?? 'comment') !== 'comment') {
            return;
        }

        liuliSendCommentNotifications($comment, 'created');
    } catch (\Throwable $e) {
        liuliMailLog('error', 'comment notification failed: ' . $e->getMessage());
    }
}

function liuliHandleCommentStatusMailNotification($comment, $widget, $status): void {
    if (!liuliMailEnabled() || !is_array($comment)) {
        return;
    }

    try {
        if (($comment['status'] ?? '') === $status || ($comment['type'] ?? 'comment') !== 'comment') {
            return;
        }

        $comment['status'] = $status;
        liuliSendCommentNotifications($comment, 'status');
    } catch (\Throwable $e) {
        liuliMailLog('error', 'comment status notification failed: ' . $e->getMessage());
    }
}

function liuliMailCurrentComment($widget): ?array {
    if (!$widget || empty($widget->coid)) {
        return null;
    }

    $db = \Typecho\Db::get();
    $comment = $db->fetchRow($db->select()->from('table.comments')->where('coid = ?', $widget->coid)->limit(1));
    return is_array($comment) ? $comment : null;
}

function liuliSendCommentNotifications(array $comment, string $event): void {
    $options = \Typecho\Widget::widget('Widget_Options');
    $content = liuliMailContent((int) ($comment['cid'] ?? 0));
    if (!$content) {
        liuliMailLog('warning', 'skip mail: content not found for comment #' . ($comment['coid'] ?? 'unknown'));
        return;
    }

    $parent = !empty($comment['parent']) ? liuliMailComment((int) $comment['parent']) : null;
    $context = liuliMailContext($comment, $content, $parent);

    if ((string) ($options->commentMailNotifyOwner ?: 'on') === 'on' && liuliOwnerStatusAllowed((string) ($comment['status'] ?? ''))) {
        $owner = liuliMailOwner($content);
        if ($owner && !empty($owner['mail']) && liuliShouldSendSelfMail($comment, $owner)) {
            liuliSendTemplateMail(
                $owner['mail'],
                $owner['name'] ?: $options->title,
                (string) ($options->commentMailOwnerSubject ?: '[{title}] 一文有新的评论'),
                (string) ($options->commentMailOwnerTemplate ?: liuliDefaultOwnerMailTemplate()),
                $context,
                'owner'
            );
        }
    }

    if ((string) ($options->commentMailNotifyReplied ?: 'on') === 'on' && ($comment['status'] ?? '') === 'approved' && $parent) {
        $recipient = [
            'mail' => $parent['mail'] ?? '',
            'name' => $parent['author'] ?? ''
        ];

        if (!empty($recipient['mail']) && liuliShouldSendSelfMail($comment, $recipient, $parent)) {
            liuliSendTemplateMail(
                $recipient['mail'],
                $recipient['name'] ?: $parent['author'],
                (string) ($options->commentMailVisitorSubject ?: '您在 [{title}] 的评论有新的回复'),
                (string) ($options->commentMailVisitorTemplate ?: liuliDefaultVisitorMailTemplate()),
                $context,
                'visitor'
            );
        }
    }
}

function liuliOwnerStatusAllowed(string $status): bool {
    $options = \Typecho\Widget::widget('Widget_Options');
    $allowed = $options->commentMailOwnerStatuses;
    if (!is_array($allowed)) {
        $allowed = $allowed ? [$allowed] : ['approved', 'waiting'];
    }

    if (in_array('none', $allowed, true)) {
        return false;
    }

    return in_array($status, $allowed, true);
}

function liuliShouldSendSelfMail(array $comment, array $recipient, ?array $parent = null): bool {
    $options = \Typecho\Widget::widget('Widget_Options');
    if ((string) ($options->commentMailNotifySelf ?: 'off') === 'on') {
        return true;
    }

    $commentMail = strtolower(trim((string) ($comment['mail'] ?? '')));
    $recipientMail = strtolower(trim((string) ($recipient['mail'] ?? '')));
    if ($commentMail !== '' && $recipientMail !== '' && $commentMail === $recipientMail) {
        return false;
    }

    if (!empty($comment['authorId']) && !empty($recipient['uid']) && (int) $comment['authorId'] === (int) $recipient['uid']) {
        return false;
    }

    if ($parent && !empty($comment['authorId']) && !empty($parent['authorId']) && (int) $comment['authorId'] === (int) $parent['authorId']) {
        return false;
    }

    return true;
}

function liuliSendTemplateMail(string $toEmail, string $toName, string $subjectTemplate, string $bodyTemplate, array $context, string $target): void {
    $toEmail = trim($toEmail);
    if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
        liuliMailLog('warning', 'skip invalid recipient for ' . $target . ': ' . $toEmail);
        return;
    }

    $subject = liuliRenderMailTemplate($subjectTemplate, $context, false);
    $body = liuliRenderMailTemplate($bodyTemplate, $context, true);
    liuliSmtpSend($toEmail, $toName, $subject, $body);
    liuliMailLog('info', 'sent ' . $target . ' mail to ' . $toEmail . ' for comment #' . ($context['coid'] ?? 'unknown'));
}

function liuliMailContent(int $cid): ?array {
    if ($cid <= 0) {
        return null;
    }

    $db = \Typecho\Db::get();
    $content = $db->fetchRow($db->select()->from('table.contents')->where('cid = ?', $cid)->limit(1));
    return is_array($content) ? $content : null;
}

function liuliMailComment(int $coid): ?array {
    if ($coid <= 0) {
        return null;
    }

    $db = \Typecho\Db::get();
    $comment = $db->fetchRow($db->select()->from('table.comments')->where('coid = ?', $coid)->limit(1));
    return is_array($comment) ? $comment : null;
}

function liuliMailOwner(array $content): ?array {
    $ownerId = (int) ($content['authorId'] ?? 0);
    if ($ownerId <= 0) {
        return null;
    }

    $db = \Typecho\Db::get();
    $user = $db->fetchRow($db->select('screenName', 'name', 'mail')->from('table.users')->where('uid = ?', $ownerId)->limit(1));
    if (!is_array($user)) {
        return null;
    }

    return [
        'uid' => $ownerId,
        'name' => $user['screenName'] ?: $user['name'],
        'mail' => $user['mail']
    ];
}

function liuliMailContext(array $comment, array $content, ?array $parent = null): array {
    $options = \Typecho\Widget::widget('Widget_Options');
    $title = (string) ($content['title'] ?? '');
    $permalink = liuliContentPermalink($content);
    $coid = (int) ($comment['coid'] ?? 0);

    return [
        'site' => (string) $options->title,
        'title' => $title,
        'author' => (string) ($comment['author'] ?? ''),
        'mail' => (string) ($comment['mail'] ?? ''),
        'status' => liuliMailStatusLabel((string) ($comment['status'] ?? '')),
        'text' => liuliMailPlainText((string) ($comment['text'] ?? '')),
        'permalink' => $permalink . ($coid > 0 ? '#comment-' . $coid : ''),
        'parent_author' => (string) ($parent['author'] ?? ''),
        'parent_text' => liuliMailPlainText((string) ($parent['text'] ?? '')),
        'time' => date('Y-m-d H:i:s', (int) ($comment['created'] ?? time())),
        'coid' => (string) $coid
    ];
}

function liuliMailStatusLabel(string $status): string {
    $labels = [
        'approved' => '已通过',
        'waiting' => '待审核',
        'spam' => '垃圾评论'
    ];

    return $labels[$status] ?? $status;
}

function liuliMailPlainText(string $text): string {
    $text = strip_tags($text);
    $text = preg_replace('/\s+/u', ' ', $text);
    return trim((string) $text);
}

function liuliRenderMailTemplate(string $template, array $context, bool $html): string {
    $replace = [];
    foreach ($context as $key => $value) {
        $replace['{' . $key . '}'] = $html
            ? nl2br(liuliEscape($value))
            : trim(strip_tags((string) $value));
    }

    return strtr($template, $replace);
}

function liuliContentPermalink(array $content): string {
    $options = \Typecho\Widget::widget('Widget_Options');
    $type = (string) ($content['type'] ?? 'post');
    $slug = (string) ($content['slug'] ?? '');
    $cid = (int) ($content['cid'] ?? 0);
    $created = (int) ($content['created'] ?? time());
    $date = getdate($created);
    $params = [
        'cid' => $cid,
        'slug' => $slug !== '' ? rawurlencode($slug) : (string) $cid,
        'directory' => '',
        'year' => (string) $date['year'],
        'month' => str_pad((string) $date['mon'], 2, '0', STR_PAD_LEFT),
        'day' => str_pad((string) $date['mday'], 2, '0', STR_PAD_LEFT)
    ];

    $path = \Typecho\Router::url($type, $params);
    if ($path !== '#') {
        return \Typecho\Common::url($path, $options->index);
    }

    if ($type === 'page' && $slug !== '') {
        return rtrim((string) $options->siteUrl, '/') . '/' . rawurlencode($slug) . '.html';
    }

    return rtrim((string) $options->siteUrl, '/') . '/index.php/archives/' . $cid . '/';
}

function liuliSmtpConfig(): array {
    $options = \Typecho\Widget::widget('Widget_Options');
    $host = trim((string) $options->commentMailSmtpHost);
    $port = (int) ($options->commentMailSmtpPort ?: 465);
    $secure = (string) ($options->commentMailSmtpSecure ?: 'ssl');
    $auth = (string) ($options->commentMailSmtpAuth ?: 'on') === 'on';
    $fromEmail = trim((string) $options->commentMailFromEmail);
    $fromName = trim((string) ($options->commentMailFromName ?: $options->title));
    $replyTo = trim((string) ($options->commentMailReplyTo ?: $fromEmail));
    $timeout = max(5, min(30, (int) ($options->commentMailTimeout ?: 10)));

    return [
        'host' => $host,
        'port' => $port,
        'secure' => in_array($secure, ['ssl', 'tls', 'none'], true) ? $secure : 'ssl',
        'auth' => $auth,
        'user' => trim((string) $options->commentMailSmtpUser),
        'pass' => (string) $options->commentMailSmtpPass,
        'fromEmail' => $fromEmail,
        'fromName' => $fromName,
        'replyTo' => $replyTo,
        'timeout' => $timeout
    ];
}

function liuliSmtpSend(string $toEmail, string $toName, string $subject, string $html, array $attachments = []): void {
    $config = liuliSmtpConfig();
    if ($config['host'] === '' || $config['fromEmail'] === '' || !filter_var($config['fromEmail'], FILTER_VALIDATE_EMAIL)) {
        throw new \RuntimeException('SMTP host or sender email is not configured');
    }
    if ($config['auth'] && ($config['user'] === '' || $config['pass'] === '')) {
        throw new \RuntimeException('SMTP username or password is not configured');
    }

    $transport = $config['secure'] === 'ssl' ? 'ssl://' : '';
    $socket = @stream_socket_client(
        $transport . $config['host'] . ':' . $config['port'],
        $errno,
        $errstr,
        $config['timeout'],
        STREAM_CLIENT_CONNECT
    );

    if (!$socket) {
        throw new \RuntimeException('SMTP connect failed: ' . $errstr . ' (' . $errno . ')');
    }

    stream_set_timeout($socket, $config['timeout']);

    try {
        liuliSmtpExpect($socket, [220]);
        liuliSmtpCommand($socket, 'EHLO ' . liuliSmtpHostname(), [250]);

        if ($config['secure'] === 'tls') {
            liuliSmtpCommand($socket, 'STARTTLS', [220]);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new \RuntimeException('SMTP STARTTLS negotiation failed');
            }
            liuliSmtpCommand($socket, 'EHLO ' . liuliSmtpHostname(), [250]);
        }

        if ($config['auth']) {
            liuliSmtpCommand($socket, 'AUTH LOGIN', [334]);
            liuliSmtpCommand($socket, base64_encode($config['user']), [334]);
            liuliSmtpCommand($socket, base64_encode($config['pass']), [235]);
        }

        liuliSmtpCommand($socket, 'MAIL FROM:<' . $config['fromEmail'] . '>', [250]);
        liuliSmtpCommand($socket, 'RCPT TO:<' . $toEmail . '>', [250, 251]);
        liuliSmtpCommand($socket, 'DATA', [354]);
        $hasFileAttachment = array_filter($attachments, static function ($attachment) {
            return !empty($attachment['path']);
        });
        if ($hasFileAttachment) {
            liuliSmtpWriteFileMessage($socket, $toEmail, $toName, $subject, $html, $config, $attachments);
        } else {
            liuliSmtpWrite($socket, liuliBuildMailMessage($toEmail, $toName, $subject, $html, $config, $attachments) . "\r\n.");
        }
        liuliSmtpExpect($socket, [250]);
        liuliSmtpCommand($socket, 'QUIT', [221]);
    } finally {
        fclose($socket);
    }
}

function liuliBuildMailMessage(string $toEmail, string $toName, string $subject, string $html, array $config, array $attachments = []): string {
    $headers = [
        'Date: ' . date(DATE_RFC2822),
        'From: ' . liuliMailAddress($config['fromEmail'], $config['fromName']),
        'To: ' . liuliMailAddress($toEmail, $toName),
        'Subject: ' . liuliMailHeaderEncode($subject),
        'MIME-Version: 1.0',
        'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . liuliSmtpHostname() . '>'
    ];

    if (!empty($config['replyTo']) && filter_var($config['replyTo'], FILTER_VALIDATE_EMAIL)) {
        $headers[] = 'Reply-To: ' . liuliMailAddress($config['replyTo'], $config['fromName']);
    }

    if (empty($attachments)) {
        $headers[] = 'Content-Type: text/html; charset=UTF-8';
        $headers[] = 'Content-Transfer-Encoding: base64';
        return implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($html));
    }

    $boundary = '=_liuli_' . bin2hex(random_bytes(12));
    $headers[] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';

    $body = '--' . $boundary . "\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
    $body .= chunk_split(base64_encode($html)) . "\r\n";

    foreach ($attachments as $attachment) {
        $filename = preg_replace('/[^A-Za-z0-9._-]+/', '-', (string) ($attachment['filename'] ?? 'attachment.dat'));
        $filename = trim($filename, '-_') ?: 'attachment.dat';
        $contentType = preg_match('/^[A-Za-z0-9.+-]+\/[A-Za-z0-9.+-]+$/', (string) ($attachment['contentType'] ?? ''))
            ? (string) $attachment['contentType']
            : 'application/octet-stream';
        $data = (string) ($attachment['data'] ?? '');

        $body .= '--' . $boundary . "\r\n";
        $body .= 'Content-Type: ' . $contentType . '; name="' . $filename . '"' . "\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n";
        $body .= 'Content-Disposition: attachment; filename="' . $filename . '"' . "\r\n\r\n";
        $body .= chunk_split(base64_encode($data)) . "\r\n";
    }

    $body .= '--' . $boundary . '--';
    return implode("\r\n", $headers) . "\r\n\r\n" . $body;
}

function liuliSmtpWriteFileMessage($socket, string $toEmail, string $toName, string $subject, string $html, array $config, array $attachments): void {
    $boundary = '=_liuli_' . bin2hex(random_bytes(12));
    $headers = [
        'Date: ' . date(DATE_RFC2822),
        'From: ' . liuliMailAddress($config['fromEmail'], $config['fromName']),
        'To: ' . liuliMailAddress($toEmail, $toName),
        'Subject: ' . liuliMailHeaderEncode($subject),
        'MIME-Version: 1.0',
        'Message-ID: <' . bin2hex(random_bytes(16)) . '@' . liuliSmtpHostname() . '>',
        'Content-Type: multipart/mixed; boundary="' . $boundary . '"'
    ];

    if (!empty($config['replyTo']) && filter_var($config['replyTo'], FILTER_VALIDATE_EMAIL)) {
        array_splice($headers, 5, 0, 'Reply-To: ' . liuliMailAddress($config['replyTo'], $config['fromName']));
    }

    liuliSmtpWriteRaw($socket, implode("\r\n", $headers) . "\r\n\r\n");
    liuliSmtpWriteRaw($socket, '--' . $boundary . "\r\n");
    liuliSmtpWriteRaw($socket, "Content-Type: text/html; charset=UTF-8\r\n");
    liuliSmtpWriteRaw($socket, "Content-Transfer-Encoding: base64\r\n\r\n");
    liuliSmtpWriteRaw($socket, chunk_split(base64_encode($html)) . "\r\n");

    foreach ($attachments as $attachment) {
        $path = (string) ($attachment['path'] ?? '');
        if ($path === '' || !is_file($path) || !is_readable($path)) {
            throw new \RuntimeException('Mail attachment is not readable');
        }

        $filename = preg_replace('/[^A-Za-z0-9._-]+/', '-', (string) ($attachment['filename'] ?? basename($path)));
        $filename = trim((string) $filename, '-_') ?: 'attachment.dat';
        $contentType = preg_match('/^[A-Za-z0-9.+-]+\/[A-Za-z0-9.+-]+$/', (string) ($attachment['contentType'] ?? ''))
            ? (string) $attachment['contentType']
            : 'application/octet-stream';

        liuliSmtpWriteRaw($socket, '--' . $boundary . "\r\n");
        liuliSmtpWriteRaw($socket, 'Content-Type: ' . $contentType . '; name="' . $filename . '"' . "\r\n");
        liuliSmtpWriteRaw($socket, "Content-Transfer-Encoding: base64\r\n");
        liuliSmtpWriteRaw($socket, 'Content-Disposition: attachment; filename="' . $filename . '"' . "\r\n\r\n");

        $handle = fopen($path, 'rb');
        if (!$handle) {
            throw new \RuntimeException('Mail attachment could not be opened');
        }
        try {
            while (!feof($handle)) {
                $chunk = fread($handle, 7296);
                if ($chunk === false) {
                    throw new \RuntimeException('Mail attachment could not be read');
                }
                if ($chunk !== '') {
                    liuliSmtpWriteRaw($socket, chunk_split(base64_encode($chunk), 76, "\r\n"));
                }
            }
        } finally {
            fclose($handle);
        }
        liuliSmtpWriteRaw($socket, "\r\n");
    }

    liuliSmtpWriteRaw($socket, '--' . $boundary . "--\r\n.\r\n");
}

function liuliMailAddress(string $email, string $name = ''): string {
    $email = trim($email);
    $name = trim($name);
    if ($name === '') {
        return '<' . $email . '>';
    }

    return liuliMailHeaderEncode($name) . ' <' . $email . '>';
}

function liuliMailHeaderEncode(string $value): string {
    $value = trim(str_replace(["\r", "\n"], '', $value));
    if ($value === '') {
        return '';
    }

    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

function liuliSmtpHostname(): string {
    $host = $_SERVER['SERVER_NAME'] ?? 'localhost';
    return preg_match('/^[a-z0-9.-]+$/i', $host) ? $host : 'localhost';
}

function liuliSmtpCommand($socket, string $command, array $expect): string {
    liuliSmtpWrite($socket, $command);
    return liuliSmtpExpect($socket, $expect);
}

function liuliSmtpWrite($socket, string $line): void {
    liuliSmtpWriteRaw($socket, $line . "\r\n");
}

function liuliSmtpWriteRaw($socket, string $data): void {
    $length = strlen($data);
    $written = 0;
    while ($written < $length) {
        $result = fwrite($socket, substr($data, $written));
        if ($result === false || $result === 0) {
            throw new \RuntimeException('SMTP write failed');
        }
        $written += $result;
    }
}

function liuliSmtpExpect($socket, array $expect): string {
    $response = '';
    while (($line = fgets($socket, 515)) !== false) {
        $response .= $line;
        if (isset($line[3]) && $line[3] === ' ') {
            break;
        }
    }

    if ($response === '') {
        throw new \RuntimeException('SMTP server returned empty response');
    }

    $code = (int) substr($response, 0, 3);
    if (!in_array($code, $expect, true)) {
        throw new \RuntimeException('SMTP unexpected response: ' . trim($response));
    }

    return $response;
}

function liuliMailLog(string $level, string $message): void {
    try {
        $options = \Typecho\Widget::widget('Widget_Options');
        if ((string) ($options->commentMailLogEnabled ?: 'off') !== 'on') {
            return;
        }

        $dir = (defined('__TYPECHO_UPLOAD_ROOT_DIR__') ? __TYPECHO_UPLOAD_ROOT_DIR__ : __TYPECHO_ROOT_DIR__)
            . (defined('__TYPECHO_UPLOAD_DIR__') ? __TYPECHO_UPLOAD_DIR__ : '/usr/uploads');
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return;
        }

        $line = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($level) . '] ' . $message . PHP_EOL;
        @file_put_contents($dir . '/liuli-mail.log', $line, FILE_APPEND | LOCK_EX);
    } catch (\Throwable $e) {
        // Logging must never interrupt comments.
    }
}

function liuliDefaultBackupMailTemplate(): string {
    return <<<HTML
<p>{site} 已生成一份 Typecho 自动备份。</p>
<p><strong>生成时间：</strong>{time}</p>
<p><strong>备份文件：</strong>{file}</p>
<p><strong>文件大小：</strong>{size}</p>
<p>附件为 Typecho 兼容备份文件，请妥善保存。</p>
HTML;
}

function liuliMaybeRunAutoBackup(): void {
    try {
        $options = \Typecho\Widget::widget('Widget_Options');
        if ((string) ($options->autoBackupEnabled ?: 'off') !== 'on') {
            return;
        }

        $recipients = liuliBackupRecipients((string) $options->autoBackupRecipients);
        if (empty($recipients)) {
            return;
        }

        $interval = max(1, (int) ($options->autoBackupIntervalHours ?: 24)) * 3600;
        $lastRun = (int) liuliRuntimeOption('liuliAutoBackupLastRun', '0');
        $nextRetry = (int) liuliRuntimeOption('liuliAutoBackupNextRetry', '0');
        if ($nextRetry > time()) {
            return;
        }
        if ($lastRun > 0 && time() - $lastRun < $interval) {
            return;
        }

        $lockPath = liuliUploadPath('liuli-auto-backup.lock');
        $lock = @fopen($lockPath, 'c+');
        if (!$lock) {
            return;
        }

        try {
            if (!flock($lock, LOCK_EX | LOCK_NB)) {
                return;
            }

            $lastRun = (int) liuliRuntimeOption('liuliAutoBackupLastRun', '0');
            $nextRetry = (int) liuliRuntimeOption('liuliAutoBackupNextRetry', '0');
            if ($nextRetry > time()) {
                return;
            }
            if ($lastRun > 0 && time() - $lastRun < $interval) {
                return;
            }

            $failureCount = (int) liuliRuntimeOption('liuliAutoBackupFailureCount', '0');
            if ($failureCount >= 3) {
                $failureCount = 0;
            }

            $backup = null;
            try {
                $backup = liuliBuildTypechoBackup();
                liuliSendAutoBackupMail($backup, $recipients);
                liuliSetRuntimeOption('liuliAutoBackupLastRun', (string) time());
                liuliSetRuntimeOption('liuliAutoBackupFailureCount', '0');
                liuliSetRuntimeOption('liuliAutoBackupNextRetry', '0');
                liuliSetRuntimeOption('liuliAutoBackupLastStatus', 'sent ' . $backup['filename'] . ' at ' . date('Y-m-d H:i:s'));
                liuliBackupLog('info', 'sent ' . $backup['filename'] . ' to ' . implode(', ', $recipients));
            } catch (\Throwable $e) {
                $failureCount++;
                $delay = $failureCount === 1 ? 60 : ($failureCount === 2 ? 300 : $interval);
                liuliSetRuntimeOption('liuliAutoBackupFailureCount', (string) $failureCount);
                liuliSetRuntimeOption('liuliAutoBackupNextRetry', (string) (time() + $delay));
                liuliSetRuntimeOption(
                    'liuliAutoBackupLastStatus',
                    'failed attempt ' . $failureCount . '/3 at ' . date('Y-m-d H:i:s') . ': ' . $e->getMessage()
                );
                liuliBackupLog('error', 'attempt ' . $failureCount . '/3: ' . $e->getMessage());
            } finally {
                if (is_array($backup) && !empty($backup['path']) && is_file($backup['path'])) {
                    @unlink($backup['path']);
                }
            }
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    } catch (\Throwable $e) {
        liuliSetRuntimeOption('liuliAutoBackupLastStatus', 'failed at ' . date('Y-m-d H:i:s') . ': ' . $e->getMessage());
        liuliBackupLog('error', $e->getMessage());
    }
}

function liuliBackupRecipients(string $value): array {
    $parts = preg_split('/[\s,;]+/', $value, -1, PREG_SPLIT_NO_EMPTY);
    $emails = [];

    foreach ($parts ?: [] as $part) {
        $email = trim($part);
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emails[strtolower($email)] = $email;
        }
    }

    return array_values($emails);
}

function liuliBuildTypechoBackup(): array {
    $types = [
        'contents' => 1,
        'comments' => 2,
        'metas' => 3,
        'relationships' => 4,
        'users' => 5,
        'fields' => 6
    ];
    $fields = [
        'contents' => [
            'cid', 'title', 'slug', 'created', 'modified', 'text', 'order', 'authorId',
            'template', 'type', 'status', 'password', 'commentsNum', 'allowComment', 'allowPing', 'allowFeed', 'parent'
        ],
        'comments' => [
            'coid', 'cid', 'created', 'author', 'authorId', 'ownerId',
            'mail', 'url', 'ip', 'agent', 'text', 'type', 'status', 'parent'
        ],
        'metas' => [
            'mid', 'name', 'slug', 'type', 'description', 'count', 'order', 'parent'
        ],
        'relationships' => ['cid', 'mid'],
        'users' => [
            'uid', 'name', 'password', 'mail', 'url', 'screenName',
            'created', 'activated', 'logged', 'group', 'authCode'
        ],
        'fields' => [
            'cid', 'name', 'type', 'str_value', 'int_value', 'float_value'
        ]
    ];

    $db = \Typecho\Db::get();
    $header = str_replace('XXXX', '0001', '%TYPECHO_BACKUP_XXXX%');
    $options = \Typecho\Widget::widget('Widget_Options');
    $host = parse_url((string) $options->siteUrl, PHP_URL_HOST) ?: 'typecho';
    $filename = date('Ymd') . '_' . preg_replace('/[^A-Za-z0-9.-]+/', '-', $host) . '_liuli_auto.dat';
    $path = tempnam(sys_get_temp_dir(), 'liuli-backup-');
    if ($path === false) {
        throw new \RuntimeException('Could not create temporary backup file');
    }

    $handle = fopen($path, 'wb');
    if (!$handle) {
        @unlink($path);
        throw new \RuntimeException('Could not open temporary backup file');
    }

    try {
        liuliWriteFileData($handle, $header);
        foreach ($types as $type => $typeId) {
            $page = 1;
            do {
                $rows = $db->fetchAll($db->select()->from('table.' . $type)->page($page, 20));
                $page++;

                foreach ($rows as $row) {
                    liuliWriteFileData(
                        $handle,
                        liuliBuildTypechoBackupBuffer($typeId, liuliFilterBackupFields($row, $fields[$type]))
                    );
                }
            } while (count($rows) === 20);
        }
        liuliWriteFileData($handle, $header);
    } catch (\Throwable $e) {
        fclose($handle);
        @unlink($path);
        throw $e;
    }
    fclose($handle);

    $size = filesize($path);
    if ($size === false) {
        @unlink($path);
        throw new \RuntimeException('Could not determine backup file size');
    }

    return [
        'filename' => $filename,
        'path' => $path,
        'size' => $size
    ];
}

function liuliWriteFileData($handle, string $data): void {
    $length = strlen($data);
    $written = 0;
    while ($written < $length) {
        $result = fwrite($handle, substr($data, $written));
        if ($result === false || $result === 0) {
            throw new \RuntimeException('Could not write backup data');
        }
        $written += $result;
    }
}

function liuliFilterBackupFields(array $row, array $allowed): array {
    $result = [];
    foreach ($allowed as $key) {
        $result[$key] = array_key_exists($key, $row) ? $row[$key] : null;
    }
    return $result;
}

function liuliBuildTypechoBackupBuffer(int $type, array $data): string {
    $body = '';
    $schema = [];

    foreach ($data as $key => $value) {
        $schema[$key] = null === $value ? null : strlen((string) $value);
        if (null !== $value) {
            $body .= (string) $value;
        }
    }

    return \Typecho\Common::buildBackupBuffer((string) $type, json_encode($schema), $body);
}

function liuliSendAutoBackupMail(array $backup, array $recipients): void {
    $options = \Typecho\Widget::widget('Widget_Options');
    $context = [
        'site' => (string) $options->title,
        'date' => date('Y-m-d'),
        'time' => date('Y-m-d H:i:s'),
        'file' => (string) $backup['filename'],
        'size' => liuliFormatBytes((int) $backup['size'])
    ];
    $subject = liuliRenderMailTemplate(
        (string) ($options->autoBackupSubject ?: '[{site}] Typecho 自动备份 {date}'),
        $context,
        false
    );
    $body = liuliRenderMailTemplate(
        (string) ($options->autoBackupTemplate ?: liuliDefaultBackupMailTemplate()),
        $context,
        true
    );
    $attachment = [
        'filename' => (string) $backup['filename'],
        'contentType' => 'application/octet-stream',
        'path' => (string) $backup['path']
    ];

    foreach ($recipients as $email) {
        liuliSmtpSend($email, '', $subject, $body, [$attachment]);
    }
}

function liuliRuntimeOption(string $name, string $default = ''): string {
    $db = \Typecho\Db::get();
    $row = $db->fetchRow($db->select('value')->from('table.options')->where('name = ? AND user = ?', $name, 0)->limit(1));
    return is_array($row) && array_key_exists('value', $row) ? (string) $row['value'] : $default;
}

function liuliSetRuntimeOption(string $name, string $value): void {
    $db = \Typecho\Db::get();
    $exists = $db->fetchRow($db->select('name')->from('table.options')->where('name = ? AND user = ?', $name, 0)->limit(1));
    if ($exists) {
        $db->query($db->update('table.options')->rows(['value' => $value])->where('name = ? AND user = ?', $name, 0));
        return;
    }

    $db->query($db->insert('table.options')->rows(['name' => $name, 'user' => 0, 'value' => $value]));
}

function liuliUploadPath(string $filename): string {
    $dir = (defined('__TYPECHO_UPLOAD_ROOT_DIR__') ? __TYPECHO_UPLOAD_ROOT_DIR__ : __TYPECHO_ROOT_DIR__)
        . (defined('__TYPECHO_UPLOAD_DIR__') ? __TYPECHO_UPLOAD_DIR__ : '/usr/uploads');
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }

    return rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $filename;
}

function liuliBackupLog(string $level, string $message): void {
    $line = '[' . date('Y-m-d H:i:s') . '] [' . strtoupper($level) . '] ' . $message . PHP_EOL;
    @file_put_contents(liuliUploadPath('liuli-backup.log'), $line, FILE_APPEND | LOCK_EX);
}

function liuliFormatBytes(int $bytes): string {
    $units = ['B', 'KB', 'MB', 'GB'];
    $size = max(0, $bytes);
    $unit = 0;

    while ($size >= 1024 && $unit < count($units) - 1) {
        $size /= 1024;
        $unit++;
    }

    return ($unit === 0 ? (string) $size : number_format($size, 2)) . ' ' . $units[$unit];
}


function getOS($agent) {
    if (preg_match('/win/i', $agent) && preg_match('/nt 10.0/i', $agent)) return 'Win 10/11';
    if (preg_match('/win/i', $agent) && preg_match('/nt 6.3/i', $agent)) return 'Win 8.1';
    if (preg_match('/win/i', $agent) && preg_match('/nt 6.2/i', $agent)) return 'Win 8';
    if (preg_match('/win/i', $agent) && preg_match('/nt 6.1/i', $agent)) return 'Win 7';
    if (preg_match('/mac/i', $agent) && preg_match('/os x/i', $agent)) return 'macOS';
    if (preg_match('/linux/i', $agent)) return 'Linux';
    if (preg_match('/android/i', $agent)) return 'Android';
    if (preg_match('/iphone/i', $agent)) return 'iOS';
    if (preg_match('/ipad/i', $agent)) return 'iPadOS';
    return 'Unknown OS';
}

function liuliCommentAvatar($comments): void {
    // 部分头像插件（如 avatarUpload）在 PHP 8 下声明了「可选参数在必选参数之前」，
    // 首次加载时会产生 Deprecated 告警并直接输出到评论区，这里在调用期间临时屏蔽。
    $level = error_reporting();
    error_reporting($level & ~E_DEPRECATED & ~E_USER_DEPRECATED);

    try {
        $comments->gravatar(48);
    } finally {
        error_reporting($level);
    }
}

function threadedComments($comments, $options) {
    // 限制嵌套缩进防溢出：0层无缩进；1-2层正常缩进；3层及以上取消左外边距，只保留左侧指示线
    $displayLevel = min((int) $comments->levels, 2);

    if ($displayLevel == 0) {
        $commentLevelClass = ' ll-comment--top';
    } elseif ($displayLevel == 1) {
        $commentLevelClass = ' comment-nested';
    } else {
        $commentLevelClass = ' comment-nested comment-nested-limit';
    }

    ?>
    <li id="li-<?php $comments->theId(); ?>" class="comment-body<?php echo $commentLevelClass; ?> list-none">

        <div id="<?php $comments->theId(); ?>" class="ll-comment-inner group">

            <div class="ll-comment-avatar">
                <?php liuliCommentAvatar($comments); ?>
            </div>

            <div class="ll-comment-main">
                <div class="ll-comment-head">
                    <span class="ll-comment-author"><?php $comments->author(); ?></span>

                    <span class="ll-comment-chip">
                        <svg class="ll-ico" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>
                        <?php echo liuliEscape(getOS($comments->agent)); ?>
                    </span>

                    <?php if ($comments->authorId == $comments->ownerId): ?>
                        <span class="ll-comment-chip ll-comment-chip--author">作者</span>
                    <?php endif; ?>
                </div>

                <div class="comment-content">
                    <?php ob_start(); $comments->content(); echo liuliLinkify(ob_get_clean()); ?>
                </div>

                <div class="ll-comment-meta">
                    <time datetime="<?php $comments->date('c'); ?>"><?php $comments->date('Y-m-d H:i'); ?></time>
                    <span class="comment-reply"><?php $comments->reply('回复'); ?></span>
                </div>
            </div>
        </div>

        <?php if ($comments->children): ?>
            <div class="comment-children<?php echo $comments->levels >= 1 ? ' comment-children-collapsed' : ''; ?>">
                <?php $comments->threadedComments($options); ?>
            </div>
        <?php endif; ?>
    </li>
    <?php
}



function getPostThumb($obj) {
    if ($obj->hidden) {
        $defaultThumb = \Typecho\Widget::widget('Widget_Options')->defaultThumb;
        return !empty($defaultThumb)
            ? $defaultThumb
            : Helper::options()->themeUrl . '/img/bg_liuli.jpg';
    }

    // 读取文章独立设置
    $thumb = $obj->fields->thumb;
    if (!empty($thumb)) {
        return $thumb;
    }
    
    // 抓取文章正文里的第一张图片
    preg_match_all('/<img\b[^>]*?\bsrc=[\'"]([^\'"]+)[\'"][^>]*>/i', $obj->content, $matches);
    if(isset($matches[1][0])){
        return $matches[1][0];
    }
    
    // 默认文章缩略图
    $defaultThumb = \Typecho\Widget::widget('Widget_Options')->defaultThumb;
    if (!empty($defaultThumb)) {
        return $defaultThumb;
    }
    
    // 保底图
    return Helper::options()->themeUrl . '/img/bg_liuli.jpg';

}
