<?php

get_header();
LambAgency\Framework\getLayout('banner');
?>

    <div class="page-wrapper">
        <div class="layoutwidth">

            <div class="page-container">
                <?php
                LambAgency\Framework\getLayout('marketplace', 'single');
                comments_template();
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