(function( $ ){

    'use strict';

    var moduleID = 'bloglist';

    var Module = {

        module: null, // Module element
        list: null,
        blogUtilForm : null,

        init: function(moduleElement) {

            // Init elements
            this.module = moduleElement;
            this.list = this.module.find('.blog-list');

            if (this.list.length) {

                this.blogUtilForm = this.module.find('.blog-util form');

                this.list.ajaxLoader({
                    action: 'blogPosts',
                    form: this.blogUtilForm
                });

                this.list.on('loadPosts', function () {
                    lazyImages.refresh();
                });

            }


        }
    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})( jQuery );