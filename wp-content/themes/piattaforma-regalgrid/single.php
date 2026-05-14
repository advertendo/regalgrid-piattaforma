<?php
/**
 * The Template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 */

namespace App;

use App\View;

$context   = View::context();
$post      = $context['post'];
$templates = [ 'templates/single-' . $post->post_type . '.twig', 'templates/single.twig' ];

if ( post_password_required( $post->ID ) ) {
	$templates = 'templates/single-password.twig';
}

View::render( $templates, $context );
