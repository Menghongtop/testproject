<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\managePage;
use App\Http\Controllers\userController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CartController;    
use App\Http\Controllers\ContactController;    
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SearchController;


//  Route::get('/', function () {
//   return view('home');
//  });

//  Route::get('/sevice', function () {
//      return view('sevice');
//  });

//  Route::get('/about', function () {
//      return view('about');
//  });
//  Route::get('/register', function (){
//     return view ('Admin.register');
//  });
//  Route::get('/EditPRoduct', function (){
//     return view ('Product.editproduct');
 //});




Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');


Route::post('/search', [SearchController::class, 'index'])->name('search');

Route::view('/test','Dashboard.test');
 
 Route::get('/kaka',[managePage::class,'showHome']);
 Route::get('/about',[managePage::class,'showAbout']);



Route::get('/adduser',[userController::class,'addUser']);
Route::get('/edituser',[userController::class,'editUser']);
Route::get('/deleteuser',[userController::class,'deleteUser']);
Route::get('/listuser',[userController::class,'listUser']);

Route::get('/Dashboard',[userController::class,'Dashboard'])->middleware(App\Http\Middleware\Authentication::class);
Route::get('/login', [LoginController::class, 'showLogin'])->name('index.login');
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/Login', [LoginController::class,'userLogin']);

Route::post('/input/new', [LoginController::class,'input']);
Route::post('/', [LoginController::class, 'Logout'])->name('logout');

Route::get('/product',[ProductController::class,'showProduct'])->name('index.product');
Route::get('/addproduct',[ProductController::class,"formAddProduct"]);
Route::get('/edit/{id}',[ProductController::class,"edit"]);
Route::put('/update/{id}',[ProductController::class,"updateProduct"]);
Route::post('/saveproduct',[ProductController::class,"saveProduct"]);

Route::get('/masterpage',[ProductController::class,"ShowPage"]);

Route::delete('/delete/{id}',[ProductController::class,"delete"]);
Route::get('/user',[userController::class,'user']);
Route::get('/Dash',[userController::class,'Dash']);
Route::get('/category',[ProductController::class,'category']);
// Route::get('/Home',[ProductController::class,'Home']);
// Route::get('/Home1',[ProductController::class,'Home1']);





// Route::get('/register', [LoginController::class, 'register']);
// Route::post('/checklogin' , [LoginController::class, 'showLogin'])->name('checklogin');
// Route::get('/', [LoginController::class, 'login'])->name('login');
// Route::get('/logout', [LoginController::class, 'logout'])->name('logout');

 Route::get('/lang/{locale}', function ($locale) {
    if (! in_array($locale, ['en', 'cn', 'kh'])) {
        abort(400);
    }
    session(['locale' => $locale]);
    app()->setLocale($locale);
    return redirect()->back();
});

//View Cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/add-to-cart', [CartController::class, 'add'])->name('cart.add');
Route::get('/remove-from-cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/clear-cart', [CartController::class, 'clear'])->name('cart.clear');


//Conatct route
Route::get('/contact', [ContactController::class, 'showForm'])->name('contact.form');
Route::post('/contact', [ContactController::class, 'sendEmail'])->name('contact.send');
Route::get('/admin/messages', [ContactController::class, 'showMessages'])->name('admin.messages');

//Home1/Home2
Route::get('/home1', [ProductController::class, 'showHome1'])->name('home1');

// Route for Home2 page
Route::get('/home2', [ProductController::class, 'showHome2'])->name('home2');

Route::get('/Men', [ProductController::class, 'showMen'])->name('Men');
Route::get('/Women', [ProductController::class, 'showWomen'])->name('Women');
Route::get('/Shop', [ProductController::class, 'showShop'])->name('Shop');
Route::get('/Sale', [ProductController::class, 'showSale'])->name('Sale');


    Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy');
    });
    Route::middleware('auth')->group(function () {
    Route::get('/checkout', [OrderController::class, 'checkout'])
    ->middleware('checklogin')
    ->name('checkout');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    });

?>