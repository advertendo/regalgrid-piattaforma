<?php

namespace App;

use Timber\Timber;

class View
{
    public static function context(array $extra = []): array
    {
        return Timber::context($extra);
    }

    public static function render($templates, array $context = []): void
    {
        Timber::render($templates, $context);
    }

    public static function getMenu(string $location)
    {
        return Timber::get_menu($location);
    }

    public static function getTerm($term = null)
    {
        return Timber::get_term($term);
    }

    public static function getPosts(array $args = [])
    {
        return Timber::get_posts($args);
    }

    public static function getPost($post = null)
    {
        return Timber::get_post($post);
    }
}