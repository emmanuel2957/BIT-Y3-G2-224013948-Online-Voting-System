<?php
/**
 * File: public/admin/dashboard.php  (route: /admin/dashboard.php)
 * Purpose: admin dashboard with statistics.
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/dashboard', AdminController::dashboard());
