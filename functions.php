<?php

function acuaderde_setup() {
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'acuaderde_setup');
