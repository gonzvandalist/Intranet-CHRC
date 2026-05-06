<?php
$paged = ( get_query_var( 'page' ) ) ? get_query_var( 'page' ) : 1;
$paged = !empty($paged) && is_int($paged) ? $paged : 1;

$keyword = !empty($_GET['keyword']) ? $_GET['keyword'] : '';

$postsPerPage = get_field('resources_per_page', 'option');
$postsPerPage = $postsPerPage ? : 12;


$module = new \LambAgency\Module\Module();

$category       = get_queried_object();
$termID         = $category && isset($category->term_id) ? $category->term_id : 0;
$categoryURL    = get_category_link($termID);

$resources  = new WP_Query([
    'post_type'         => \LambAgency\PostTypes\RESOURCES_POST_TYPE,
    'orderby'           => 'title',
    'order'             => 'ASC',
    's'                 => $keyword,
    'paged'             => $paged,
    'posts_per_page'            => $postsPerPage,
    'posts_per_archive_page'    => $postsPerPage,
    'tax_query' => [
        [
            'taxonomy' => \LambAgency\PostTypes\postTypeTaxonomy(\LambAgency\PostTypes\RESOURCES_POST_TYPE),
            'field'    => 'term_id',
            'terms'    => $termID,
            'include_children'  => false,
        ],
    ],
]);

?>

<div data-module="resources-list" class="module mod-resources-list <?php echo $module->getModuleClasses(); ?>">

    <form role="search" method="get" class="resource-searchform" action="<?php echo $categoryURL; ?>">
        <div class="search-input light">
            <input type="text" id="txtSearch" name="keyword" value="<?php echo $keyword; ?>" placeholder="Search Resources" />
            <button type="submit">
                <?php echo LambAgency\SVG\svgIcon('search'); ?>
            </button>
        </div>
    </form>

    <?php if ($keyword) : ?>

        <div class="search-message">
            <?php if ($resources->have_posts()): ?>
                Showing resources matching <strong>'<?php echo $keyword; ?>'</strong>
            <?php else : ?>
                No resources found matching <strong>'<?php echo $keyword; ?>'</strong>
            <?php endif; ?>

            <a href="<?php echo $categoryURL; ?>" class="clear-search"><i class="licon licon-cross"></i>Clear</a>
        </div>

    <?php  endif; ?>

    <?php if($resources->have_posts()) : ?>
        <div class="resource-list">

            <?php
            while($resources->have_posts()) :
                $resources->the_post();

                $type   = get_field('type');
                $link   = $type ? get_field($type . '_link') : '';
                $target = $type == 'external' ? ' target="_blank"' : '';
                $linkText = $type == 'upload' ? '<i class="licon licon-download"></i>Download' : 'View';

                if($link) :
                    ?>
                    <div class="resource">
                        <h3><?php echo get_the_title(); ?></h3>
                        <a href="<?php echo $link; ?>"<?php echo $target; ?> class="button bg-dark-grey bg-hover"><?php echo $linkText; ?></a>
                    </div>
                    <?php
                endif;
            endwhile;
            wp_reset_postdata();
            ?>

        </div>

        <?php
        $big = 999999999; // need an unlikely integer

        $pagination = paginate_links( array(
            'format'    => '?page=%#%',
            'current'   => $paged,
            'total'     => $resources->max_num_pages,
            'next_text' => '>',
            'prev_text' => '<',
        ) );

        include(locate_template('layouts/components/pagination/pagination.php'));
        ?>
    <?php endif; ?>

</div>