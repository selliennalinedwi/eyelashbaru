// Change this:
route('early-warnings.index')
// To this:
route('admin.early-warnings.index')
Route::get('/early-warnings', [\App\Http\Controllers\EarlyWarningController::class, 'index'])->name('early-warnings.index');