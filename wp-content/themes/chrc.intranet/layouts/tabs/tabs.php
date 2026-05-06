<?php
$module         = new LambAgency\Module\Module();
$fields         = $module->getFields();
$tabsClass      = $fields['type'] == 'vertical' ? ' col col-1-3' : '';
$panelsClass    = $fields['type'] == 'vertical' ? ' col col-2-3' : '';
$sticky         = $fields['type'] == 'sticky';
?>

<div data-module="tabs" class="module mod-tabs padded <?php echo $module->getModuleClasses(); ?>">

    <?php $module->getBackgroundImage(); ?>

    <?php $module->getTitleBlock(); ?>

    <?php $module->getContent(); ?>


    <?php if (have_rows('tabs')) : ?>

        <div class="row tab-wrap">

            <ul class="tabs tabs-desktop<?php echo $tabsClass; ?>">

                <?php
                $index = 0;

                while (have_rows('tabs')) : the_row();
                    $tabItemClass = $index == 0 ? ' first open' : '';
                    include(locate_template('layouts/tabs/tab-title-partial.php'));
                    $index++;
                endwhile; ?>
            </ul>



            <div class="tab-panels<?php echo $panelsClass; ?>">

                <?php $index = 0; ?>

                <?php while (have_rows('tabs')) : the_row(); ?>

                    <?php $tabItemClass = $index == 0 ? ' first open' : ''; ?>

                    <ul class="tabs tabs-mobile">
                        <?php include(locate_template('layouts/tabs/tab-title-partial.php')); ?>
                    </ul>

                    <div class="panel<?php echo $tabItemClass; ?>" data-tab-item="<?php echo $index; ?>">

                        <?php if ($anchor = get_sub_field('anchor')) : ?>
                            <a class="anchor" id="anchor-tab-<?php echo $anchor; ?>"></a>
                        <?php endif; ?>

                        <?php LambAgency\Framework\getFlexibleContent('tab_modules', true); ?>
                    </div>

                    <?php $index++; ?>

                <?php endwhile; ?>
            </div>

        </div>

    <?php endif; ?>


    <?php \LambAgency\Util\getButton($fields); ?>


</div>