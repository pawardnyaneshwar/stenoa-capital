<?php
/**
 * PHP Built-in Server Router Script
 * This file enables URL rewriting to match production routing (.htaccess)
 * when running locally with: php -S localhost:8080 router.php
 */

$request = $_SERVER['REQUEST_URI'];
$path = parse_url($request, PHP_URL_PATH);

// If the file exists directly in the document root, serve it as-is (e.g. css, images, js)
if ($path !== '/' && is_file(__DIR__ . $path)) {
    return false;
}

// Route mapping
if ($path === '/' || $path === '/home') {
    include 'index.php';
} elseif ($path === '/about-us') {
    include 'pages/about.php';
} elseif ($path === '/contact-us') {
    include 'pages/contact.php';
} elseif ($path === '/careers') {
    include 'pages/careers.php';
} else {
    // If it doesn't match any clean routes but physically exists, serve it
    if (is_file(__DIR__ . $path . '.php')) {
        include __DIR__ . $path . '.php';
    } else {
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        echo "<p>The requested URL was not found on this server.</p>";
    }
}
