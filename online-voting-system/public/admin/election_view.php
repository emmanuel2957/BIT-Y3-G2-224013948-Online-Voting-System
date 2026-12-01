<?php
/**
 * File: public/admin/election_view.php  (route: /admin/election_view.php)
 * Purpose: election details, candidates and status actions.
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/election_view', ElectionController::show());
