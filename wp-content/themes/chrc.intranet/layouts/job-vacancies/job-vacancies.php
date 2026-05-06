<?php
$module         = new \LambAgency\Module\Module();

$paged = !empty($_GET['pn']) ? $_GET['pn'] : 1;
$paged = !empty($paged) && (int)$paged ? $paged : 1;

$postsPerPage = 12;

$jobs = new WP_Query([
    'post_type'                 => \LambAgency\PostTypes\JOBS_POST_TYPE,
    'paged'                     => $paged,
    'posts_per_page'            => $postsPerPage,
    'posts_per_archive_page'    => $postsPerPage,
]);

?>

<div data-module="job-vacancies" class="module mod-job-vacancies <?php echo $module->getModuleClasses(); ?>">

    <?php if($jobs->have_posts()) : ?>
        <div data-component="accordion" class="component comp-accordion">

            <?php
            $index = 0;
            while($jobs->have_posts()) :
                $jobs->the_post();

                $jobID      = get_field('job_id', $post->ID);
                $closeDate  = get_field('close_date', $post->ID);
                $resources  = get_field('resources', $post->ID);


                // Job apply link
                $externalLink       = get_field('external_application_link', $post->ID);

                if($externalLink) {
                    $applicationLink = $externalLink;
                }
                else {
                    $applicationLink    = \LambAgency\Util\getLink('job-vacancies-apply') . "?job=" . $post->ID;
                }
                ?>


                <div class="accordion-item padded toggleable<?php if ($index == 0) { echo ' open'; } ?>">
                    <h3 class="accordion-title"><?php echo $jobID ? $jobID . ' - ' : ''; echo get_the_title($post->ID); ?></h3>
                    <div class="accordion-detail">
                        <?php if(!empty($closeDate)) : ?>
                            <h3>Close Date</h3>
                            <p><?php echo $closeDate; ?></p>
                        <?php endif; ?>

                        <div class="description">
                            <h3>Description</h3>
                            <?php echo apply_filters('the_content', $post->post_content); ?>
                        </div>

                        <?php if(!empty($resources)) : ?>
                            <div class="resources">
                                <h3>Resources</h3>
                                <ul>
                                    <?php foreach ($resources as $resource) : ?>

                                        <?php $link = $resource['type'] && !empty($resource[$resource['type']]) ? $resource[$resource['type']] : ''; ?>

                                        <?php if($link) : ?>
                                            <li class="<?php echo $resource['type']; ?>">
                                                <a href="<?php echo $link; ?>"><?php echo $resource['title']; ?></a>
                                            </li>
                                        <?php endif; ?>

                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="actions">
                            <a href="<?php echo $applicationLink; ?>" class="button bg-green bg-hover"<?php if($externalLink) : ?> target="_blank"<?php endif; ?>>Apply Now</a>
                        </div>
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
            'total'     => $jobs->max_num_pages,
            'next_text' => '>',
            'prev_text' => '<',
        ) );

        include(locate_template('layouts/components/pagination/pagination.php'));
        ?>

    <?php else : ?>

        <div class="search-message">
            <?php if ($paged > 1) : ?>
                No jobs were found.
            <?php else : ?>
                No job vacancies are currently available.
            <?php endif; ?>
        </div>

    <?php endif; ?>
</div>