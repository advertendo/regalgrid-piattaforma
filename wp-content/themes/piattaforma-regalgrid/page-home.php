<?php 
/*
 * Template Name: Home
 * Description: Template Home
 */

namespace App;

use App\View;


$templates = array('templates/pages/home.twig');
$context = View::context();



View::render( $templates, $context );