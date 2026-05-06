(function ($) {

    'use strict';

    var moduleID = 'accordion';

    var Module = {

        module         : null, // Module element
        accordionType  : null,
        accordionItems : null,
        accordionTitle : null,
        accordionDetail: null,
        contentList    : null,
        contentWrap    : null,
        animationTime  : 200, // Accordion open/close animation time (Milliseconds) should match scss $accordionAnimationDuration


        init: function (moduleElement) {

            // Init elements
            this.module          = moduleElement;
            this.accordionItems  = this.module.find('.accordion-item');
            this.accordionTitle  = this.module.find('.accordion-title');
            this.accordionDetail = this.module.find('.accordion-detail');

            if (this.module.hasClass('default')) {
                this.initDefaultAccordion();
            }
            if (this.module.hasClass('side')) {
                this.initVerticalAccordion();
            }


        },

        initDefaultAccordion: function () {
            var instance = this;

            instance.accordionType = 'default';

            instance.accordionTitle.click(function (e) {
                e.preventDefault();


                var currItemParent = $(this).parent();

                if (!currItemParent.hasClass('animating')) {

                    currItemParent.addClass('animating');
                    currItemParent.toggleClass('open');

                    setTimeout(function () {
                        currItemParent.removeClass('animating');
                    }, instance.animationTime);

                }
            });

        },

        initVerticalAccordion: function () {

            var instance = this;

            instance.accordionType = 'side';
            instance.contentList   = instance.module.find('.accordion-list-wrap');
            instance.contentWrap   = instance.module.find('.accordion-content-wrap');


            instance.accordionTitle.click(function (e) {
                e.preventDefault();

                var currItemParent = $(this).parent();

                if (!currItemParent.hasClass('animating')) {

                    // get index of selected item
                    var index = currItemParent.data('accordion-item');

                    // get selected accordion items (both views)
                    var currItemList    = instance.contentList.find('.accordion-item').eq(index),
                        currItemContent = instance.contentWrap.find('.accordion-item').eq(index);

                    // prevent multiple accordion items to be opened at same time
                    if (currItemList.hasClass('open') && currItemContent.hasClass('open')) {

                        // only collapse for less than tablet-landscape
                        if ($.device('max', 'tablet-landscape')) {
                            currItemList.removeClass('open');
                            currItemContent.removeClass('open');
                        }
                    }
                    else {

                        // reset opened items
                        instance.accordionItems.removeClass('open');
                        instance.accordionDetail.removeClass('open');

                        // set active item
                        currItemList.addClass('open');
                        currItemContent.addClass('open');


                        setTimeout(function () {
                            currItemList.removeClass('animating');
                            currItemContent.removeClass('animating');

                            // show active content
                            currItemContent.find('.accordion-detail').addClass('open');

                        }, instance.animationTime);
                    }
                }
            });


            // on window resize, if 'tablet-landscape' and no accordion items are opened, default
            // the first accordion item to open
            $(window).resize(function () {

                if ($.device('min', 'tablet-landscape')) {

                    var openedAccordion = $(instance).find('.accordion-item.open').length;

                    if (openedAccordion === 0) {

                        // set first accordion to open
                        instance.contentList.find('.accordion-item').eq(0).addClass('open');
                        instance.contentWrap.find('.accordion-item').eq(0).addClass('open').find('.accordion-detail').addClass('open');
                    }
                }
            });
        }


    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})(jQuery);