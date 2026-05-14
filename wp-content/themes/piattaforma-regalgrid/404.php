<?php
/**
 * The template for the 404 page
 */

namespace App;

use App\View;

$context = View::context();
View::render( 'templates/404.twig', $context );
