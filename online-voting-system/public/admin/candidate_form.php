<?php
/**
 * File: public/admin/candidate_form.php  (route: /admin/candidate_form.php)
 * Purpose: add (no id) or edit (?id=) a candidate.
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/candidate_form', CandidateController::form());
