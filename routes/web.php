<?php

use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home');
Route::livewire('/histories', 'pages::home.history');
Route::livewire('/galleries/{id}', 'pages::home.gallary');
Route::livewire('/game/{id}', 'pages::home.game');

Route::livewire('/about', 'pages::about');
Route::livewire('/staff', 'pages::about.staff');

Route::livewire('/program', 'pages::programs');
Route::livewire('/talk', 'pages::programs.talk');

Route::livewire('/contact/{id?}', 'pages::contact')->name('contact');

// Route::livewire('/forgot-password', 'pages::auth.forgot-password');

Route::livewire('/privacy_policy', 'pages::cms.policy');
Route::livewire('/terms_of_service', 'pages::cms.service');



Route::middleware(['auth'])->group(function () {
  Route::livewire('/logout', 'pages::auth.logout');
  Route::livewire('/dashboard', 'pages::dashboard');
  // Route::livewire('/view_mail', 'pages::dashboard.view_mail');

  Route::livewire('/dashboard/cms', 'pages::dashboard.cms.cms');
  Route::livewire('/dashboard/cms-table', 'pages::dashboard.cms.cms-table');


  Route::livewire('/dashboard/program', 'pages::dashboard.program.program');
  Route::livewire('/dashboard/program-table', 'pages::dashboard.program.program-table');
  Route::livewire('/dashboard/day', 'pages::dashboard.program.day');
  Route::livewire('/dashboard/division', 'pages::dashboard.program.division');

  Route::livewire('/dashboard/game', 'pages::dashboard.game.game');
  Route::livewire('/dashboard/game-table', 'pages::dashboard.game.game-table');

  Route::livewire('/dashboard/galleries', 'pages::dashboard.galleries.galleries');
  Route::livewire('/dashboard/galleries-table', 'pages::dashboard.galleries.galleries-table');
  // Route::livewire('/dashboard/image', 'pages::dashboard.galleries.image');
  // Route::livewire('/dashboard/image/{id}', 'pages::dashboard.galleries.image-edit');

  Route::livewire('/dashboard/about', 'pages::dashboard.about.about');
  Route::livewire('/dashboard/about-table', 'pages::dashboard.about.about-table');

  Route::livewire('/dashboard/special', 'pages::dashboard.special.index');
  Route::livewire('/dashboard/special-table', 'pages::dashboard.special.special-table');

  Route::livewire('/dashboard/question', 'pages::dashboard.question.index');
  Route::livewire('/dashboard/question-table', 'pages::dashboard.question.question-table');

  Route::livewire('/dashboard/coaches', 'pages::dashboard.coaches.index');
  Route::livewire('/dashboard/coaches-table', 'pages::dashboard.coaches.coaches-table');
});

Route::middleware(['auth', 'role:super'])->group(function () {

  Route::livewire('/user', 'pages::dashboard.user.user-table');
  // Route::livewire('users/export/','pages::dashboard.user.user-table' );
  Route::livewire('/user/{id}', 'pages::dashboard.user.edit');

  Route::livewire('/dashboard/cms/{id}', 'pages::dashboard.cms.edit');

  Route::livewire('/dashboard/program/{id}', 'pages::dashboard.program.program-edit');
  Route::livewire('/dashboard/day/{id}', 'pages::dashboard.program.edit');
  Route::livewire('/dashboard/division/{id}', 'pages::dashboard.program.edit');

  Route::livewire('/dashboard/game/{id}', 'pages::dashboard.game.edit');

  Route::livewire('/dashboard/galleries/{id}', 'pages::dashboard.galleries.galleries-edit');

  Route::livewire('/dashboard/about/{id}', 'pages::dashboard.about.edit');

  Route::livewire('/dashboard/special/{id}', 'pages::dashboard.special.edit');

  Route::livewire('/dashboard/question/{id}', 'pages::dashboard.question.edit');

  Route::livewire('/dashboard/coaches/{id}', 'pages::dashboard.coaches.edit');
});
