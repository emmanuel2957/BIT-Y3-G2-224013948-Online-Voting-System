<?php
/**
 * File: public/login.php  (route: /login.php)
 * Purpose: admin and voter login. Logic: AuthController::login(). View: views/auth/login.php
 */
require __DIR__ . '/../app/init.php';
require_guest();
render('auth/login', AuthController::login());
