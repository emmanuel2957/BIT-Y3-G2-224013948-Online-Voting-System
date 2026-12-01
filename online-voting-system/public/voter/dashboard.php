<?php
/**
 * File: public/voter/dashboard.php  (route: /voter/dashboard.php)
 * Purpose: voter dashboard.
 * Access: registered voters only (require_role('voter')).
 */
require __DIR__ . '/../../app/init.php';
require_role('voter');
render('voter/dashboard', VoteController::dashboard());
