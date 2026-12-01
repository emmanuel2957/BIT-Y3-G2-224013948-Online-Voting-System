<?php
/**
 * File: public/voter/elections.php  (route: /voter/elections.php)
 * Purpose: list available elections.
 * Access: registered voters only (require_role('voter')).
 */
require __DIR__ . '/../../app/init.php';
require_role('voter');
render('voter/elections', VoteController::elections());
