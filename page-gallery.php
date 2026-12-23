<?php
/**
 * 画廊
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
$fancyboxAssets = liuliFancyboxAssets();
?>

<link rel="stylesheet" href="<?php echo liuliEscape(liuliVersionedAssetUrl($fancyboxAssets['css'])); ?>" />

<section class="ll-page-hero ll-page-hero--plain" aria-label="画廊头部">
    <div class="ll-page-hero-inner">
        <span class="ll-page-hero-eyebrow"><span class="ll-dot" aria-hidden="true"></span>Gallery</span>
        <h1 class="font-playfair italic"><?php $this->title() ?></h1>
        <p class="ll-page-hero-sub">
            <?php echo $this->fields->subtitle ? liuliEscape($this->fields->subtitle) : 'Capture the moment.'; ?>
        </p>
    </div>
</section>

<main class="ll-page-main" id="main-content">
    <div class="ll-grid-3 ll-gallery-grid">
        <?php
        $jsonStr = trim($this->text);
        $photos = json_decode($jsonStr, true);
        $validPhotos = [];
        foreach (is_array($photos) ? $photos : [] as $photo) {
            if (!is_array($photo)) {
                continue;
            }

            $rawSrc = trim((string) ($photo['src'] ?? ''));
            $scheme = strtolower((string) parse_url($rawSrc, PHP_URL_SCHEME));
            if (!filter_var($rawSrc, FILTER_VALIDATE_URL) || !in_array($scheme, ['http', 'https'], true)) {
                continue;
            }

            $validPhotos[] = [
                'src' => liuliUrl($rawSrc),
                'title' => liuliEscape($photo['title'] ?? 'Untitled'),
                'desc' => liuliEscape($photo['desc'] ?? ''),
                'date' => liuliEscape($photo['date'] ?? '')
            ];
        }

        if (!empty($validPhotos)) {
            foreach ($validPhotos as $photo) {
                $src = $photo['src'];
                $title = $photo['title'];
                $desc = $photo['desc'];
                $date = $photo['date'];

                echo '<figure class="ll-gallery-card glass">';
                echo '<a class="ll-gallery-media" href="' . $src . '" data-fancybox="gallery" data-caption="' . $title . ($desc ? ' - ' . $desc : '') . '">';
                echo '<img src="' . $src . '" alt="' . $title . '" loading="lazy" decoding="async">';
                echo '</a>';
                echo '<figcaption class="ll-gallery-body">';
                echo '<div class="ll-gallery-head">';
                echo '<h3 class="ll-gallery-title">' . $title . '</h3>';
                if ($date) {
                    echo '<time class="ll-gallery-date">' . $date . '</time>';
                }
                echo '</div>';
                if ($desc) {
                    echo '<p class="ll-gallery-desc">' . $desc . '</p>';
                }
                echo '</figcaption>';
                echo '</figure>';
            }
        } else {
            echo '<div class="ll-data-error">';
            echo '<strong>画廊数据加载失败：</strong> 请确保正文是 JSON 数组，并至少包含一个有效的 HTTP(S) 图片地址。';
            $example = "[\n  {\n    \"src\": \"https://example.com/photo.jpg\",\n    \"title\": \"落日余晖\",\n    \"desc\": \"在海边散步时拍下的美丽夕阳。\",\n    \"date\": \"2025-10-01\"\n  }\n]";
            echo '<pre><code>' . liuliEscape($example) . '</code></pre>';
            echo '</div>';
        }
        ?>
    </div>

    <?php $this->need('comments.php'); ?>
</main>

<script src="<?php echo liuliEscape(liuliVersionedAssetUrl($fancyboxAssets['js'])); ?>"></script>
<script data-liuli-rerun="true">
    window.LiuliTheme = window.LiuliTheme || {};
    window.LiuliTheme.initGallery = function (attempt) {
        attempt = attempt || 0;
        if (!window.Fancybox) {
            if (attempt < 20) {
                window.setTimeout(function () {
                    window.LiuliTheme.initGallery(attempt + 1);
                }, 100);
            }
            return;
        }

        if (typeof Fancybox.unbind === 'function') {
            Fancybox.unbind('[data-fancybox="gallery"]');
        }

        Fancybox.bind('[data-fancybox="gallery"]', {
            // 在这里可以配置 Fancybox 的动画、缩放等选项
            Toolbar: {
                display: {
                    left: ["infobar"],
                    middle: ["zoomIn", "zoomOut", "toggle1to1"],
                    right: ["slideshow", "download", "close"],
                },
            },
        });
    };
    window.LiuliTheme.initGallery();
</script>

<?php $this->need('footer.php'); ?>
