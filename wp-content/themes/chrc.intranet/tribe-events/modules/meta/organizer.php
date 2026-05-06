<?php
/**
 * Single Event Meta (Organizer) Template
 *
 * Override this template in your own theme by creating a file at:
 * [your-theme]/tribe-events/modules/meta/details.php
 *
 * @package TribeEventsCalendar
 */

$organizer_ids = tribe_get_organizer_ids();
$multiple = count( $organizer_ids ) > 1;

$phone = tribe_get_organizer_phone();
$email = tribe_get_organizer_email();
$website = tribe_get_organizer_website_link();
?>

<div class="tribe-events-meta-group tribe-events-meta-group-organizer">
	<div class="label">Contact</div>

    <div class="value">
        <?php
        do_action( 'tribe_events_single_meta_organizer_section_start' );

        foreach ( $organizer_ids as $organizer ) {
            if ( ! $organizer ) {
                continue;
            }

            ?>
            <div>
                <?php echo tribe_get_organizer( $organizer ) ?>
            </div>
            <?php
        }

        if ( ! $multiple ) { // only show organizer details if there is one
            if ( ! empty( $phone ) ) {
                ?>
                <div class="details">
                    <strong>
                        <?php esc_html_e( 'Phone:', 'the-events-calendar' ) ?>
                    </strong>
                    <?php echo esc_html( $phone ); ?>
                </div>
                <?php
            }//end if

            if ( ! empty( $email ) ) {
                ?>
                <div class="details">
                    <strong>
                        <?php esc_html_e( 'Email:', 'the-events-calendar' ) ?>
                    </strong>
                    <span class="email">
                        <?php echo esc_html( $email ); ?>
                    </span>
                </div>
                <?php
            }//end if

            if ( ! empty( $website ) ) {
                ?>
                <div class="details">
                    <strong>
                        <?php esc_html_e( 'Website:', 'the-events-calendar' ) ?>
                    </strong>
                    <span class="website">
                        <?php echo $website; ?>
                    </span>
                </div>
                <?php
            }//end if
        }//end if

        do_action( 'tribe_events_single_meta_organizer_section_end' );
        ?>
    </div>
</div>
