(function( $ ){

    'use strict';

    var moduleID = 'blog-featured';

    var Module = {

        module: null, // Module element
        slider: null,
        slides: null,

        init: function(moduleElement) {

            // Init elements
            this.module = moduleElement;
            this.slider = this.module.find('.slider');
            this.slides = this.slider.find('.slide');

            if (this.slides.length > 1) {
                this.initSlides();
            }
        },

        initSlides: function() {

            this.slider.slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                fade: true,
                infinite: false,
                autoplay: true,
                arrows: false,
                dots: true,
                adaptiveHeight: true,
                autoplaySpeed: 8000
            });
        }

    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})( jQuery );