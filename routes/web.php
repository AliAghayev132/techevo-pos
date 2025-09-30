<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BackupDatabaseController;
use App\Http\Controllers\BundleController;
use App\Http\Controllers\BundleStocksController;
use App\Http\Controllers\CatdirilmaStatusuController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerOriginController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ExpenseTypeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InputProductController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\KassaEmeliyyatlariController;
use App\Http\Controllers\KassaHesabatiController;
use App\Http\Controllers\MehsuluAdinaQebulEdenController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\WorkersController;
use App\Http\Controllers\XaricdenAlisController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use UniSharp\LaravelFilemanager\Lfm;

Route::get('/', function () {
    return view('auth.login');
})->middleware('guest');

Auth::routes([
    'register' => false,
    'reset' => false,
]);

Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web','auth']], function () {
    Lfm::routes();
});

Route::group(['prefix' => 'admin', 'middleware' => ['auth','check_blocked']], function () {
    Route::get('account', [AccountController::class, 'index'])
        ->name('account.settings');
    Route::post('account', [AccountController::class, 'store'])
        ->name('account.settings.store');

    Route::middleware('super_admin')->group(function () {
        Route::get('/home', [HomeController::class, 'index'])
            ->name('home');

        Route::post('note/store', [NoteController::class, 'store'])
            ->name('note.store');

        Route::get('note/index', [NoteController::class, 'index'])
            ->name('note.index');

        Route::get('note/update', [NoteController::class, 'update'])
            ->name('note.update');

        Route::get('workers',[WorkersController::class,'index'])
            ->name('workers.index');

        Route::post('worker-blocker',[WorkersController::class,'blocker'])
            ->name('workers.blocker');

        Route::get('kenardan-satis-hesabatlari/{id}',[WorkersController::class,'kenardanSatisHesabatlari'])
            ->name('workers.hesabatlari');

        Route::get('/backup', [BackupDatabaseController::class, 'index'])
            ->name('backup');

        Route::post('/backup-store', [BackupDatabaseController::class, 'backupStore'])
            ->name('backup.store');

        Route::get('/backup/restore', [BackupDatabaseController::class, 'restore'])
            ->name('backup.restore');
    });

    Route::middleware('admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::post('catalog-reorder', [CategoryController::class,'reorder'])
            ->name('category.reorder');
        Route::resource('stocks', StockController::class);
        Route::post('stock/category',[StockController::class,'stockCategory'])
            ->name('stockCategory');
        Route::resource('invoices', InvoiceController::class);
        Route::resource('invoices/{invoice_id}/input-products', InputProductController::class);

        Route::get('receipts', [SaleController::class, 'receipts'])
            ->name('receipts');

        Route::resource('expenses-types', ExpenseTypeController::class);
        Route::resource('expenses', ExpenseController::class);

        Route::resource('kassa-emeliyatlari', KassaEmeliyyatlariController::class);
        Route::resource('kassa-hesabatlar', KassaHesabatiController::class);

        Route::group(['prefix' => 'xaricden-gelen-mehsullar'],function (){
            Route::resource('mehsulu-adina-qebul-edenler', MehsuluAdinaQebulEdenController::class);
            Route::resource('catdirilma-statuslari', CatdirilmaStatusuController::class);
            Route::resource('alislar', XaricdenAlisController::class);
        });
    });

    Route::middleware('seller')->group(function () {
        Route::get('stocks/{stock}', [StockController::class, 'show']);
        Route::resource('sale', SaleController::class);
        Route::post('discount',[SaleController::class,'discount'])
            ->name('sale.discount');

        Route::resource('bundle', BundleController::class);
        Route::resource('bundle-stocks', BundleStocksController::class);

        Route::resource('problems', ProblemController::class);
        Route::resource('statuses', StatusController::class);
        Route::resource('tickets', TicketController::class);

        Route::resource('customer-origins', CustomerOriginController::class);
        Route::post('customer-origins-reorder', [CustomerOriginController::class,'reorder'])
            ->name('customer-origins.reorder');
        Route::get('customer-origins-list', [CustomerOriginController::class, 'customer_origins_list'])->name('customer-origins.list');

        Route::resource('customers', CustomerController::class);
        Route::post('customers-reorder', [CustomerController::class,'reorder'])
            ->name('customers.reorder');
        Route::get('customers-list', [CustomerController::class, 'customers_list'])->name('customers.list');
    });
});
