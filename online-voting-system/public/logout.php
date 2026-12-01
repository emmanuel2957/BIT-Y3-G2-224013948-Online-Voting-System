<?php
/**
 * File: public/logout.php  (route: POST /logout.php)
 * Purpose: secure logout (POST + CSRF token). Logic: AuthController::logout().
 */
require __DIR__ . '/../app/init.php';
AuthController::logout();
