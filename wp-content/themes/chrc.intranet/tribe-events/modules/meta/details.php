<?php
/**
 * Single Event Meta (Details) Template
 *
 * Override this template in your own theme by creating a file at:
 * [your-theme]/tribe-events/modules/meta/details.php
 *
 * @package TribeEventsCalendar
 */


$time_format = get_option( 'time_format', Tribe__Date_Utils::TIMEFORMAT );
$time_range_separator = tribe_get_option( 'timeRangeSeparator', ' - ' );

$start_datetime = tribe_get_start_date();
$start_date = tribe_get_start_date( null, false );
$start_time = tribe_get_start_date( null, false, $time_format );
$start_ts = tribe_get_start_date( null, false, Tribe__Date_Utils::DBDATEFORMAT );

$end_datetime = tribe_get_end_date();
$end_date = tribe_get_display_end_date( null, false );
$end_time = tribe_get_end_date( null, false, $time_format );
$end_ts = tribe_get_end_date( null, false, Tribe__Date_Utils::DBDATEFORMAT );

$time_formatted = null;
if ( $start_time == $end_time ) {
	$time_formatted = esc_html( $start_time );
} else {
	$time_formatted = esc_html( $start_time . $time_range_separator . $end_time );
}

$event_id = Tribe__Main::post_id_helper();

/**
 * Returns a formatted time for a single event
 *
 * @var string Formatted time string
 * @var int Event post id
 */
$time_formatted = apply_filters( 'tribe_events_single_event_time_formatted', $time_formatted, $event_id );

/**
 * Returns the title of the "Time" section of event details
 *
 * @var string Time title
 * @var int Event post id
 */
$time_title = apply_filters( 'tribe_events_single_event_time_title', __( 'Time:', 'the-events-calendar' ), $event_id );

$cost = tribe_get_formatted_cost();
$website = tribe_get_event_website_link();
?>

<div class="tribe-events-meta-group tribe-events-meta-group-details">


    <?php
    do_action( 'tribe_events_single_meta_details_section_start' );

    // All day (multiday) events
    if ( tribe_event_is_all_day() && tribe_event_is_multiday() ) :
        ?>

        <div class="label">Start</div>
        <div class="value">
            <abbr class="tribe-events-abbr tribe-events-start-datetime published dtstart" title="<?php esc_attr_e( $start_ts ) ?>"> <?php esc_html_e( $start_date ) ?> </abbr>
        </div>

        <div class="label">End</div>
        <div class="value">
            <abbr class="tribe-events-abbr dtend" title="<?php esc_attr_e( $end_ts ) ?>"> <?php esc_html_e( $end_date ) ?> </abbr>
        </div>

    <?php
    // All day (single day) events
    elseif ( tribe_event_is_all_day() ):
        ?>

        <div class="label">Date</div>
        <div class="value">
            <abbr class="tribe-events-abbr tribe-events-start-datetime published dtstart" title="<?php esc_attr_e( $start_ts ) ?>"> <?php esc_html_e( $start_date ) ?> </abbr>
        </div>

    <?php
    // Multiday events
    elseif ( tribe_event_is_multiday() ) :
        ?>

        <div class="label">Start</div>
        <div class="value">
            <abbr class="tribe-events-abbr updated published dtstart" title="<?php esc_attr_e( $start_ts ) ?>"> <?php esc_html_e( $start_datetime ) ?> </abbr>
        </div>

        <div class="label">End</div>
        <div class="value">
            <abbr class="tribe-events-abbr dtend" title="<?php esc_attr_e( $end_ts ) ?>"> <?php esc_html_e( $end_datetime ) ?> </abbr>
        </div>

    <?php
    // Single day events
    else :
        ?>
		
		<div style="display:none">
		<?php

		//echo date_default_timezone_get() . '<br>';
		//date_default_timezone_set('UTC');
		//echo date_default_timezone_get() . '<br>';
		
		$start_datetime2 = tribe_get_start_date( null, false, $time_format);
		var_dump($start_datetime2);
		date_default_timezone_set('UTC');
		$start_time3 = tribe_get_start_date( null, false, $time_format );
		var_dump($start_time3);

        //$date = new DateTime();
        //$timeZone = $date->getTimezone();
        //echo $timeZone->getName() . '<br>';

        //echo $start_date = tribe_get_start_date( null, false, 'd-m-Y H:i:s');
        //echo '<br>' . $start_date = tribe_get_start_date( null, false, 'd-m-Y H:i:s',  'Australia/Brisbane');
		?>
		</div>

        <div class="label">Date</div>
        <div class="value">
            <abbr class="tribe-events-abbr tribe-events-start-date published dtstart" title="<?php esc_attr_e( $start_ts ) ?>"> <?php esc_html_e( $start_date ) ?> </abbr>
        </div>

        <div class="label">Time</div>
        <div class="value">
            <?php echo $time_formatted; ?>
        </div>

    <?php endif ?>

		<?php
		// Event Cost
		if ( ! empty( $cost ) ) : ?>

            <div class="label">Cost</div>
            <div class="value">
			    <?php esc_html_e( $cost ); ?>
            </div>
		<?php endif ?>
</div>
