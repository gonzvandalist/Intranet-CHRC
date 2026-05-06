(function( $ ){

    'use strict';

    var header;

    var Module = {

        body: null,
        header: null,
        minBaseScroll: 0,
        minScroll: 50,
        scrollTop: 0,
        headerHeight: 0,

        init: function() {

            this.body = $('body');
            this.header = $('header');

            this.calculateHeaderHeight();
            this.initStickyHeader();
        },

        initStickyHeader: function() {

            var instance = this;

            $(window).scroll($.throttle(function() {

                var scrollTopNew = $(this).scrollTop();

                if (scrollTopNew > instance.minBaseScroll + instance.minScroll) {
                    instance.header.addClass('compact-a');
                    instance.body.addClass('compact-header-a');
                }
                else {
                    instance.header.removeClass('compact-a');
                    instance.body.removeClass('compact-header-a');
                }

                if (scrollTopNew > instance.scrollTop) {

                    if (scrollTopNew > instance.minScroll) {
                        instance.header.addClass('compact');
                        instance.body.addClass('compact-header');
                    }
                }
                else if (scrollTopNew < instance.scrollTop) {
                    instance.header.removeClass('compact');
                    instance.body.removeClass('compact-header');
                }

                instance.scrollTop = scrollTopNew;

            }, 20, 0, true));

            device.on('stateChange', function() {
                instance.calculateHeaderHeight();
            });

            // Trigger scroll
            $(window).scroll();
        },

        calculateHeaderHeight: function() {

            var instance = this;

            var headerHeight = instance.header.outerHeight();

            // Add admin bar height offset
            headerHeight += instance.body.hasClass('admin-bar') ? $('#wpadminbar').outerHeight() : 0;

            instance.headerHeight = headerHeight;
        },
        
        isFixedHeader: function() {

            var instance = this;

            return instance.body.hasClass('header-fixed');
        }
    };

    $.initHeader = function() {
        header = Object.create(Module);
        header.init();
    };

    $.getHeaderOffsetHeight = function() {

        var offsetHeight = 0;
        
        if (header.isFixedHeader()) {
            offsetHeight = header.headerHeight;
        }

        return offsetHeight;
    };

    $.getHeaderHeight = function() {
        return header.headerHeight;
    };

})( jQuery );