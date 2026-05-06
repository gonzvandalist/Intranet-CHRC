(function( $ ){

    'use strict';

    var moduleID = 'job-vacancies';

    var Module = {

        module: null, // Module element

        init: function(moduleElement) {

            // Init elements
            this.module = moduleElement;
            this.initCategoryOpen();

        },
        initCategoryOpen: function() {

            console.log('opening');

            $('.profileList').on('click', '.handle > a', function (e) {

                e.preventDefault();
                $(this).closest('.profile').toggleClass('open');

            });

        }
    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})( jQuery );