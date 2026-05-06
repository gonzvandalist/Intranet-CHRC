<?php

/*
Template Name: Search Page
*/

get_header();
LambAgency\Framework\getLayout('banner');
?>

    <div class="page-wrapper">
        <div class="layoutwidth">

            <div class="page-container">
                <?php
                LambAgency\Framework\getLayout('search-results');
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