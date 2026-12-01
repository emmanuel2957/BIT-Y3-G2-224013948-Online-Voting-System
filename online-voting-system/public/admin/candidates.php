<?php
/**
 * File: public/admin/candidates.php  (route: /admin/candidates.php)
 * Purpose: list candidates, optionally filtered by election.
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/candidates', CandidateController::index());
