<?php

$postType   = isset($postType) ? $postType : '';
$link       = \LambAgency\PostTypes\postTypeCreatePageUrl($postType);

if($link) :
    $obj    = get_post_type_object($postType);
    $labels = get_post_type_labels($obj);

    ?>

    <div class="blog-create">
        <h3>Write your own <?php echo $labels->singular_name; ?></h3>
        <a href="<?php echo $link; ?>" class="button bg-green">Create <?php echo $labels->singular_name; ?></a>
    </div>

<?php endif; ?>