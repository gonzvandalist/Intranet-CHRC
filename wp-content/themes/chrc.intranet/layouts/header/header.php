<!DOCTYPE html>
<!--[if IE 8]>         <html class="no-js lt-ie9 ie8" <?php language_attributes(); ?>> <![endif]-->
<!--[if IE 9]>         <html class="no-js ie9" <?php language_attributes(); ?>> <![endif]-->
<!--[if (gt IE 9)|!(IE)]><!--> <html class="no-js" <?php language_attributes(); ?>> <!--<![endif]-->
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">

	<link rel="profile" href="http://gmpg.org/xfn/11">
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">

	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<?php if (defined('DEV_ENVIRONMENT') && DEV_ENVIRONMENT) : ?>
		<meta name="robots" content="noindex, nofollow"/>
    <?php else : ?>
        <meta name="robots" content="index, follow">
	<?php endif; ?>

	<?php //gravity_form_enqueue_scripts(1, true); ?>

	<?php wp_head(); ?>

</head>

<body <?php body_class(); ?>>

<div class="body-background lazy-image" data-src="<?php echo THEME_IMAGES . 'misc/chrc-background.jpg'; ?>"></div>

<div id="top" class="layout">

    <header>

        <div class="header-main">

            <div class="top-section layoutwidth">
                <?php if ($headerLogo = get_field('header_logo', 'option')) : ?>
                    <div class="header-logo">
                        <a href="<?php echo BASE_URL; ?>" title="<?php bloginfo('name'); ?>">
                            <div class="logo" style="background-image: url(<?php echo $headerLogo['sizes']['square-medium']; ?>)"></div>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="header-right">
                    <?php include(locate_template('layouts/components/search-form/search-form.php')); ?>

                    <?php $user = wp_get_current_user(); ?>
                    <div class="profile">
                        <div class="profile-name">
                            <div class="profile-icon">
                                <?php
                                $userID = get_current_user_id();
                                $profileImage = get_field('profile_image', 'user_' . $userID);

                                if ($profileImage) :
                                ?>
                                    <div class="profile-image lazy-image" data-src="<?php echo $profileImage['sizes']['square-small']; ?>"></div>
                                <?php else : ?>
                                    <?php echo LambAgency\SVG\svgIcon('person'); ?>
                                <?php endif; ?>
                            </div>
                            <h2><?php echo $user->display_name; ?></h2>
                            <i class="licon licon-angle-down"></i>
                        </div>

                        <div class="dropdown">
                            <a href="<?php echo get_field('profile_page', 'options'); ?>" class="section">
                                <h3>My Profile</h3>
                                <p>Here you can manage your profile settings and personal details.</p>
                                <i class="licon licon-angle-right"></i>
                            </a>
                            <div class="section center">
                                <a href="<?php echo wp_logout_url(); ?>" class="button button-round bg-green bg-hover">Logout</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <?php LambAgency\Framework\getLayout('menu'); ?>
        </div>

    </header>