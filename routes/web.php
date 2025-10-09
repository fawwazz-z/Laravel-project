<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;



Route::get('/', [ProfilController::class, 'index']);
Route::get('/profil', [ProfilController::class, 'index']);
Route::get('/kontak', [ContactController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/student', [StudentController::class,'index']);
Route::get('/guardians', [GuardianController::class,'index']);
Route::get('/classrooms', [ClassroomController::class,'index']);
Route::get('/teachers', [TeacherController::class,'index']);
Route::get('/subjects', [SubjectController::class,'index']);


