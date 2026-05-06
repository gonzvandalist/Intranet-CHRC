<?php
get_header();
LambAgency\Framework\getLayout('banner');
?>
    <div class="page-wrapper">
        <div class="layoutwidth">

            <div class="page-container">
                <?php
                LambAgency\Framework\getLayout('blog', 'list-stand-alone');
                ?>
            </div>

            <div class="page-sidebar">
                <?php
                LambAgency\Framework\getLayout('modules');
                ?>
            </div>

        </div>
    </div>

<?php
get_footer();