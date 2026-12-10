<?php
/**
 * Blocks Initializer
 * Enqueue CSS/JS of all the blocks.
 * @since   1.0.0
 * @package CGB
 */

// Exit if accessed directly.
if (! defined('ABSPATH')) {
    exit;
}

/**
*** Add PlacePress blocks category
**/
function placepress_block_categories($categories, $post)
{
    return array_merge(
        $categories,
        array(
            array(
                'slug' => 'placepress',
                'title' => __('PlacePress', 'wp_placepress'),
                'icon'  => 'location'
            ),
        )
    );
}
add_filter('block_categories_all', 'placepress_block_categories', 10, 2);


/**
*** Enqueue PlacePress Global Assets
**/
function placepress_enqueue_global_assets($hook)
{
    $is_block_editor_context = empty($hook) && is_admin();
    $isadmin = $is_block_editor_context || boolval(
        $hook === 'settings_page_placepress'
        || $hook === 'post.php'
        || $hook === 'post-new.php'
        || $hook === 'site-editor.php'
    );

    // Only for Tours, Locations, & Global Map Blocks
    // ==============================================
    if (placepress_helper_has_scriptable_content($isadmin)) {

        // Global Styles
        wp_enqueue_style(
            'placepress_blocks-style-css',
            plugins_url('dist/style-blocks.css', dirname(__FILE__)),
            array( 'wp-editor' )
        );

        // Leaflet Assets
        placepress_helper_leaflet_assets(!$isadmin); // in footer unless admin

        // Front End Only
        if (!$isadmin) {
            wp_enqueue_script(
                'placepress-main',
                PLACEPRESS_MAIN_JS,
                array('placepress-leaflet-js','placepress-tiles'),
                false,
                true
            );

            $site_url = ["site_url"=>get_site_url()];
            $plugin_options=get_option('placepress_options', placepress_options_default());
            $translatable = [
                "all_location_types_label"=>__('All Location Types', 'wp_placepress')
            ];

            $settings = array_merge($plugin_options, $translatable, $site_url);
            $plugin_settings  = 'const placepress_plugin_options = '. json_encode($settings) .'; ';

            wp_add_inline_script(
                'placepress-main',
                $plugin_settings,
                'before'
            );
        }

        if ($isadmin) {
            wp_enqueue_style('dashicons');
            wp_enqueue_style(
                'placepress_blocks-editor-css',
                plugins_url('dist/blocks.css', dirname(__FILE__)),
                array( 'wp-edit-blocks' )
            );
        }

        // Conditional: Tour Caption (Setting)
        if (placepress_setting('tours_caption_display') <= 0) {
            wp_add_inline_style(
                'placepress_blocks-style-css',
                ".tour-stop-caption-pp{display:none;}"
            );
        }
    }
}
add_action('enqueue_block_assets', 'placepress_enqueue_global_assets');

/**
*** Enqueue PlacePress Editor Assets
**/
function placepress_enqueue_editor_assets()
{

    // Scripts for editor
    // The build writes blocks.asset.php: the dependencies webpack can see (imports and the
    // JSX runtime) and a content hash, so browsers fetch a new bundle after each update.
    // The blocks reach the WordPress packages below through wp.* globals, which webpack
    // can't see, so they are listed here.
    $asset_file = dirname(__DIR__) . '/dist/blocks.asset.php';
    $asset = file_exists($asset_file) ? include $asset_file : array('dependencies' => array(), 'version' => false);
    wp_enqueue_script(
        'placepress_blocks-cgb-block-js',
        plugins_url('/dist/blocks.js', dirname(__FILE__)),
        array_values(array_unique(array_merge(
            $asset['dependencies'],
            array( 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-core-data', 'wp-data', 'wp-element', 'wp-i18n' )
        ))),
        $asset['version'],
        true
    );

    // Plugin settings for editor
    wp_enqueue_script(
        'placepress-settings',
        plugins_url('post-type-blocks.js', __FILE__),
        array( 'wp-blocks', 'wp-dom-ready', 'wp-edit-post' ),
        false,
        true
    );

    wp_localize_script(
        'placepress-settings',
        'placepress_plugin_settings',
        array('placepress_defaults' => array_merge(["site_url"=>get_site_url()], get_option('placepress_options', placepress_options_default())))
    );

}
add_action('enqueue_block_editor_assets', 'placepress_enqueue_editor_assets');

/**
*** Enqueue PlacePress Settings Page Assets
**/
function placepress_settings_js($hook)
{
    if ($hook !== 'settings_page_placepress') {
        // only on plugin settings page
        return;
    }

    // Leaflet Assets
    placepress_helper_leaflet_assets();

    wp_enqueue_script(
        'placepress_settings_js',
        PLACEPRESS_SETTINGS_JS,
        false,
        true
    );

    $plugin_settings = 'const placepress_plugin_options = '. json_encode(get_option('placepress_options', placepress_options_default())) .'; ';
    wp_add_inline_script(
        'placepress_settings_js',
        $plugin_settings,
        'before'
    );
}

function placepress_settings_css($hook)
{
    if ($hook !== 'settings_page_placepress') {
        // only on plugin settings page
        return;
    }

    wp_enqueue_style(
        'placepress_settings_css',
        PLACEPRESS_SETTINGS_CSS,
        false
    );
}
add_action('admin_enqueue_scripts', 'placepress_enqueue_global_assets');
add_action('admin_enqueue_scripts', 'placepress_settings_js');
add_action('admin_enqueue_scripts', 'placepress_settings_css');
