<?php
/**
 * File: public/admin/election_status.php  (route: /admin/election_status.php)
 * Purpose: activate/close/publish an election (POST only).
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
ElectionController::changeStatus();
