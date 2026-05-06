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