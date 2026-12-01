<?php
/**
 * File: public/admin/election_form.php  (route: /admin/election_form.php)
 * Purpose: create (no id) or edit (?id=) an election.
 * Access: administrators only (require_role('admin')).
 */
require __DIR__ . '/../../app/init.php';
require_role('admin');
render('admin/election_form', ElectionController::form());
