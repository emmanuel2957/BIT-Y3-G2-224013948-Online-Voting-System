<?php
/**
 * File: public/voter/vote.php  (route: /voter/vote.php)
 * Purpose: receive the vote (POST only), then redirect.
 * Access: registered voters only (require_role('voter')).
 */
require __DIR__ . '/../../app/init.php';
require_role('voter');
VoteController::cast();
