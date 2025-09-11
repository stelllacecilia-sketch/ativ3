<?php

use App\Http\Controllers\PrincipalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Rota para a página de boas-vindas
Route::get('/', function () {
    return view('welcome');
});

// Rotas da Atividade

// Rota para a página "Sobre Nós"
Route::get('/sobre-nos', [PrincipalController::class, 'sobreNos'])->name('sobre-nos');

// Rota para a página "Contato" (método GET)
Route::get('/contato', [PrincipalController::class, 'contato'])->name('contato');

// Rota para processar os dados do formulário de contato (método POST)
Route::post('/contato', [PrincipalController::class, 'salvarContato'])->name('contato.salvar');