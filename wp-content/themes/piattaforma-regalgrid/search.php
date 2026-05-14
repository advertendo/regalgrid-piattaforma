<?php
/**
 * Search results page
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 */

use App\View;

$templates = [ 'templates/search.twig', 'templates/archive.twig', 'templates/index.twig' ];

$context = View::context(
	[
		'title' => 'Search results for ' . get_search_query(),
	]
);

View::render( $templates, $context );
