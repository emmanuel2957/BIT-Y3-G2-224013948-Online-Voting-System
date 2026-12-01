<?php
/**
 * File: public/register.php  (route: /register.php)
 * Purpose: voter self-registration. Logic: AuthController::register(). View: views/auth/register.php
 */
require __DIR__ . '/../app/init.php';
require_guest();
render('auth/register', AuthController::register());
