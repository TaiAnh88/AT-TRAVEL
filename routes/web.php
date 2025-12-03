<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\admin\Chat; 
use App\Http\Controllers\clients\HomeController;
use App\Http\Controllers\clients\AboutController;
use App\Http\Controllers\clients\TourController;
use App\Http\Controllers\clients\HotelsController;
use App\Http\Controllers\clients\BlogController;
use App\Http\Controllers\clients\BlogSingleController;
use App\Http\Controllers\clients\ContactController;
use App\Http\Controllers\clients\LoginController;
use App\Http\Controllers\clients\RegistrationController;
use App\Http\Controllers\clients\TourDetailsController;
use App\Http\Controllers\clients\CheckoutController;
use App\Http\Controllers\clients\InformationController;
use App\Http\Controllers\clients\BookingController;

use App\Http\Controllers\Admin\Auth\AdminLoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminTourController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminCustomerController;
use App\Http\Controllers\Admin\AdminAccountController;
use App\Http\Controllers\Admin\AdminNotificationController;
use App\Http\Controllers\Admin\AdminChatController;
use App\Http\Controllers\ChatController;

//Route::get('/', function () {
    //return view('welcome');
//});
Route::get(uri:'/', action:[HomeController::class,'index'])->name(name:'home');
Route::get(uri:'/about', action:[AboutController::class,'index'])->name(name:'about');
Route::get(uri:'/hotel', action:[HotelsController::class,'index'])->name(name:'hotel');
Route::get(uri:'/blog', action:[BlogController::class,'index'])->name(name:'blog');
Route::get('blog/{slug}',[BlogController::class,'show'])->name('client.blog.show');
Route::get(uri:'/blog-single', action:[BlogSingleController::class,'index'])->name(name:'blog-single');
Route::post('/blog/comment',[BlogController::class,'storeComment'])->name('client.blog.comment');
Route::get(uri:'/contact', action:[ContactController::class,'index'])->name(name:'contact');
Route::get(uri:'/information', action:[InformationController::class,'index'])->name(name:'information');
Route::post('/tour/{id}/review', [TourDetailsController::class, 'storeReview'])->name('tour.review.store');

// Checkout route - cần đăng nhập
Route::get('/checkout/{id}', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/booking/success', [CheckoutController::class, 'success'])->name('booking.success');
// Thêm các route sau
Route::get('/booking/history', [BookingController::class, 'history'])->name('booking.history');
Route::post('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
Route::post('/booking/{id}/delete', [BookingController::class, 'delete'])->name('booking.delete');

//Tour
Route::get(uri:'/tour', action:[TourController::class,'index'])->name(name:'tour');
Route::get(uri:'/tourdetail/{id}', action:[TourDetailsController::class,'index'])->name(name:'tourdetail');
//Route::get('/tour/search', [TourController::class, 'search'])->name('tour.search');

// Routes cho từng Miền (Tách biệt)
Route::get('/Mien_Bac', [TourController::class, 'Mien_Bac'])->name('Mien_Bac');
Route::get('/Mien_Trung', [TourController::class, 'Mien_Trung'])->name('Mien_Trung');
Route::get('/Mien_Nam', [TourController::class, 'Mien_Nam'])->name('Mien_Nam');

//Route login
Route::get(uri:'/login', action:[LoginController::class,'index'])->name(name:'login');
Route::post('/login', [LoginController::class, 'store'])->name('login.post');
Route::get(uri:'/registration', action:[RegistrationController::class,'index'])->name(name:'registration');
Route::post('/registration', [RegistrationController::class, 'store'])->name('registration.store');
Route::get('/logout', [LoginController::class, 'destroy'])->name('logout');

// Routes cho các địa điểm du lịch
    //Miền Bắc
    Route::get('/tour/hanoi', [TourController::class, 'hanoi'])->name('tour.hanoi');
    Route::get('/tour/sapa', [TourController::class, 'sapa'])->name('tour.sapa');
    Route::get('/tour/taxua', [TourController::class, 'taxua'])->name('tour.taxua');
    Route::get('/tour/halong', [TourController::class, 'halong'])->name('tour.halong');
    Route::get('/tour/halan', [TourController::class, 'halan'])->name('tour.halan');

    // Miền Trung
    Route::get('/tour/hue', [TourController::class, 'hue'])->name('tour.hue');
    Route::get('/tour/hoian', [TourController::class, 'hoian'])->name('tour.hoian');
    Route::get('/tour/dalat', [TourController::class, 'dalat'])->name('tour.dalat');
    Route::get('/tour/nhatrang', [TourController::class, 'nhatrang'])->name('tour.nhatrang');
    Route::get('/tour/danang', [TourController::class, 'danang'])->name('tour.danang');

    // Miền Nam
    Route::get('/tour/vungtau', [TourController::class, 'vungtau'])->name('tour.vungtau');
    Route::get('/tour/muine-phanthiet', [TourController::class, 'muinePhanthiet'])->name('tour.muine-phanthiet');
    Route::get('/tour/phuquoc', [TourController::class, 'phuquoc'])->name('tour.phuquoc');
    Route::get('/tour/condao', [TourController::class, 'condao'])->name('tour.condao');
    Route::get('/tour/cantho', [TourController::class, 'cantho'])->name('tour.cantho');

    // Route tổng hợp xem tất cả theo miền
    Route::get('/tour/mien-bac', [TourController::class, 'mienBac'])->name('tour.mien-bac');
    Route::get('/tour/mien-trung', [TourController::class, 'mienTrung'])->name('tour.mien-trung');
    Route::get('/tour/mien-nam', [TourController::class, 'mienNam'])->name('tour.mien-nam');

// Profile and booking routes
Route::get('/profile', [LoginController::class, 'profile'])->name('profile');
Route::post('/profile/update', [LoginController::class, 'updateProfile'])->name('profile.update');
Route::post('/tour/register/{id}', [LoginController::class, 'registerTour'])->name('tour.register');
Route::post('/tour/cancel/{id}', [LoginController::class, 'cancelTour'])->name('tour.cancel');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

///////////////////////////////////////ADMIN TRAVEL//////////////////////////////////////
Route::prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/master', [AdminController::class, 'index'])->name('master');
    // Route quản lý đặt tour
    Route::resource('bookings', AdminBookingController::class);

    // Route quản lý khách hàng
    Route::resource('customers', AdminCustomerController::class);

    // Route quản lý tài khoản
    Route::resource('accounts', AdminAccountController::class);
    
    Route::prefix('tours')->name('tours.')->group(function () {
        Route::get('/', [AdminTourController::class, 'index'])->name('index');
        Route::get('/create', [AdminTourController::class, 'create'])->name('create');
        Route::post('/', [AdminTourController::class, 'store'])->name('store');
        Route::get('/{id}', [AdminTourController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AdminTourController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminTourController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminTourController::class, 'destroy'])->name('destroy');
        Route::post('tours/{tour}/images', [AdminTourController::class, 'uploadImages'])->name('tours.images.upload');

    });
});

//////////////////LOGIN ADMIN///////////////////////
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/master', function () {
        return view('admin.master');
    })->name('admin.master');
    });
});

//////////////Thông báo///////////////////

Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');
Route::get('/notifications/{id}', [AdminNotificationController::class, 'show'])->name('admin.notifications.show');
Route::get('/bookings/{id}', [AdminBookingController::class, 'show'])->name('admin.bookings.show');
Route::post('/bookings/{id}/confirm', [AdminNotificationController::class, 'confirmBooking'])->name('admin.bookings.confirm');
////////////CHAT///////////////
// Trong routes/admin.php hoặc web.php
Route::prefix('admin/chat')->name('admin.chat.')->group(function () {
    Route::get('/users', [AdminChatController::class, 'getUsers'])->name('users');
    Route::get('/messages', [AdminChatController::class, 'getMessages'])->name('messages');
    Route::post('/send', [AdminChatController::class, 'sendMessage'])->name('send');
    Route::post('/mark-read', [AdminChatController::class, 'markAsRead'])->name('mark-read');
    Route::get('/unread-count', [AdminChatController::class, 'getUnreadCount'])->name('unread-count');
    Route::post('/customer-message', [AdminChatController::class, 'addCustomerMessage'])->name('customer-message');
    Route::post('/create', [AdminChatController::class, 'createChat'])->name('create');
    Route::get('/updates', [AdminChatController::class, 'getChatUpdates'])->name('updates');
    Route::get('/', [AdminChatController::class, 'index'])->name('index');
    // Thêm route mới
    Route::get('/tours', [AdminChatController::class, 'getToursForChat'])->name('tours');
    Route::post('/send-tour', [AdminChatController::class, 'sendTourMessage'])->name('send-tour');
});


// ==================== CHAT API ROUTES (CHO KHÁCH) – QUAN TRỌNG NHẤT ====================
//Route::prefix('api/chat')->group(function () {
    //Route::post('/get-or-create', [ChatController::class, 'getOrCreateChat']);
    //Route::post('/send-customer-message', [ChatController::class, 'sendCustomerMessage']);
    //Route::get('/messages/{chatId}', [ChatController::class, 'getChatMessages']);
    //Route::get('/check-messages', [ChatController::class, 'checkMessages']);
    //Route::post('/mark-read', [ChatController::class, 'markAsRead']);
    //Route::get('/search-tours', [ChatController::class, 'searchTours'])->name('chat.search-tours');
//});
Route::middleware(['web'])->group(function () {
    Route::post('/api/chat/get-or-create', [ChatController::class, 'getOrCreateChat']);
    Route::post('/api/chat/send-customer-message', [ChatController::class, 'sendCustomerMessage']);
    Route::get('/api/chat/messages/{chatId}', [ChatController::class, 'getChatMessages']);
    Route::get('/api/chat/check-messages', [ChatController::class, 'checkMessages']);
    Route::post('/api/chat/mark-read', [ChatController::class, 'markAsRead']);
    Route::get('/api/chat/search-tours', [ChatController::class, 'searchTours']);
});

// Kiểm tra đăng nhập (dùng cho chat)
//Route::get('/check-auth-session', function () {
    //$user = session('user');
    //return response()->json([
        //'authenticated' => !empty($user),
        //'user' => $user ? [
           // 'id' => $user['userid'] ?? 'guest_' . time(),
           // 'name' => $user['userName'] ?? 'Khách vãng lai'
        //] : null
   // ]);
//});
Route::get('/check-auth-session', function () {
    if (Auth::check()) {
        return response()->json([
            'authenticated' => true,
            'user' => [
                'id' => Auth::id(),
                'name' => Auth::user()->name ?? Auth::user()->userName ?? 'Khách'
            ]
        ]);
    }

    return response()->json([
        'authenticated' => false,
        'user' => null
    ]);
});
// Notifications
Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('admin.notifications.index');
Route::post('/bookings/{id}/confirm', [AdminNotificationController::class, 'confirmBooking'])->name('admin.bookings.confirm');