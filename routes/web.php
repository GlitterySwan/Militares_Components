<?php

use Illuminate\Support\Facades\Route;

$students = [
    1 => [
        'id' => 1,
        'name' => 'Sabine Callas',
        'email' => 'scallas@uic.edu.ph',
        'course' => 'BSCS',
        'year' => '4th Year'
    ],
    2 => [
        'id' => 2,
        'name' => 'Vincent Fabron',
        'email' => 'vfabron@uic.edu.ph',
        'course' => 'BSIT',
        'year' => '4th Year'
    ],
    3 => [
        'id' => 3,
        'name' => 'Zyanya Mondragón',
        'email' => 'zmondragon@uic.edu.ph',
        'course' => 'BSIT',
        'year' => '3rd Year'
    ],
    4 => [
        'id' => 4,
        'name' => 'Ollie Baird',
        'email' => 'obaird@uic.edu.ph',
        'course' => 'BSCS',
        'year' => '2nd Year'
    ],
    5 => [
        'id' => 5,
        'name' => 'Iselin Solem',
        'email' => 'isolem@uic.edu.ph',
        'course' => 'BSCS',
        'year' => '2nd Year'
    ],
    6 => [
        'id' => 6,
        'name' => 'Mateo Armendáriz De la Fuente',
        'email' => 'mdelafuente@uic.edu.ph',
        'course' => 'BSIT',
        'year' => '3rd Year'
    ]
];


Route::get('/', function () {
    return view('home');
});

Route::get('/students', function () use ($students) {
    return view('students.index', compact('students'));
});

Route::get('/students/create', function () {
    return view('students.create');
});

Route::get('/students/{id}', function ($id) use ($students) {
    $student = $students[$id];
    return view('students.show', compact('student'));
});

Route::get('/students/{id}/edit', function ($id) use ($students) {
    $student = $students[$id];
    return view('students.edit', compact('student'));
});
