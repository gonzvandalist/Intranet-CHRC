<?php
$module         = new \LambAgency\Module\Module();
$fields         = $module->getFields();


$eventsToDisplay = 3;

// Get upcoming events
$events = tribe_get_events( array(
    'posts_per_page'    => $eventsToDisplay,
    'start_date'        => date( 'Y-m-d H:i:s' )
));
?>

<div data-module="latest-events" class="module mod-latest-events <?php echo $module->getModuleClasses(); ?>">

    <div class="events-list row">

        <div class="col col-1-4 calendar">
            <div class="inside bg-green shadow" data-mh="event-list">
                <div class="center">
                    <?php echo LambAgency\SVG\svgIcon('calendar'); ?>
                    <h2>Events</h2>
                </div>
            </div>
        </div>

        <?php if (is_array($events) && count($events)) : ?>

            <?php
                foreach ($events as $post) :
                    setup_postdata($post); ?>
                    <?php include(locate_template('layouts/latest-events/latest-events-partial.php')); ?>
                <?php endforeach;
                wp_reset_postdata();
            ?>

        <?php else : ?>
            <div class="col col-3-4 no-events">
                <div class="inside shadow" data-mh="event-list">
                    <div class="center">
                        There are currently no upcoming events.
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="actions">
        <a href="<?php echo LambAgency\Util\getLink('events'); ?>" class="button">View all events</a>
    </div>

</div>