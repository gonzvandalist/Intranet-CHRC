<?php

get_header();
//LambAgency\Framework\getLayout('banner');
?>

    <div class="page-wrapper">
        <div class="layoutwidth">

            <div id="tribe-events-pg-template">
                <?php tribe_events_before_html(); ?>
                <?php tribe_get_view(); ?>
                <?php tribe_events_after_html(); ?>
            </div> <!-- #tribe-events-pg-template -->

        </div>
    </div>

<?php
get_footer();