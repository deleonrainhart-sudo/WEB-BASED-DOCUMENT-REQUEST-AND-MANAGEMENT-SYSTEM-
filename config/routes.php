<?php
/**
 * Route table. Loaded by index.php where $router (App\Core\Router) already exists.
 *
 * Format: $router->get|post('/path/{id}', [Controller::class, 'method'], $allowedRoles);
 *   null -> public    ['*'] -> any logged-in user    ['staff'] -> that role only
 */

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\FileController;
use App\Controllers\HomeController;
use App\Controllers\ResidentController;
use App\Controllers\StaffController;

// ---- Public --------------------------------------------------------------
$router->get('/',          [HomeController::class, 'index']);
$router->get('/login',     [AuthController::class, 'showLogin']);
$router->post('/login',    [AuthController::class, 'login']);
$router->get('/register',  [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout',   [AuthController::class, 'logout'], ['*']);

// ---- Private uploads (checked inside FileController) ----------------------
$router->get('/files/attachment/{id}', [FileController::class, 'attachment'], ['*']);
$router->get('/files/id/{id}',         [FileController::class, 'validId'],    ['*']);

// ---- Resident -------------------------------------------------------------
$R = ['resident'];
$router->get('/resident',                        [ResidentController::class, 'dashboard'],     $R);
$router->get('/resident/profile',                [ResidentController::class, 'profile'],       $R);
$router->post('/resident/profile',               [ResidentController::class, 'updateProfile'], $R);
$router->get('/resident/requests',               [ResidentController::class, 'requests'],      $R);
$router->get('/resident/requests/new',           [ResidentController::class, 'create'],        $R);
$router->post('/resident/requests',              [ResidentController::class, 'store'],         $R);
$router->get('/resident/requests/{id}',          [ResidentController::class, 'show'],          $R);
$router->post('/resident/requests/{id}/cancel',  [ResidentController::class, 'cancel'],        $R);

// ---- Barangay staff ---------------------------------------------------------
$S = ['staff'];
$router->get('/staff',                           [StaffController::class, 'dashboard'],      $S);
$router->get('/staff/residents',                 [StaffController::class, 'residents'],      $S);
$router->post('/staff/residents/{id}/verify',    [StaffController::class, 'verifyResident'], $S);
$router->post('/staff/residents/{id}/reject',    [StaffController::class, 'rejectResident'], $S);
$router->post('/staff/residents/{id}/undo-reject', [StaffController::class, 'undoRejectResident'], $S);
$router->get('/staff/requests',                  [StaffController::class, 'requests'],       $S);
$router->get('/staff/requests/{id}',             [StaffController::class, 'show'],           $S);
$router->post('/staff/requests/{id}/approve',    [StaffController::class, 'approve'],        $S);
$router->post('/staff/requests/{id}/reject',     [StaffController::class, 'reject'],         $S);
$router->post('/staff/requests/{id}/undo-reject', [StaffController::class, 'undoReject'],    $S);
$router->post('/staff/requests/{id}/payment',    [StaffController::class, 'recordPayment'],  $S);
$router->post('/staff/requests/{id}/pickup',     [StaffController::class, 'setPickup'],      $S);
$router->post('/staff/requests/{id}/release',    [StaffController::class, 'release'],        $S);
$router->get('/staff/requests/{id}/print',       [StaffController::class, 'printDocument'],  $S);

// ---- Administrator (Barangay Captain) ---------------------------------------
$A = ['admin'];
$router->get('/admin',                           [AdminController::class, 'dashboard'],    $A);
$router->get('/admin/requests',                  [AdminController::class, 'requests'],     $A);
$router->get('/admin/requests/{id}',             [AdminController::class, 'show'],         $A);
$router->post('/admin/requests/{id}/sign',       [AdminController::class, 'sign'],         $A);
$router->get('/admin/staff',                     [AdminController::class, 'staff'],        $A);
$router->post('/admin/staff',                    [AdminController::class, 'createStaff'],  $A);
$router->get('/admin/staff/{id}',                [AdminController::class, 'editStaff'],    $A);
$router->post('/admin/staff/{id}',               [AdminController::class, 'updateStaff'],  $A);
$router->post('/admin/staff/{id}/toggle',        [AdminController::class, 'toggleStaff'],  $A);
$router->get('/admin/document-types',            [AdminController::class, 'types'],        $A);
$router->post('/admin/document-types',           [AdminController::class, 'createType'],   $A);
$router->get('/admin/document-types/{id}',       [AdminController::class, 'editType'],     $A);
$router->post('/admin/document-types/{id}',      [AdminController::class, 'updateType'],   $A);
$router->post('/admin/document-types/{id}/toggle', [AdminController::class, 'toggleType'], $A);
$router->get('/admin/reports',                   [AdminController::class, 'reports'],      $A);
$router->get('/admin/logs',                      [AdminController::class, 'logs'],         $A);
