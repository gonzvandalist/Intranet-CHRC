<aside id="sidebar" class="module mod-sidebar" data-module="sidebar" role="complementary">
    <?php if (is_active_sidebar('page')) : ?>
        <div id="primary" class="widget-area">
            <ul>
                <?php dynamic_sidebar('page'); ?>
            </ul>
        </div>
    <?php endif; ?>

    <!--div class="widget widget_polls-widget">
        <h2 class="widget-title">Polls</h2>
        <?= do_shortcode('[poll id="123"]') ?>
    </div-->
</aside>
