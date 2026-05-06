(function ($) {

    function initialize_field(field) {

        // update select fields to use the chosen styling
        field.find('select').chosen();
        field.find('select.icon').chosenIcon();

        // conditional logic for showing/hiding fields when icon type changed
        field.on('change', '.icon-type', function () {

            var currType = $(this),
                currTypeVal = currType.val(),
                fields = field.find('.lamb-acf-icon .acf-label:not(.all)');

            fields.each(function () {

                var currField = $(this),
                    dataBtnType = currField.data('type');


                if (dataBtnType.indexOf(',') != -1) {
                    var types = dataBtnType.split(','),
                        typeCount = types.length,
                        match = false,
                        i;

                    for (i = 0; i < typeCount; i++) {
                        if (types[i] == currTypeVal) {
                            match = true;
                        }
                    }

                    match ? currField.removeClass('hidden') : currField.addClass('hidden');
                }
                else {
                    dataBtnType == currTypeVal ? currField.removeClass('hidden') : currField.addClass('hidden');
                }

            });

        });
    }


    acf.add_action('ready append', function ($el) {

        // search $el for fields of type 'button'
        acf.get_fields({type: 'icon'}, $el).each(function () {
            initialize_field($(this));
        });
    });


    // extend ACF File functionality to work for our new ACF Icon
    var Field = acf.models.FileField.extend({
        type: 'icon',
    });
    acf.registerFieldType( Field );


    $.fn.chosenIcon = function (options) {

        return this.each(function () {

            var select = $(this),
                iconMap = {},
                chosen;

            select.find('option').filter(function () {
                return $(this).text();
            }).each(function (i) {
                var iconSrc = $(this).attr('data-icon');

                if (typeof iconSrc !== 'undefined') {
                    iconMap[i] = $.trim(iconSrc);
                }
            });

            select.chosen(options);

            chosen = select.next().addClass('chosenIcon-container');

            select.on('chosen:showing_dropdown chosen:activate', function () {
                setTimeout(function () {
                    chosen.find('.chosen-results li').each(function (i) {
                        $(this).addClass('licon licon-' + iconMap[i]);
                    });
                }, 0);
            });

            select.change(function () {
                var iconClassName = (select.find('option:selected').attr('data-icon')) ? select.find('option:selected').attr('data-icon') : null;

                if (iconClassName) {
                    chosen.find('.chosen-single span').removeAttr('class').addClass('licon licon-' + iconClassName);
                }

            });

            select.trigger('change');
        });
    }

})(jQuery);