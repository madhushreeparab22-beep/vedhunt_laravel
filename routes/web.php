<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;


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
//Header menu
Route::get('/',[HomeController::class,'index']);
Route::get('/services',[HomeController::class,'services']);
Route::get('/portfolio',[HomeController::class,'portfolio']);
Route::get('/about-us',[HomeController::class,'aboutUs']);
Route::get('/contact-us',[HomeController::class,'contactUs']);

//Service Page
// Header Services
Route::get('/service',[HomeController::class,'service']);
Route::get('/logo-designing',[HomeController::class,'logoDesigning']);
Route::get('/website-design-development',[HomeController::class,'websiteDesignDevelopment']);
Route::get('/mobile-application-development',[HomeController::class,'mobileApplicationDevelopment']);
Route::get('/digital-marketing',[HomeController::class,'digitalMarketing']);
Route::get('/seo-services',[HomeController::class,'seoServices']);
Route::get('/social-media-marketing',[HomeController::class,'socialMediaMarketing']);
Route::get('/paid-ads',[HomeController::class,'paidAds']);
Route::get('/social-media-management',[HomeController::class,'socialMediaManagement']);
Route::get('/lead-generation',[HomeController::class,'leadGeneration']);
Route::get('/accounting-and-financial-services',[HomeController::class,'accountingAndFinancialServices']);
Route::get('/indian-accounting-and-compliance-services',[HomeController::class,'indianAccountingAndComplianceServices']);
Route::get('/us-accounting-services',[HomeController::class,'usAccountingServices']);
Route::get('/mis-and-reporting-services',[HomeController::class,'misAndReportingServices']);
Route::get('/automation-sql-powerbi-python',[HomeController::class,'automationSqlPowerbiPython']);

//Footer Pages
//Company
Route::get('/leader-ship',[HomeController::class,'leaderShip']);
Route::get('/careers',[HomeController::class,'careers']);
Route::get('/startups-and-smes',[HomeController::class,'startupsAndSmes']);
Route::get('/ecommerce',[HomeController::class,'ecommerce']);
Route::get('/enterprise-automation',[HomeController::class,'enterpriseAutomation']);
Route::get('/finance-and-healthcare',[HomeController::class,'financeAndHealthcare']);

//Resources
Route::get('/blogs',[HomeController::class,'blogs']);
Route::get('/case-studies',[HomeController::class,'caseStudies']);
Route::get('/whitepapers',[HomeController::class,'whitepapers']);
Route::get('/faq',[HomeController::class,'faq']);

//Support
Route::get('/help-center',[HomeController::class,'helpCenter']);
Route::get('/client-portal',[HomeController::class,'clientPortal']);
Route::get('/sitemap',[HomeController::class,'sitemap']);

//Legal & Compliance
Route::get('/privacy-policy',[HomeController::class,'privacyPolicy']);
Route::get('/terms-and-conditions',[HomeController::class,'termsAndConditions']);
Route::get('/cookie-policy',[HomeController::class,'cookiePolicy']);
Route::get('/data-processing-agreement',[HomeController::class,'dataProcessingAgreement']);
Route::get('/refund-and-billing-policy',[HomeController::class,'refundAndBillingPolicy']);

//Contact Us