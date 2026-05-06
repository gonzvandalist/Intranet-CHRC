<?php
get_header('talking-points-weekly');
LambAgency\Framework\getLayout('banner-talking-points-weekly');

$week = isset($_GET['week']) ? sanitize_text_field(wp_unslash($_GET['week'])) : '';
?>

<div class="page-wrapper">
    <div class="layoutwidth">

        <div class="full-width-page-container">            

            <?php
            LambAgency\Framework\getLayout('blog', 'list-weekly-talking-points');
            LambAgency\Framework\getLayout('modules');
            ?>
        </div>        

    </div>
</div>

<?php
get_footer('talking-points-weekly');