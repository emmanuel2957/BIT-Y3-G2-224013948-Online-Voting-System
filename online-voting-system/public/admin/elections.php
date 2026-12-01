<?php
/**
 * File: public/admin/elections.php  (route: /admin/elections.php)
 * Purpose: list all elections (READ).
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/elections', ElectionController::index());
