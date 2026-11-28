<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BlogPostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CustomersController;
use App\Http\Controllers\logoutController;
use App\Http\Controllers\MultiImageController;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SitemapController;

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



Route::get('/sitemap.xml', [SitemapController::class, 'index']);

Route::get('/services/{slug}',
    [HomeController::class,'serviceShow'])
    ->name('service.show');

Route::get('/services',
    [HomeController::class,'allServices'])
    ->name('services.all');
    

Route::get('/', [HomeController::class,'user'])->name('user');

Route::POST('/contactToUs', [HomeController::class,'contactToUs'])->name('contactToUs');

Route::get('/blog', [HomeController::class,'blog'])->name('blog') ;

// Route::get('/blog/blogDetail', [HomeController::class,'blogDetail'])->name('blogDetail') ;
Route::get('/blog/blogDetail/{slug}', [HomeController::class, 'blogDetail'])->name('blogDetail');

Route::get('/admin', [AdminController::class,'admin'])->name('admin')->middleware(['auth' , 'auth.role.admin']);

Auth::routes();

route::get('/logout',[logoutController::class, 'logout'])->name('logout');

Route::get('/admin/contactUs', [AdminController::class,'contactUs'])->name('contactUs')->middleware(['auth' , 'auth.role.admin']);

Route::get('/admin/deleteContact/{id}', [AdminController::class,'deleteContact'])->name('deleteContact')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/editOptions/{id}', [AdminController::class,'editOptions'])->name('editOptions')->middleware(['auth','auth.role.admin']) ;

Route::post('/admin/updateOptions', [AdminController::class,'updateOptions'])->name('updateOptions')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/nemonekar', [AdminController::class,'nemonekar'])->name('nemonekar')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/addNemonekar', [AdminController::class,'addNemonekar'])->name('addNemonekar')->middleware(['auth' , 'auth.role.admin']);

Route::post('/admin/insertNemonekar', [AdminController::class,'insertNemonekar'])->name('insertNemonekar')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/deleteNemonekar/{id}', [AdminController::class,'deleteNemonekar'])->name('deleteNemonekar')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/editNemonekar/{id}', [AdminController::class,'editNemonekar'])->name('editNemonekar')->middleware(['auth','auth.role.admin']) ;

Route::post('/admin/updateNemonekar', [AdminController::class,'updateNemonekar'])->name('updateNemonekar')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/multyImage', [MultiImageController::class,'multyImage'])->name('multyImage')->middleware(['auth','auth.role.admin']) ;

Route::post('/admin/insertMultyImage', [MultiImageController::class,'insertMultyImage'])->name('insertMultyImage')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/DeleteMultyImage', [MultiImageController::class,'DeleteMultyImage'])->name('DeleteMultyImage')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/deleteMulty/{id}', [MultiImageController::class,'deleteMulty'])->name('deleteMulty')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/services', [AdminController::class,'services'])
    ->name('services')
    ->middleware(['auth','auth.role.admin']);

Route::get('/admin/addService', [AdminController::class,'addService'])
    ->name('addService')
    ->middleware(['auth','auth.role.admin']);

Route::post('/admin/insertService', [AdminController::class,'insertService'])
    ->name('insertService')
    ->middleware(['auth','auth.role.admin']);

Route::get('/admin/editService/{id}', [AdminController::class,'editService'])
    ->name('editService')
    ->middleware(['auth','auth.role.admin']);

Route::post('/admin/updateService', [AdminController::class,'updateService'])
    ->name('updateService')
    ->middleware(['auth','auth.role.admin']);

Route::get('/admin/deleteService/{id}', [AdminController::class,'deleteService'])
    ->name('deleteService')
    ->middleware(['auth','auth.role.admin']);
    
Route::get('/admin/orders', [AdminController::class,'orders'])->name('orders')->middleware(['auth' , 'auth.role.admin']);

// -------------------------------------customer routes----------------------------------------------------------------

Route::get('/customerInfo', [CustomersController::class,'customersInfo'])->name('customersInfo') ;

Route::get('/customerInfo/question', [CustomersController::class,'question'])->name('question')->middleware('auth') ;
Route::get('/customerInfo/coworking', [CustomersController::class,'coworking'])->name('coworking')->middleware('auth') ;
Route::POST('/customerInfo/question/answers', [CustomersController::class,'answers'])->name('answers')->middleware('auth') ;

Route::get('/profile', [CustomersController::class,'profile'])->name('profile')->middleware('auth');
Route::get('/codeMaking', [CustomersController::class,'codeMaking'])->name('codeMaking')->middleware('auth') ;

Route::get('/sefaresh', [CustomersController::class,'sefaresh'])->name('sefaresh') ;
Route::get('/answersPannel', [CustomersController::class,'answersPannel'])->name('answersPannel')->middleware('auth')  ;


Route::POST('/sabtSefaresh', [HomeController::class,'sabtSefaresh'])->name('sabtSefaresh');
Route::get('/admin/deleteSefaresh/{id}', [AdminController::class,'deleteSefaresh'])->name('deleteSefaresh')->middleware(['auth','auth.role.admin']) ;


Route::get('/admin/users', [AdminController::class,'users'])->name('users')->middleware(['auth','auth.role.admin']) ;
Route::get('/admin/deleteUser/{id}', [AdminController::class,'deleteUser'])->name('deleteUser')->middleware(['auth','auth.role.admin']) ;

Route::get('/admin/answersAdmin', [AdminController::class,'adminAnswers'])->name('adminAnswers')->middleware(['auth','auth.role.admin']) ;



Route::get('/admin/answerToClient/{id}', [AdminController::class,'answerToClient'])->name('answerToClient')->middleware(['auth','auth.role.admin']) ;
Route::get('/admin/DeleteAnswersToClient/{id}', [AdminController::class,'DeleteAnswersToClient'])->name('DeleteAnswersToClient')->middleware(['auth','auth.role.admin']) ;


Route::post('/admin/answerToClient/insertAnswer', [AdminController::class,'insertAnswer'])->name('insertAnswer')->middleware(['auth','auth.role.admin']) ;
 


Route::get('/allNemone', [HomeController::class,'allNemone'])->name('allNemone');
Route::get('/singleNemone/{id}', [HomeController::class,'singleNemone'])->name('singleNemone');

Route::get('/contact', [HomeController::class,'contact'])->name('contact');

Route::get('/admin/adminBlogs', [BlogPostController::class,'adminBlogs'])->name('adminBlogs')->middleware(['auth','auth.role.admin']) ;

Route::post('/admin/adminBlogs/insertBlog', [BlogPostController::class,'insertBlog'])->name('insertBlog')->middleware(['auth','auth.role.admin']) ;
Route::get('/admin/blogs', [BlogPostController::class,'blogs'])->name('blogs')->middleware(['auth','auth.role.admin']) ;


Route::get('/admin/editBlog/{id}', [BlogPostController::class,'editBlog'])->name('editBlog')->middleware(['auth','auth.role.admin']) ;

Route::get('/blog/{slug}', [BlogPostController::class, 'show'])->name('blog.show')->middleware(['auth','auth.role.admin']) ;
Route::get('/admin/deleteBlog/{id}', [BlogPostController::class,'deleteBlog'])->name('deleteBlog')->middleware(['auth','auth.role.admin']) ;
Route::post('/admin/updateBlog', [BlogPostController::class,'updateBlog'])->name('updateBlog')->middleware(['auth','auth.role.admin']) ;
Route::get('/blog/tag/{tag}', [BlogPostController::class, 'filterByTag'])->name('blog.tag');



Route::POST('/blogDetail/insertComment', [CommentController::class,'insertComment'])->name('insertComment');

Route::get('/allcomments', [CommentController::class,'allcomments'])->name('allcomments')->middleware(['auth','auth.role.admin']) ;
Route::get('/admin/DeleteComment/{id}', [CommentController::class,'DeleteComment'])->name('DeleteComment')->middleware(['auth','auth.role.admin']) ;
Route::post('/blogDetail/approvedComment', [CommentController::class,'approvedComment'])->name('approvedComment')->middleware(['auth','auth.role.admin']) ;

Route::get('/chat', [HomeController::class,'chat'])->name('chat')->middleware('auth','auth.role.admin');
Route::POST('/chat/insertChat', [HomeController::class,'insertChat'])->name('insertChat')->middleware('auth','auth.role.admin');
Route::get('/chat/DeleteChat/{id}', [HomeController::class,'DeleteChat'])->name('DeleteChat')->middleware(['auth','auth.role.admin']) ;






/*--------------------------------CKeditor Routes-------------------------------*/
route::post('/upload',[BlogPostController::class, 'upload'])->name('ckeditor.upload');