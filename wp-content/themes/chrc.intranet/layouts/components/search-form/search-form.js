(function( $ ){

    'use strict';

    var componentID = 'search-form';

    var Component = {

        component: null, // Component element
        field: null,

        init: function(componentElement) {

            // Init elements
            this.component = componentElement;
            this.field = this.component.find('.search-input');


            // relies on http://easyautocomplete.com/
            if ($.isFunction($.fn.easyAutocomplete)) {

                this.initSearchForm();

            }

        },

        initSearchForm: function(){


            var instance = this,
                options = {
                    url: autocompleteJS.url,
                    getValue: 'title',
                    template: {
                        type: 'custom',
                        method: function(value, item) {
                            return '<a href="' + item.url + '">' + item.title + '</a>';
                        }
                    },
                    list: {
                        /**
                         * string replace for ampersand html entity when select search results
                         */
                        onSelectItemEvent : function() {

                            var value = searchInput.getSelectedItemData().title,
                                decodedAmpValue;

                            if ( value.toLowerCase().indexOf('&#038;') >= 0 ) {
                                decodedAmpValue = value.replace('&#038;', '&');
                            }

                            instance.field.val(decodedAmpValue).trigger("change");
                        },
                        maxNumberOfElements: 10,
                        match: {
                            enabled: true
                        },
                        sort: {
                            enabled: true
                        }
                    }
                };

            instance.easyAutocomplete(options);
        }
    };


    // Initialise component
    $.fn['component' + componentID] = function () {
        Object.create(Component).init($(this));
    };

})( jQuery );