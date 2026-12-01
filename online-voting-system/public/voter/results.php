<?php
/**
 * File: public/voter/results.php  (route: /voter/results.php)
 * Purpose: published results (?id= for one election).
 * Access: registered voters only (require_role('voter')).
 */
require __DIR__ . '/../../app/init.php';
require_role('voter');
render('voter/results', VoteController::voterResults());
