<?php
if ( ! defined( 'ABSPATH' ) ) exit;
add_action( 'init', function() {
    if ( function_exists( 'opcache_reset' ) ) {
        opcache_reset();
        echo 'OPcache cleared.';
    } else {
        echo 'OPcache not enabled.';
    }
    exit;
});
