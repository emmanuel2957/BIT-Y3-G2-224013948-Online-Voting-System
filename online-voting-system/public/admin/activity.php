<?php
/**
 * File: public/admin/activity.php  (route: /admin/activity.php)
 * Purpose: monitor voting activity and turnout.
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/activity', AdminController::activity());
