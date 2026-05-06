<?php

$module = new \LambAgency\Module\Module();

$paged = isset($_GET['pn']) && !empty($_GET['pn']) ? (int)$_GET['pn'] : 1;
$paged = !empty($paged) && (int)$paged ? $paged : 1;

$keyword = isset($_GET['keyword']) && !empty($_GET['keyword']) ? sanitize_text_field($_GET['keyword']) : '';

$usersPerPage = 12;

$args = [
    'number'        => 999999, // Will override, used to get max number of users
    'orderby'       => 'display_name',
    'meta_query' => array(
        'relation' => 'AND',
        array(
            'key'     => 'public_profile',
            'value'   => true,
            'compare' => '='
        ),
    )
];

if($keyword) {
    $args['meta_query'][] = array(
        'relation' => 'OR',
        array(
            'key'     => 'first_name',
            'value'   => $keyword,
            'compare' => 'LIKE'
        ),
        array(
            'key'     => 'last_name',
            'value'   => $keyword,
            'compare' => 'LIKE'
        ),
        array(
            'key'     => 'job_title',
            'value'   => $keyword,
            'compare' => 'LIKE'
        ),
    );
}



// Get total user count and pages
$userCountQuery = new WP_User_Query($args);
$userCount = $userCountQuery->get_results();

$totalUsers = $userCount ? count($userCount) : 1;
$totalPages = ceil($totalUsers / $usersPerPage);
$totalPages = (int)$totalPages;


// Get paged users
$pagedArgs = $args;
$pagedArgs['paged'] = $paged;
$pagedArgs['number'] = $usersPerPage;

$users = new WP_User_Query($pagedArgs);

?>

<div data-module="profile-listing" class="module mod-profile-listing shadow <?php echo $module->getModuleClasses(); ?>">


    <form role="search" method="get" class="profile-searchform" action="<?php echo get_permalink(); ?>">
        <div class="search-input light">
            <input type="text" id="txtSearch" name="keyword" value="<?php echo $keyword; ?>" placeholder="Search Staff" />
            <button type="submit">
                <?php echo LambAgency\SVG\svgIcon('search'); ?>
            </button>
        </div>
    </form>

    <?php if ($keyword) : ?>

        <div class="search-message">
            <?php if($users->results) : ?>
                Showing staff matching <strong>'<?php echo $keyword; ?>'</strong>
            <?php else : ?>
                No staff found matching <strong>'<?php echo $keyword; ?>'</strong>
            <?php endif; ?>

            <a href="<?php echo get_the_permalink(); ?>" class="clear-search"><i class="licon licon-cross"></i>Clear</a>
        </div>

    <?php endif; ?>


    <?php if($users->results) : ?>
        <div class="profile-list">

            <?php
            foreach ($users->results as $user) :

                $profileImage   = get_field('profile_image', 'user_' . $user->ID);
                $image          = $profileImage['sizes']['thumbnail'];

                $jobTitle       = get_field('job_title', 'user_' . $user->ID);
                $departments     = \LambAgency\User\currentUserDepartments($user->ID, 1);

                $department = count($departments) ? $departments[0]->post_title : '';
                ?>
                    <div class="profile">
                        <div class="profile-image-container">
                            <?php if($image) : ?>
                                <div class="profile-image lazy-image" data-src="<?php echo $image; ?>"></div>
                            <?php endif; ?>
                        </div>

                        <div class="user-details">
                            <div class="inside">
                                <h3><?php echo $user->display_name; ?></h3>
                                <?php if($jobTitle) : ?><div class="job-title"><?php echo $jobTitle; ?></div><?php endif; ?>
                                <?php if($department) : ?><div class="department"><?php echo $department; ?></div><?php endif; ?>
                            </div>
                        </div>

                    </div>

            <?php endforeach; ?>

        </div>

        <?php
        $big = 999999999; // need an unlikely integer

        $pagination = paginate_links( array(
            'format'    => '?pn=%#%',
            'current'   => $paged,
            'total'     => $totalPages,
            'next_text' => '>',
            'prev_text' => '<',
        ) );

        include(locate_template('layouts/components/pagination/pagination.php'));
        ?>
    <?php endif; ?>

</div>