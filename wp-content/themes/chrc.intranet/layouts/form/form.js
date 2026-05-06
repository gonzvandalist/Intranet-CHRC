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