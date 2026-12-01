<?php
/**
 * File: public/about.php  (route: /about.php)
 * Purpose: public "About the system" page.
 */
require __DIR__ . '/../app/init.php';
render('about', ['pageTitle' => 'About the System']);
