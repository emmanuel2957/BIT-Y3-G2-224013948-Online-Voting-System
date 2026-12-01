<?php
/**
 * File: public/admin/election_delete.php  (route: /admin/election_delete.php)
 * Purpose: delete an election (POST only).
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
ElectionController::delete();
