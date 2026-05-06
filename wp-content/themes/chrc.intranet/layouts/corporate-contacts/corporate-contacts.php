<?php
$module = new \LambAgency\Module\Module();

$paged = !empty($_GET['pn']) ? $_GET['pn'] : 1;
$paged = !empty($paged) && (int)$paged ? $paged : 1;

$keyword = !empty($_GET['keyword']) ? $_GET['keyword'] : '';

$postsPerPage = 12;

$contacts = new WP_Query([
    'post_type'                 => \LambAgency\PostTypes\CORPORATE_CONTACTS_POST_TYPE,
    'orderby'                   => 'title',
    'paged'                     => $paged,
    'posts_per_page'            => $postsPerPage,
    'posts_per_archive_page'    => $postsPerPage,
    's'                         => $keyword,
]);

?>

<div data-module="corporate-contacts" class="module mod-corporate-contacts <?php echo $module->getModuleClasses(); ?>">

    <form role="search" method="get" class="contact-searchform" action="<?php echo get_permalink(); ?>">
        <div class="search-input light">
            <input type="text" id="txtSearch" name="keyword" value="<?php echo $keyword; ?>" placeholder="Search Contacts" />
            <button type="submit">
                <?php echo LambAgency\SVG\svgIcon('search'); ?>
            </button>
        </div>
    </form>

    <?php if ($keyword) : ?>

        <div class="search-message">
            <?php if($contacts->results) : ?>
                Showing corporate contacts matching <strong>'<?php echo $keyword; ?>'</strong>
            <?php else : ?>
                No corporate contacts found matching <strong>'<?php echo $keyword; ?>'</strong>
            <?php endif; ?>

            <a href="<?php echo get_the_permalink(); ?>" class="clear-search"><i class="licon licon-cross"></i>Clear</a>
        </div>

    <?php endif; ?>


    <?php if($contacts) : ?>

        <div data-component="accordion" class="component comp-accordion">

            <?php
            $index = 0;
            while($contacts->have_posts()) :
                $contacts->the_post();

                $address        = get_field('address', $post->ID);
                $contactNumber  = get_field('contact_number', $post->ID);
                $website        = get_field('website', $post->ID);
                $contactPersons = get_field('contact_persons', $post->ID);

                $image = wp_get_attachment_image_src(get_post_thumbnail_id($post->ID), 'square-medium')[0];
                ?>

                <div class="accordion-item padded margined">
                    <h3 class="accordion-title<?php if ($image) { echo ' has-image'; } ?>">
                        <span><?php echo get_the_title($post->ID); ?></span>
                        <?php if ($image) : ?>
                            <div class="contact-image lazy-image" data-src="<?php echo $image; ?>"></div>
                        <?php endif; ?>
                    </h3>

                    <div class="accordion-detail">

                        <?php if($address) : ?>
                            <h3>Address</h3>
                            <p><?php echo $address; ?></p>
                        <?php endif; ?>
                        <?php if($contactNumber) : ?>
                            <h3>Contact Number</h3>
                            <p class="contactNumber"><?php echo $contactNumber; ?></p>
                        <?php endif; ?>
                        <?php if($website) : ?>
                            <h3>Website</h3>
                            <p class="website"><a href="<?php echo $website; ?>" target="_blank"><?php echo $website; ?></a></p>
                        <?php endif; ?>

                        <?php if($contactPersons) : ?>
                            <h3>Contacts</h3>
                            <div class="row contacts">
                                <?php foreach($contactPersons as $person) : ?>
                                    <div class="col col-1-2">
                                        <strong><?php echo $person['name']; ?></strong>
                                        <?php if($person['email']) : ?><br />Email: <a href="mailto:<?php echo $person['email']; ?>"><?php echo $person['email']; ?></a><?php endif; ?>
                                        <?php if($person['contact_number']) : ?><br />Contact Number: <?php echo $person['contact_number']; ?><?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            <?php
            ++$index;
            endwhile;
            wp_reset_postdata();
            ?>

        </div>


        <?php
        $big = 999999999; // need an unlikely integer

        $pagination = paginate_links( array(
            'format'    => '?pn=%#%',
            'current'   => $paged,
            'total'     => $contacts->max_num_pages,
            'next_text' => '>',
            'prev_text' => '<',
        ) );

        include(locate_template('layouts/components/pagination/pagination.php'));
        ?>

    <?php endif; ?>

</div>