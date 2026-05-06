(function( $ ){

    'use strict';

    var componentID = 'gallery';

    var Component = {

        component: null, // Component element
        gallery: null,

        init: function(componentElement) {

            // Init elements
            this.component = componentElement;
            this.gallery = this.component.find('a.gallery');

            // Init functions
            this.initBlogGallery();
        },

        initBlogGallery: function() {
            var instance = this;

            instance.gallery.featherlightGallery({
                openSpeed: 300,
                previousIcon: '',
                nextIcon: '',

                afterContent: function(element) {

                    var target = this.$currentTarget,
                        targetThumbnail = target.find('.gallery-thumbnail');

                    var dataCaption = targetThumbnail.data('caption'),
                        dataTitle   = targetThumbnail.data('title');

                    //remove previous instance before append
                    this.$instance.find('.caption-block').remove();

                    if (dataCaption) {

                        $('<div>', {
                            'class' : 'caption-block'
                        })
                        .append($('<span>',{
                            'class' : 'caption',
                            'text' : dataCaption
                        }))
                        .appendTo( this.$instance.find('.featherlight-content') );
                    }
                }
            });
        }
    };


    // Initialise component
    $.fn['component' + componentID] = function () {
        Object.create(Component).init($(this));
    };

})( jQuery );