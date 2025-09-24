<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContratPdfController;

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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/contrat/{contrat}/pdf', [ContratPdfController::class, 'show'])
->name('contrat.pdf');
Route::get('/contrat/{contrat}/pdf/download', [ContratPdfController::class, 'download'])
->name('contrat.pdf.download');