<?php
declare(strict_types=1);

/*
 * FRONT CONTROLLER - every page of the system goes through this file.
 *   1. Load the files and settings
 *   2. Connect to the database
 *   3. Run the controller method that matches the URL
 */

require_once __DIR__ . '/app/core/helpers.php';
require_once __DIR__ . '/app/core/uploads.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/app/models/ItemModel.php';
require_once __DIR__ . '/app/models/ClaimModel.php';
require_once __DIR__ . '/app/controllers/ItemController.php';
require_once __DIR__ . '/app/controllers/ClaimController.php';
require_once __DIR__ . '/app/controllers/StaffController.php';

loadLocalConfig(__DIR__ . '/config/local.php');

// Without this, "today" follows the server default and can reject a report dated today.
date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Manila');

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'secure' => isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'samesite' => 'Lax',
]);
session_start();

try {
    $db = (new Database())->connect();
    $itemModel = new ItemModel($db);
    $claimModel = new ClaimModel($db);

    $items = new ItemController($itemModel, $claimModel);
    $claims = new ClaimController($itemModel, $claimModel);
    $staff = new StaffController($itemModel, $claimModel);

    // ROUTES: "METHOD action" => [controller, method to run]
    $routes = [
        // Items (Create, Read, Update, Delete)
        'GET home'          => [$items, 'index'],
        'GET view'          => [$items, 'show'],
        'GET item-photo'    => [$items, 'photo'],
        'GET create'        => [$items, 'create'],
        'POST report'       => [$items, 'store'],
        'GET edit'          => [$items, 'edit'],
        'POST update-item'  => [$items, 'update'],
        'POST delete-item'  => [$items, 'destroy'],

        // Claim requests
        'GET claim'         => [$claims, 'create'],
        'POST claim'        => [$claims, 'store'],
        'POST staff-review' => [$claims, 'review'],
        'GET proof'         => [$claims, 'proof'],   // staff only

        // Staff
        'GET staff-login'   => [$staff, 'loginForm'],
        'POST staff-login'  => [$staff, 'login'],
        'POST staff-logout' => [$staff, 'logout'],
        'GET staff'         => [$staff, 'dashboard'],
    ];

    $method = $_SERVER['REQUEST_METHOD'] === 'POST' ? 'POST' : 'GET';
    $action = queryString('action') ?: 'home';

    if ($method === 'POST') {
        rejectOversizedUpload();
        verifyCsrf(); // every form must send the secret token
    }

    $route = $routes["$method $action"] ?? null;
    if ($route) {
        $route();
    } else {
        showNotFound();
    }
} catch (PDOException $exception) {
    // Write the real error to the server log, show a friendly page to the user.
    error_log('Database error: ' . $exception->getMessage());
    http_response_code(503);
    require __DIR__ . '/app/views/errors/database.php';
}
