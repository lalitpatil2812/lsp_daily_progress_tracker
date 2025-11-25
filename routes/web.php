<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');


//logout
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');


/*
|--------------------------------------------------------------------------
| Resource CRUD Routes for All Modules
|--------------------------------------------------------------------------
*/

Route::resource('construction-information', \App\Http\Controllers\ConstructionInformationController::class);
Route::resource('unit-details', \App\Http\Controllers\UnitDetailsController::class);
Route::resource('product-details', \App\Http\Controllers\ProductDetailsController::class);
Route::resource('users', \App\Http\Controllers\UsersController::class);

Route::resource('site-details', \App\Http\Controllers\SiteDetailsController::class);
Route::resource('supervisor-accounts', \App\Http\Controllers\SupervisorAccountsController::class);
Route::resource('office-expense', \App\Http\Controllers\OfficeExpenseController::class);
Route::resource('material-register', \App\Http\Controllers\MaterialRegisterController::class);
Route::resource('labor-register', \App\Http\Controllers\LaborRegisterController::class);
Route::resource('supervisor-ta', \App\Http\Controllers\SupervisorTaController::class);
Route::resource('transport-charge', \App\Http\Controllers\TransportChargeController::class);

Route::resource('petty-cash', \App\Http\Controllers\PettyCashController::class);
Route::resource('other-expense', \App\Http\Controllers\OtherExpenseController::class);
Route::resource('drawing-design-details', \App\Http\Controllers\DrawingDesignDetailsController::class);
Route::resource('employee-salary-expense', \App\Http\Controllers\EmployeeSalaryExpenseController::class);

Route::resource('purchase-entry', \App\Http\Controllers\PurchaseEntryController::class);
Route::resource('payment-given', \App\Http\Controllers\PaymentGivenController::class);
Route::resource('payment-pending', \App\Http\Controllers\PaymentPendingController::class);
Route::resource('tax-report-purchase', \App\Http\Controllers\TaxReportPurchaseController::class);

Route::resource('contractor-bank-details', \App\Http\Controllers\ContractorBankDetailsController::class);
Route::resource('employee-bank-details', \App\Http\Controllers\EmployeeBankDetailsController::class);
Route::resource('contractor-profiles', \App\Http\Controllers\ContractorProfilesController::class);
Route::resource('employee-profiles', \App\Http\Controllers\EmployeeProfilesController::class);

Route::resource('quotation-category', \App\Http\Controllers\QuotationCategoryController::class);
Route::resource('quotation-products', \App\Http\Controllers\QuotationProductsController::class);
Route::resource('quotation-list', \App\Http\Controllers\QuotationListController::class);

Route::resource('customer-report', \App\Http\Controllers\CustomerReportController::class);
Route::resource('audit-report', \App\Http\Controllers\AuditReportController::class);
Route::resource('site-report', \App\Http\Controllers\SiteReportController::class);
Route::resource('site-stage-wise-profit', \App\Http\Controllers\SiteStageWiseProfitController::class);
Route::resource('completed-stage-profit', \App\Http\Controllers\CompletedStageProfitController::class);
Route::resource('monthly-net-profit', \App\Http\Controllers\MonthlyNetProfitController::class);
Route::resource('yearly-net-profit', \App\Http\Controllers\YearlyNetProfitController::class);

Route::resource('backup', \App\Http\Controllers\BackupController::class);

