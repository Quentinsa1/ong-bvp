<?php
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\ActualiteController;
use App\Http\Controllers\Admin\RealisationController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

//website 
Route::get('/', [WebsiteController::class, 'index'])->name('website.index');
Route::get('/about', [WebsiteController::class, 'about'])->name('website.about');
Route::get('/acp', [WebsiteController::class, 'acp'])->name('website.acp'); 

// website realisation
Route::get('/realisations/{id}', [WebsiteController::class, 'showRealisation'])->name('realisations.show');
Route::get('/realisations', [WebsiteController::class, 'realisation'])->name('website.realisations');  

//website actualites
Route::get('/actualites', [WebsiteController::class, 'actualites'])->name('website.actualites');
Route::get('/actualites/{id}', [WebsiteController::class, 'showActualite'])->name('website.actualite.show');





// Tableau de bord utilisateur
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Gestion du profil utilisateur
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Gestion des routes Admin
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Tableau de bord admin
    Route::get('/', [AdminController::class, 'index'])->name('admin.index');


    // Gestion des actualités
    Route::resource('actualites', ActualiteController::class);

    // Gestion des réalisations
    Route::resource('realisations', RealisationController::class);
});

require __DIR__.'/auth.php';
