<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/students', function(){
    $user = [
        1 => ['id' => 1, 'name' => 'jerry', 'email' => 'jryn@emayl.cum', 'course' => 'BSCS', 'year' => 2],
        2 => ['id' => 2, 'name' => 'ignacio', 'email' => 'fweeh@emayl.cum', 'course' => 'BSCS', 'year' => 2],
        3 => ['id' => 3, 'name' => 'roblox', 'email' => '234sd@emayl.cum', 'course' => 'BSCS', 'year' => 2],
        4 => ['id' => 4, 'name' => 'wizzard', 'email' => 'ddd@emayl.cum', 'course' => 'BSCS', 'year' => 2],
        5 => ['id' => 5, 'name' => 'nayneleven', 'email' => 'nayneleven@emayl.cum', 'course' => 'BSCS', 'year' => 2],
        6 => ['id' => 6, 'name' => 'sixseven', 'email' => 'jryn@emayl.cum', 'course' => 'BSCS', 'year' => 2],
        7 => ['id' => 7, 'name' => 'maxmax', 'email' => 'sixseven@emayl.cum', 'course' => 'BSCS', 'year' => 2],
        8 => ['id' => 8, 'name' => 'hermy', 'email' => 'jhermyn@emayl.cum', 'course' => 'BSCS', 'year' => 2],
    ];

    return view('students.index', ['user' => '$user']);
});