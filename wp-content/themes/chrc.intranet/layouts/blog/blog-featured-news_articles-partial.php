<?php $module->getBackgroundImage(); ?>

    <div class="layoutwidth">
        <?php $module->getTitleBlock(); ?>
    </div>

    <div class="blog-list">
        <div class="layoutwidth">

            <div class="inner-container row grid-no-side-gutter center">
                <?php if($posts) : ?>
                    <?php echo $posts['html']; ?>
                <?php endif; ?>
            </div>

            <?php LambAgency\Util\getButton($fields); ?>

        </div>
    </div>

