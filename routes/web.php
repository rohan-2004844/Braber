<?php

use App\Http\Controllers\Braber_Controller;
use App\Http\Controllers\Contact_Controller;
use Illuminate\Support\Facades\Route;

// Frontend Routes
Route::get('/', [Braber_Controller::class, 'index'])->name('frontend.home');
Route::get('/about', [Braber_Controller::class, 'about'])->name('frontend.about');
Route::get('/service', [Braber_Controller::class, 'service'])->name('frontend.service');
Route::get('/blog', [Braber_Controller::class, 'blog'])->name('frontend.blog');
Route::get('/pricing', [Braber_Controller::class, 'pricing'])->name('frontend.pricing');
Route::get('/contact', [Braber_Controller::class, 'contact'])->name('frontend.contact');

// Contact Form Submission
Route::post('/store', [Contact_Controller::class, 'store'])->name('contact.store');