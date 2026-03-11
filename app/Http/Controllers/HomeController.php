<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('frontend/home');
    }

    public function services()
    {
        return view('frontend/services/services');
    }
    public function portfolio()
    {
        return view('frontend/portfolio');
    }
    public function aboutUs()
    {
        return view('frontend/aboutus');
    }

    public function contactUs()
    {
        return view('frontend/contactus');
    }

    //Service Page
    public function service()
    {
        return view('frontend/services/service');    
    }

    public function logoDesigning()
    {
        return view('frontend/services/logo-designing');
    }

    public function websiteDesignDevelopment()
    {
        return view('frontend/services/website-design-development');
    }

    public function mobileApplicationDevelopment()
    {
        return view('frontend/services/mobile-application-development');
    }

    public function digitalMarketing()
    {
        return view('frontend/services/digital-marketing');
    }

    public function seoServices()
    {
        return view('frontend/services/seo-services');
    }

    public function socialMediaMarketing()
    {
        return view('frontend/services/social-media-marketing');
    }

    public function paidAds()
    {
        return view('frontend/services/paid-ads');
    }

    public function socialMediaManagement()
    {
        return view('frontend/services/social-media-management');
    }

    public function leadGeneration()
    {
        return view('frontend/services/lead-generation');
    }

    public function accountingAndFinancialServices()
    {
        return view('frontend/services/accounting-and-financial-services');
    }

    public function indianAccountingAndComplianceServices()
    {
        return view('frontend/services/indian-accounting-and-compliance-services');
    }

    public function usAccountingServices()
    {
        return view('frontend/services/us-accounting-services');
    }

    public function misAndReportingServices()
    {
        return view('frontend/services/mis-and-reporting-services');
    }

    public function automationSqlPowerbiPython()
    {
        return view('frontend/services/automation-sql-powerbi-python');
    }

    //Footer Pages
    //Company
    public function leaderShip()
    {
        return view('frontend/footer/leadership');
    }

    public function careers()
    {
        return view('frontend/footer/careers');
    }

    //Solutions
    public function startupsAndSmes()
    {
        return view('frontend/footer/startups-and-smes');   
    }

    public function ecommerce()
    {
        return view('frontend/footer/ecommerce');
    }

    public function enterpriseAutomation()
    {
        return view('frontend/footer/enterprise-automation');
    }

    public function financeAndHealthcare()
    {
        return view('frontend/footer/finance-and-healthcare');
    }

    //Resources
    public function blogs()
    {
        return view('frontend/footer/blogs');
    }

    public function caseStudies()
    {
        return view('frontend/footer/case-studies');
    }

    public function whitepapers()
    {
        return view('frontend/footer/whitepapers');
    }

    public function faq()
    {
        return view('frontend/footer/faq');
    }

    //Support
    public function helpCenter()
    {
        return view('frontend/footer/help-center');
    }

    public function clientPortal()
    {
        return view('frontend/footer/client-portal');
    }

    public function sitemap()
    {
        return view('frontend/footer/sitemap');
    }

    public function privacyPolicy()
    {
        return view('frontend/footer/privacy-policy');
    }

    public function termsAndConditions()
    {
        return view('frontend/footer/terms-and-conditions');
    }

    public function cookiePolicy()
    {
        return view('frontend/footer/cookie-policy');
    }

    public function dataProcessingAgreement()
    {
        return view('frontend/footer/data-processing-agreement');
    }

    public function refundAndBillingPolicy()
    {
        return view('frontend/footer/refund-and-billing-policy');
    }

}
