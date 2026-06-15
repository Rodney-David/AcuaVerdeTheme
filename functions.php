<?php

function acuaverde_setup() {
    add_theme_support( 'post-thumbnails' );
}
add_action( 'after_setup_theme', 'acuaverde_setup');


function acuaverde_api_init(){
 register_rest_field(array('page'),'featured_images',
 array('get_callback' => 'get_featured_images')
 );
}    
add_action('rest_api_init', 'acuaverde_api_init');

function get_featured_images($post){
    if (!$post['featured_media']) {
        return false;
    }
    $image_size = get_intermediate_image_sizes();

    $images = array();
     $hoja_de_control = array();

    foreach ($image_size as $size){//en este foreach recorro las medidas de las imagenes 
         
        $image = wp_get_attachment_image_src($post['featured_media'], $size);
    
        if (!$image) continue;
        $medida_actual = $image[1] . 'x' . $image[2];//si hay imagen obtengo su medida actual y la guardo en una variable
        
        if (in_array($medida_actual, $hoja_de_control)) {//eesto me sirve para evitar que se repitan las medidas de las imagenes y no se haga redundancia
            continue; 
        }
        
        $hoja_de_control[] = $medida_actual;
        $images[$size==='1536x1536'? 'full' : $size] = array(
            'url' => $image[0],
            'width' => $image[1],
            'height' => $image[2]
        );
    }
    
    return $images;
}

// 1. REGISTRAR EL NUEVO CAMPO EN LA REST API
function acuaverde_acf_images_api_init() {
    register_rest_field(
        array('page'),
        'acf_images_urls',
        array('get_callback' => 'get_acf_custom_images')
    );
}
add_action('rest_api_init', 'acuaverde_acf_images_api_init');

// 2. CALLBACK QUE REUTILIZA TU LÓGICA DE DETECCIÓN DE TAMAÑOS
function get_acf_custom_images($post) {
    // Obtenemos los IDs numéricos directos de ACF
    $img1_id = get_post_meta($post['id'], 'imagen_uno', true);
    $img2_id = get_post_meta($post['id'], 'imagen_dos', true);
    $img3_id = get_post_meta($post['id'], 'imagen_tres', true);

    $acf_images = array();

    // Reutilizamos tu lógica exacta envolviéndola para cada imagen si existe
    if ($img1_id) {
        $fake_post = array('featured_media' => $img1_id);
        $acf_images['imagen_uno'] = get_featured_images($fake_post);
    }
    if ($img2_id) {
        $fake_post = array('featured_media' => $img2_id);
        $acf_images['imagen_dos'] = get_featured_images($fake_post);
    }
    if ($img3_id) {
        $fake_post = array('featured_media' => $img3_id);
        $acf_images['imagen_tres'] = get_featured_images($fake_post);
    }

    return $acf_images;
}


   

