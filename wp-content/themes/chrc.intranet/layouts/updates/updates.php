<?php
$module = new LambAgency\Module\Module();
$fields = $module->getFields();

// News Posts
$postArgs = array(
    'posts_per_page'    => 8,
    'post_type'         => \LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE,
    'templateURL'       => 'layouts/updates/updates-partial.php',
    'tax_query' => array(
        array(
            'taxonomy' => 'news_articles_category',
            'field'    => 'term_id',
            'terms'    => array( 157 ),
            'operator' => 'NOT IN',
        ),
    ),
);

$newsPosts = LambAgency\Ajax\blogPosts($postArgs, [], true);

?>

<div data-module="updates" class="module mod-updates shadow <?php echo $module->getModuleClasses(); ?>">

    <div class="layoutwidth">

        <div class="titles">
            <h2><?php echo \LambAgency\SVG\svgIcon('documents'); ?> Updates</h2>

            <a href="<?php echo \LambAgency\Util\getLink('create-update'); ?>" class="button button-create">Create Update</a>
            
        </div>

        <div class="row updates">
            <?php echo $newsPosts['html'];?>
        </div>

        <div class="all-wrap">
            <a href="<?php echo get_post_type_archive_link(\LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE); ?>">View all updates</a>
        </div>

    </div>

</div>