(function($){$.fn.evoGenmaps=function(opt){var defaults={delay:0,fnt:1,cal:'',mapSpotId:'',_action:''};var options=$.extend({},defaults,opt);var geocoder;if(options._action=='lightbox'){loadl_gmaps_in(this,options.cal,options.mapSpotId)}
if(options.fnt==1){this.each(function(){var eventcard=$(this).attr('eventcard');if(eventcard=='1'){$(this).find('a.desc_trig').each(function(elm){var obj=$(this);if(options.delay==0){load_googlemaps_here(obj)}else{setTimeout(load_googlemaps_here,options.delay,obj)}})}})}
if(options.fnt==2){if(options.delay==0){load_googlemaps_here(this)}else{setTimeout(load_googlemaps_here,options.delay,this)}}
if(options.fnt==3){loadl_gmaps_in(this,options.cal,'')}
if(options.fnt==4){if(this.attr('data-gmtrig')=='1'&&this.attr('data-gmap_status')!='null'){var cal=this.closest('div.ajde_evcal_calendar ');loadl_gmaps_in(this,cal,options.mapSpotId)}}
function load_googlemaps_here(obj){if(obj.data('gmstat')!='1'){obj.attr({'data-gmstat':'1'})}
var cal=obj.closest('div.ajde_evcal_calendar ');if(obj.attr('data-gmtrig')=='1'&&obj.attr('data-gmap_status')!='null'){loadl_gmaps_in(obj,cal,'')}}
function loadl_gmaps_in(obj,cal,mapId){SC=cal.evo_shortcode_data();var mapformat=SC.mapformat;var ev_location=obj.find('.evcal_desc');var location_type=ev_location.attr('data-location_type');if(location_type=='address'){var address=ev_location.attr('data-location_address');var location_type='add'}else{var address=ev_location.attr('data-latlng');var location_type='latlng'}
var map_canvas_id=(mapId!=='')?mapId:obj.closest('.eventon_list_event').find('.event_description').find('.evcal_gmaps').attr('id');var styles='';if(typeof gmapstyles!=='undefined'&&gmapstyles!='default'){styles=$.parseJSON(gmapstyles)}
var zoom=SC.mapzoom;var zoomlevel=(typeof zoom!=='undefined'&&zoom!==!1)?parseInt(zoom):12;var scroll=SC.mapscroll;if($('#'+map_canvas_id).length>0)
initialize(map_canvas_id,address,mapformat,zoomlevel,location_type,scroll,styles,SC.mapiconurl);}}}(jQuery))
;