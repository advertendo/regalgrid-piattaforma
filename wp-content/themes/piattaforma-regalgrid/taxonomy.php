<?php

use App\View;

/**
 * The main template file
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists
 *
 * Methods for TimberHelper can be found in the /lib sub-directory
 *
 * @package  WordPress
 * @subpackage  Timber
 * @since   Timber 0.1
 */
$context = View::context();
$term = View::getTerm( get_queried_object() );

$context['term'] = $term;


$taxonomy = $term->taxonomy;
$slug = $term->slug;



if ( $term->taxonomy === '' ) { // slug taxonomy
    
    
}



$templates = [ 'templates/taxonomy.twig', 'templates/index.twig' ];

// Prova prima i template più specifici
array_unshift( $templates, "templates/taxonomy-$taxonomy-$slug.twig", "templates/taxonomy-$taxonomy.twig" );

View::render( $templates, $context );
