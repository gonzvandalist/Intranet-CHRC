(function( $ ){

    'use strict';

    var menu;

    var Module = {

        body: null,
        navigation: null,
        menuToggle: null,
        subMenuToggles: null,
        animationTime: 400,

        init: function() {

            this.body =  $('body');
            this.navigation = $('.menu-wrap nav');
            this.menuToggle = $('.mobile-menu-toggle');

            this.initMobileMenu();
            this.initSubMenu();

        },

        initMobileMenu: function () {

            var instance = this,
                animationTimer;

            instance.menuToggle.click(function (e) {
                e.preventDefault();


                $(this).toggleClass('active');
                instance.body.toggleClass('menu-active');
                instance.navigation.toggleClass('is-opened');
                instance.navigation.addClass('animating');

                clearTimeout(animationTimer);

                animationTimer = setTimeout(function() {
                    instance.navigation.removeClass('animating');
                }, instance.animationTime);

            });
        },

        initSubMenu: function () {

            var instance = this;
            instance.subMenuToggles = instance.navigation.find('.sub-menu-toggle');

            instance.subMenuToggles.click(function() {
                $(this).parent().toggleClass('open');
            });
        }
    };


    $.initMenu = function() {
        menu = Object.create(Module);
        menu.init();
    };


})( jQuery );