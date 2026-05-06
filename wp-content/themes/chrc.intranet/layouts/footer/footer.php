    <footer id="footer" role="contentinfo">

        <div class="top">
            <div class="layoutwidth">
                <?php echo LambAgency\Util\getSocialIcons(['circles' => true]); ?>
            </div>
        </div>


        <div class="bottom">
            <div class="layoutwidth">

                <div class="footer-nav">
                    <?php
                    if(is_archive()){
                        ?>
                        <div class="menu-footer-main-container"><ul id="menu-footer-main" class="menu"><li class="menu-item menu-have-your-say"><a href="https://haveyoursay.chrc.qld.gov.au/">Have your say</a></li>
<li class="menu-item menu-guardian"><a href="https://intranet.chrc.qld.gov.au/resources/guardian">Guardian</a></li>
</ul></div>
                        <?php
                    }else{
                    if (has_nav_menu('footer-main')) :
                        wp_nav_menu(array(
                            'theme_location'    => 'footer-main',
                            'walker'            => new \LambAgency\Custom\CustomNavWalker()
                        ));
                    endif;
                    }
                    ?>
                </div>

                <div class="legals">
                    &copy; <?php bloginfo(); ?>. All rights reserved.
                </div>

            </div>
        </div>

    </footer>
</div>

<div class="state-indicator"></div>

<?php wp_footer(); ?>

</body>
</html>