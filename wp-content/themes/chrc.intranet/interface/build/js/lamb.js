/**
 * ======================================================================
 * JQUERY APPEAR PLUGIN
 * ======================================================================
 * Listen to scroll event and trigger appear function when the bound
 * element scrolls into view. Trigger the disappear function when the
 * element scrolls out of view.
 *
 * Copyright (c) 2012 Andrey Sidorov
 * licensed under MIT license.
 * GitHub: https://github.com/morr/jquery.appear/
 * Version: 0.3.6
 * ======================================================================
 */
(function($) {
    var selectors = [];

    var check_binded = false;
    var check_lock = false;
    var defaults = {
        interval: 250,
        force_process: false
    };
    var $window = $(window);

    var $prior_appeared = [];

    function process() {
        check_lock = false;
        for (var index = 0, selectorsLength = selectors.length; index < selectorsLength; index++) {
            var $appeared = $(selectors[index]).filter(function() {
                return $(this).is(':appeared');
            });

            $appeared.trigger('appear', [$appeared]);

            if ($prior_appeared[index]) {
                var $disappeared = $prior_appeared[index].not($appeared);
                $disappeared.trigger('disappear', [$disappeared]);
            }
            $prior_appeared[index] = $appeared;
        }
    };

    function add_selector(selector) {
        selectors.push(selector);
        $prior_appeared.push();
    }

    // "appeared" custom filter
    $.expr[':']['appeared'] = function(element) {
        var $element = $(element);
        if (!$element.is(':visible')) {
            return false;
        }

        var window_left = $window.scrollLeft();
        var window_top = $window.scrollTop();
        var offset = $element.offset();
        var left = offset.left;
        var top = offset.top;

        if (top + $element.height() >= window_top &&
            top - ($element.data('appear-top-offset') || 0) <= window_top + $window.height() &&
            left + $element.width() >= window_left &&
            left - ($element.data('appear-left-offset') || 0) <= window_left + $window.width()) {
            return true;
        } else {
            return false;
        }
    };

    $.fn.extend({
        // watching for element's appearance in browser viewport
        appear: function(options) {
            var opts = $.extend({}, defaults, options || {});
            var selector = this.selector || this;
            if (!check_binded) {
                var on_check = function() {
                    if (check_lock) {
                        return;
                    }
                    check_lock = true;

                    setTimeout(process, opts.interval);
                };

                $(window).scroll(on_check).resize(on_check);
                check_binded = true;
            }

            if (opts.force_process) {
                setTimeout(process, opts.interval);
            }
            add_selector(selector);
            return $(selector);
        }
    });

    $.extend({
        // force elements's appearance check
        force_appear: function() {
            if (check_binded) {
                process();
                return true;
            }
            return false;
        }
    });
})(function() {
    if (typeof module !== 'undefined') {
        // Node
        return require('jquery');
    } else {
        return jQuery;
    }
}());
/**
 * ======================================================================
 * AJAX LOADER
 * ======================================================================
 *
 * TODO: ajax loader documentation
 *
 * Dependencies: jquery-throttle.js
 * Authors: Carlton - LambAgency
 * ======================================================================
 *
 * Function Implementation:
 *
 *  var modBlog = $('.mod-blog');                       // THe module
 *      blogList = modBlog.find('.blog-list');          // The listing container
 *      blogUtilForm = modBlog.find('.blog-util form'); // The optional filtering form
 *
 *  blogList.ajaxLoader({
 *      action: 'blogPosts',    // The ajax action, defined in functions/ajax.php
 *      form: blogUtilForm      // optional
 *  });
 *
 * ======================================================================
 */

(function( $, window, document, undefined ){

    // Plugin constructor
    var ajaxLoader = function( element, options ){

        this.element        = element;
        this.$element       = $(element);
        this.$elementInner  = this.$element.find('.inner-container');
        this.options        = options;
        this.loading        = false; // Holds true if loading in progress
        this.searching      = false; // Holds true if search in progress

        this.$elementForm   = this.options.form;

        // Remove object from options
        delete this.options['form'];

        // Get defaults set by data attributes
        this.data = {
            postsPerPage: this.$element.data( "posts-per-page" ),
            postType: this.$element.data( "post-type" ),
            maxPages: this.$element.data( "max-pages" ),
            page: this.$element.data( "page" ),
            nextPage: this.$element.data( "next-page" ),
            cat: this.$element.data( "cat" ),
            taxonomy: this.$element.data( "taxonomy" ),
            term: this.$element.data( "term" ),
            myDepartment: this.$element.data( "my-department" )
        };
    };

    // the plugin prototype
    ajaxLoader.prototype = {

        // loader defaults
        defaults: {
            page: 1,
            postsPerPage: 6,
            postType: 'post'
        },

        /**
         * Initialise plugin
         *
         * @returns {ajaxLoader} - Return ajax loader instance
         */
        init: function() {

            var self = this;

            // Config
            //---------------------------------

            // Config which is updated via form filtering
            this.config = $.extend({}, this.defaults, this.options, this.data);

            // Holds default config
            this.defaultConfig = $.extend({}, this.config);


            // Load More
            //---------------------------------

            this.loadMoreElement = document.createElement('DIV');

            this.loadMoreElement.className = 'load-more';
            this.loadMoreElement.innerHTML = 'Load More';
            this.loadMoreElement.setAttribute('data-loading', 'Loading');

            // Hide load more if no more posts on first load
            if (this.config.nextPage > this.config.maxPages) {
                this.loadMoreElement.className = this.loadMoreElement.className + ' hidden';
            }

            this.$elementInner[0].parentNode.insertBefore(this.loadMoreElement, this.$elementInner[0].nextSibling);

            this.loadMoreElement.addEventListener('click', function(e) {
                e.preventDefault();

                if (!self.loading) {
                    $(self.loadMoreElement).addClass('loading');

                    self.loadPosts().then(function() {
                        $(self.loadMoreElement).removeClass('loading');
                    });
                }
            });


            // Form Filtering
            //---------------------------------

            if (this.$elementForm) {

                // Form submit handler
                this.$elementForm.submit(function(e) {
                    e.preventDefault();

                    // Loop through each form input and assign name value pair to config
                    $.each($(this).find(':input'), function(i, field) {

                        var $field = $(field),
                            valueChanged = (self.config[$field.attr('name')] != $field.val());


                        // Assign new value to config
                        self.config[$field.attr('name')] = $field.val();


                        // If order field, check for orderby attribute and set orderby
                        if ($field.attr('name') == 'order') {
                            var orderby = $field.find(':selected').data('orderby');

                            self.config.orderby = orderby ? orderby : '';
                        }


                        // Check if category changed and push category href to history
                        if ($field.attr('name') == 'cat') {
                            if (valueChanged) {
                                var categoryHref = $field.find(':selected').data('href');
                                history.pushState(self.config, '', categoryHref);
                            }
                        }
                    });


                    // Action new ajax search
                    self.$elementForm.addClass('loading');
                    self.$element.addClass('loading');

                    self.newSearch().then(function() {
                        self.$elementForm.removeClass('loading');
                        self.$element.removeClass('loading');
                    });
                });


                // Submit form on select field change
                this.$elementForm.find('select').on('change', function() {
                    self.$elementForm.submit();
                });
            }


            // State Change
            //---------------------------------

            window.onpopstate = function(event) {

                if (event.state) {
                    // Update config to previous state
                    self.config = event.state;
                }
                else {
                    // Update config to default state
                    self.config = self.defaultConfig;
                }


                // Update category fields to match the category of the new state
                $.each(self.$elementForm.find(':input'), function(i, field) {

                    var $field = $(field),
                        key = $(field).attr('name');

                    // Check if field has value in config
                    if (self.config.hasOwnProperty(key)) {

                        var value = self.config[key];

                        // Check if order field
                        if (key == 'order') {

                            var selectFieldIndex = 0,
                                orderbyValue = '';

                            // If orderby is set find appropriate order option and set to active
                            if (self.config.hasOwnProperty('orderby') && self.config['orderby'] != '') {
                                orderbyValue = self.config['orderby'];
                            }

                            $field.find('option').each(function(i) {

                                var $option = $(this);

                                if ($option.val() == value) {

                                    if ($option.data('orderby') && (orderbyValue == $option.data('orderby'))) {
                                        selectFieldIndex = i;
                                    }
                                    else if (!orderbyValue && !$option.data('orderby')) {
                                        selectFieldIndex = i;
                                    }
                                }

                            });

                            $field.prop('selectedIndex', selectFieldIndex);
                        }
                        // Update field value to match config
                        else {
                            $field.val(value);
                        }
                    }
                    // Set field to default
                    else {

                        // Set select field to first option
                        if ($field.get(0).tagName == 'SELECT') {
                            $field.prop('selectedIndex', 0);
                        }
                        // Set input to empty string
                        else {
                            $field.val($field.val(''));
                        }
                    }
                });


                // Action new ajax search
                self.$elementForm.addClass('loading');
                self.$element.addClass('loading');

                self.newSearch().then(function() {
                    self.$elementForm.removeClass('loading');
                    self.$element.removeClass('loading');
                });
            };

            return this;
        },


        /**
         * Create a new search, resets the page to 1 and sets the searching status
         * to true while searching.
         *
         * @returns {*} - Returns a promise for the ajax get posts call used by loadPosts
         */
        newSearch: function() {

            var self = this;

            var defer = $.Deferred();

            self.searching = true;
            self.config.page = 1; // Set Page to 1

            self.loadPosts().then(function() {

                self.searching = false;
                defer.resolve();
            });

            return defer.promise();
        },

        /**
         * Load WP posts using the ajax get posts functions.
         * Allows filtering by category, ordering and pagination.
         *
         * @returns {*} - Returns a promise for the ajax get posts call
         */
        loadPosts: function() {

            var self = this;
            self.loading = true;

            var defer = $.Deferred();

            var dateTime = new Date().getTime();

            var data = {
                'action'            : this.config.action,
                'page'              : this.config.page,
                'posts_per_page'    : this.config.postsPerPage,
                'post_type'         : this.config.postType,
                'taxonomy'          : this.config.taxonomy,
                'term'              : this.config.term,
                'cat'               : this.config.cat,
                'order'             : this.config.order,
                'orderby'           : this.config.orderby
            };

            $.ajax({
                type: 'post',
                url: productionJS.ajaxUrl + '?_=' + dateTime,
                dataType: 'json',
                data: data,
                success: function(response) {

                    // Clear container if first page of posts
                    if (self.config.page == 1) {
                        self.$elementInner.html('');
                    }

                    self.$elementInner.append(response['html']); // Append response to container

                    self.config.page        = response['nextPage'];
                    self.config.maxPages    = response['maxPages'];


                    // Show load more if additional pages, hide otherwise
                    if (self.config.page > self.config.maxPages) {
                        $(self.loadMoreElement).addClass('hidden');
                    }
                    else {
                        $(self.loadMoreElement).removeClass('hidden');
                    }
                },
                error: function(errorThrown) {
                    console.log("Error: " + errorThrown);
                },
                complete: function() {
                    self.loading = false;

                    // Trigger load posts completed callback
                    self.$element.trigger('loadPosts', {});

                    defer.resolve();
                }
            });

            return defer.promise();
        }
    };

    ajaxLoader.defaults = ajaxLoader.prototype.defaults;

    $.fn.ajaxLoader = function(options) {
        return this.each(function() {
            new ajaxLoader(this, options).init();
        });
    };

})( jQuery, window , document );
/**
 * =======================================================
 * ANIMATE
 * =======================================================
 * Element show and hide animations
 *
 * Authors: Carlton - LambAgency
 * =======================================================
 *
 * Plugin can be called on single or multiple elements.
 * Allows for both entrance and hiding animations.
 *
 * Uses Data Attributes for element specific animation options:
 * data-animate : - This will be the animation CSS class that will be added
 * data-animate-delay : - The animation delay in milliseconds
 * data-animate-duration : - The duration of the animation, ensure delay class is generated in css (d200)
 *
 *
 * Animate Element Example:
 * var elements = $('.sample-elements');
 * elements.customAnimate({delay: 400});
 *
 *
 * Hide Element Example:
 * var elements = $('.sample-elements');
 * elements.customAnimate('hide');

 * Example Element:
 * <div class="sample element" data-animate="fadeIn" data-animate-duration="600" data-animate-delay="1000"></div>
 *
 * ======================================================================
 */
;(function ( $, window, document, undefined ) {

    var methods = {

        /**
         * Animate an element by adding a css animation class.
         * Allows for animation duration, effect and delay options.
         * Uses the element data attribute for options overrides.
         *
         * @param options - Animation options.
         */
        animate: function(options) {

            var element = $(this);

            var dataOptions = {
                animation:  element.data('animate'),
                delay:      element.data('animate-delay'),
                duration:   element.data('animate-duration')
            };

            var $options = $.extend({}, options, dataOptions);

            setTimeout(function() {
                if ($options.duration !== undefined) {
                    element.addClass('d' + $options.duration);
                }

                element.addClass($options.animation).css('visibility', 'visible');
            }, $options.delay);
        },

        /**
         * Hide the animated element, removes any animation classes added by the animate function.
         * Sets the element visibility to hidden.
         *
         * @param options - Not used
         */
        hide: function(options) {

            var element     = $(this),
                animation   = element.data('animate'),
                duration    = element.data('animate-duration');

            element.removeClass(animation);
            element.removeClass('d' + duration);
            element.css('visibility', '');
        }
    };


    $.fn.customAnimate = function ( methodOrOptions ) {

        var defaults = {
            animation:  undefined, // CSS Animation name (string)
            duration:   undefined, // Animation duration (ms), ensure delay class is generated in css (d200)
            delay:      0          // Animation Delay (ms)
        };

        // If method is called
        if (methods[methodOrOptions]) {

            this.each(function() {
                return methods[methodOrOptions].apply(this, Array.prototype.slice.call( arguments, 1 ));
            });

        // Default to animate element
        } else if ( typeof methodOrOptions === 'object' || ! methodOrOptions ) {

            var options     = $.extend( {}, defaults, methodOrOptions),
                $arguments  = arguments;

            this.each(function() {
                return methods.animate.apply(this, $arguments); // Animate element
            });
        // If method called does not exist
        } else {
            $.error( 'Method ' +  methodOrOptions + ' does not exist on customAnimate' );
        }
    };


})( jQuery, window, document );
/**
 * ======================================================================
 * DEVICE STATE
 * ======================================================================
 * Create window resize listener to trigger resize events. Also triggers
 * an event when it checks a device state change, e.g. mobile to tablet,
 * by using a state holder DOM element with media queries attached.
 *
 * Also contains methods that allow the user to check the current state
 * the device (e.g. if is mobile, greater than tablet, etc)
 *
 * Dependencies: jquery-throttle.js
 * Authors: Carlton - LambAgency
 * ======================================================================
 *
 * Function Implementation:
 *
 * $.device('state')            // Returns device state (returns string e.g. 'mobile')
 * $.device('min', 'mobile')    // Returns device state is greater than that specified (returns true|false)
 * $.device('max', 'mobile')    // Returns device state is less than or equal to that specified (returns true|false)
 * $.device('between', 'mobile', 'desktop) // Returns device state is between that specified (returns true|false)
 *
 *
 * State Change Listener:
 * Fires when the state changes (e.g. mobile to tablet-portrait, desktop to tablet-landscape)
 *
 * device.on('stateChange', function() {
 *      // Do Stuff
 * }
 *
 *
 * Resize Listener:
 * Fires when the window is resized. Utilises jquery throttling to improve performance
 *
 * device.on('resized', function() {
 *      // Do Stuff
 * }
 *
 * ======================================================================
 */

;(function ( $, window, document, undefined ) {

    var $body   = $('body'),
        $stateIndicator = $('.state-indicator'),
        stateMap = {
            0: '',
            1: 'mobile',
            2: 'tablet-portrait',
            3: 'tablet-landscape',
            4: 'desktop'
        },
        state   = 0; // Holds the device state key

    // Private Methods
    var methods = {

        /**
         * Initialise the device resize/state listeners
         * @param options - Array of options
         */
        init: function(options) {
            publicMethods.state(); // Initial state check

            methods.resizeListener(); // Init resize listener
        },

        /**
         * Listen to window resize event and fire resize function on resize
         */
        resizeListener: function() {

            // Timeout used to ensure $.throttle is loaded
            setTimeout(function() {
                if (window.addEventListener){
                    window.addEventListener("resize", $.throttle(publicMethods.resize, 250, 0, true)); // Throttle resize
                } else if (window.attachEvent){
                    window.attachEvent("resize", $.throttle(publicMethods.resize, 250, 0, true)); // Throttle resize
                }
            });
        },

        /**
         * Reverse lookup the state map object and get the state key by
         * value if it exists.
         *
         * @param value - State string name
         * @returns {*} - Returns the state key
         */
        getStateKeyByValue: function(value) {
            for( var state in stateMap ) {
                if(stateMap.hasOwnProperty(state)) {
                    if(stateMap[ state ] === value)
                        return state;
                }
            }

            return -1;
        }

    };

    // Public Methods
    var publicMethods = {

        /**
         * Resize event, called when window is resized
         */
        resize: function() {
            $body.trigger('resized', {state: state}); // Trigger Resize

            var lastState = state; // Store last state
            publicMethods.state(); // Update state

            if (state != '' && (lastState != state)) {
                publicMethods.stateChange(); // State Change
            }
        },

        /**
         * State change event, called when the screen is resized
         * and changes state. (e.g. mobile to tablet)
         */
        stateChange: function() {
            $body.trigger('stateChange', {state: state}); // Trigger State Change
        },

        /**
         * Get the state of the window, using a state indicator DOM element.
         * The DOM element is defined in the css and uses the z-index as the key
         * element to define the device state with the 'content' field.
         *
         * @param options   - (String) The state name to check ('mobile', etc)
         *                  - (Object) The min and/or max value to check ({min: 'mobile', max: 'desktop'})
         *
         * @returns {*}     - If options is not set, returns the current state name ('mobile', etc)
         *                  - If options is string, returns true if the requested state name matches the current state
         *                  - If options is object, returns the result of the appropriate method (between, min, max)
         */
        state: function(options) {

            if ($stateIndicator.length) {
                var stateKey = $stateIndicator.css('z-index'); // Use element z-index as key

                if( stateMap[stateKey] !== undefined ) {
                    state = stateKey; // Update state key
                }
            }

            if (options) {

                // Options is string
                if (typeof options == 'string') {
                    return (options == stateMap[state]);
                }
                // Options is object
                else if (typeof options == 'object') {

                    var minState = (options['min'] !== undefined) ? options['min'] : '',
                        maxState = (options['max'] !== undefined) ? options['max'] : '';

                    if (minState && maxState) {
                        return publicMethods.between(minState, maxState);
                    }
                    else if (minState) {
                        return publicMethods.min(minState);
                    }
                    else if (maxState) {
                        return publicMethods.max(maxState);
                    }
                }
            }
            // Default to return state name if no options set
            else {

                return stateMap[state];
            }

            return false; // Return false if invalid options set
        },

        /**
         * Check if the current state is greater than the minimum requested.
         *
         * @param minState      - The name of the minimum state ('mobile', etc)
         *
         * @returns {boolean}   - Returns true if the current state is greater than the minimum state
         */
        min: function(minState) {

            if (typeof minState !== 'string') {
                return false;
            }

            var minStateKey = methods.getStateKeyByValue(minState); // Reverse lookup min state by key

            if (minStateKey >= 0) {
                return state > minStateKey; // Current state > Minimum State
            }
            else {
                return false;
            }
        },

        /**
         * Check if the current state is less than or equal to the maximum requested.
         *
         * @param maxState      - The name of the maximum state ('mobile', etc)
         *
         * @returns {boolean}   - Returns true if the current state is less than or equal to the maximum state
         */
        max: function(maxState) {

            if (typeof maxState !== 'string') {
                return false;
            }

            var maxStateKey = methods.getStateKeyByValue(maxState); // Reverse lookup mxa state by key

            if (maxStateKey >= 0) {
                return state <= maxStateKey; // Current state <= Maximum State
            }
            else {
                return false;
            }
        },

        /**
         * Checks if the current state is greater than the minimum and less than the maximum.
         *
         * @param minState      - The name of the minimum state ('mobile', etc)
         * @param maxState      - The name of the maximum state ('mobile', etc)
         *
         * @returns {boolean}   - Returns true if current state is between the minimum and maximum
         */
        between: function(minState, maxState) {

            if (typeof minState !== 'string' && typeof maxState !== 'string') {
                return false;
            }

            var minStateKey = methods.getStateKeyByValue(minState), // Reverse lookup min state by key
                maxStateKey = methods.getStateKeyByValue(maxState); // Reverse lookup max state by key

            if (minStateKey >= 0 && maxStateKey >= 0) {

                // Current state > Minimum State && Current state <= Maximum State
                return (state > minStateKey) && (state < maxStateKey);
            }
            else {
                return false;
            }
        }
    };


    $.device = function ( methodOrOptions ) {

        var defaults = {};

        // If method is called
        if (publicMethods[methodOrOptions]) {

            return publicMethods[methodOrOptions].apply(this, Array.prototype.slice.call( arguments, 1 ));

            // Default to animate element
        } else if (typeof methodOrOptions === 'object' || ! methodOrOptions ) {

            var options = $.extend( {}, defaults, methodOrOptions);

            methods.init.apply(this, arguments); // Animate element

            return $body;

            // If method called does not exist
        } else {
            $.error( 'Method ' +  methodOrOptions + ' does not exist on device' );
        }
    };

    window.device = $.device(); // Initialise global instance

})( jQuery, window, document );
/**
 * ======================================================================
 * JQUERY THROTTLE AND DEBOUNCE
 * ======================================================================
 * Throttle function to prevent excess calls
 *
 * GitHub: https://github.com/mekwall/jquery-throttle
 * ======================================================================
 *
 * Throttle(), Debounce()
 *
 * @param callback      - The callback function to execute
 * @param timeout       - The callback time interval (milliseconds)
 * @param delayed
 * @param trailing      - Run callback function on event (e.g. resize) completion
 * @returns {Function}  - Return callback function
 *
 * ======================================================================
 */
(function(window) {
    var $ = window.jQuery || window.me || (window.me = {}),
        throttle = function(fn, timeout, callback, delayed, trailing, debounce) {
            timeout || (timeout = 100);
            var timer = false,
                lastCall = false,
                hasCallback = (typeof callback === "function"),
                startTimer = function(wrapper, args) {
                    timer = setTimeout(function(){
                        timer = false;
                        if (delayed || trailing) {
                            fn.apply(wrapper, args);
                            if (trailing) { lastCall = +new Date(); }
                        }
                        if (hasCallback) { callback.apply(wrapper, args); }
                    }, timeout);
                },
                wrapper = function(){
                    if (timer && !debounce) { return; }
                    if (!timer && !delayed) {
                        if (!trailing || (+new Date()-lastCall) > timeout) {
                            fn.apply(this, arguments);
                            if (trailing) { lastCall = +new Date(); }
                        }
                    }
                    if (debounce || !trailing) { clearTimeout(timer); }
                    startTimer(this, arguments);
                }
            if ($.guid) { wrapper.guid = fn.guid = fn.guid || $.guid++; }
            return wrapper;
        };

    $.throttle = throttle;

    $.debounce = function(fn, timeout, callback, delayed, trailing) {
        return throttle(fn, timeout, callback, delayed, trailing, true);
    };
})(this);

jQuery(document).ready(function() {

        // Australian Date Validation
        //-------------------------------

        /**
         * Return true, if the value is a valid date, also making this formal check dd/mm/yyyy.
         *
         * @example jQuery.validator.methods.date("01/01/1900")
         * @result true
         *
         * @example jQuery.validator.methods.date("13/01/1990")
         * @result false
         *
         * @example jQuery.validator.methods.date("01.01.1900")
         * @result false
         *
         * @example <input name="pippo" class="dateAU" />
         * @desc Declares an optional input element whose value must be a valid date.
         *
         * @name jQuery.validator.methods.dateAU
         * @type Boolean
         * @cat Plugins/Validate/Methods
         */

        jQuery.validator.addMethod(
            "dateAU",
            function(value, element) {
                var check = false;
                var re = /^\d{1,2}\/\d{1,2}\/\d{4}$/;
                if( re.test(value)){
                    var adata = value.split('/');
                    var dd = parseInt(adata[0],10);
                    var mm = parseInt(adata[1],10);
                    var yyyy = parseInt(adata[2],10);
                    var xdata = new Date(yyyy,mm-1,dd);
                    if ( ( xdata.getFullYear() == yyyy ) && ( xdata.getMonth () == mm - 1 ) && ( xdata.getDate() == dd ) )
                        check = true;
                    else
                        check = false;
                } else
                    check = false;
                return this.optional(element) || check;
            },
            "Please enter a date in the format mm/dd/yyyy"
        );


        // Phone number
        //-------------------------------

        jQuery.validator.addMethod("phoneNumber", function(value, element) {
            if(this.optional(element)) {
                return true;
            }

            if(value.replace(/[0-9]|\(|\)|\-|\+|\s/g, '')) {
                return false;
            }

            value = value.replace(/\(|\)|\-|\+|\s/g, '');
            return value.length >= 8;

        }, "Please enter a valid phone number");



        // ABN
        //---------------------

        jQuery.validator.addMethod("ABN", function(value, element) {
            if(this.optional(element)) {
                return true;
            }


            if(value.replace(/[0-9]|\(|\)|\-|\+|\s/g, '')) {
                return false;
            }

            value = value.replace(/\(|\)|\-|\+|\s/g, '');
            return value.length == 11;

        }, "Please enter a valid ABN");


        // Money
        //---------------------

        jQuery.validator.addMethod("money",
            function(value, element) {
                return this.optional(element) || /^\$[0-9\,]*(\.\d{1,2})?$|^\$?[\.]([\d][\d]?)$/.test(value);
            }, "Please enter a $ amount"
        );


        // Max words
        //---------------------

        jQuery.validator.addMethod("maxWordCount",
            function (value, element, params) {
                var count = getWordCount(value);
                if (count <= params[0]) {
                    return true;
                }
            },
            jQuery.validator.format("A maximum of {0} words is required.")
        );


        // Min words
        //---------------------

        jQuery.validator.addMethod("minWordCount",
            function (value, element, params) {
                var count = getWordCount(value);
                if (count >= params[0]) {
                    return true;
                }
            },
            jQuery.validator.format("A minimum of {0} words is required.")
        );


        // Helpers
        //---------------------

        function getWordCount(wordString) {
            var words = wordString.split(" ");
            words     = words.filter(function (words) {
                return words.length > 0
            }).length;
            return words;
        }
    }
);
/**
 * ======================================================================
 * LAZY IMAGE LOADER
 * ======================================================================
 * Global lazy image load desktop/mobile images from data attributes
 *
 * Dependencies: bLazy https://github.com/dinbror/blazy/
 * Authors: Carlton - LambAgency
 * ======================================================================
 *
 * Plugin must be initialised with lazyImages.init();
 *
 * The plugin will look for all occurrences of elements with the "lazy-image" class
 * Will check for mobile image if screen width is less than the mobile breakpoint, otherwise will default to desktop image
 * Mobile image is set with "data-mobile-src", desktop image is set with data-src
 *
 * Additional data attributes can be added to enable additional functionality:
 * data-lazy-parent : - data attribute will add success class to parent container
 *
 * Example Element:
 * <div class="lazy-image" data-src="http://example.com/desktop-image.jpg" data-mobile-src="http://example.com/mobile-image.jpg" data-lazy-parent></div>
 *
 * ======================================================================
 */
(function($) {

    window.lazyImages = {

        /**
         * Initialise the global lazy load object
         * @param options - Optional parameters to override or extend the bLazy plugin params
         */
        init: function(options) {

            lazyImages.settings = $.extend(true, {
                selector: '.lazy-image',
                successClass: 'lazy-success',
                breakpoints: [{
                    width: 1024, // max-width
                    src: 'data-src-mobile'
                }],
                success: function(element) {
                    var lazyElement = $(element);


                    /**
                     * Check for additional data attributes
                     */

                    // data-lazy-parent
                    if (lazyElement.attr('data-lazy-parent') !== undefined) {
                        lazyElement.parent().addClass('lazy-parent-success');
                    }
                }
            }, options);

            window.lazyImageHolder = new Blazy(
                lazyImages.settings
            );
        },

        /**
         * Refresh the global lazy loader. Useful if images have been added or removed.
         * Recommended to call on slider initialisation
         */
        refresh: function() {
            if (typeof lazyImageHolder == 'object') {
                lazyImageHolder.revalidate();
            }
        }
    };

})(jQuery);
/**
 * ======================================================================
 * SCROLL TO
 * ======================================================================
 * Smooth scroll to element
 *
 * Authors: Carlton - LambAgency
 * ======================================================================
 */
(function() {

    /**
     * Smooth scroll to a position on the page
     * @param element - The Element to scroll to
     * @param time - The duration of the scroll
     * @param offset - The scroll offset
     */
    scrollTo = function(element, time, offset){

        if ($(element).length) {
            var scroll_position = $(element).offset().top;
            scroll_position = scroll_position - offset;
            scroll_position = scroll_position > 0 ? scroll_position : 0;

            $('html, body').animate({
                scrollTop: scroll_position
            }, time)
        }
    };
})(jQuery);
/**
 * CONFIG
 * Global config for theme
 */
window.themeConfig = {

    /**
     * Breakpoints must match breakpoints use in SCSS (_variables.scss)
     */
    breakpoints: {
        mobileMid: 550,
        tabletPortrait: 768,
        tabletLandscape: 1024
    },

    /**
     * Check if mobile browser, based on user agent string
     */
    isMobile:  {

        Android: function() {
            return navigator.userAgent.match(/Android/i);
        },
        BlackBerry: function() {
            return navigator.userAgent.match(/BlackBerry/i);
        },
        iOS: function() {
            return navigator.userAgent.match(/iPhone|iPad|iPod/i);
        },
        Opera: function() {
            return navigator.userAgent.match(/Opera Mini/i);
        },
        Windows: function() {
            return navigator.userAgent.match(/IEMobile/i);
        },
        any: function() {
            return (themeConfig.isMobile.Android() || themeConfig.isMobile.BlackBerry() || themeConfig.isMobile.iOS() ||
                    themeConfig.isMobile.Opera() || themeConfig.isMobile.Windows());
        }
    },

    /**
     * Check if desktop browser, based on user agent string
     */
    isDesktop: function() {
        return themeConfig.isMobile.any() === null
    },

    /**
     * Holds variables which check for browser support of elements, methods, etc
     */
    support: {
        html5Video: (!!document.createElement('video').canPlayType)
    }

};
(function ($, themeConfig, device, lazyImages) {

    'use strict';

    jQuery(document).ready(function () {
        _main.initCore();
        _main.initModernizrFunctions();
        _main.initIcons();
        _main.initAnimations();
        _main.initLazyImages();
        _main.initScrollTo();
        _main.initEditFeatureImage();
        _main.initEditProfileImage();
    });

    var _main = {

        /**
         * Initialise core website functionality
         */
        initCore: function () {

            $.initHeader(); // Init Header
            $.initMenu(); // Init Menu

            // Init JS
            _main.initModules();
            _main.initComponents();
        },


        /**
         * Initialise module functionality
         */
        initModules: function () {

            // Loop through all modules and initialise
            $('.module').each(function () {
                var moduleID = $(this).data('module');

                // Check if module has module ID defined (data-module="")
                if (typeof moduleID !== 'undefined') {

                    var moduleFuncName = 'mod' + moduleID;

                    // Check if function for module exists
                    if ($.isFunction($.fn[moduleFuncName])) {
                        $(this)[moduleFuncName]();
                    }
                }
            });
        },


        /**
         * Initialise component functionality
         */
        initComponents: function () {

            // Loop through all modules and initialise
            $('.component').each(function () {
                var moduleID = $(this).data('component');

                // Check if module has module ID defined (data-module="")
                if (typeof moduleID !== 'undefined') {

                    var moduleFuncName = 'component' + moduleID;

                    // Check if function for module exists
                    if ($.isFunction($.fn[moduleFuncName])) {
                        $(this)[moduleFuncName]();
                    }
                }
            });
        },


        /**
         * Converts SVG external links to inline html, this allows for complete customisation via css
         * IE 9-11 rely on this as they do not support SVG external links
         */
        initIcons: function () {

            svg4everybody({
                polyfill: true
            });
        },


        /**
         * Modernizr functions for old browsers
         * Add placeholder to input fields for browsers that don't support placeholders (IE9)
         */
        initModernizrFunctions: function () {
            // add placeholder for IE9 and below
            if (typeof Modernizr == 'object') {
                if (Modernizr && !Modernizr.input.placeholder) {
                    $('[placeholder]').focus(function () {
                        var input = $(this);
                        if (input.val() === input.attr('placeholder')) {
                            input.val('');
                            input.removeClass('placeholder');
                        }
                    }).blur(function () {
                        var input = $(this);
                        if (input.val() === '' || input.val() === input.attr('placeholder')) {
                            input.addClass('placeholder');
                            input.val(input.attr('placeholder'));
                        }
                    }).blur();

                    $('[placeholder]').parents('form').submit(function () {
                        $(this).find('[placeholder]').each(function () {
                            var input = $(this);
                            if (input.val() === input.attr('placeholder')) {
                                input.val('');
                            }
                        });
                    });
                }
            }
        },


        /**
         * Initialise on scroll animtions for desktop browsers
         */
        initAnimations: function () {

            if (themeConfig.isDesktop()) {

                var animatedElements = $('.animated').not('[data-animate-hold]');

                animatedElements.appear({
                    force_process: true // Force on load
                });

                // Animate on element appear
                animatedElements.on('appear', function () {
                    $(this).customAnimate();
                });

                // Animate on element disappear
                animatedElements.on('disappear', function () {
                    if (typeof $(this).data('animate-repeat') !== 'undefined') {
                        $(this).customAnimate('hide');
                    }
                });

                // Force appear to run if device state change
                device.on('stateChange', function () {
                    $.force_appear();
                });
            }
            else {
                $('.animated').css('visibility', 'visible');
            }
        },


        /**
         * Initialise lazy loading of images
         */
        initLazyImages: function () {

            lazyImages.init();

            // Force lazy images refresh if device state change
            device.on('stateChange', function () {
                lazyImages.refresh();
            });
        },


        /**
         * Initialise scroll to functionality.
         * Scroll to anchor element on hash change
         * Scroll to element on scroll to link click
         */
        initScrollTo: function () {

            // Hash scroll
            //-------------------

            $(window).on('hashchange', function () {
                _main.checkHash();
            });

            _main.checkHash();


            // Scroll to Elements
            //-------------------

            $('.scroll-to').click(function (e) {
                e.preventDefault();

                var ele = $(this);

                // check for scroll position data attribute
                var scrollToEle = ele.data('scroll-to') !== undefined ? ele.data('scroll-to') : false;
                scrollToEle     = scrollToEle ? $('.' + scrollToEle).first() : false;

                // Target
                var target = scrollToEle ? scrollToEle : this.hash;

                // Duration
                var duration = ele.data('scroll-duration');
                duration     = (duration === undefined) ? 400 : duration;

                scrollTo(target, duration, $.getHeaderOffsetHeight());
            });
        },


        /**
         * Check the hash in the url and scroll to a matching element if found
         * Element must be prefixed with 'anchor-'
         */
        checkHash: function () {
            if (window.location.hash) {
                var hash   = window.location.hash.substring(1),
                    target = $('#anchor-' + hash);

                if (target.length) {

                    var scrollOffset = $.getHeaderOffsetHeight();

                    scrollTo(target, 400, scrollOffset);
                }
            }
        },


        /**
         * Create a displayable image on the edit post page from a hidden input
         */
        initEditFeatureImage: function () {
            var input = $("#input_3_14"),
                url = input.length > 0 ? input.attr('value') : '';


            if(url) {
                var filename = url.substring(url.lastIndexOf('/')+1).replace(/-\d{1,3}x\d{1,3}\./i, ".");

                $("#input_3_4").addClass('gform_hidden');
                $("#field_3_4").append("<div id='gform_preview_3_4'>" +
                    "<div class='ginput_preview'>" +
                    "<img alt='Delete file' title='Delete file' class='gform_delete' src='" + productionJS.baseUrl + "wp-content/plugins/gravityforms/images/delete.png' " +
                    "onclick='$(\"#input_3_14\").val(\"\"); gformDeleteUploadedFile(3, 4, this);' onkeypress='$(\"#input_3_14\").val(\"\"); gformDeleteUploadedFile(3, 4, this);'" +
                    "> <strong>" + filename + "</strong><br><br><img src='" + url + "' alt=''></div></div>");
            }
        },


        /**
         * Create a displayable image on the edit profile page from a hidden input
         */
        initEditProfileImage: function () {
            var input = $("#input_4_4"),
                url = input.length > 0 ? input.attr('value') : '';

            if(url) {
                $("#field_4_3 .ginput_preview").append("<br /><br /><img src='" + url + "' alt='' />");
            }
        }

    };

}(jQuery, themeConfig, device, lazyImages));

// Avoid `console` errors in browsers that lack a console.
(function() {
    var method;
    var noop = function () {};
    var methods = [
        'assert', 'clear', 'count', 'debug', 'dir', 'dirxml', 'error',
        'exception', 'group', 'groupCollapsed', 'groupEnd', 'info', 'log',
        'markTimeline', 'profile', 'profileEnd', 'table', 'time', 'timeEnd',
        'timeStamp', 'trace', 'warn'
    ];
    var length = methods.length;
    var console = (window.console = window.console || {});

    while (length--) {
        method = methods[length];

        // Only stub undefined methods.
        if (!console[method]) {
            console[method] = noop;
        }
    }
}());
(function( $ ){

    'use strict';

    var moduleID = 'banner',
        module;              // Holds module element


    var moduleFunctions = {

        init: function() {
            
            if (module.hasClass('video-banner')) {
                this.initVideoBanner();
            }
            else {
                this.initImageBanner();
            }
        },

        initVideoBanner: function() {
    
            if (!themeConfig.support.html5Video) {
    
                module.addClass('no-video');
    
                lazyImages.refresh();
            }
        },

    
        initSlideBeforeChange: function(slider, currentSlideIndex, nextSlideIndex)
        {
            // Current Slide
            //-----------------------
    
            var currentSlide            = slider.$slides[currentSlideIndex],
                currentAnimatedChildren = $(currentSlide).find('.animated');
    
            $.each(currentAnimatedChildren, function () {
                if (themeConfig.isDesktop()) {
                    $(this).customAnimate('hide');
                }
            });
    
    
            // Next Slide
            //-----------------------
    
            var nextSlide               = slider.$slides[nextSlideIndex],
                nextAnimatedChildren    = $(nextSlide).find('.animated');
    
            $.each(nextAnimatedChildren, function() {
                if (themeConfig.isDesktop()) {
                    $(this).customAnimate();
                }
                else {
                    $(this).css('visibility', 'visible');
                }
            });
        },
    
    
        initSlideChange: function(slider)
        {
            var firstLoadDelay = 400; // Delay slide contents loading for first load slide (Milliseconds)
    
            setTimeout(function() {
                moduleFunctions.initSlideBeforeChange(slider, 0, 0);
            }, firstLoadDelay);
        },


        initImageBanner: function ()
        {
            var slider = module.find('.slider'),
                slides = slider.find('.banner');

            if (slider.length && (slides.length > 1)) {

                slider.on('init', function(event, slick) {
                    moduleFunctions.initSlideChange(slick);
                });

                slider.on('beforeChange', function(event, slick, currentSlide, nextSlide){
                    moduleFunctions.initSlideBeforeChange(slick, currentSlide, nextSlide);
                });

                slider.slick({
                    slidesToShow: 1,
                    slidesToScroll: 1,
                    fade: true,
                    infinite: true,
                    autoplay: true,
                    arrows: false,
                    dots: true,
                    adaptiveHeight: false,
                    autoplaySpeed: 8000
                });
            }
        }
    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        module = $(this);
        moduleFunctions.init();
    };

})( jQuery );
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
(function( $ ){

    'use strict';

    var moduleID = 'base';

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
(function( $ ){

    'use strict';

    var moduleID = 'form';

    var Module = {

        module: null, // Module element
        id: null,
        form: null,
        fields: null,
        ajax: false,

        init: function(moduleElement) {

            // Init elements
            this.module = moduleElement;
            this.id = this.module.data('form-id');

            this.initFields();
            this.confirmationCheck();

            if (this.ajax) {
                this.initFormAjax();
            }
            else {
                this.initSelects();
                this.initFormValidation();
            }
        },

        initFields: function() {
            this.form = this.module.find('form');
            this.fields = this.module.find('.gfield');
            this.ajax = this.module.hasClass('form-ajax');
        },

        /**
         * Adds asterisk to required select fields
         * Adds select change event to toggle 'has-value' class
         */
        initSelects: function()
        {
            var instance = this;
            instance.module.find('select').each(function() {

                var currSelect = $(this),
                    li = currSelect.closest('li');

                if (li.hasClass('gfield_contains_required')) {

                    var firstOption = currSelect.find('option:first-child');

                    if (!firstOption.val()) {
                        var optionText = firstOption.text();
                        firstOption.html(optionText + '<span>*</span>');
                    }
                }

                currSelect.on('change.custom-select', function() {

                    currSelect.parent().toggleClass('has-value', currSelect.val() != '');
                });


                // Trigger select change
                currSelect.change();
            });
        },


        /**
         * Switch statement to initialise JS validation for each form
         */
        initFormValidation: function()
        {
            var instance = this;

            instance.form.validate({
                submitHandler: function(form) {
                    if (instance.ajax) {
                        instance.module.addClass('submission-loading');
                    }
                    form.submit();
                },
                errorPlacement: function(error, element) {
                    error.insertAfter($(element).closest('.ginput_container'));
                },
                highlight: function(element, errorClass, validClass) {
                    $(element).addClass(errorClass).removeClass(validClass);
                    $(element).closest('.ginput_container').addClass(errorClass).removeClass(validClass);
                },
                unhighlight: function(element, errorClass, validClass) {
                    $(element).removeClass(errorClass).addClass(validClass);
                    $(element).closest('.ginput_container').removeClass(errorClass).addClass(validClass);
                }
            });


            $.each(instance.fields, function() {

                var rules = {};
                var inputs = $(this).find('input, select, textarea'),
                    input = inputs.first(),
                    inputContainer = $(this).find('.ginput_container');


                // Required rules
                //---------------------------

                if ($(this).hasClass('gfield_contains_required')) {
                    var rule = true;

                    if (inputs.length > 1) {

                        // Add custom rule to set checkboxes to min 1 checked
                        if (inputs.attr('type') == 'checkbox') {
                            rule = function() {
                                var checked = false;
                                inputs.each(function() {
                                    if ($(this).is(':checked')) {
                                        checked = true;
                                    }
                                });

                                return !checked;
                            };
                        }
                    }
                    rules['required'] = rule;

                    // Bind multiple inputs to re-validate first input on change
                    inputs.on('change', function() {
                        input.valid();
                    });
                }


                // Email rules
                //---------------------------

                if (inputContainer.hasClass('ginput_container_email')) {
                    rules['email'] = true;
                }


                // Additional validation rules
                //---------------------------

                var classList = this.className.split(/\s+/);

                // Loop through all classes, check for additional validation requirements
                for (var i = 0, len = classList.length; i < len; i++) {

                    // VALIDATE MAX WORDS
                    if (/^validate-max-words-/.test(classList[i])) {

                        var maxWords = classList[i].replace('validate-max-words-', '');

                        if (maxWords) {
                            rules['maxWordCount'] = [maxWords];
                        }
                    }

                    // VALIDATE MIN WORDS
                    if (/^validate-min-words-/.test(classList[i])) {

                        var minWords = classList[i].replace('validate-min-words-', '');

                        if (minWords) {
                            rules['minWordCount'] = [minWords];
                        }
                    }

                    // VALIDATE PHONE
                    if (/validate-phone/.test(classList[i])) {
                        rules['phoneNumber'] = true;
                    }
                }

                // Apply rules
                if (!$.isEmptyObject(rules)) {
                    input.rules("add", rules);
                }
            });

        },

        confirmationCheck: function() {

            var instance = this;

            var confirmationMessage = instance.module.find('.gform_confirmation_wrapper');

            if (!confirmationMessage.length) {
                return false;
            }

            instance.module.addClass('form-submit-success');

            scrollTo(instance.module, 400, $.getHeaderOffsetHeight());
        },

        initFormAjax: function() {

            var instance = this;

            $(document).bind('gform_post_render', function(event, formId){

                // Only update current form
                if (instance.id != formId) {
                    return false;
                }

                // The form is reloaded via ajax so we need to re-init the module fields and validation
                instance.initFields();
                instance.initSelects();
                instance.initFormValidation(formId);

                // Remove loading
                instance.module.removeClass('submission-loading');

                // trigger resize event to fix scroll overflow issue
                window.dispatchEvent(new CustomEvent('resize'));
            });
        }
    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})( jQuery );
(function( $ ){

    'use strict';

    var header;

    var Module = {

        body: null,
        header: null,
        minBaseScroll: 0,
        minScroll: 50,
        scrollTop: 0,
        headerHeight: 0,

        init: function() {

            this.body = $('body');
            this.header = $('header');

            this.calculateHeaderHeight();
            this.initStickyHeader();
        },

        initStickyHeader: function() {

            var instance = this;

            $(window).scroll($.throttle(function() {

                var scrollTopNew = $(this).scrollTop();

                if (scrollTopNew > instance.minBaseScroll + instance.minScroll) {
                    instance.header.addClass('compact-a');
                    instance.body.addClass('compact-header-a');
                }
                else {
                    instance.header.removeClass('compact-a');
                    instance.body.removeClass('compact-header-a');
                }

                if (scrollTopNew > instance.scrollTop) {

                    if (scrollTopNew > instance.minScroll) {
                        instance.header.addClass('compact');
                        instance.body.addClass('compact-header');
                    }
                }
                else if (scrollTopNew < instance.scrollTop) {
                    instance.header.removeClass('compact');
                    instance.body.removeClass('compact-header');
                }

                instance.scrollTop = scrollTopNew;

            }, 20, 0, true));

            device.on('stateChange', function() {
                instance.calculateHeaderHeight();
            });

            // Trigger scroll
            $(window).scroll();
        },

        calculateHeaderHeight: function() {

            var instance = this;

            var headerHeight = instance.header.outerHeight();

            // Add admin bar height offset
            headerHeight += instance.body.hasClass('admin-bar') ? $('#wpadminbar').outerHeight() : 0;

            instance.headerHeight = headerHeight;
        },
        
        isFixedHeader: function() {

            var instance = this;

            return instance.body.hasClass('header-fixed');
        }
    };

    $.initHeader = function() {
        header = Object.create(Module);
        header.init();
    };

    $.getHeaderOffsetHeight = function() {

        var offsetHeight = 0;
        
        if (header.isFixedHeader()) {
            offsetHeight = header.headerHeight;
        }

        return offsetHeight;
    };

    $.getHeaderHeight = function() {
        return header.headerHeight;
    };

})( jQuery );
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
(function( $ ){

    'use strict';

    var moduleID = 'map';

    var Module = {

        module: null, // Module element
        map: null,
        googleMap: null,
        markers: null,


        init: function(moduleElement) {

            // Init elements
            this.module = moduleElement;

            if(this.module.find('.acf-map')){
                this.render_map();
            }

        },

        render_map: function() {
            var instance = this;

            if(typeof google == 'undefined'){
                return false;
            }

            instance.map = instance.module.find('.acf-map');
            instance.markers = instance.module.find('.marker');

            var args = {
                zoom             : 15,
                center           : new google.maps.LatLng(0, 0),
                mapTypeId        : google.maps.MapTypeId.ROADMAP,
                draggable        : false,
                scrollwheel      : false,
                streetViewControl: false,
                mapTypeControl   : false,
                panControl       : false,
                zoomControl      : false,
                scaleControl     : false
            };

            // create map
            instance.googleMap = new google.maps.Map( instance.map[0], args);

            // add a markers reference
            instance.googleMap.markers = [];

            // add markers
            instance.markers.each(function(){
                instance.add_marker( $(this) );
            });

            // center map
            instance.center_map();

            google.maps.event.addDomListener(window, "resize", function() {
                google.maps.event.trigger(instance.googleMap, "resize");
                instance.center_map();
            });
        },

        add_marker: function( $marker ) {

            var instance = this;

            // var
            var latlng = new google.maps.LatLng( $marker.data('lat'), $marker.data('lng') );

            // create marker
            var marker = new google.maps.Marker({
                position	: latlng,
                map			: instance.googleMap,
                animation   : google.maps.Animation.DROP
            });



            // add to array
            instance.googleMap.markers.push( marker );

            // if marker contains HTML, add it to an infoWindow
            if($marker.html() )
            {
                // create info window
                var infowindow = new google.maps.InfoWindow({
                    content		: $marker.html()
                });

                // show info window when marker is clicked
                google.maps.event.addListener(marker, 'click', function() {
                    infowindow.open( map, marker );
                });
            }

        },

        center_map: function() {


            var instance = this;
            var bounds = new google.maps.LatLngBounds();


            $.each( instance.googleMap.markers, function( i, marker ){

                var latlng = new google.maps.LatLng( marker.position.lat(), marker.position.lng() );
                bounds.extend( latlng );

            });


            if(instance.markers.length == 1 ) {
                instance.googleMap.setCenter( bounds.getCenter() );
                instance.googleMap.setZoom( 16 );
            }
            else {
                instance.googleMap.fitBounds(bounds);
            }
        },


        toggleBounce: function($marker) {

            if ($marker.getAnimation() != null) {
                $marker.setAnimation(null);
            }
            else {
                $marker.setAnimation(google.maps.Animation.BOUNCE);
            }
        }
    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})( jQuery );
(function( $ ){

    'use strict';

    var menu;

    var Module = {

        body: null,
        navigation: null,
        menuToggle: null,
        subMenuToggles: null,
        animationTime: 400,

        init: function() {

            this.body =  $('body');
            this.navigation = $('.menu-wrap nav');
            this.menuToggle = $('.mobile-menu-toggle');

            this.initMobileMenu();
            this.initSubMenu();

        },

        initMobileMenu: function () {

            var instance = this,
                animationTimer;

            instance.menuToggle.click(function (e) {
                e.preventDefault();


                $(this).toggleClass('active');
                instance.body.toggleClass('menu-active');
                instance.navigation.toggleClass('is-opened');
                instance.navigation.addClass('animating');

                clearTimeout(animationTimer);

                animationTimer = setTimeout(function() {
                    instance.navigation.removeClass('animating');
                }, instance.animationTime);

            });
        },

        initSubMenu: function () {

            var instance = this;
            instance.subMenuToggles = instance.navigation.find('.sub-menu-toggle');

            instance.subMenuToggles.click(function() {
                $(this).parent().toggleClass('open');
            });
        }
    };


    $.initMenu = function() {
        menu = Object.create(Module);
        menu.init();
    };


})( jQuery );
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
(function ($) {

    'use strict';

    var moduleID = 'video';

    var Module = {

        module      : null, // Module element
        video       : null,

        init: function (moduleElement) {

            // Init elements
            this.module = moduleElement;
            this.video  = this.module.find('.video-player');

            this.initVideo();
        },

        initVideo: function() {
            var instance = this;

            if (instance.video) {
                var options = {
                    html: instance.getControls()
                };

                plyr.setup(instance.video[0], options);
            }
        },

        getControls: function() {

            var spriteURL = productionJS.themeUrl + '/interface/img/plugin/plyr.svg';

            var controls = [
                "<button type='button' data-plyr='play' class='plyr__play-large' aria-label='Play'>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-play'></use></svg>",
                "<span class='plyr__sr-only'>Play</span>",
                "</button>",
                "<div class='plyr__controls'>",
                "<button type='button' data-plyr='restart'>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-restart'></use></svg>",
                "<span class='plyr__sr-only'>Restart</span>",
                "</button>",
                "<button type='button' data-plyr='rewind'>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-rewind'></use></svg>",
                "<span class='plyr__sr-only'>Rewind {seektime} secs</span>",
                "</button>",
                "<button type='button' data-plyr='play'>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-play'></use></svg>",
                "<span class='plyr__sr-only'>Play</span>",
                "</button>",
                "<button type='button' data-plyr='pause'>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-pause'></use></svg>",
                "<span class='plyr__sr-only'>Pause</span>",
                "</button>",
                "<button type='button' data-plyr='fast-forward'>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-fast-forward'></use></svg>",
                "<span class='plyr__sr-only'>Forward {seektime} secs</span>",
                "</button>",
                "<span class='plyr__progress'>",
                "<label for='seek{id}' class='plyr__sr-only'>Seek</label>",
                "<input id='seek{id}' class='plyr__progress--seek' type='range' min='0' max='100' step='0.1' value='0' data-plyr='seek'>",
                "<progress class='plyr__progress--played' max='100' value='0' role='presentation'></progress>",
                "<progress class='plyr__progress--buffer' max='100' value='0'>",
                "<span>0</span>% buffered",
                "</progress>",
                "<span class='plyr__tooltip'>00:00</span>",
                "</span>",
                "<span class='plyr__time'>",
                "<span class='plyr__sr-only'>Current time</span>",
                "<span class='plyr__time--current'>00:00</span>",
                "</span>",
                "<span class='plyr__time'>",
                "<span class='plyr__sr-only'>Duration</span>",
                "<span class='plyr__time--duration'>00:00</span>",
                "</span>",
                "<button type='button' data-plyr='mute'>",
                "<svg class='icon--muted'><use xlink:href='"+ spriteURL +"#plyr-muted'></use></svg>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-volume'></use></svg>",
                "<span class='plyr__sr-only'>Toggle Mute</span>",
                "</button>",
                "<span class='plyr__volume'>",
                "<label for='volume{id}' class='plyr__sr-only'>Volume</label>",
                "<input id='volume{id}' class='plyr__volume--input' type='range' min='0' max='10' value='5' data-plyr='volume'>",
                "<progress class='plyr__volume--display' max='10' value='0' role='presentation'></progress>",
                "</span>",
                "<button type='button' data-plyr='captions'>",
                "<svg class='icon--captions-on'><use xlink:href='"+ spriteURL +"#plyr-captions-on'></use></svg>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-captions-off'></use></svg>",
                "<span class='plyr__sr-only'>Toggle Captions</span>",
                "</button>",
                "<button type='button' data-plyr='fullscreen'>",
                "<svg class='icon--exit-fullscreen'><use xlink:href='"+ spriteURL +"#plyr-exit-fullscreen'></use></svg>",
                "<svg><use xlink:href='"+ spriteURL +"#plyr-enter-fullscreen'></use></svg>",
                "<span class='plyr__sr-only'>Toggle Fullscreen</span>",
                "</button>",
                "</div>"].join("");

            return controls;
        }
    };


    // Initialise module
    $.fn['mod' + moduleID] = function () {
        Object.create(Module).init($(this));
    };

})(jQuery);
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