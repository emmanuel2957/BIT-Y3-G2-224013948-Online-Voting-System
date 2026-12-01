<?php
/**
 * File: public/voter/election.php  (route: /voter/election.php)
 * Purpose: election details, candidate list and voting form (?id=).
 * Access: registered voters only (require_role('voter')).
 */
require __DIR__ . '/../../app/init.php';
require_role('voter');
render('voter/election', VoteController::details());
