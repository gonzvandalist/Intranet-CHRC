<?php

// Blog Content
// --------------------

$title      = get_the_title();
$postDate   = get_the_date();
$postAuthor = get_the_author();

$featuredImage = has_post_thumbnail() ? get_the_post_thumbnail_url() : false;

// Gallery
// --------------------

$gallery = get_field('gallery');


// Editing
// --------------------

$editUrl    = \LambAgency\PostTypes\postTypeEditPageUrl(get_post_type(), get_the_ID());
$labels     = null;

if($editUrl) :
    $obj    = get_post_type_object(get_post_type());
    $labels = get_post_type_labels($obj);
endif;

$price         = get_field('price');
$contactName   = get_field('contact_name');
$contactNumber = get_field('contact_number');
$contactEmail  = get_field('contact_email');

?>


<div class="module mod-blog mod-blog-single marketplace-single">

	<div class="layoutwidth">

        <div class="post-share">
            <?php include(locate_template('layouts/components/social-media/social-share.php')); ?>
        </div>

        <?php if(!empty($featuredImage)) : ?>
            <div class="post-banner">
                <img class="image" src="<?php echo $featuredImage; ?>" />
                <div class="overlay"></div>
                <div class="inside">
                    <div class="post-meta"><span><?php echo $postDate; ?></span></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="blog-content">

            <div class="post-details">
                <?php if(empty($featuredImage)) : ?>
                <span class="post-date"><?php echo $postDate; ?></span>
                <?php endif; ?>
            </div>

            <?php the_content(); ?>

            <div class="further">
                <?php if (!empty($price)) : ?>
                    <div class="price"><?php echo $price; ?></div>
                <?php endif; ?>

                <div class="contact">
                        <div class="name"><?php echo !empty($contactName) ? $contactName : 'No Name Listed'; ?></div>

                    <?php if (!empty($contactNumber)) : ?>
                        <div class="number"><?php echo $contactNumber; ?></div>
                    <?php endif; ?>

                    <?php if (!empty($contactEmail)) : ?>
                        <div class="email"><a href="mailto:<?php echo $contactEmail; ?>"><?php echo $contactEmail; ?></a></div>
                    <?php endif; ?>

                </div>

            </div>

        </div>

        
        <?php LambAgency\Util\getGallery(array('gallery' => $gallery)); ?>



        <?php if($editUrl) : ?>
            <a href="<?php echo $editUrl; ?>" class="button bg-green">Edit <?php echo $labels ? $labels->singular_name : 'Page'; ?></a>
        <?php endif; ?>

    </div>
</div>