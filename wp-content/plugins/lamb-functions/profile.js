jQuery(document).ready(function() {

    var personalOptions = jQuery('h2:contains("Personal Options")');
    personalOptions.hide();
    personalOptions.next().hide();

    var aboutYourself = jQuery('h2:contains("About Yourself")');
    aboutYourself.hide();
    aboutYourself.next().hide();

    var yoastSEO = jQuery('#wordpress-seo');
    yoastSEO.hide();
    yoastSEO.next().hide();


    jQuery('.user-url-wrap').hide();
    
    jQuery("#noconfirmation, #adduser-noconfirmation").attr('checked', 'checked');

});


