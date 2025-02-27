<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UsuarioController;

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
use App\Http\Controllers\AvaliacaoController;

use App\Http\Controllers\ExcelController;

// Grupo de rotas para Admin
use App\Http\Middleware\CheckUserType;

/*Route::get('/', function () {
    //Route::get('/', [ProdutoController::class, 'homeProduto'])->name('home.produtos');
    //return view('home.index');
});*/

/**
 * Rotas de testes
 */
/*Route::get('/teste/buscar', function(){
    return view('testes.busca');
});*/

/*Route::get('/teste/avaliar', function(){
    return view('testes.avaliar');
});*/

Route::get('/produto/busca', [ProdutoController::class, 'buscaSimples'])->name('produtos.busca');

Route::get('/teste/header', function(){
    return view('testes.header_teste');
});

Route::get('/teste/add', function(){
    return view('testes.add');
});
//Route::get('/produto/avaliar', [ProdutoController::class, 'avaliar'])->name('produtos.avaliar');
 /**
  * fim rotas testes
  */

Route::get('/', [ProdutoController::class, 'homeProduto'])->name('home.produtos');

Route::get('/produto/buscar', [ProdutoController::class, 'buscar'])->name('produtos.buscar');
Route::post('/produto/busca', [ProdutoController::class, 'buscarSimples'])->name('produtos.busca');
Route::post('/produto/avaliar', [ProdutoController::class, 'avaliar'])->name('produtos.avaliar');
Route::get('/produto/{id}', [ProdutoController::class, 'produtoShow'])->name('produtos.show');
Route::get('/homeproduto', [ProdutoController::class, 'homeProduto'])->name('home.produtos');

Route::post('/usuario/buscar/favoritos', [UsuarioController::class, 'buscarFavorito'])->name('favoritos.busca');
Route::post('/usuario/favoritos', [UsuarioController::class, 'addFavorito'])->name('favoritos.adicionar');
Route::post('/usuario/favoritos/remove', [UsuarioController::class, 'removeFavorito'])->name('favoritos.remover');

Route::post('/usuario/buscar/alertas', [UsuarioController::class, 'buscarAlerta'])->name('alertas.busca');
Route::post('/usuario/alertas', [UsuarioController::class, 'addAlerta'])->name('alertas.adicionar');
Route::post('/usuario/alertas/remove', [UsuarioController::class, 'removeAlerta'])->name('alertas.remover');



Route::get('lojaregister', [RegisterLojaController::class, 'create'])->name('loja.register');
Route::post('lojaregistared', [RegisterLojaController::class, 'store'])->name('loja.perform');

Route::middleware(['auth', 'check:admin'])->prefix('adm')->group(function () {
    Route::get('/', [AdminController::class, 'user'])->name('admin');
    Route::get('/usuario', [AdminController::class, 'user'])->name('adm.user');
    Route::get('/loja', [AdminController::class, 'loja'])->name('adm.loja');
    Route::resource('users', AdminController::class)->except(['create', 'store', 'update']);
    Route::resource('lojas', AdminController::class);
});

Route::middleware(['auth', 'check:gestor'])->prefix('loja')->group(function () {
    Route::get('/painel', [LojaController::class, 'index'])->name('loja.painel');
    Route::get('/produto', [LojaController::class, 'produtos'])->name('loja.produto');
    Route::get('/gestores', [LojaController::class, 'gestores'])->name('loja.gestore');

    Route::post('/cria/produto', [LojaController::class, 'createProduto'])->name('loja.criar.produto');
    Route::get('/cria', [LojaController::class, 'create'])->name('loja.criar');

    Route::get('/produto/{id}', [LojaController::class, 'produtoShow'])->name('loja.produto.show');
Route::get('/produto/{id}/edit', [LojaController::class, 'produtoEdit'])->name('loja.produto.edit');
Route::put('/produto/{id}', [LojaController::class, 'produtoUpdate'])->name('loja.produto.update');
Route::delete('/produto/{id}', [ProdutoController::class, 'destroy'])->name('loja.produto.destroy');

/*Route::post('/promocao/criar', [LojaController::class, 'criarPromocao'])->name('loja.criar.promo');
//Route::get('/promocao/store', [LojaController::class, 'Promocao'])->name('loja.show.promo');

Route::get('/promocao/{id}', [LojaController::class, 'showPromocao'])->name('loja.show.promo');
Route::get('/promocao/{id}/edit', [LojaController::class, 'editPromocao'])->name('loja.edit.promo');
Route::put('/promocao/{id}', [LojaController::class, 'updatePromocao'])->name('promocoes.update');
Route::delete('/promocao/{id}', [LojaController::class, 'removePromocao'])->name('loja.destroy.promo');*/


});

    Route::get('/produto', [ProdutoController::class, 'index'])->name('produto.index');
    Route::get('produto/info', [ProdutoController::class, 'info'])->name('produto.info');
    Route::get('sobre', [SobreController::class, 'index'])->name('sobre.index');

Route::middleware('auth')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/profile', [UserProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('page/{page}', [PageController::class, 'index'])->name('page');

Route::post('/avaliar-preco', [AvaliacaoController::class, 'avaliarPreco'])->name('avaliar.preco');

});

Route::middleware('guest')->group(function () {
    Route::get('/registared', [RegisteredUserController::class, 'create'])->name('registared');
    Route::post('/registeruser', [RegisteredUserController::class, 'store'])->name('register.perform');
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
    Route::get('/reset-password', [ResetPassword::class, 'show'])->name('reset-password');
    Route::post('/reset-password', [ResetPassword::class, 'send'])->name('reset.perform');
    Route::get('/change-password', [ChangePassword::class, 'show'])->name('change-password');
    Route::post('/change-password', [ChangePassword::class, 'update'])->name('change.perform');
});



/*Route::get('loja/produto/{id}', [LojaController::class, 'produtoShow'])->name('loja.produto.show');
Route::get('loja/produto/{id}/edit', [LojaController::class, 'produtoEdit'])->name('loja.produto.edit');
Route::put('loja/produto/{id}', [LojaController::class, 'produtoUpdate'])->name('loja.produto.update');
Route::delete('loja/produto/{id}', [LojaController::class, 'produtoDestroy'])->name('loja.produto.destroy');


Route::get('excel', [ExcelController::class, 'index'])->name('excel.index');
Route::post('excel/import', [ExcelController::class, 'import'])->name('excel.import');

Route::post('loja/cria/produto', [LojaController::class, 'createProduto'])->name('loja.criar.produto');
Route::get('loja/cria', [LojaController::class, 'create'])->name('loja.criar');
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
    Route::get('/loja/register', [RegisterLojaController::class, 'store'])->name('loja.perform');
});

Route::post('lojaregistared', [RegisterLojaController::class, 'store'])->name('loja.perform');

Route::get('/loja', [LojaController::class, 'index'])->name('index');
    Route::get('loja/produto', [LojaController::class, 'produtos'])->name('loja.produto');
    Route::get('loja/gestores', [LojaController::class, 'gestores'])->name('loja.gestore');
    Route::get('lojaregister', [RegisterLojaController::class, 'create'])->name('loja.register');
    //Route::post('lojaregistared', [RegisterLojaController::class, 'store'])->name('loja.perform');

//Route::get('/loja', [LojaController::class, 'index'] )->name('index');

// Rota Home - para usuários autenticados
Route::get('/home', [HomeController::class, 'index'])->name('home')->middleware('auth');

// Rota Dashboard - para usuários autenticados
/*Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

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
})->middleware(['auth', 'verified'])->name('dashboard');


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
	Route::get('/dashboard', [HomeController::class, 'index'])->name('home')->middleware('auth');

    Route::group(['middleware' => 'auth'], function () {
	/*Route::get('/virtual-reality', [PageController::class, 'vr'])->name('virtual-reality');
	Route::get('/rtl', [PageController::class, 'rtl'])->name('rtl');
	Route::get('/profile', [UserProfileController::class, 'show'])->name('profile');
	/*Route::post('/profile', [UserProfileController::class, 'update'])->name('profile.update');
	/*Route::get('/profile-static', [PageController::class, 'profile'])->name('profile-static');
	Route::get('/sign-in-static', [PageController::class, 'signin'])->name('sign-in-static');
	Route::get('/sign-up-static', [PageController::class, 'signup'])->name('sign-up-static');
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
