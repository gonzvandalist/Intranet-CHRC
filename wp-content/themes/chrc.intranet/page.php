<?php

get_header();
if (!is_front_page()) {
    LambAgency\Framework\getLayout('banner');
}
?>

    <div class="page-wrapper">
        <div class="layoutwidth">

            <div class="page-container">
                <?php
                LambAgency\Framework\getLayout('modules');
                ?>
            </div>

            <div class="page-sidebar">
                <?php
                get_sidebar();
                ?>
            </div>

        </div>
    </div>

<?php
get_footer();