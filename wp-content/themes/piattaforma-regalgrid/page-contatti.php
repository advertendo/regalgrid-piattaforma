<?php 
/*
 * Template Name: Contatti
 * Description: Template Contatti
 */

namespace App;

use App\View;


$templates = array('templates/pages/contatti.twig');
$context = View::context();



View::render( $templates, $context );