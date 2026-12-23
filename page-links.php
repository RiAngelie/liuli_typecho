<?php
/**
 * 友链
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<section class="ll-page-hero ll-page-hero--plain" aria-label="友链头部">
    <div class="ll-page-hero-inner">
        <span class="ll-page-hero-eyebrow"><span class="ll-dot" aria-hidden="true"></span>Links</span>
        <h1><?php $this->title() ?></h1>
        <?php if ($this->fields->subtitle): ?>
            <p class="ll-page-hero-sub"><?php echo liuliEscape($this->fields->subtitle); ?></p>
        <?php endif; ?>
    </div>
</section>

<main class="ll-page-main" id="main-content">
    <div class="ll-grid-2 ll-links-grid">
        <?php
        // 获取原生未经过 Markdown 解析的文本内容
        $jsonStr = trim($this->text);
        $links = json_decode($jsonStr, true);

        if (is_array($links) && !empty($links)) {
            foreach ($links as $link) {
                $name = liuliEscape($link['name'] ?? 'Unknown');
                $raw_url = $link['url'] ?? '#';
                // URL 协议安全校验，防止 javascript: 伪协议注入
                $url = liuliUrl($raw_url);
                $desc = liuliEscape($link['desc'] ?? '');
                $raw_avatar = $link['avatar'] ?? 'https://ui-avatars.com/api/?name='.urlencode($name).'&background=random';

                $avatar = liuliUrl($raw_avatar, 'https://ui-avatars.com/api/?name=Error');
                echo '<a class="ll-link-card glass" href="' . $url . '" target="_blank" rel="noopener noreferrer">';
                echo '<img class="ll-link-avatar" src="' . $avatar . '" alt="' . $name . '" loading="lazy" decoding="async">';
                echo '<div class="ll-link-info">';
                echo '<h3 class="ll-link-name">' . $name . '</h3>';
                if ($desc) {
                    echo '<p class="ll-link-desc">' . $desc . '</p>';
                }
                echo '</div>';
                echo '<svg class="ll-ico ll-ico-sm ll-link-go" aria-hidden="true" viewBox="0 0 24 24"><path d="M7 17 17 7M9 7h8v8"/></svg>';
                echo '</a>';
            }
        } else {
            echo '<div class="ll-data-error">';
            echo '<strong>友链数据加载失败：</strong> 请确保在编辑器正文中填写了合法的 JSON 数组，例如：<br><br>';
            echo '<code>[<br>  {<br>    "name": "Typecho",<br>    "url": "http://typecho.org",<br>    "desc": "PHP Blog Engine",<br>    "avatar": "https://..."<br>  }<br>]</code>';
            echo '</div>';
        }
        ?>
    </div>

    <?php $this->need('comments.php'); ?>
</main>

<?php $this->need('footer.php'); ?>
