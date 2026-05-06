(function( $ ){

    'use strict';

    var componentID = 'base';

    var Component = {

        component: null, // Component element

        init: function(componentElement) {

            // Init elements
            this.component = componentElement;

            // Init functions
            this.someFunction();
        },

        someFunction: function() {
            var instance = this;

            // Do something
            var something = instance.component.find('.test');
        }
    };


    // Initialise component
    $.fn['component' + componentID] = function () {
        Object.create(Component).init($(this));
    };

})( jQuery );