<?php
global $post;
$url            = get_permalink($post->ID);
$title          = urlencode(get_the_title($post->ID));

$sharePlatforms = get_field('share_buttons', 'option');
$sharePlatforms = preg_replace('/\s+/', '', $sharePlatforms);
?>

<?php if (class_exists('EasySocialShareButtons3')) : ?>
    <div class="social-share">
        <?php echo do_shortcode('[easy-social-share buttons="' . $sharePlatforms . '" counters=0 style="icon" url="' . $url . '" text="' . $title . '"]'); ?>
    </div>
<?php endif; ?>