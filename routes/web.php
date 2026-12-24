<?php

use App\Models\JourneyPhoto;
use App\Models\Profile;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Halaman Depan (dibatasi maksimal 3 per kategori biar ringkas)
Route::get('/', function () {
    $webProjects = Project::where('type', 'website_uiux')
        ->orderBy('is_featured', 'desc')
        ->orderBy('sort_order', 'asc')
        ->take(3)
        ->get();

    $designProjects = Project::where('type', 'design')
        ->orderBy('is_featured', 'desc')
        ->orderBy('sort_order', 'asc')
        ->take(3)
        ->get();

    $totalWeb = Project::where('type', 'website_uiux')->count();
    $totalDesign = Project::where('type', 'design')->count();

    // Gabungan semua proyek untuk strip bergerak (non-klik)
    $allProjects = Project::orderBy('is_featured', 'desc')
        ->orderBy('sort_order', 'asc')
        ->get();

    // Foto pemandangan jendela kereta dari /admin
    $journeyPhotos = JourneyPhoto::orderBy('sort_order', 'asc')->get();

    // Foto profil PASSENGER_01 dari /admin
    $profile = Profile::latest()->first();

    return view('home', compact(
        'webProjects',
        'designProjects',
        'totalWeb',
        'totalDesign',
        'allProjects',
        'journeyPhotos',
        'profile'
    ));
});

// Halaman Full Arsip Semua Karya (/projects)
Route::get('/projects', function () {
    $webProjects = Project::where('type', 'website_uiux')
        ->orderBy('is_featured', 'desc')
        ->orderBy('sort_order', 'asc')
        ->get();

    $designProjects = Project::where('type', 'design')
        ->orderBy('is_featured', 'desc')
        ->orderBy('sort_order', 'asc')
        ->get();

    return view('projects', compact('webProjects', 'designProjects'));
})->name('projects.index');


Route::get('/storage/{path}', function (string $path) {
    $disk = Storage::disk('public');

    if (! $disk->exists($path)) {
        abort(404);
    }

    return response()->file($disk->path($path));
})->where('path', '.*');