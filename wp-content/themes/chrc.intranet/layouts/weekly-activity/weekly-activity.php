<?php
$module = new \LambAgency\Module\Module();


$statistics = \LambAgency\WeeklyActivity\weekActivityStatistics();


?>

<div data-module="new-activity" class="module mod-new-activity shadow <?php echo $module->getModuleClasses(); ?>">

    <div class="activity-title">
        <div class="inside">
            <div class="center">
                <h2>New activity</h2>
                <span>for this week</span>
            </div>
        </div>
    </div>

    <ul class="activity-list">
        <li><a href="<?php echo get_post_type_archive_link(\LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE); ?>" class="animation-bg-fade"><strong><?php echo $statistics[\LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE]; ?></strong>Updates</a></li>
        <li><a href="<?php echo LambAgency\Util\getLink('events'); ?>" class="animation-bg-fade"><strong><?php echo $statistics[\LambAgency\PostTypes\EVENT_POST_TYPE]; ?></strong>Events</a></li>
        <li><a href="<?php echo LambAgency\Util\getLink('resources'); ?>" class="animation-bg-fade"><strong><?php echo $statistics[\LambAgency\PostTypes\RESOURCES_POST_TYPE]; ?></strong>Resources</a></li>
        <li><a href="<?php echo LambAgency\Util\getLink('blog'); ?>" class="animation-bg-fade"><strong><?php echo $statistics[\LambAgency\PostTypes\BLOG_POST_TYPE]; ?></strong>Blogs</a></li>
    </ul>
</div>