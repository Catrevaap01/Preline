<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ResetPassword;
use App\Http\Controllers\ChangePassword;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\SobreController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Loja\LojaController;
use App\Http\Controllers\Loja\RegisterLojaController;

// Rota inicial
Route::get('/', function () {
    // Exibe a página inicial para todos, não importa se o usuário está logado ou não
    return view('home.index');
});

Route::get('/adm', [AdminController::class, 'index'] )->name('admin');
Route::get('/adm/usuario', [AdminController::class, 'user'] )->name('adm.user');
Route::get('/adm/loja', [AdminController::class, 'loja'] )->name('adm.loja');

Route::prefix('loja/')->group(function () {
    Route::get('/painel', [LojaController::class, 'index'])->name('loja.painel');
    Route::get('/produto', [LojaController::class, 'produto'])->name('loja.produto');
    /*Route::get('/loja/register', [RegisterLojaController::class, 'create'])->name('loja.register');
    Route::get('/loja/register', [RegisterLojaController::class, 'store'])->name('loja.perform');*/
});

Route::get('/loja', [LojaController::class, 'index'])->name('index');
    Route::get('loja/produto', [LojaController::class, 'produtos'])->name('loja.produto');
    Route::get('loja/gestores', [LojaController::class, 'gestores'])->name('loja.gestore');
    /*Route::get('loja/register', [RegisterLojaController::class, 'create'])->name('loja.register');
    Route::get('loja/register', [RegisterLojaController::class, 'store'])->name('loja.perform');*/

//Route::get('/loja', [LojaController::class, 'index'] )->name('index');

// Rota Home - para usuários autenticados
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

// Rota Dashboard - para usuários autenticados
/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/

// Rota de login - acessível diretamente
Route::get('/login', [LoginController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform')->middleware('guest');

// Rotas de autenticação e outras
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register')->middleware('guest');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.perform')->middleware('guest');
Route::get('/reset-password', [ResetPassword::class, 'show'])->name('reset-password')->middleware('guest');

Route::prefix('produto/')->group(function () {
    Route::get('/', [ProdutoController::class, 'index'])->name('produto.index');
    Route::get('info', [ProdutoController::class, 'info'])->name('produto.info');
});

Route::resource('sobre',SobreController::class);


/*Route::get('/', function () {
    return view('home.index');
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');*/


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//require __DIR__.'/auth.php';

/*
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', function () {return redirect('/dashboard');})->middleware('auth');
	Route::get('/register', [RegisterController::class, 'create'])->middleware('guest')->name('register');
	Route::post('/register', [RegisterController::class, 'store'])->middleware('guest')->name('register.perform');
	Route::get('/login', [LoginController::class, 'show'])->middleware('guest')->name('login');
	Route::post('/login', [LoginController::class, 'login'])->middleware('guest')->name('login.perform');
	Route::get('/reset-password', [ResetPassword::class, 'show'])->middleware('guest')->name('reset-password');
	Route::post('/reset-password', [ResetPassword::class, 'send'])->middleware('guest')->name('reset.perform');
	Route::get('/change-password', [ChangePassword::class, 'show'])->middleware('guest')->name('change-password');
	Route::post('/change-password', [ChangePassword::class, 'update'])->middleware('guest')->name('change.perform');
	Route::get('/dashboard', [HomeController::class, 'index'])->name('home')->middleware('auth');*/

    Route::group(['middleware' => 'auth'], function () {
	/*Route::get('/virtual-reality', [PageController::class, 'vr'])->name('virtual-reality');
	Route::get('/rtl', [PageController::class, 'rtl'])->name('rtl');*/
	Route::get('/profile', [UserProfileController::class, 'show'])->name('profile');
	/*Route::post('/profile', [UserProfileController::class, 'update'])->name('profile.update');
	/*Route::get('/profile-static', [PageController::class, 'profile'])->name('profile-static');
	Route::get('/sign-in-static', [PageController::class, 'signin'])->name('sign-in-static');
	Route::get('/sign-up-static', [PageController::class, 'signup'])->name('sign-up-static');*/
	Route::get('/{page}', [PageController::class, 'index'])->name('page');
	Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});

/**
 * middleware para controlara o acesso a zona de administracao
 */
/*Route::group(['middleware' => 'adm'], function (){
    Route::get('/adm', [AdminController::class, 'index'] )->name('index');
    Route::get('/user', [AdminController::class, 'user'] )->name('user');
});*/

 /**
 * middleware para controlara o acesso a zona de administracao da loja
 */
/*Route::group(['middleware' => 'loja'], function(){
    Route::get('/loja', [LojaController::class, 'index'] )->name('index');
})->middleware('checkUserType:gestor');

Route::group(['middleware' => 'loja'], function(){
    Route::get('/loja', [LojaController::class, 'index'] )->name('index');
})->middleware('checkUserType:1');*/

/*Route::get('/adm', function () {
    return view('admin.index');
})->middleware('checkUserType:admin'); // Apenas 'admin' pode acessar

Route::get('/gestor-dashboard', function () {
    return view('gestor.dashboard');
})->middleware('checkUserType:gestor'); // Apenas 'gestor' pode acessar

Route::get('/', function () {
    return view('/');
})->middleware('checkUserType:user'); // Apenas 'user' pode acessar
*/


// Grupo de rotas para 'admin'
/*Route::middleware(['auth', 'checkUserType:admin'])->group(function () {
    Route::get('/adm', [AdminController::class, 'index'] )->name('index');
Route::get('/adm/usuario', [AdminController::class, 'user'] )->name('user');
Route::get('/adm/loja', [AdminController::class, 'loja'] )->name('loja');

    // Outras rotas para 'admin'
});

// Grupo de rotas para 'gestor de lojas'
Route::middleware(['auth', 'checkUserType:gestor'])->group(function () {
    Route::get('/loja', [LojaController::class, 'index'] )->name('index');

    // Outras rotas para 'gestor'
});

// Grupo de rotas para 'user'
Route::middleware(['auth', 'checkUserType:user'])->group(function () {
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile');

    // Outras rotas para 'user'
});*/
