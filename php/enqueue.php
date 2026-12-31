<?php

namespace TSJIPPY\NEWSGALLERY;

use TSJIPPY;

if ( ! defined( 'ABSPATH' ) ) exit;

add_action('wp_enqueue_scripts', __NAMESPACE__ . '\enqueueNewsGalleryScripts');

function enqueueNewsGalleryScripts() {
    $deps   = [];
    wp_register_script_module('@tsjippy/news_gallery_script', TSJIPPY\pathToUrl(PLUGINPATH . 'js/main' . TSJIPPY\JSEXTENSION), $deps, PLUGINVERSION);
}