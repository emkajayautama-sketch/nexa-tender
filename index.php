<?php

require_once __DIR__ . '/app/Models/Company.php';
require_once __DIR__ . '/app/Models/TenderPackage.php';
require_once __DIR__ . '/app/Models/WorkExperience.php';
require_once __DIR__ . '/app/Models/Personnel.php';
require_once __DIR__ . '/app/Models/Equipment.php';
require_once __DIR__ . '/app/Models/Financial.php';
require_once __DIR__ . '/app/Models/Statement.php';
require_once __DIR__ . '/app/Http/Controllers/HomeController.php';
require_once __DIR__ . '/app/Http/Controllers/CompanyController.php';
require_once __DIR__ . '/app/Http/Controllers/TenderPackageController.php';
require_once __DIR__ . '/app/Http/Controllers/WorkExperienceController.php';
require_once __DIR__ . '/app/Http/Controllers/PersonnelController.php';
require_once __DIR__ . '/app/Http/Controllers/EquipmentController.php';
require_once __DIR__ . '/app/Http/Controllers/FinancialController.php';
require_once __DIR__ . '/app/Http/Controllers/StatementController.php';

function renderView(string $view, array $data = []): void
{
    extract($data);
    $file = __DIR__ . '/resources/views/' . str_replace('.', '/', $view) . '.php';
    if (!file_exists($file)) {
        echo 'View not found: ' . $view;
        return;
    }
    
    // Check if it's a print view (or API, etc.) that shouldn't have layout
    $isPrint = strpos($view, 'print') !== false;
    
    if ($isPrint) {
        require $file;
    } else {
        ob_start();
        require $file;
        $content = ob_get_clean();
        require __DIR__ . '/resources/views/layout.php';
    }
}

$routes = require __DIR__ . '/routes/web.php';
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/';

// Handle base directory if hosted in a subfolder like /starter-project
$scriptName = $_SERVER['SCRIPT_NAME'];
$baseDir = dirname($scriptName);
if ($baseDir !== '/' && $baseDir !== '\\') {
    $baseDir = str_replace('\\', '/', $baseDir);
    if (strpos($path, $baseDir) === 0) {
        $path = substr($path, strlen($baseDir));
    }
}
if (empty($path)) {
    $path = '/';
}

function matchRoute($path, $pattern) {
    $pattern = preg_replace('/\{([^}]+)\}/', '(?P<\1>[^/]+)', $pattern);
    $pattern = str_replace('/', '\/', $pattern);
    if (preg_match('/^' . $pattern . '$/', $path, $matches)) {
        $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
        return $params;
    }
    return false;
}

foreach ($routes as $route) {
    [$routeMethod, $routePath, $handler] = $route;
    if ($routeMethod === $method) {
        $params = matchRoute($path, $routePath);
        if ($params !== false) {
            [$controller, $action] = $handler;
            $controllerInstance = new $controller();
            $GLOBALS['params'] = $params;
            $controllerInstance->$action();
            exit;
        }
    }
}

http_response_code(404);
echo 'Halaman tidak ditemukan';
