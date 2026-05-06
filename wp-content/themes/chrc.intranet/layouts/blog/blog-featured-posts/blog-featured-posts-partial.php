<div class="slide">

    <?php
    $bgImageURL         = wp_get_attachment_image_src(get_post_thumbnail_id(), 'module-bg')[0];
    $bgImageMobileURL   = wp_get_attachment_image_src(get_post_thumbnail_id(), 'module-bg-mobile')[0];

    if ($bgImageURL) :
    ?>
        <div class="post-image lazy-image" data-src="<?php echo $bgImageURL ; ?>" data-src-mobile="<?php echo $bgImageMobileURL ; ?>"></div>
    <?php endif; ?>

    <div class="post-content animation-bg-fade">
        <div class="inner">
            <a href="<?php the_permalink(); ?>" class="post-link">
                <?php echo the_date( '', '<span class="event-date">', '</span>'); ?>
                <h3><?php echo get_the_title(); ?></h3>
                <?php the_excerpt(); ?>
            </a>
        </div>
    </div>
</div>