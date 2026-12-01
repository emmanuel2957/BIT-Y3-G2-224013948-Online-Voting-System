<?php
/**
 * File: public/admin/candidate_delete.php  (route: /admin/candidate_delete.php)
 * Purpose: delete a candidate (POST only).
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
CandidateController::delete();
