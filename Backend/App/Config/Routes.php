<?php

$routes->post('register', 'AuthController::register');
$routes->post('login', 'AuthController::login');

$routes->post('teacher/create', 'TeacherController::create');
$routes->get('teacher/list', 'TeacherController::list');