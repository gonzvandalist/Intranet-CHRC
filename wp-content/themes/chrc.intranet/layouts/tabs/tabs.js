(function( $ ){
    
    'use strict';

    var moduleID = 'tabs';

    var Module = {

        module: null,
        tabWrap: null,
        tabs: null,
        mobileTabs: null,
        desktopTabs: null,
        panels: null,
        type: 'horizontal',

        tabsHeight: 0,
        animationTime: 200,
        openTabIndex: 0,
        currentTabIndex: 0,
        scrollPosition: 0,

        init: function(moduleElement) {

            // Init elements
            this.module                 = moduleElement;
            this.tabWrap                = this.module.find('.tab-wrap');
            this.tabs                   = this.module.find('.tab');
            this.mobileTabs             = this.module.find('.tab-panels .tab');
            this.desktopTabs            = this.module.find('.tabs-desktop .tab');
            this.panels                 = this.module.find('.panel');
            this.scrollPosition         = $(window).scrollTop();
            this.tabsHeight             = this.desktopTabs.outerHeight();

            if (this.module.hasClass('sticky')) {
                this.type = 'sticky';
            }
            else if (this.module.hasClass('vertical')) {
                this.type = 'vertical';
            }

            // Init functions
            this.initTabs();

            if (this.type == 'sticky') {
                this.initStickyTabs();
            }
        },

        checkTabHash: function() {

            var instance = this;

            if(window.location.hash) {
                var hash    = window.location.hash.substring(1),
                    targetPanelID  = '#anchor-' + hash;


                instance.panels.each(function() {

                    var anchor = $(this).find(targetPanelID);

                    if (anchor.length) {

                        instance.openTabIndex = $(this).data('tab-item');

                        instance.updateTabs().then(function() {
                            instance.scrollToTab();
                        });
                    }
                });
            }

        },

        initTabs: function() {
            var instance = this;

            instance.tabs.click(function(e) {
                e.preventDefault();

                var clickedTab = $(this);

                instance.openTabIndex = clickedTab.data('tab-item');


                instance.updateTabs().then(function() {

                    if (instance.type == 'sticky') {
                        if ($.device('min', 'tablet-portrait')) {
                            instance.scrollToTab();
                        }
                    }
                    else {
                        if ($.device('max', 'tablet-portrait')) {
                            instance.scrollToTab();
                        }
                    }
                });
            });

            $(window).on('hashchange', function() {
                instance.checkTabHash();
            });

            instance.checkTabHash();
        },

        updateTabs: function() {

            var instance = this;

            var defer = $.Deferred();

            if (instance.currentTabIndex == instance.openTabIndex) {
                defer.resolve();
            }

            var currentPanel   = instance.panels.eq(instance.currentTabIndex),
                openPanel      = instance.panels.eq(instance.openTabIndex),
                openTabMobile  = instance.mobileTabs.eq(instance.openTabIndex),
                openTabDesktop = instance.desktopTabs.eq(instance.openTabIndex);


            // Update active panel

            if (instance.type == 'sticky') {
                openPanel.addClass('open');
                defer.resolve();
            }
            else {
                currentPanel.addClass('animating');

                setTimeout(function() {
                    currentPanel.removeClass('animating');
                    openPanel.addClass('open');

                    defer.resolve();
                }, instance.animationTime);
            }


            // Update active tab

            instance.tabs.removeClass('open');
            instance.panels.removeClass('open');

            openTabMobile.addClass('open');
            openTabDesktop.addClass('open');


            // Update current tab index
            instance.currentTabIndex = instance.openTabIndex;

            // trigger resize event to fix tab issue
            window.dispatchEvent(new Event('resize'));

            return defer.promise();
        },

        scrollToTab: function() {

            var instance = this;

            var scrollElement = null,
                offsetHeight = $.getHeaderOffsetHeight();

            if ($.device('max', 'tablet-portrait')) {
                scrollElement = instance.mobileTabs.eq(instance.openTabIndex);
            }
            else {

                if (instance.type == 'horizontal' || instance.type == 'vertical') {
                    scrollElement = instance.module;
                }
                else if (instance.type == 'sticky') {
                    scrollElement = instance.panels.eq(instance.openTabIndex);
                    offsetHeight += instance.tabsHeight;
                }
            }

            scrollTo(scrollElement, 400, offsetHeight);
        },

        initStickyTabs: function() {

            var instance = this;

            // Update sticky tabs on scroll
            $(window).scroll($.throttle(function() {

                if ($.device('max', 'tablet-portrait')) {
                    return false;
                }

                instance.tabsHeight = instance.desktopTabs.outerHeight();

                instance.scrollPosition = $(this).scrollTop();
                
                instance.updateStickyTabsHeader();
                instance.updateStickyActiveTab();

            }, 20, 0, true));

            instance.updateStickyTabsHeader();
        },

        updateStickyTabsHeader: function() {

            var instance = this;

            var moduleTopPosition = instance.tabWrap.offset().top;

            if (moduleTopPosition - instance.scrollPosition <= $.getHeaderOffsetHeight()) {
                instance.module.addClass('fixed');
            }
            else {
                instance.module.removeClass('fixed');
            }
        },

        updateStickyActiveTab: function() {

            var instance = this;

            var activeTab = 0;

            instance.panels.each(function() {

                var panelTop    = $(this).offset().top,
                    offset      = $.getHeaderOffsetHeight() + instance.tabsHeight;

                if (panelTop - instance.scrollPosition <= offset) {
                    activeTab = $(this).data('tab-item');
                }
            });

            instance.openTabIndex = activeTab;

            instance.updateTabs();
        }
    };

    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})( jQuery );