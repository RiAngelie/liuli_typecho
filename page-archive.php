<?php
/**
 * 时间轴归档
 *
 * @package custom
 */
if (!defined('__TYPECHO_ROOT_DIR__')) exit;
$this->need('header.php');
?>

<section class="ll-page-hero ll-page-hero--plain" aria-label="时间轴头部">
    <div class="ll-page-hero-inner">
        <span class="ll-page-hero-eyebrow"><span class="ll-dot" aria-hidden="true"></span>Timeline</span>
        <h1 class="<?php echo isset($this) ? 'font-playfair italic' : ''; ?>"><?php $this->title() ?></h1>
        <p class="ll-page-hero-sub">
            <?php echo $this->fields->subtitle ? liuliEscape($this->fields->subtitle) : 'Footprints in the digital void.'; ?>
        </p>
    </div>
</section>

<main class="ll-page-main" id="main-content">
    <div class="ll-article glass">
        <?php
        // 翻页机制
        $pageSize = 50;
        $db = \Typecho\Db::get();
        $now = (int) $this->options->time;
        $totalPosts = (int) $db->fetchObject(
            $db->select(['COUNT(table.contents.cid)' => 'num'])
                ->from('table.contents')
                ->where('table.contents.type = ?', 'post')
                ->where('table.contents.status = ?', 'publish')
                ->where('table.contents.created < ?', $now)
        )->num;
        $totalPages = max(1, (int) ceil($totalPosts / $pageSize));
        $currentPage = max(1, (int) $this->request->get('page', 1));
        $currentPage = min($currentPage, $totalPages);

        // 按页码和每页数量查询
        $archives = $db->fetchAll(
            $db->select('table.contents.cid', 'table.contents.title', 'table.contents.slug', 'table.contents.type', 'table.contents.created', 'table.contents.password', 'table.contents.authorId')
                ->from('table.contents')
                ->where('table.contents.type = ?', 'post')
                ->where('table.contents.status = ?', 'publish')
                ->where('table.contents.created < ?', $now)
                ->order('table.contents.created', \Typecho\Db::SORT_DESC)
                ->page($currentPage, $pageSize)
        );

        $year = 0;
        $month = 0;
        $isFirstGroup = true;

        $output = '<div class="ll-timeline">';

        foreach ($archives as $archive) {
            $year_tmp = date('Y', (int) $archive['created']);
            $month_tmp = date('m', (int) $archive['created']);

            // 判断是否跨月或跨年
            if ($year != $year_tmp || $month != $month_tmp) {

                if (!$isFirstGroup) {
                    $output .= '</div></div>';
                }

                // 新的一年：渲染年份大轴节点
                if ($year != $year_tmp) {
                    $output .= '<div class="ll-tl-year">';
                    $output .= '<span class="ll-tl-year-dot" aria-hidden="true"></span>';
                    $output .= '<h2>' . $year_tmp . '</h2>';
                    $output .= '</div>';
                }

                $year = $year_tmp;
                $month = $month_tmp;
                $isFirstGroup = false;

                // 开启新的月份组
                $output .= '<div class="ll-tl-month">';

                $output .= '<div class="ll-tl-month-badge" aria-hidden="true">';
                $output .= '<span>' . $month_tmp . '<small>月</small></span>';
                $output .= '</div>';

                // 开启这个月下的文章列表
                $output .= '<div class="ll-tl-items">';
            }

            // 文章单项
            $output .= '<article class="ll-tl-item">';
            $output .= '<time class="ll-tl-date" datetime="' . date('c', (int) $archive['created']) . '">' . date('M d, Y', (int) $archive['created']) . '</time>';
            $output .= '<a class="ll-tl-link" href="' . liuliUrl(liuliContentPermalink($archive)) . '">' . liuliEscape(liuliContentTitle($archive)) . '</a>';
            $output .= '</article>';
        }

        if (!$isFirstGroup) {
            $output .= '</div></div>';
        }

        $output .= '</div>';

        echo $output;
        ?>
    </div>

    <?php if ($totalPages > 1): ?>
    <div class="ll-pager">
        <ul class="pagination">
            <?php if ($currentPage > 1): ?>
                <li><a href="?page=<?php echo $currentPage - 1; ?>">&laquo; 更新的</a></li>
            <?php endif; ?>

            <li class="current"><span><?php echo $currentPage; ?> / <?php echo $totalPages; ?></span></li>

            <?php if ($currentPage < $totalPages): ?>
                <li><a href="?page=<?php echo $currentPage + 1; ?>">更早的 &raquo;</a></li>
            <?php endif; ?>
        </ul>
    </div>
    <?php endif; ?>
</main>

<?php $this->need('footer.php'); ?>
