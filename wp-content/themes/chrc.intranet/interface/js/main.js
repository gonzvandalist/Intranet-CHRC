(function ($, themeConfig, device, lazyImages) {

    'use strict';

    jQuery(document).ready(function () {
        _main.initCore();
        _main.initModernizrFunctions();
        _main.initIcons();
        _main.initAnimations();
        _main.initLazyImages();
        _main.initScrollTo();
        _main.initEditFeatureImage();
        _main.initEditProfileImage();
    });

    var _main = {

        /**
         * Initialise core website functionality
         */
        initCore: function () {

            $.initHeader(); // Init Header
            $.initMenu(); // Init Menu

            // Init JS
            _main.initModules();
            _main.initComponents();
        },


        /**
         * Initialise module functionality
         */
        initModules: function () {

            // Loop through all modules and initialise
            $('.module').each(function () {
                var moduleID = $(this).data('module');

                // Check if module has module ID defined (data-module="")
                if (typeof moduleID !== 'undefined') {

                    var moduleFuncName = 'mod' + moduleID;

                    // Check if function for module exists
                    if ($.isFunction($.fn[moduleFuncName])) {
                        $(this)[moduleFuncName]();
                    }
                }
            });
        },


        /**
         * Initialise component functionality
         */
        initComponents: function () {

            // Loop through all modules and initialise
            $('.component').each(function () {
                var moduleID = $(this).data('component');

                // Check if module has module ID defined (data-module="")
                if (typeof moduleID !== 'undefined') {

                    var moduleFuncName = 'component' + moduleID;

                    // Check if function for module exists
                    if ($.isFunction($.fn[moduleFuncName])) {
                        $(this)[moduleFuncName]();
                    }
                }
            });
        },


        /**
         * Converts SVG external links to inline html, this allows for complete customisation via css
         * IE 9-11 rely on this as they do not support SVG external links
         */
        initIcons: function () {

            svg4everybody({
                polyfill: true
            });
        },


        /**
         * Modernizr functions for old browsers
         * Add placeholder to input fields for browsers that don't support placeholders (IE9)
         */
        initModernizrFunctions: function () {
            // add placeholder for IE9 and below
            if (typeof Modernizr == 'object') {
                if (Modernizr && !Modernizr.input.placeholder) {
                    $('[placeholder]').focus(function () {
                        var input = $(this);
                        if (input.val() === input.attr('placeholder')) {
                            input.val('');
                            input.removeClass('placeholder');
                        }
                    }).blur(function () {
                        var input = $(this);
                        if (input.val() === '' || input.val() === input.attr('placeholder')) {
                            input.addClass('placeholder');
                            input.val(input.attr('placeholder'));
                        }
                    }).blur();

                    $('[placeholder]').parents('form').submit(function () {
                        $(this).find('[placeholder]').each(function () {
                            var input = $(this);
                            if (input.val() === input.attr('placeholder')) {
                                input.val('');
                            }
                        });
                    });
                }
            }
        },


        /**
         * Initialise on scroll animtions for desktop browsers
         */
        initAnimations: function () {

            if (themeConfig.isDesktop()) {

                var animatedElements = $('.animated').not('[data-animate-hold]');

                animatedElements.appear({
                    force_process: true // Force on load
                });

                // Animate on element appear
                animatedElements.on('appear', function () {
                    $(this).customAnimate();
                });

                // Animate on element disappear
                animatedElements.on('disappear', function () {
                    if (typeof $(this).data('animate-repeat') !== 'undefined') {
                        $(this).customAnimate('hide');
                    }
                });

                // Force appear to run if device state change
                device.on('stateChange', function () {
                    $.force_appear();
                });
            }
            else {
                $('.animated').css('visibility', 'visible');
            }
        },


        /**
         * Initialise lazy loading of images
         */
        initLazyImages: function () {

            lazyImages.init();

            // Force lazy images refresh if device state change
            device.on('stateChange', function () {
                lazyImages.refresh();
            });
        },


        /**
         * Initialise scroll to functionality.
         * Scroll to anchor element on hash change
         * Scroll to element on scroll to link click
         */
        initScrollTo: function () {

            // Hash scroll
            //-------------------

            $(window).on('hashchange', function () {
                _main.checkHash();
            });

            _main.checkHash();


            // Scroll to Elements
            //-------------------

            $('.scroll-to').click(function (e) {
                e.preventDefault();

                var ele = $(this);

                // check for scroll position data attribute
                var scrollToEle = ele.data('scroll-to') !== undefined ? ele.data('scroll-to') : false;
                scrollToEle     = scrollToEle ? $('.' + scrollToEle).first() : false;

                // Target
                var target = scrollToEle ? scrollToEle : this.hash;

                // Duration
                var duration = ele.data('scroll-duration');
                duration     = (duration === undefined) ? 400 : duration;

                scrollTo(target, duration, $.getHeaderOffsetHeight());
            });
        },


        /**
         * Check the hash in the url and scroll to a matching element if found
         * Element must be prefixed with 'anchor-'
         */
        checkHash: function () {
            if (window.location.hash) {
                var hash   = window.location.hash.substring(1),
                    target = $('#anchor-' + hash);

                if (target.length) {

                    var scrollOffset = $.getHeaderOffsetHeight();

                    scrollTo(target, 400, scrollOffset);
                }
            }
        },


        /**
         * Create a displayable image on the edit post page from a hidden input
         */
        initEditFeatureImage: function () {
            var input = $("#input_3_14"),
                url = input.length > 0 ? input.attr('value') : '';


            if(url) {
                var filename = url.substring(url.lastIndexOf('/')+1).replace(/-\d{1,3}x\d{1,3}\./i, ".");

                $("#input_3_4").addClass('gform_hidden');
                $("#field_3_4").append("<div id='gform_preview_3_4'>" +
                    "<div class='ginput_preview'>" +
                    "<img alt='Delete file' title='Delete file' class='gform_delete' src='" + productionJS.baseUrl + "wp-content/plugins/gravityforms/images/delete.png' " +
                    "onclick='$(\"#input_3_14\").val(\"\"); gformDeleteUploadedFile(3, 4, this);' onkeypress='$(\"#input_3_14\").val(\"\"); gformDeleteUploadedFile(3, 4, this);'" +
                    "> <strong>" + filename + "</strong><br><br><img src='" + url + "' alt=''></div></div>");
            }
        },


        /**
         * Create a displayable image on the edit profile page from a hidden input
         */
        initEditProfileImage: function () {
            var input = $("#input_4_4"),
                url = input.length > 0 ? input.attr('value') : '';

            if(url) {
                $("#field_4_3 .ginput_preview").append("<br /><br /><img src='" + url + "' alt='' />");
            }
        }

    };

}(jQuery, themeConfig, device, lazyImages));
