(function( $ ){

    'use strict';

    var componentID = 'accordion';

    var Component = {

        component: null, // Component element
        accordionItems: null,
        animationTime: 200, // Accordion open/close animation time (Milliseconds) should match scss $accordionAnimationDuration


        init: function(componentElement) {

            // Init elements
            this.component = componentElement;

            // Init functions
            this.initAccordion();
        },

        initAccordion: function() {
            var instance = this;

            instance.accordionItems = instance.component.find('.accordion-item');

            instance.accordionItems.each(function() {

                if ($(this).hasClass('toggleable')) {

                    var accordionTitle = $(this).find('.accordion-title');

                    accordionTitle.click(function (e) {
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
                }
            });
        }
    };


    // Initialise component
    $.fn['component' + componentID] = function () {
        Object.create(Component).init($(this));
    };

})( jQuery );