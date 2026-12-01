<?php
/**
 * File: public/admin/results.php  (route: /admin/results.php)
 * Purpose: view automatically counted results and publish them.
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/results', VoteController::adminResults());
