<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Models\Microfinance;
use App\Http\Controllers\AgenceController;
use App\Http\Controllers\MicrofinanceController;


Route::get('/microfinances',[MicrofinanceController::class, 'index'])->name('microfinances.index');
Route::get('/microfinances/{id}',[MicrofinanceController::class, 'edit'])->name('microfinances.edit');
Route::delete('/microfinances/{id}',[MicrofinanceController::class, 'destroy'])->name('microfinances.destroy');



Route::resource('agences', AgenceController::class);


Route::get('/get-agences/{microfinance}', [RegisteredUserController::class, 'getAgences'])->name('get.agences');

Route::get('/test', function () {
    return view('welcome');
});
Route::get('/', function () {
    return view('login_test');
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Route::get('/microfinance', [MicrofinanceController::class,'index'])->name('microfinances.index');

// Route::get('/inscription', function () {
//     return view('inscription');
// });

Route::get('/inscription', function () {
    $microfinances = Microfinance::all();
    return view('inscription', compact('microfinances'));
});


Route::post('/dashboard', function (Request $request) {
    // Récupérer les données envoyées par le formulaire
    $email = $request->input('email');
    $password = $request->input('password');

    // Pour le moment, on va juste les afficher pour test
    return "Email : $email | Mot de passe : $password";
});
// Route::middleware(['auth','role:admin'])->get('/admin/dashboard', fn()=>view('dashboards.admin'))->name('admin.dashboard');
// Route::middleware(['auth','role:agent'])->get('/agent/dashboard', fn()=>view('dashboards.agent'))->name('agent.dashboard');
// Route::middleware(['auth','role:manager'])->get('/manager/dashboard', fn()=>view('dashboards.manager'))->name('manager.dashboard');
// Route::middleware(['auth','role:microfiance'])->get('/microfiance/dashboard', fn()=>view('dashboards.microfiance'))->name('microfiance.dashboard');
// Route::middleware(['auth','role:beneficiaire'])->get('/beneficiaire/dashboard', fn()=>view('dashboards.beneficiaire'))->name('beneficiaire.dashboard');


Route::middleware(['auth','role:admin'])->get('/admin/dashboard', fn()=>view('dashboards.admin'))->name('admin.dashboard');
Route::middleware(['auth','role:agent'])->get('/agent/dashboard', fn()=>view('dashboards.agent'))->name('agent.dashboard');
Route::middleware(['auth','role:manager'])->get('/manager/dashboard', fn()=>view('dashboards.manager'))->name('manager.dashboard');
Route::middleware(['auth','role:microfinance'])->get('/microfinance/dashboard', fn()=>view('dashboards.microfiance'))->name('microfiance.dashboard');
Route::middleware(['auth','role:beneficiaire'])->get('/beneficiaire/dashboard', fn()=>view('dashboards.beneficiaire'))->name('beneficiaire.dashboard');

//  Route::middleware('auth')->group(function () {
//     Route::get('/', [DashboardController::class, 'index']);
//     Route::patch('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
// });

// Route::get('/delete-beneficiaire/{id}',[EtudiantController::class, 'delete_etudiant']);
// Route::get('/update-benficiaire/{id}',[EtudiantController::class, 'update_etudiant']);
// Route::post('/update/traitement',[EtudiantController::class, 'update_etudiant_traitement']);
// Route::get('/beneficiare',[EtudiantController::class, 'liste_etudiant']);
// Route::get('/ajouter',[EtudiantController::class, 'ajouter_etudiant']);
// Route::post('/ajouter/traitement',[EtudiantController::class, 'ajouter_etudiant_traitement']);

require __DIR__.'/auth.php';
