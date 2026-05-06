<?php
$module = new \LambAgency\Module\Banner();
$fields = $module->getFields();
$addClasses = [];

$currentPostType = '';

if (is_tax()) {
    $obj = get_queried_object();

    $currentTaxonomy = $obj->taxonomy;

    $taxonomyColours = get_field('taxonomy_colours', 'options');

    if ($taxonomyColours) {
        foreach ($taxonomyColours as $taxonomyColour) {
            if ($taxonomyColour['taxonomy'] == $currentTaxonomy) {
                $addClasses[] = $taxonomyColour['page_colour'] ? 'colour-' . $taxonomyColour['page_colour'] : 'colour-green';
            }
        }
    }

}
elseif (is_single() || is_archive()) {
    $currentPostType = get_post_type();
    $archiveColours = get_field('archive_colours', 'options');

    if ($archiveColours) {
        foreach ($archiveColours as $archiveColour) {
            if ($archiveColour['post_types'] == $currentPostType) {
                $addClasses[] = $archiveColour['page_colour'] ? 'colour-' . $archiveColour['page_colour'] : 'colour-green';
            }
        }
    }
}
else {
    $obj = get_queried_object();

    if ($obj) {
        $colour       = get_field('page_colour', $obj->ID);
        $addClasses[] = $colour ? 'colour-'.$colour : 'colour-green';
    }
}

?>


<?php if ($fields['slides']) : ?>
    <div data-module="banner" class="module mod-banner has-bg <?php echo $module->getModuleClasses($addClasses); ?>">

        <div class="slider">

            <?php foreach ($fields['slides'] as $key => $slide) : ?>

                <div class="banner<?php echo $slide['bannerClass']; ?>">

                    <div class="overlay"></div>


                    <?php if ($slide['bgImageURL']) : ?>
                        <div class="banner-bg lazy-image" data-lazy-parent data-src="<?php echo $slide['bgImageURL']; ?>" data-src-mobile="<?php echo $slide['bgImageMobileURL']; ?>"></div>
                    <?php endif; ?>

                    <?php include(locate_template('layouts/banner/banner-video-partial.php')); ?>


                    <div class="layoutwidth">
                        <div class="inner">

                            <?php if ($slide['subtitle']) : ?>
                                <div class="subtitle"><?php echo $slide['subtitle']; ?></div>
                            <?php endif; ?>


                            <?php if ($slide['title']) : ?>
                                <?php if ($key > 0) : ?>
                                    <div class="h1 title"><?php echo $slide['title']; ?> - Weekly</div>
                                <?php else : ?>
                                    <h1 class="title"><?php echo $slide['title']; ?> - Weekly</h1>
                                <?php endif; ?>
                            <?php endif; ?>

                            <?php if (get_post_type() == 'tribe_events'): ?>

                                <a class="button bg-hover bg-black back" href="<?php echo esc_url( tribe_get_events_link() ); ?>">Back to Calendar</a>

                            <?php endif; ?>

                            <?php
                            // include(locate_template('layouts/breadcrumbs/breadcrumbs.php'));
                            // include(locate_template('layouts/banner/banner-back-buttons.php'));
                            ?>

                            <?php \LambAgency\Util\getButton(array('buttons' => $slide['buttons'])); ?>

                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
        </div>
    </div>

<?php endif;
