<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
** ARCHIVES: TOUR BLOCK FILTER
** This wraps the block on archive pages, giving it a post id data-attribute, used in placepress.js
*/
add_filter('render_block', 'tour_block_archive_wrapper', 10, 2);
function tour_block_archive_wrapper($block_content, $block)
{
    if (!is_single() && in_the_loop() && is_main_query()) {
        if ($block['blockName'] === 'placepress/block-tour-stop') {
            $content = '<div data-redirect-to-post-id="'.get_the_ID().'">';
            $content .= $block_content;
            $content .= '</div>';
            return $content;
        }
        return $block_content;
    } else {
        return $block_content;
    }
}

/*
** TOUR BLOCK: PIN ICON
** The pin <svg> is no longer in the tour stop's saved markup, because KSES strips <svg> for
** users without unfiltered_html, which left their blocks invalid after every save. Add it back
** at render time, as the first child of .pp-marker-icon-center (placepress.js and style.scss
** rely on that). Blocks saved earlier by users with unfiltered_html still contain it.
*/
add_filter('render_block', 'placepress_tour_stop_pin_icon', 10, 2);
function placepress_tour_stop_pin_icon($block_content, $block)
{
    if ($block['blockName'] !== 'placepress/block-tour-stop' || strpos($block_content, 'pp-marker-icon-center') === false) {
        return $block_content;
    }
    $svg = '<svg aria-hidden="true" role="img" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" class="dashicon dashicons-location"><path d="M10 2C6.69 2 4 4.69 4 8c0 2.02 1.17 3.71 2.53 4.89.43.37 1.18.96 1.85 1.83.74.97 1.41 2.01 1.62 2.71.21-.7.88-1.74 1.62-2.71.67-.87 1.42-1.46 1.85-1.83C14.83 11.71 16 10.02 16 8c0-3.31-2.69-6-6-6zm0 2.56c1.9 0 3.44 1.54 3.44 3.44S11.9 11.44 10 11.44 6.56 9.9 6.56 8 8.1 4.56 10 4.56z"></path></svg>';
    return preg_replace_callback(
        '/<div\b[^>]*\bclass="pp-marker-icon-center\b[^"]*"[^>]*>(?!\s*<svg\b)/',
        function ($m) use ($svg) {
            return $m[0] . $svg;
        },
        $block_content,
        1
    );
}

/*
** ARCHIVES: LOCATION POST TYPE AND TAX FILTER
** Filter the location type and location post type archive titles in order to add an optional map
*/
add_filter('get_the_archive_title', 'pp_add_archive_map');
function pp_add_archive_map($title){
    $post_type = get_query_var('post_type');
    $post_tax = get_query_var('taxonomy');
    $post_term = get_query_var('term');
    $append = null;
    $ltype = null;
    if(!is_admin()){
        if($post_type == 'locations' && (placepress_setting('enable_location_archive_map'))){
            $append = '<figure hidden><div id="placepress-map_archive" class="map-pp" data-lat="'.placepress_setting('default_latitude').'" data-lon="'.placepress_setting('default_longitude').'" data-zoom="'.placepress_setting('default_zoom').'" data-basemap="'.placepress_setting('default_map_type').'" data-type="archive" data-location-type-selection="true"></div><figcaption class="map-caption-pp">'.__('All Locations', 'wp_placepress').'</figcaption></figure>';
        }
        if($post_tax == 'location_types' && (placepress_setting('enable_location_types_map'))){
            $term = get_term_by('slug',$post_term,'location_types');
            if( isset($term) && isset($term->name) ){
                $ltype = ': '.$term->name;
            }
            $append = '<figure hidden><div id="placepress-map_archive" class="map-pp" data-lat="'.placepress_setting('default_latitude').'" data-lon="'.placepress_setting('default_longitude').'" data-zoom="'.placepress_setting('default_zoom').'" data-basemap="'.placepress_setting('default_map_type').'" data-type="archive"></div><figcaption class="map-caption-pp">'.sprintf(__('All Results for Location Type%s', 'wp_placepress'), $ltype).'</figcaption></figure>';
        }
    }
    return $title.$append;
}