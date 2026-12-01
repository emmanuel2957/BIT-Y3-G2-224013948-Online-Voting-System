<?php
/**
 * File: public/voter/confirmation.php  (route: /voter/confirmation.php)
 * Purpose: voting confirmation (?election_id=).
 * Access: registered voters only (require_role('voter')).
 */
require __DIR__ . '/../../app/init.php';
require_role('voter');
render('voter/confirmation', VoteController::confirmation());
