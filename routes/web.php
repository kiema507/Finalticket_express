<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Admin\C_Role;
use App\Http\Controllers\Admin\C_Utilisateur;
use App\Http\Controllers\Admin\C_Compagnies;
use App\Http\Controllers\Admin\C_Trajet;
use App\Http\Controllers\Admin\C_Horaire;
use App\Http\Controllers\Admin\C_Reservation;
use App\Http\Controllers\Admin\C_Notification;
use App\Http\Controllers\Admin\RechercheController;
use App\Http\Controllers\Admin\C_Promo;

use App\Http\Controllers\Client\C_Horutil;
use App\Http\Controllers\Client\C_Reservutil;
use App\Http\Controllers\Client\C_Accueiilclient;
use App\Http\Controllers\Client\C_Reservationclient;
use App\Http\Controllers\Client\C_Contact;
use App\Http\Controllers\Client\C_Traitementclient;

use App\Http\Controllers\Auth\C_Auth;

use App\Http\Controllers\MoovMoneyController;
use App\Http\Controllers\SankMoneyController;

Route::post('/connexion',[C_Auth::class,'authentifier']);
Route::post('/motpasseoublier',[C_Auth::class,'envoye']);
Route::post('/verifier_token', [C_Auth::class,'validertoken']);
Route::post('/reinitialiser',[C_Auth::class,'reinitialiser']);
Route::post('/inscription', [C_Auth::class,'enregistrer']);


Route::get('/listerhorutils',[C_Horutil::class,'util'])->name('listerhorutils.util');
Route::get('/horaireutils/{id}/localites', [C_Horutil::class, 'horairelocal']);
Route::get('/localitetils/{id}/trajets', [C_Horutil::class, 'getTrajetsParLocalite']);
Route::get('/trajetutils/{id}/compagnies', [C_Horutil::class, 'getCompagniesParTrajet']);
Route::get('/horlocs/{id_hor}/{id_loc}', [C_Horutil::class, 'getTarif']);
Route::post('/verifier_dateutil', [C_Reservutil::class, 'verifierDate']);


Route::get('/listertrajets_clients',[C_Accueiilclient::class,'index']);
Route::get('/localites-par-trajet_clints/{id}', [C_Accueiilclient::class, 'getLocalitesParTrajet']);
Route::get('/horaires-recherche/{trajetId}/{localiteId}', [C_Accueiilclient::class, 'rechercherHoraires']);
Route::get('/listercompagniesclients',[C_Accueiilclient::class,'liste'])->name('listercompagniesclients.liste');
Route::get('/listertrajetsclients',[C_Accueiilclient::class,'trajets'])->name('listertrajetsclients.trajets');
Route::get('/compagnies-by-localite/{id_loc}', [C_Accueiilclient::class, 'getCompagniesByLocalite']);
Route::get('/horaires-by-localite-compagnie/{id_loc}/{id_comp}',[C_Accueiilclient::class, 'getHoraires']);
Route::get('/compagnies/{id}/trajets', [C_Accueiilclient::class, 'getTrajetsByCompany']);
Route::get('/horloc/by-trajet/{id_trajet}', [C_Accueiilclient::class, 'byTrajet']);
Route::get('/horlocs/{id_trajet}', [C_Accueiilclient::class, 'getHorlocs']);
Route::get('/totaltrajet', [C_Accueiilclient::class,'totaltrajetclient']);
Route::get('/totalcompagnies', [C_Accueiilclient::class,'totalcompagnieclient']);
Route::get('/reservclientaccueilles/{id_trajet}', [C_Accueiilclient::class, 'rechercher']);



Route::post('/moov/transfer', [MoovMoneyController::class, 'transfer']);
Route::prefix('sankmoney')->group(function () {
    Route::post('/init', [SankMoneyController::class, 'init']);
    Route::post('/confirm', [SankMoneyController::class, 'confirm']);
    Route::get('/balance', [SankMoneyController::class, 'balance']);
    Route::get('/transactions', [SankMoneyController::class, 'transactions']);
});


Route::middleware(['is_login'])->group(function(){
    // Route::post('/verifier_dateclients', [C_Traitementclient::class,'verifierDateclient']);
    //rservation via compagnie
    Route::post('/reservationclientss', [C_Traitementclient::class, 'enregistrerReservation']);
    Route::post('/check-disponibilite', [C_Traitementclient::class, 'checkDisponibilite']);
    Route::post('/check-disponibilites',[C_Traitementclient::class,'date']);
    Route::get('/mesresevations', [C_Traitementclient::class,'reservationconnete']);
    Route::post('/reservclientsseul', [C_Traitementclient::class,'reservationclients']);
    Route::get('/listerreservationcomps/{id_reserv}',[C_Traitementclient::class,'listerimprescomp'])->name('listerreservationcomps.listerimprescomp');
    Route::get('/listerreservationcompreservs/{id_reserv}', [C_Traitementclient::class,'lister']);
    Route::get('/trajet/{id_trajet}/localites', [C_Traitementclient::class, 'getLocalitesByTrajet']);
    Route::get('/listerreserindiv/{id_trajet}',[C_Traitementclient::class,'individuele']);
    // Route::get('/localitetrajets', [C_Traitementclient::class, 'obtenirLocalites']);
    Route::get('/compagnietrajets', [C_Traitementclient::class, 'obtenirCompagnies']);
    Route::get('/horairetrajets', [C_Traitementclient::class, 'obtenirhoraire']);
    Route::get('/horlocclients', [C_Traitementclient::class, 'getPrix']);
    Route::post('/reservationtrajetscliensts',[C_Traitementclient::class,'store']);
    Route::get('/listerreservatrajet/{id_reserv}', [C_Traitementclient::class,'impritrajet']);
    Route::get('/heures-par-localite', [C_Traitementclient::class, 'heuresParLocalite']);
    Route::post('/check-disponibilitetrajet',[C_Traitementclient::class,'datetrajet']);

    Route::get('/compagnies-par-trajet-localite/{id_trajet}/{id_loc}',[C_Traitementclient::class, 'compagniesParTrajetLocalite']);
});

Route::get('/totalutilisateurs',[C_Traitementclient::class,'totalutilisateur']);
Route::get('/user', [C_Accueiilclient::class, 'currentUser']);
Route::post('/logout',[C_Accueiilclient::class,'deconnexion']);
Route::post('/contact', [C_Contact::class, 'send']);
Route::get('/promotionclients',[C_Promo::class,'afficherpromos']);


Route::middleware(['is_login'])->group(function () {
    Route::post('/reservationclis', [C_Reservationclient::class,'reservationclient']);
    Route::get('/listerreservationclient', [C_Reservationclient::class,'donneeclients']);
});


Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['is_login','is_admin'])->group(function(){
    Route::get('/deconnexionadm',[C_Auth::class,'deconnexion']);
    Route::get('/obtenirinfoadms',[C_Auth::class,'getUtilisateurConnecte']);
    Route::put('/utilisateur-profil',[C_Auth::class,'modifier'])->name('utilisateur-profil.modifier');
    Route::get('/listerroles',[C_Role::class,'index'])->name('listerroles.index');
    Route::post('/insererrole',[C_Role::class,'enregistrer']);

    Route::get('/listerutilisateurs',[C_Utilisateur::class,'index'])->name('listerutilisateurs.index');
    Route::put('/activicompte/{id_util}', [C_Utilisateur::class,'activer']);
    Route::put('/renitialiserutil/{id_util}',[C_Utilisateur::class,'reinitialiser']);
    Route::post('/insererutil',[C_Utilisateur::class,'enregistrer']);
    Route::get('/historiques', [C_Utilisateur::class, 'histo']);
    Route::get('/utilisateur',[C_Utilisateur::class,'afficher']);
    Route::get('/total-users', [C_Utilisateur::class, 'totalUsers']);
    Route::get('/user-stats', [C_Utilisateur::class, 'userStats']);

    Route::get('/listercompagnies',[C_Compagnies::class,'index'])->name('listercompagnies.index');
    Route::post('/inserercomp',[C_Compagnies::class,'enregistrer']);
    Route::put('/modifiercompagnie/{id}', [C_Compagnies::class, 'modifier']);
    Route::delete('/supprimercompagnie/{id}', [C_Compagnies::class, 'supprimer']);
    //Route::delete('/supprimergarescompagnie/{id}', [GareConC_Compagnietroller::class, 'deleteByCompagnie']);
    Route::get('/compagnies/{id}/gares',[C_Compagnies::class,'gares']);
    Route::post('/insererutilcomp',[C_Compagnies::class,'compagnies']);
    Route::get('/listerutilcomps',[C_Compagnies::class,'listercomputil']);
    Route::put('/renitialiserutilcomps/{id}',[C_Compagnies::class,'reinitialiser']);
    Route::put('/activicomptecom/{id}',[C_Compagnies::class,'activer']);

    Route::get('/listertrajets',[C_Trajet::class,'index'])->name('listertrajets.index');
    Route::post('/inserertrajet',[C_Trajet::class,'enregistrer']);
    Route::put('/modifiertrajet/{id_trajet}',[C_Trajet::class,'modifier']);
    Route::delete('/supprimertrajet/{id_trajet}',[C_Trajet::class,'supprimertrajet']);
    Route::delete('/supprimertrajetlocalite/{id_trajet}',[C_Trajet::class,'supprimerLocalitesDuTrajet']);
    Route::get('/listertrajetes', [C_Trajet::class, 'getLocalites']);
    Route::get('/trajet/{id}/localites',[C_Trajet::class,'getLocalitesByTrajet']);
    Route::get('/localites/{id}/trajets', [C_Trajet::class, 'getTrajets']);


    Route::get('/listerhoraires',[C_Horaire::class,'index'])->name('listerhoraires.index');
    Route::post('/bus',[C_Horaire::class,'enregistrer']);
    Route::get('/horaires/{horaire}/localites', [C_Horaire::class, 'getLocalitesByHoraire']);
    Route::get('/trajets/{id}/compagnies', [C_Horaire::class, 'getCompagniesParTrajet']);
    Route::get('/horloc/{selectedHoraire}/{selectedLocalite}',[C_Horaire::class, 'getprix']);
    Route::get('/listerhoraireuniques',[C_Horaire::class,'unique'])->name('listerhoraireuniques.unique');
    Route::put('/horaires/{id}', [C_Horaire::class, 'update']);


    Route::post('/reservations', [C_Reservation::class, 'enregistrer']);
    Route::post('/verifier_date', [C_Reservation::class, 'verifierDate']);
    Route::get('/listerreservation',[C_Reservation::class,'index'])->name('listerreservation.index');
    Route::get('/listerreser/{id_reserv}', [C_Reservation::class, 'show']);
    Route::get('/reservations-recentes', [C_Reservation::class, 'recentes']);
    Route::get('/reservations-today-count', [C_Reservation::class, 'countReservationsToday']);
    Route::get('/reservations-stats', [C_Reservation::class, 'getReservationStats']);
    Route::get('/popular-trajets', [C_Reservation::class, 'getPopularTrajets']);
    Route::get('/revenus', [C_Reservation::class, 'revenusJour']);
    Route::get('/revenus-par-mois', [C_Reservation::class, 'revenusParMois']);
    Route::get('/passagers-annuel',[C_Reservation::class,'nombrepassager']);
    Route::get('/taux-occupation-aujourdhui', [C_Reservation::class, 'aujourdHui']);

    Route::get('/notifications-recents', [C_Notification::class, 'index']);
    Route::post('/notifications/{id}/lue', [C_Notification::class, 'marquerCommeLue']);

    Route::get('/recherche', [RechercheController::class, 'index']);

    Route::get('/listerpromos',[C_Promo::class,'index'])->name('listerpromos.index');
    Route::post('/insererpromo', [C_Promo::class,'enregistrer']);
    Route::put('/modifierpromo/{id_prom}', [C_Promo::class, 'modifier']);
   

});

Route::prefix('administrateurs')
    ->middleware(['is_login','is_admin'])
    ->group(function () {
        Route::get('{any}', fn() => view('administrateurs.administrateur'))
            ->where('any', '.*');
    });





Route::prefix('auths')->group(function () {
    Route::get('{any}', fn() => view('auths.login'))
        ->where('any', '.*');
});




Route::get('/{any}', function () {
    return view('welcome'); // ou 'client.welcome' si c’est dans un autre fichier Blade
})->where('any', '.*');

