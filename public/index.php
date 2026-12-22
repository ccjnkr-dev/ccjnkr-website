<?php
declare(strict_types=1);

require dirname(__DIR__) . '/app/bootstrap.php';
require dirname(__DIR__) . '/app/repository.php';
require dirname(__DIR__) . '/app/inquiry.php';

$page = textValue($_GET, 'page') ?: 'home';
startWeb($page === 'contact');
$routes = [
    'home' => 'Website Development and IT Support',
    'about' => 'About Us',
    'organization' => 'Our Organization',
    'services' => 'Our Services',
    'service' => 'Service Details',
    'projects' => 'Projects',
    'sample-projects' => 'Sample Projects',
    'project' => 'Project Details',
    'contact' => 'Contact Us',
];
$services = in_array($page, ['home', 'services', 'service'], true) ? serviceCatalog() : [];
$projects = in_array($page, ['home', 'projects', 'sample-projects', 'project'], true) ? publicProjects() : [];
$slug = textValue($_GET, 'type');
$service = $services[$slug] ?? null;
$project = null;
if ($page === 'project') {
    foreach ($projects as $candidate) {
        if ((string) $candidate['id'] === textValue($_GET, 'id')) {
            $project = $candidate;
            break;
        }
    }
}
if (!isset($routes[$page]) || ($page === 'service' && !$service) || ($page === 'project' && !$project)) {
    http_response_code(404);
    $page = 'missing';
}
$title = match ($page) {
    'service' => $service['name'],
    'project' => $project['title'],
    default => $routes[$page] ?? 'Page Not Found',
};

$fields = [];
$errors = [];
if ($page === 'contact') {
    header('Cache-Control: no-store');
    csrf();
    $fields['service'] = isset(SERVICES[$slug]) ? $slug : '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        [$fields, $errors] = submitInquiry();
        if ($errors && http_response_code() < 400) {
            http_response_code(422);
        }
    }
}
$confirmation = $page === 'contact' ? flash('inquiry_success') : null;
if (session_status() === PHP_SESSION_ACTIVE) session_write_close();

require dirname(__DIR__) . '/app/partials/header.php';
require dirname(__DIR__) . '/app/pages/' . ($page === 'sample-projects' ? 'projects' : $page) . '.php';
require dirname(__DIR__) . '/app/partials/footer.php';
