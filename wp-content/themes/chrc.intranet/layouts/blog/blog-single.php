<?php

// Blog Content
// --------------------

$title      = get_the_title();
$postDate   = get_the_date();
$postAuthor = get_the_author();

$featuredImage = has_post_thumbnail() ? get_the_post_thumbnail_url(null, 'square-small') : false;

// Gallery
// --------------------

$gallery = get_field('gallery');

// Attachments
// --------------------

$fileAttachments = get_field('file_attachments');

// Editing
// --------------------

$editUrl    = \LambAgency\PostTypes\postTypeEditPageUrl(get_post_type(), get_the_ID());
$labels     = null;

if ($editUrl) :
    $obj    = get_post_type_object(get_post_type());
    $labels = get_post_type_labels($obj);
endif;

// Author
//----------------------
$authorID = get_the_author_meta('ID');
$authorData = get_userdata($authorID);
$author = $authorData->display_name;

// Unset author if lambagency role
foreach ($authorData->roles as $role) {
    if ($role == 'lambagency') {
        $author = '';
    }
}

?>


<div class="module mod-blog mod-blog-single">

    <div class="post-share">
        <?php include(locate_template('layouts/components/social-media/social-share.php')); ?>
    </div>

        <div class="post-banner">

            <div class="inside">
                <div class="post-meta">Posted on <span><?php echo $postDate; ?></span><?php if ($author) : ?> by <span><?php echo $author; ?></span><?php endif; ?></div>
            </div>

        </div>

    <div class="blog-content clearfix">

        <?php if ($featuredImage) : ?>
            <img src="<?php echo $featuredImage; ?>" alt="" class="alignleft" />
        <?php endif; ?>

        <?php the_content(); ?>

        <?php include(locate_template('layouts/components/attachments/attachments.php')); ?>

        <?php
        // Show links to Next / Previous update, excluding "TOTO Updates"
        $totoID = get_term_by('slug', 'toto-updates', 'news_articles_category')->term_id;
        if (!has_term($totoID, 'news_articles_category')):
        ?>

          <div class="row">
            <div class="col col-1-2">
              <?php if (get_next_post(false, $totoID)): ?>
                <a class="button button-primary" href="<?php echo esc_url(get_permalink(get_next_post(false, $totoID)->ID)); ?>"><i class="licon licon-angle-left icon-left"></i> Previous Update (Newer)</a>
              <?php endif; ?>
            </div>
            <div class="col col-1-2 text-right">
              <?php if (get_previous_post(false, $totoID)): ?>
                <a class="button button-primary" href="<?php echo esc_url(get_permalink(get_previous_post(false, $totoID)->ID)); ?>">Next Update (Older)<i class="licon licon-angle-right icon-right"></i></a>
              <?php endif; ?>

            </div>
          </div>

        <?php endif; ?>

    </div>


    <?php LambAgency\Util\getGallery(array('gallery' => $gallery)); ?>


    <?php if ($editUrl) : ?>
        <a href="<?php echo $editUrl; ?>" class="button bg-green">Edit <?php echo $labels ? $labels->singular_name : 'Page'; ?></a>
    <?php endif; ?>
</div>
