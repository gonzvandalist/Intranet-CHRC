<?php
/**
 * Month View Template
 * The wrapper template for month view.
 *
 * Override this template in your own theme by creating a file at [your-theme]/tribe-events/month.php
 *
 * @package TribeEventsCalendar
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	die( '-1' );
}
do_action( 'tribe_events_before_template' );

// Tribe Bar
tribe_get_template_part( 'modules/bar' );

?>

    <div class="creation">
        <a href="<?php echo site_url('create-an-event'); ?>">Create new event</a>
    </div>

<?php

// Main Events Content
tribe_get_template_part( 'month/content' );

do_action( 'tribe_events_after_template' );