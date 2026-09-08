<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\crudController;
use App\Http\Controllers\FormHandlerController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\CountryCheck;
use App\Http\Controllers\OneToOneRelationController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\Test\TestController;
use App\Http\Controllers\OneToManyController;
use App\Http\Controllers\SessionController;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/home', function () {
//     return view('home');
// })->name('home');

Route::get('/home', [crudController::class, 'home'])->name('home');
Route::get('/about', [crudController::class, 'about'])->name('about');

//form handling routes
Route::get('/form', [FormHandlerController::class, 'handleForm'])->name('form.handle');
Route::post('/submit-form', [FormHandlerController::class, 'submitForm'])->name('form.submit');

//form validation
Route::get('/formvalidation', [FormHandlerController::class, 'formhanlde'])->name('form.validation');
Route::post('/formsubmit', [FormHandlerController::class, 'formsubmit'])->name('form.submitvalidate');

//form validation Rules
Route::get('/formvalidationrule', [FormHandlerController::class, 'formvalidationrule'])->name('form.validationrule');
Route::post('/formsubmitrule', [FormHandlerController::class, 'formsubmitrule'])->name('form.submitrule');

//*****Generate Url create form route*/
Route::get('/createurl/generate', [FormHandlerController::class, 'createUrlgenerate'])->name('create');

//***group routes with middleware*/
Route::middleware('check1')->group(function () {
    Route::get('/contact', [crudController::class, 'contact'])->name('contact');
    Route::view('/products', 'product')->name('products');
});

//single route with middleware
//Route::view('/products', 'product')->name('products')->middleware('check1');

//Assign middleware to route

//Route::view('/testimonials', [crudController::class, 'testimonials'])->name('testimonials')->middleware(CountryCheck::class,);





//crud application

Route::get('/posts', [crudController::class, 'index'])->name('posts.index');
Route::get('/posts/create', [crudController::class, 'create'])->name('posts.create');
Route::post('/posts', [crudController::class, 'store'])->name('posts.store');
Route::get('/posts/{id}/edit', [crudController::class, 'edit'])->name('posts.edit');
Route::put('/posts/{id}', [crudController::class, 'update'])->name('posts.update');
Route::delete('/posts/{id}', [crudController::class, 'destroy'])->name('posts.destroy');



//custom authentication routes

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

//protected route
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

//--------------Ajax section----------------//


Route::get('/ajax', [AjaxController::class, 'index'])->name('ajax.list');
Route::get('/ajax/fetch-data', [AjaxController::class, 'fetchData'])->name('ajax.fetchData');
Route::post('/ajax/store', [AjaxController::class, 'store'])->name('ajax.store');
Route::get('/ajax/edit/{id}', [AjaxController::class, 'edit'])->name('ajax.edit');
Route::put('/ajax/update/{id}', [AjaxController::class, 'update'])->name('ajax.update');
Route::delete('/ajax/delete/{id}', [AjaxController::class, 'destroy'])->name('ajax.destroy');


//one to one relationship routes
Route::get('/author', [OneToOneRelationController::class, 'createAuthor'])->name('author');
Route::post('/author/store', [OneToOneRelationController::class, 'storeAuthor'])->name('author.store');
Route::get('/author/blog/{id}', [OneToOneRelationController::class, 'authorBlog'])->name('author.blog');
Route::get('/blog', [OneToOneRelationController::class, 'createBlog'])->name('blog');
Route::post('/blog/store', [OneToOneRelationController::class, 'storeBlog'])->name('blog.store');
Route::get('/bloglist', [OneToOneRelationController::class, 'authorBlogList'])->name('blog.list');

//one to many relationship routes
Route::get('/create/deperment',[OneToManyController::class,'createDeperment'])->name('deperment');
Route::post('/deperment/store', [OneToManyController::class, 'storeDeperment'])->name('deperment.store');
Route::get('/create/employee', [OneToManyController::class, 'createEmployee'])->name('employee');
Route::post('/employee/store', [OneToManyController::class, 'storeEmployee'])->name('employee.store');
Route::get('/employee/deperment/list', [OneToManyController::class, 'employeedepermentList'])->name('employee.deperment.list');
Route::get('/deperment/employee/list/{id}', [OneToManyController::class, 'depermentEmployeeList'])->name('deperment.employee.list');



// for tseting
Route::get('/test', [TestController::class, 'index'])->name('test.view');
Route::get('/test2', [TestController::class, 'test2']);

//session

Route::get('/session', [SessionController::class, 'index'])->name('session.index');
Route::get('/session/create', [SessionController::class, 'create'])->name('session.create');
Route::post('/session', [SessionController::class, 'store'])->name('session.store');
Route::get('/session/{id}', [SessionController::class, 'show'])->name('session.show');
Route::get('/session/{id}/edit', [SessionController::class, 'edit'])->name('session.edit');
Route::put('/session/{id}', [SessionController::class, 'update'])->name('session.update');
Route::delete('/session/{id}', [SessionController::class, 'destroy'])->name('session.destroy');




