<?php
$sliderImage = get_field('slider_image', 'option');
$imageURL = $sliderImage['sizes']['thumbnail'];
$imageWidth = $sliderImage['sizes']['thumbnail-width'];
$imageHeight = $sliderImage['sizes']['thumbnail-height'];
$imageAlt = $sliderImage['alt'];

if ($showCategories = get_field('show_categories', 'option')) {
    $taxonomyTerm = \LambAgency\PostTypes\NEWS_ARTICLES_TAXONOMY;

    if ($taxonomyTerm) {
        $categories = get_the_terms(get_the_ID(), $taxonomyTerm);
    }
}
?>
<div class="col col-1-2 col-s-1-1" data-mh="news">
    <a href="<?php echo get_permalink(); ?>" class="overlay"></a>
    <div class="date"><?php echo get_the_date(''); ?></div>
    <h3><?php echo get_the_title(); ?></h3>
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
