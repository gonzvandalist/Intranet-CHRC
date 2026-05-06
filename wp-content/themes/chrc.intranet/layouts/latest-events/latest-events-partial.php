<div class="event-post col col-1-4">
    <a href="<?php the_permalink(); ?>" class="inside shadow animation-bg-fade" data-mh="event-list">
        <span class="event-date">
            <?php echo str_replace('@', '<br>@', tribe_get_start_date( $post )); ?>
        </span>

        <h3><?php the_title(); ?></h3>
    </a>
</div>