<?php
/**
 * File: public/admin/voters.php  (route: /admin/voters.php)
 * Purpose: list registered voters.
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/voters', AdminController::voters());
