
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