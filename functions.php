<?php

use Roots\Acorn\Application;

/*
|--------------------------------------------------------------------------
| Register The Auto Loader
|--------------------------------------------------------------------------
|
| Composer provides a convenient, automatically generated class loader for
| our theme. We will simply require it into the script here so that we
| don't have to worry about manually loading any of our classes later on.
|
*/

if (! file_exists($composer = __DIR__.'/vendor/autoload.php')) {
    wp_die(__('Error locating autoloader. Please run <code>composer install</code>.', 'sage'));
}

require $composer;

/*
|--------------------------------------------------------------------------
| Register The Bootloader
|--------------------------------------------------------------------------
|
| The first thing we will do is schedule a new Acorn application container
| to boot when WordPress is finished loading the theme. The application
| serves as the "glue" for all the components of Laravel and is
| the IoC container for the system binding all of the various parts.
|
*/

Application::configure()
    ->withProviders([
        App\Providers\ThemeServiceProvider::class,
    ])
    ->boot();

/*
|--------------------------------------------------------------------------
| Register Sage Theme Files
|--------------------------------------------------------------------------
|
| Out of the box, Sage ships with categorically named theme files
| containing common functionality and setup to be bootstrapped with your
| theme. Simply add (or remove) files from the array below to change what
| is registered alongside Sage.
|
*/

collect(['setup', 'filters'])
    ->each(function ($file) {
        if (! locate_template($file = "app/{$file}.php", true, true)) {
            wp_die(
                /* translators: %s is replaced with the relative file path */
                sprintf(__('Error locating <code>%s</code> for inclusion.', 'sage'), $file)
            );
        }
    });
// sage-design-tokens-injected
add_action('wp_head', function () {
    echo "<style>:root{--primary:#EF6D58;--secondary:#EF6D58;--text-color:#391400;--bg-color:#FFFFFF;--section-alt-bg:#ffffff;--section-dark:#111827;--font-family:Epilogue,sans-serif}body{background-color:#FFFFFF;color:#391400;font-family:Epilogue,sans-serif}section h1,section h2,section h3{color:#391400}section p{color:#391400;opacity:.85}section{font-family:Epilogue,sans-serif}section a.inline-block{background-color:#EF6D58!important;color:#fff!important}section[style*='section-dark'] h1,section[style*='section-dark'] h2,section[style*='section-dark'] p{color:#fff!important;opacity:1}.image-placeholder{background:rgba(0,0,0,.04)!important;border:2px dashed #EF6D58!important;color:#EF6D58!important}.site-header{background:#EF6D58}.site-footer{background:#391400;color:#FFFFFF}</style>";
}, 5);
