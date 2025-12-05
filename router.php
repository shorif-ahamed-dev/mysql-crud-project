<?php

$uri = trim($_SERVER['REQUEST_URI'], '/');

// dd($uri);

// $routes = [
//     '/dynamic/' => 'dynamic/controllers/home.php',
//     '/dynamic/about' => 'dynamic/controllers/about.php',
//     '/dynamic/contact' => 'dynamic/controllers/contact.php',
// ];

// if (array_key_exists($uri, $routes)) {
//     require $routes[$uri];
// } else {
//     require 'views/about.view.php';
// }
if ($uri === 'dynamic') {
    require 'controllers/index.php';
} else if ($uri === 'dynamic/about') {
    require 'controllers/about.php';
} else if ($uri === 'dynamic/contact') {
    require 'controllers/contact.php';
} else if ('dynamic/notes') {
    require 'controllers/notes.php';
} else if ("dynamic/note?id=" . $_GET['id']) {
    require 'controllers/note.php';
} else {
    require 'views/404.php';
}
