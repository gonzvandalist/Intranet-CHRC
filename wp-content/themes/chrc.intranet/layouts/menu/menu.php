<style>
    header nav .component-search-form {
        display: none;
    }

    header nav.is-opened .component-search-form {
        display: block;
        max-width: 260px;
        margin: 10px auto;
    }
</style>

<div class="menu-wrap menu">

	<a class="mobile-menu-toggle"><span></span></a>   

	<nav role="navigation">
        <div class="menu-container">   
            
        <div data-component="search-form" class="component component-search-form">
            <form role="search" method="get" id="searchForm" class="searchform" action="http://localhost/chrcintranet/">
                <div class="search-input">
                    <input type="text" id="txtSearch" name="s" placeholder="Search" value="">
                    <button type="submit">
                        <svg class="icon" viewBox="0 0 100 100"><path d="M68.88 65.28c6.39-6.92 10.38-16.19 10.38-26.39C79.26 17.48 61.84 0 40.37 0S1.49 17.48 1.49 38.89s17.42 38.89 38.89 38.89c8.74 0 16.77-2.87 23.28-7.74l28.91 28.91c.7.7 1.58 1.06 2.46 1.06.88 0 1.82-.35 2.46-1.06 1.35-1.35 1.35-3.58 0-4.99L68.88 65.28zM8.53 38.89c0-17.54 14.25-31.85 31.85-31.85 17.54 0 31.85 14.25 31.85 31.85S57.97 70.73 40.37 70.73 8.53 56.42 8.53 38.89z"></path></svg>            </button>
                </div>
            </form>
        </div>

            <?php
            
            if(is_archive()){
                ?>
            <ul id="menu-header-top" class="menu menu-main"><li class="active menu-item menu-home"><a href="https://intranet.chrc.qld.gov.au/" aria-current="page">Home</a><div class="hover bg-green"></div></li>
<li class="menu-item menu-updates"><a href="https://intranet.chrc.qld.gov.au/updates">Updates</a><div class="hover bg-dark-blue"></div></li>
<li class="menu-item menu-events"><a href="https://intranet.chrc.qld.gov.au/events/">Events</a><div class="hover bg-blue"></div></li>
<li class="menu-item menu-resources"><a href="https://intranet.chrc.qld.gov.au/resources">Resources</a><div class="hover bg-yellow"></div></li>
<li class="menu-item menu-blog"><a href="https://intranet.chrc.qld.gov.au/blog">Blog</a><div class="hover bg-orange"></div></li>
</ul>
            <ul class="mobile-actions">
                <li class="menu-item">
                    <a class="link" href="https://intranet.chrc.qld.gov.au/profile">My Profile</a>
                </li>
                <li class="menu-item">
                    <a class="link bg-green bg-hover logout-button" href="https://intranet.chrc.qld.gov.au/wp-login.php?action=logout&amp;_wpnonce=5746ea0cdf">Logout</a>
                </li>
            </ul>
                <?php
            }else{
            
            if (has_nav_menu('header-main')) :
                wp_nav_menu(array(
                    'walker'            => new \LambAgency\Custom\HeaderNavWalker(),
                    'theme_location'    => 'header-main',
                    'menu_class'        => 'menu menu-main',
                    'container'         => ''
                ));
            endif;
            }
            ?>

            <ul class="mobile-actions">
                <li class="menu-item">
                    <a class="link" href="<?php echo get_field('profile_page', 'options'); ?>">My Profile</a>
                </li>
                <li class="menu-item">
                    <a class="link bg-green bg-hover logout-button" href="<?php echo wp_logout_url(); ?>">Logout</a>
                </li>
            </ul>
        </div>
	</nav>

</div>