use App\Http\Controllers\AuthController;

// URL untuk dipanggil oleh React nanti
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);