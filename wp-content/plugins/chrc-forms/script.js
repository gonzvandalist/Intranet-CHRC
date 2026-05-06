jQuery(document).ready(function($) {
    var frame;

    $('#link-set-featured').on('click', function(e) {
        e.preventDefault();
        
        // If the media frame already exists, reopen it.
        if (frame) {
            frame.open();
            return;
        }
        
        // Create a new media frame
        frame = wp.media({
            title: 'Select or Upload Image',
            button: {
                text: 'Use this image'
            },
            library: {
                type: 'image'  // Restrict to showing images only
            },
            multiple: false  // Set to true if you want to allow multiple selections
        });
        
        // When an image is selected in the media frame...
        frame.on('select', function() {
            // Get media attachment details from the frame state
            var attachment = frame.state().get('selection').first().toJSON();
            
            // Send the attachment URL to our custom input field via jQuery
            $('#input-featured').val(attachment.url);
            $('#input-attachment-id').val(attachment.id);
            $('#featured-image').html('<img src="'+ attachment.url +'" alt="">');
            $('#link-set-featured').addClass('hidden');
            $('#link-remove-featured').removeClass('hidden');
        });
        
        // Finally, open the modal on click
        frame.open();
    });

    $('#link-remove-featured').on('click', function(e) {
        e.preventDefault();

        $('#input-featured').val('');
        $('#input-attachment-id').val('');
        $('#featured-image').html('');
        $('#link-set-featured').removeClass('hidden');
        $('#link-remove-featured').addClass('hidden');
    });
});