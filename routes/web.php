<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DetailTransaksiController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\TransaksiController;
use App\Http\Middleware\LevelAdmin;
use Prometheus\CollectorRegistry;
use Prometheus\Storage\InMemory;
use Prometheus\RenderTextFormat;
use Illuminate\Support\Facades\DB;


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

Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/', [LoginController::class, 'authenticate']);
Route::get('/logout', [LoginController::class, 'logout']);

Route::group(['middleware' => 'auth'], function(){
    
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::post('/transaksi', [TransaksiController::class, 'create']);

    Route::get('/transaksi-detail/{id}', [DetailTransaksiController::class, 'index']);
    Route::post('/transaksi-detail/create', [DetailTransaksiController::class, 'create']);
    Route::get('/transaksi-detail/{id_transaksi}/{id}/hapus', [DetailTransaksiController::class, 'destroy']);
    Route::post('/transaksi-detail/simpan', [DetailTransaksiController::class, 'store']);
    
    Route::get('/status-transaksi/{id}', [TransaksiController::class, 'update']);
});

Route::middleware(LevelAdmin::class)->group(function(){
    
    Route::resource('/user', UserController::class)->except('destroy');
    Route::get('/user/{id}/hapus', [UserController::class, 'destroy']);
    
    Route::resource('/jenis', JenisController::class)->except('destroy');
    Route::get('/jenis/{id}/hapus', [JenisController::class, 'destroy']);
    
    Route::get('/riwayat', [TransaksiController::class, 'history']);

});


Route::get('/metrics', function () {
    // Inisialisasi Registry
    $registry = new CollectorRegistry(new InMemory());

    // RPS & Error Rate 
    $counter = $registry->getOrRegisterCounter('app', 'http_requests_total', 'Total HTTP requests', ['status_code', 'method']);
    
    // ambil status code dari request terakhir atau random untuk testing
    $statusCode = rand(0, 10) > 8 ? 500 : 200; 
    $counter->inc([$statusCode, 'GET']);

    // p95 response time
    $histogram = $registry->getOrRegisterHistogram('app', 'http_request_duration_seconds', 'Request duration in seconds', [], [0.1, 0.5, 1, 2, 5]);
    $histogram->observe(rand(100, 2000) / 1000); // Simulasi latency antara 0.1s - 2s

    // cpu backend
    // ambil load CPU rata-rata sistem (1 menit terakhir)
    if (function_exists('sys_getloadavg')) {
        $cpuLoad = sys_getloadavg()[0];
    } else {
        // gunakan angka simulasi 
        $cpuLoad = rand(10, 30) / 100; 
    }

    $cpuGauge = $registry->getOrRegisterGauge('app', 'cpu_usage_load', 'Current CPU load average');
    $cpuGauge->set($cpuLoad);

    // latency database
    // mengukur waktu koneksi/query ke DB
    $start = microtime(true);
    DB::connection()->getDatabaseName();
    $dbDuration = microtime(true) - $start;
    
    $dbGauge = $registry->getOrRegisterGauge('app', 'db_latency_seconds', 'Database connection latency');
    $dbGauge->set($dbDuration);

    // render ke format Prometheus
    $renderer = new RenderTextFormat();
    return response($renderer->render($registry->getMetricFamilySamples()))
            ->header('Content-Type', RenderTextFormat::MIME_TYPE);
});