<?php
/**
 * Single Event Template
 * A single event. This displays the event title, description, meta, and
 * optionally, the Google map for the event.
 *
 * Override this template in your own theme by creating a file at [your-theme]/tribe-events/single-event.php
 *
 * @package TribeEventsCalendar
 * @version  4.3
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
    die( '-1' );
}

$events_label_singular = tribe_get_event_label_singular();
$events_label_plural = tribe_get_event_label_plural();

$event_id     = get_the_ID();
$where        = get_field('where', $event_id);
$occasion     = get_field('occasion', $event_id);
$contact      = get_field('contact', $event_id);
$generalContact = get_field('general_contact', $event_id);
$attachments  = get_field('attachments', $event_id);

// Attachments
// --------------------

$fileAttachments = get_field('file_attachments');

?>

<div id="tribe-events-content" class="tribe-events-single">

    <div class="event-head">
        <div class="previous-event"><?php tribe_the_prev_event_link( '<span>Previous Event</span>' ) ?></div>
        <div class="next-event"><?php tribe_the_next_event_link( '<span>Next Event</span>' ) ?></div>
        <div class="date">
            <?php echo tribe_events_event_schedule_details( $event_id ); ?>
        </div>
        <h2><?php echo get_the_title(); ?></h2>
    </div>

    <div class="event-details">
        <div class="specifics">

            <!-- Event meta -->
            <?php tribe_get_template_part( 'modules/meta/details' ); ?>

            <?php if (!empty($where)) : ?>
                <div class="label">Where</div>
                <div class="value"><?php echo $where; ?></div>
            <?php endif; ?>

            <?php if (!empty($occasion)) : ?>
                <div class="label">Occasion</div>
                <div class="value"><?php echo $occasion; ?></div>
            <?php endif; ?>

            <?php if (!empty($contact) || !empty($generalContact)) : ?>
                <div class="label">Contact</div>
                <div class="value">
                    <?php if (!empty($contact)) : ?>
                        <?php echo $contact['user_firstname'] . ' ' . $contact['user_lastname']; ?>

                        <?php if (!empty($contact['user_email'])) : ?>
                           - <a href="mailto: <?php echo $contact['user_email']; ?>"><?php echo $contact['user_email']; ?></a>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if (!empty($generalContact)) : ?>

                        <?php if (!empty($contact)) : ?>
                            <br>
                        <?php endif; ?>
                        <?php echo $generalContact; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php include(locate_template('layouts/components/attachments/attachments.php')); ?>

        </div>
        <div class="detail">
            <div class="label">Details</div>
            <?php the_content(); ?>

            <?php do_action( 'tribe_events_single_event_after_the_content' ) ?>
        </div>

        <!-- Event meta -->
        <?php // tribe_get_template_part( 'modules/meta/map' ); ?>
    </div>
    <?php comments_template(); ?>

</div>
