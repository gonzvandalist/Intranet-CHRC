<div class="menu-wrap menu">

	<a class="mobile-menu-toggle"><span></span></a>

	<nav role="navigation">
        <div class="menu-container">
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