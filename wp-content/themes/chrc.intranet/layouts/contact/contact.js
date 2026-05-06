(function( $ ){

    'use strict';

    var moduleID = 'contact';

    var Module = {

        module: null, // Module element

        init: function(moduleElement) {

            // Init elements
            this.module = moduleElement;

            // Init functions
            this.someFunction();
        },

        someFunction: function() {
            var instance = this;

            // Do something
            var something = instance.module.find('.test');
        }
    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})( jQuery );