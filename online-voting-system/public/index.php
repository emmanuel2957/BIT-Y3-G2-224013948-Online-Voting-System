<?php
/**
 * File: public/index.php  (route: /)
 * Purpose: public home page. Shows recently published results.
 */
require __DIR__ . '/../app/init.php';
render('home', ['pageTitle' => 'Home', 'published' => array_slice(Election::published(), 0, 3)]);
