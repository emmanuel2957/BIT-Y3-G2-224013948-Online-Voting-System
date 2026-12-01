<?php
/**
 * File: public/voter/history.php  (route: /voter/history.php)
 * Purpose: the voter's voting history (no candidate shown).
 * Access: registered voters only (require_role('voter')).
 */
require __DIR__ . '/../../app/init.php';
require_role('voter');
render('voter/history', VoteController::history());
