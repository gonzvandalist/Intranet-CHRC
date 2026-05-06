<?php
$module = new \LambAgency\Module\Module();
$fields = $module->getFields();
$categories = $fields['update_categories'];

// Posts
//--------------------------

$postArgs = [
    'posts_per_page' => 4
];

$posts = LambAgency\Ajax\updatesSlider($postArgs, $categories, [], true);


$sliderImage = get_field('slider_image', 'option');
$imageURL = $sliderImage['sizes']['thumbnail'];
$imageWidth = $sliderImage['sizes']['thumbnail-width'];
$imageHeight = $sliderImage['sizes']['thumbnail-height'];
$imageAlt = $sliderImage['alt'];

?>


<div data-module="updates-slider" class="module mod-updates-slider mod-updates  <?php echo $module->getModuleClasses(); ?>">

    <div class="updates-slider-header titles">
        <h2>Toolbox talking points</h2>
	<!--
        <a href="<?php echo home_url(); ?>/articles-categories/toto-updates" class="button button-create">View All</a> -->
    </div>

    <div class="row updates">
        <?php echo $posts['html']; ?>
    </div>

</div>
