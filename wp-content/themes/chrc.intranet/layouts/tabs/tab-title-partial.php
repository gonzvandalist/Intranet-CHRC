<li data-tab-item="<?php echo $index; ?>" class="tab<?php echo isset($tabItemClass) ? $tabItemClass : ''; ?>">
    <?php if ($tabTitle = get_sub_field('tab_title')) : ?>
        <div class="tab-title"><?php echo $tabTitle; ?></div>
    <?php endif; ?>
</li>