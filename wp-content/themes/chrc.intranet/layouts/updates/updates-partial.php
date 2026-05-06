<?php
$postID = get_the_ID();

$category = [];

if ($showCategories = get_field('show_categories', 'option')) {

    $taxonomyTerm = \LambAgency\PostTypes\NEWS_ARTICLES_TAXONOMY;

    if ($taxonomyTerm ) {
        $categories = get_the_terms(get_the_ID(), $taxonomyTerm);
    }
}
?>

<div class="col col-1-2 col-l-1-2 col-m-1-2 col-s-1-1" data-mh="news">
    <a href="<?php echo get_permalink($postID); ?>" class="overlay"></a>
    <div class="date"><?php echo get_the_date('', $postID); ?></div>
    <h3><?php echo get_the_title($postID); ?></h3>
    <?php if ($showCategories && $categories) : ?>
        <?php foreach ($categories as $category) :?>
            <?php if ($category->term_id == 51) : ?>
                <span class="category toolbox-category"><?php echo $category->name; ?></span>
            <?php else : ?>
                <span class="category "><?php echo $category->name; ?></span>
            <?php endif; ?>
        <?php endforeach; ?>
    <?php endif; ?>
</div>