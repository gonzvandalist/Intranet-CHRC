<?php

// Categories
//------------------------------

$category = [];

$postType = get_post_type();

if ($showCategories = get_field('show_categories', 'option')) {

    $taxonomyTerm = '';

    if ($postType == \LambAgency\PostTypes\NEWS_ARTICLES_POST_TYPE) {
        $taxonomyTerm = \LambAgency\PostTypes\NEWS_ARTICLES_TAXONOMY;
    } elseif ($postType == \LambAgency\PostTypes\BLOG_POST_TYPE) {
        $taxonomyTerm = \LambAgency\PostTypes\BLOG_TAXONOMY;
    }

    if ($taxonomyTerm && $categories = get_the_terms(get_the_ID(), $taxonomyTerm)) {
        $category_list = $categories;
    }
}


// Post Image
//------------------------------


$summary = strip_tags(get_the_content());

if ($summary && strlen($summary) > 200) {
    $summary = substr($summary, 0, 200);
    $summary = substr($summary, 0, strrpos($summary, " "));
    $etc = "...";
    $summary = $summary . $etc;
}

$featuredImage = has_post_thumbnail() ? get_the_post_thumbnail_url() : false;

?>


<div class="blog-post col col-1-1 col-l-1-1 col-m-1-1 col-s-1-1<?php echo !empty($featuredImage) ? ' with-image' : ''; ?>">

    <div class="inner">
        <div class="date">
            <span><?php echo get_the_date('d'); ?></span>
            <?php echo get_the_date('M Y'); ?>
            
        </div>
        <div class="post-details">

            <?php if (!empty($featuredImage)) : ?>
                <div class="post-image lazy-image" data-src="<?php echo $featuredImage; ?>"></div>
            <?php endif; ?>

            <div class="post-detail">

                <h4 style="<?php echo (!empty($_GET['week']))? 'padding-bottom: 10px' : ''; ?>"><?php the_title(); ?></h4>

                <?php if (!empty($_GET['week'])) : ?>                    
                    <span style="color: #8ac731; font-size: 12px; padding-bottom: 15px; display: block;">Author: <?php the_author(); ?></span>
                <?php endif; ?>

                <?php if (!empty($summary)) : ?>
                    <div class="summary">
                        <?php echo $summary; ?>
                    </div>
                <?php endif; ?>

                <?php if ($showCategories && $category_list) : ?>
                    <?php foreach ($category_list as $category): ?>
                        <?php if ($category->term_id == 51) : ?>
                            <span class="category toolbox-category"><?php echo $category->name; ?></span>
                        <?php else : ?>
                            <span class="category "><?php echo $category->name; ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <a href="<?php the_permalink(); ?>" class="link"></a>

        </div>
    </div>
</div>
