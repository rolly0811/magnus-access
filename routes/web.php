<?php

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

Route::get('/', function () {
    return redirect('/login');
});

Auth::routes();

Route::get('/home', function () {
    return redirect('/projects/requests/list');
});
Route::get('/test', function () {
	return view('test');
});
Route::get('/employer/new', 'EmployerController@newEmployer');
Route::post('/employer/new', 'EmployerController@saveEmployer')->name('new-employer');
Route::get('/account/activate/{id}', 'UserController@activate');
Route::post('/account/activate', 'UserController@activateProcess');
Route::get('/account/reset/{id}', 'UserController@reset');
Route::post('/account/reset', 'UserController@resetProcess');
Route::get('/forgot-password', 'UserController@forgotPassword');
Route::post('/forgot-password', 'UserController@sendResetPasswordViaEmail')->name('forgot-password');
// Route::get('/countries/upload', 'CountryController@saveCountries');
Route::get('/api/address-list', 'CompanyController@getAddressList');

Route::group(['middleware' => 'auth'], function () {
    Route::get('/profile', 'UserController@profile');
    Route::get('/api/profile', 'UserController@getProfileDetails');
    Route::post('/api/profile/reset-password', 'UserController@resetPassword');

    Route::get('/companies/list', 'CompanyController@index')->name('companies');
    Route::get('/companies/export', 'CompanyController@exportCompanyUsers')->name('exportCompanies');
    Route::get('/companies/add', 'CompanyController@add')->name('add-company');
    Route::get('/companies/edit/{id}', 'CompanyController@edit');
    Route::get('/companies/details', 'CompanyController@view')->name('view-company');
    Route::post('/api/companies/save', 'CompanyController@save')->name('save-company');
    Route::delete('/api/companies/{id}', 'CompanyController@deleteCompany');

    //ADMIN
    //Company Management
    Route::get('/companies/projects/list', 'ProjectController@index')->name('company-projects');
    Route::get('/companies/projects/quotation', 'ProjectController@quotation')->name('quotations');
    Route::get('/companies/projects/quotation/edit', 'ProjectController@editQuotation')->name('edit-quotation');
    Route::get('/companies/projects/quotation/{code}/pdf', 'ProjectController@quotationPDF');
    Route::get('/companies/projects/quotation/{code}/preview', 'ProjectController@quotationPreview');
    Route::get('/companies/projects/quotation/{code}/details', 'ProjectController@viewQuotationPDFDetails');
    Route::get('/companies/projects/quotation/{code}/update/{status}', 'ProjectController@updateQuotationStatus');
    Route::delete('/companies/projects/quotation/{quotation_number}/reset', 'QuotationController@resetQuotation');

    //Schools
    Route::get('/schools/list', 'SchoolController@index');
    Route::get('/api/schools', 'SchoolController@get');
    Route::post('/api/schools', 'SchoolController@save');
    Route::put('/api/schools/{id}', 'SchoolController@update');
    Route::delete('/api/schools/{id}', 'SchoolController@delete');

    //School Users
    Route::get('/schools/{id}/users', 'SchoolController@users');
    Route::get('/api/schools/{id}/users', 'SchoolController@getUsers');
    Route::post('/api/schools/{id}/users', 'SchoolController@saveUser');
    Route::put('/api/schools/{id}/users', 'SchoolController@updateUser');
    Route::delete('/api/schools/{id}/users/{user_id}', 'SchoolController@deleteUser');

    //School Applicants
    Route::get('/api/schools/{id}/applicants', 'SchoolController@getApplicantsBySchool');

    //School Applicants
    Route::get('/api/my-school/applicants', 'SchoolAccessController@getApplicants');

    //Events
    Route::get('/events/list', 'EventController@index');
    Route::get('/events/add', 'EventController@add');
    Route::get('/events/edit/{id}', 'EventController@edit');

    Route::get('/api/project-categories', 'EventController@getProjectCategories');
    
    //Virtual Events
    Route::get('/virtual-events', 'VirtualEventController@virtualEventsList');
    Route::get('/virtual-events/{type}/details', 'VirtualEventController@eventDetails');
    Route::post('/virtual-events/{type}/details', 'VirtualEventController@saveEvent');
    Route::get('/virtual-events/{type}/details/{id}', 'VirtualEventController@editEventDetails');
    Route::post('/virtual-events/{type}/details/{id}', 'VirtualEventController@updateEventDetails');
    Route::post('/api/virtual-events/{id}/publish', 'VirtualEventController@updatePublishStatus');
    Route::post('/api/virtual-events/{id}/approve', 'VirtualEventController@updateApproveStatus');
    Route::get('/virtual-events/{id}/f2f-attendees', 'VirtualEventController@f2fAttendees');
    Route::get('/api/virtual-events/{id}/f2f-attendees', 'VirtualEventController@getF2FAttendees');
    Route::get('/virtual-events/{id}/export-f2f-attendees', 'VirtualEventController@exportF2FAttendees');

    Route::get('/ve-applications', 'VirtualEventController@applications');

    //Mega Job Fair
    Route::get('/virtual-events/participants/{id}', 'VirtualEventController@eventParticipants');
    Route::get('/api/virtual-events/participants/{id}', 'VirtualEventController@getEventParticipants');
    Route::get('/virtual-events/participant-details/{id}', 'VirtualEventController@eventParticipantDetails');
    Route::post('/virtual-events/participant-details/{id}', 'VirtualEventController@updateParticipantDetails');
    Route::get('/api/virtual-events/participant-details/{id}', 'VirtualEventController@getEventParticipantDetails');
    Route::get('/api/virtual-events/participant-details/{id}/users', 'VirtualEventController@getUsersByCompany');
    Route::post('/api/virtual-events/participant-details/{id}/users', 'VirtualEventController@saveParticipantUser');
    Route::delete('/api/virtual-events/participant-details/{id}/users/{recruiter_id}', 'VirtualEventController@deleteParticipantUser');

    Route::get('/virtual-events/participant-details/{id}/virtual-room', 'VirtualEventController@virtualRoom');
    Route::get('/api/virtual-events/participant-details/{id}/virtual-room', 'VirtualEventController@getVirtualRoom');
    Route::get('/api/virtual-events/participant-details/{id}/applicants', 'VirtualEventController@getVirtualRoomApplicants');
    Route::get('/api/virtual-room/details/{room_id}', 'VirtualEventController@getApplicantDetails');
    Route::put('/api/virtual-room/online-status/{id}', 'VirtualEventController@setOnlineStatus');

    Route::post('/api/virtual-room/admit-applicant/{room_id}', 'VirtualEventController@admitApplicant');
    Route::get('/api/virtual-room/chats/{conversation_id}', 'VirtualEventController@getChats');
    Route::post('/api/virtual-room/chats/{room_id}', 'VirtualEventController@sendChat');
    Route::get('/api/virtual-room/conversation-updates', 'VirtualEventController@checkUpdates');
    Route::put('/api/virtual-room/application/{room_id}/update', 'VirtualEventController@saveApplicationDetails');


    Route::get('/api/virtual-events/all', 'VirtualEventController@getAllEvents');
    Route::get('/api/virtual-events/mega', 'VirtualEventController@getMegaEvents');
    Route::post('/api/virtual-events/mega', 'VirtualEventController@saveMegaEvent');
    Route::delete('/api/virtual-events/mega/{id}', 'VirtualEventController@deleteMegaEvent');
    Route::get('/api/virtual-events/mega/{id}', 'VirtualEventController@getMegaEventDetails');
    Route::get('/api/virtual-events/exclusive', 'VirtualEventController@getExclusiveEvents');

    Route::get('/virtual-events/exclusive/{id}', 'VirtualEventController@virtualExclusiveEventDetails');
    Route::post('/virtual-events/exclusive/{id}', 'VirtualEventController@updateVirtualExclusiveEventDetails');

    //Projects
    Route::get('/projects/requests/list', 'ProjectRequestController@index')->name('projects');
    Route::get('/projects/soa/{id}/details', 'ProjectRequestController@getSOADetails');
    Route::get('/projects/soa/{id}/update/{status}', 'ProjectRequestController@updateSOAStatus');
    Route::post('/api/projects/{id}/update-status/{status}', 'ProjectRequestController@updateProjectStatus');
    Route::get('/api/projects/export', 'ProjectRequestController@exportDataToExcel');

    //Projects API
    Route::get('/api/projects/request', 'ProjectRequestController@getProjectRequests');
    Route::get('/api/projects/approved', 'ProjectRequestController@getApprovedProjectRequests');
    Route::get('/api/projects/cancelled', 'ProjectRequestController@getCancelledProjectRequests');
    Route::get('/api/projects/activated', 'ProjectRequestController@getActivatedProjectRequests');
    Route::get('/api/projects/with-soa', 'ProjectRequestController@getProjectsWithSoa');
    Route::get('/api/projects/with-collection', 'ProjectRequestController@getProjectsWithCollection');
    Route::get('/api/projects/all', 'ProjectRequestController@getAllProjects');
    Route::put('/api/projects/{id}/accept', 'ProjectRequestController@acceptProject');
    Route::put('/api/projects/{id}/approve', 'ProjectRequestController@approveProject');
    Route::put('/api/projects/{id}/decline', 'ProjectRequestController@declineProject');
    Route::put('/api/projects/{id}/generate-code', 'ProjectRequestController@generateCode');

    //Featured Companies
    Route::get('/featured-companies', 'FeaturedController@index');
    Route::get('/featured-companies/{id}', 'FeaturedController@featuredCompanyDetails');
    Route::get('/api/featured-companies', 'FeaturedController@getFeaturedCompanies');
    Route::get('/api/featured-companies/{id}', 'FeaturedController@getFeaturedCompanyDetails');
    Route::post('/api/featured-companies/{id}/job-vacancy', 'FeaturedController@addJobVacancy');
    Route::put('/api/featured-companies/{id}/job-vacancy', 'FeaturedController@updateJobVacancy');
    Route::delete('/api/featured-companies/{id}/job-vacancy/{vid}', 'FeaturedController@deleteJobVacancy');
    Route::get('/api/job-vacancies/{id}/applicants', 'FeaturedController@getApplicants');
    Route::put('/api/featured-companies/applicants/{id}', 'FeaturedController@saveApplicantRemarks');

    //Employers
    Route::get('/employer-registrations', 'EmployerController@index')->name('employer-registrations');
    Route::get('/api/employer-registrations', 'EmployerController@getEmployers');
    Route::put('/api/employer-registrations/remarks/{id}', 'EmployerController@updateRemarks');
    Route::delete('/api/employer-registrations/{id}', 'EmployerController@deleteEmployer');

    //Applicant
    Route::get('/applicants', 'ApplicantController@index')->name('applicants');
    Route::get('/applicants/pdf/faq/{id}', 'ApplicantController@viewFAQPdf')->name('faq-pdf');
    Route::post('/applicants/upload', 'ApplicantController@uploadApplicants');
    Route::put('/api/applicants/{id}', 'ApplicantController@saveApplicantRemarks');
    Route::post('/api/applicants', 'ApplicantController@saveApplicant');
    Route::delete('/api/applicants/{id}', 'ApplicantController@deleteApplicant');
    Route::get('/api/applicants', 'ApplicantController@getApplicants');
    Route::get('/api/applicants/csv', 'ApplicantController@downloadCSV');
    Route::get('/api/applicants/{id}/activation-link', 'ApplicantController@sendActivationLink');
    Route::get('/duplicate-applicants/delete', 'ApplicantController@deleteDuplicateEntries');

    //Users
    Route::get('/users', 'UserController@index');
    Route::get('/api/users', 'UserController@getUsers');
    Route::post('/api/users', 'UserController@saveUser');
    Route::put('/api/users/{id}', 'UserController@updateUser');
    Route::delete('/api/users/{id}', 'UserController@deleteUser');
    Route::put('/api/users/{id}/lock', 'UserController@lockUserAccount');
    Route::put('/api/users/reset-password/{id}', 'UserController@sendResetPassword');

    Route::get('/block-list', 'BlockListController@index');
    Route::get('/api/block-list', 'BlockListController@getBlockList');
    Route::post('/api/block-list', 'BlockListController@save');
    Route::put('/api/block-list', 'BlockListController@update');
    Route::delete('/api/block-list/{id}', 'BlockListController@delete');

    Route::get('/posters', 'PosterController@index');
    Route::get('/posters/add', 'PosterController@add');
    Route::post('/posters/add', 'PosterController@savePoster');
    Route::get('/posters/edit/{id}', 'PosterController@edit');
    Route::post('/posters/edit/{id}', 'PosterController@update');
    Route::put('/posters/delete/{id}', 'PosterController@delete');
    Route::get('/api/posters', 'PosterController@getPosters');

    Route::get('/settings/other', 'SettingController@otherSettings');
    Route::get('/api/settings/other', 'SettingController@getOtherSettings');

    Route::get('/marketing', 'MarketingController@index');
    Route::get('/marketing/create', 'MarketingController@create');
    Route::get('/marketing/{id}/delete', 'MarketingController@delete');
    Route::post('/marketing', 'MarketingController@save');
    // Route::get('/marketing/{id}', 'MarketingController@view');
    // Route::post('/marketing/{id}', 'MarketingController@update');
    // Route::delete('/marketing/{id}', 'MarketingController@delete');
    //------------------------ END OF ADMIN ------------------------------------------------------

    //Client
    Route::get('/companies/projects/add', 'ClientProjectController@add');
    Route::get('/featured/company-details', 'ClientFeaturedController@companyInfo');
    Route::get('/featured/applicants', 'ClientFeaturedController@applicants');
    Route::get('/projects-summary/list', 'ClientProjectController@projectSummary')->name('projects-summary');
    Route::get('/projects-summary/{id}/soa/pdf', 'ClientProjectController@generatePDF');
    Route::get('/client-company', 'ClientCompanyController@index');

    //Client API Calls
    Route::get('/api/projects/client', 'ClientProjectController@getProjects');
    Route::delete('/api/projects/client/{id}', 'ClientProjectController@deleteRequest');
    Route::post('/api/projects/client/{id}', 'ClientProjectController@submitProjectRequest');
    Route::post('/api/projects/client/{id}/signed-quotation', 'ClientProjectController@submitSignedQuotation');
    Route::get('/api/projects-summary', 'ClientProjectController@getProjectSummary');
    Route::post('/api/signed-soa/{id}', 'ClientProjectController@submitSignedSOA');

    Route::get('/api/featured', 'ClientFeaturedController@getFeaturedProjects');
    Route::get('/api/featured/{status}', 'ClientFeaturedController@getFeaturedProjectsByStatus');
    Route::get('/api/featured/{id}/job-vacancies', 'ClientFeaturedController@getJobVacancies');
    Route::post('/api/featured/job-vacancies', 'ClientFeaturedController@saveJobVacancy');
    Route::delete('/api/featured/job-vacancies/{id}', 'ClientFeaturedController@deleteJobVacancy');

    Route::get('/api/featured-applicants', 'ClientFeaturedController@getApplicants');

    //Virtual Job Fairs
    Route::post('/api/virtual-job-fair/job-vacancies/{id}', 'VirtualEventController@saveJobVacancy');
    Route::get('/api/virtual-job-fair/job-vacancies/{id}', 'VirtualEventController@getJobVacancies');
    Route::delete('/api/virtual-job-fair/job-vacancies/{id}', 'VirtualEventController@deleteJobVacancy');
    Route::get('/virtual-events/{project_id}/applicants/export', 'VirtualEventController@exportApplicants');

    //Finance
    Route::get('/projects/soa/create/{id}', 'SOAController@index');
    Route::delete('/projects/soa/delete/{id}', 'SOAController@deleteSOA');
    Route::get('/projects/soa/edit/{id}', 'SOAController@index');
    Route::get('/projects/soa/preview/{id}', 'SOAController@preview');
    Route::get('/projects/soa/pdf/{id}', 'SOAController@generatePDF');
    Route::get('/reports', 'FinanceReportController@index');
    Route::get('/liquidations', 'FinanceReportController@liquidations');
    Route::get('/sales', 'FinanceReportController@salesReport');

    //Finance API
    Route::get('/api/projects/finance', 'FinanceProjectController@getProjects');
    Route::post('/api/projects/{id}/finance/payment-collection', 'FinanceProjectController@submitPaymentCollection');
    Route::get('/api/projects/{id}/soa', 'SOAController@getSOADetails');
    Route::post('/api/projects/{id}/soa', 'SOAController@updateSOADetails');
    Route::post('/api/projects/{id}/signed-soa', 'SOAController@uploadSignedSoa');
    Route::get('/api/companies/{id}/collection-contacts', 'FinanceProjectController@getPaymentCollectionContacts');
    //API for Report Summary (Finance)
    Route::get('/api/reports/summary', 'FinanceReportController@getSummary');
    Route::post('/api/reports/notes', 'FinanceReportController@saveNotes');
    //API for Liquidations (Finance)
    Route::get('/api/reports/liquidations', 'FinanceReportController@getLiquidationsReport');
    Route::delete('/api/reports/liquidations/{id}', 'FinanceReportController@deleteLiquidationsReport');
    Route::post('/api/reports/liquidations/filter', 'FinanceReportController@getLiquidationsReport');
    Route::post('/api/reports/liquidations', 'FinanceReportController@saveLiquidationsReport');
    Route::post('/api/reports/liquidations/descriptions', 'FinanceReportController@saveExpenseDescription');
    Route::delete('/api/reports/liquidations/descriptions/{id}', 'FinanceReportController@deleteExpenseDescription');
    Route::put('/api/reports/liquidations', 'FinanceReportController@updateLiquidationsReport');
    Route::post('/api/reports/liquidations/export', 'FinanceReportController@exportLiquidationsReport');
    Route::post('/api/reports/liquidations/import', 'FinanceReportController@importLiquidationsReport');
    Route::get('/api/reports/liquidation/files/{year}', 'FinanceReportController@getLiquidationReceipts');
    Route::post('/api/reports/liquidation/files/{year}', 'FinanceReportController@saveReceipt');
    Route::delete('/api/reports/liquidation/files/{year}/{id}', 'FinanceReportController@deleteReceipt');

    Route::get('/api/reports/sales', 'FinanceReportController@getSalesReport');
    Route::get('/api/reports/handlers', 'FinanceReportController@getHandlerSalesReport');
    Route::get('/api/reports/sales/summary', 'FinanceReportController@getDetailedSummary');

    //API For Sales Report (Finance)
    Route::post('/api/reports/sales/export', 'FinanceReportController@exportSalesReport');


    //For AJAX Requests
    Route::get('/api/test', 'CompanyController@test');
    Route::get('/api/test-load-file', 'CompanyController@loadFile');

    //Company
    Route::get('/api/company/list', 'CompanyController@getCompanyList');
    Route::get('/api/company-details/{id?}', 'CompanyController@getCompanyDetails');
    Route::post('/api/company/billing-details', 'CompanyController@saveBillingDetails');
    Route::post('/api/companies/save-document', 'CompanyController@saveCompanyDocument');
    Route::delete('/api/companies/delete-document/{id}', 'CompanyController@deleteCompanyDocument');

    Route::post('/api/company/user', 'CompanyController@saveUser');
    Route::put('/api/company/user', 'CompanyController@updateUser');
    Route::delete('/api/company/user/{id}', 'CompanyController@deleteUser');
    Route::post('/api/company/users/{id}/reset-password', 'CompanyController@resetPassword');

    Route::post('/api/company/directory-summary', 'CompanyController@saveDirectory');
    Route::put('/api/company/directory-summary', 'CompanyController@updateDirectory');
    Route::delete('/api/company/directory-summary/{id}', 'CompanyController@deleteDirectory');
    Route::put('/api/company/directory-summary/{id}/deactivate', 'CompanyController@deactivateDirectory');

    Route::get('/api/company/collection-details/{id}', 'CompanyController@getCollectionDetails');
    Route::post('/api/company/collection-details', 'CompanyController@saveCollectionDetails');
    Route::put('/api/company/collection-details', 'CompanyController@updateCollectionDetails');
    Route::delete('/api/company/collection-details/{id}', 'CompanyController@deleteCollectionDetails');


    Route::post('/api/company/handler-transaction', 'CompanyController@saveHandlerTransaction');
    Route::put('/api/company/handler-transaction', 'CompanyController@updateHandlerTransaction');
    Route::delete('/api/company/handler-transaction/{id}', 'CompanyController@deleteHandlerTransaction');

    Route::post('/api/company/finance-transaction', 'CompanyController@saveFinanceTransaction');
    Route::put('/api/company/finance-transaction', 'CompanyController@updateFinanceTransaction');
    Route::delete('/api/company/finance-transaction/{id}', 'CompanyController@deleteFinanceTransaction');

    Route::post('/api/company/po-details', 'CompanyController@savePODetails');
    Route::put('/api/company/po-details', 'CompanyController@updatePODetails');
    Route::delete('/api/company/po-details/{id}', 'CompanyController@deletePODetails');

    //Projects By Company
    Route::get('/api/company-projects/{id}', 'ProjectController@getProjects');
    Route::get('/api/company-projects/quotation/{id}', 'ProjectController@getQuotationDetails');
    Route::post('/api/company-projects/quotation', 'ProjectController@submitQuotationDetails');
    Route::put('/api/company-projects/quotation', 'ProjectController@updateQuotationDetails');

    

    //Events
    Route::get('/api/events/properties', 'EventController@getEventProperties');
    Route::get('/api/events', 'EventController@getEvents');
    Route::post('/api/events', 'EventController@addEvent');
    Route::get('/api/events/{id}', 'EventController@getEventDetails');
    Route::post('/api/events/{id}/update', 'EventController@updateEvent');
    Route::delete('/api/events/{id}/delete', 'EventController@deleteEvent');

    //Newsfeed
    Route::get('/newsfeed-posts', 'NewsfeedController@index');
    Route::post('/newsfeed-posts', 'NewsfeedController@createPost');
    Route::get('/api/newsfeed-posts', 'NewsfeedController@getPosts');
    Route::post('/api/newsfeed-posts/{id}/approve', 'NewsfeedController@approvePost');
    Route::post('/api/newsfeed-posts/{id}/reject', 'NewsfeedController@rejectPost');
    Route::get('/api/newsfeed-posts/{id}/comments', 'NewsfeedController@viewComments');
    Route::get('/api/newsfeed-posts/{id}/likes', 'NewsfeedController@viewLikes');
    Route::delete('/api/newsfeed-posts/{id}', 'NewsfeedController@deletePost');

//     viewComments
// viewLikes

    //Login COntent
    Route::get('/settings/login-page', 'SettingController@landingPage')->name('login-config');
    Route::post('/settings/login-page', 'SettingController@save');


    //-----------------------------CAREER MANAGER

    Route::get('/cm/virtual-events', 'VirtualEventController@virtualEvents');
    Route::get('/cm/virtual-events/{id}', 'VirtualEventController@eventParticipants');
    Route::get('/cm/virtual-events/{id}/visitors/active', 'VirtualEventController@activeVisitors');
    Route::get('/cm/virtual-events/participant-details/{id}/virtual-room', 'VirtualEventController@virtualRoom');

    Route::get('/cm/applicant-status', 'CareerManagerController@applicantStatus');
    Route::get('/api/cm/applicant-status', 'CareerManagerController@getApplicantStatus');
    Route::delete('/api/application/{id}', 'CareerManagerController@deleteVEApplication');

    Route::get('/cm/applicants', 'CareerManagerController@applicants');
    Route::get('/api/cm/applicants', 'CareerManagerController@getApplicants');

    Route::get('/applicant-faq', 'ApplicantController@applicantFaqList');
    Route::get('/api/applicant-faq', 'ApplicantController@getApplicantFaqList');
    
    Route::get('/cm/faq/additional-questions', 'CareerManagerController@additionalQuestions');
    Route::get('/api/cm/faq/additional-questions', 'CareerManagerController@getAdditionalQuestions');
    Route::post('/api/cm/faq/additional-questions', 'CareerManagerController@saveAdditionalQuestion');
    Route::delete('/api/cm/faq/additional-questions/{id}', 'CareerManagerController@deleteAdditionalQuestion');

    Route::get('/cm/applicants/{id}/faq', 'CareerManagerController@FAQForm');
    Route::get('/api/cm/applicants/{id}/faq', 'CareerManagerController@getFAQDetails');
    Route::post('/api/cm/applicants/{id}/faq', 'CareerManagerController@saveFAQDetails');

    Route::post('/api/cm/applicants/{id}/transaction', 'CareerManagerController@saveCMTransaction');
    Route::delete('/api/cm/applicants/{id}/transaction/{tid}', 'CareerManagerController@deleteCMTransaction');

    Route::get('/api/cm/applicants/{id}/companies', 'CareerManagerController@companyList');
    Route::get('/api/cm/applicants/{id}/companies/shared', 'CareerManagerController@companySharedList');
    Route::post('/api/cm/applicants/{id}/companies', 'CareerManagerController@shareToCompany');
    Route::delete('/api/cm/applicants/{id}/companies/unshare/{sid}', 'CareerManagerController@unShare');

    Route::post('/api/cm/submit-application', 'CareerManagerController@submitApplication');

    Route::get('/api/masterlist', 'MiscController@getMasterList');

    Route::get('/f2f/export-attendees/{id}', 'FaceToFaceController@exportFaceToFaceAttendees');
    Route::get('/f2f/export-attendees-nsrp/{id}', 'FaceToFaceController@exportFaceToFaceAttendeesNSRP');
    
    //Resume Semantic Filtering
    Route::get('/virtual-room/{id}/resumes', 'ApplicantResumeController@index');
    Route::get('/virtual-room/{id}/resumes/sync', 'ApplicantResumeController@syncApplicantResumes');

});

Route::get('/applicant/backfill', 'ApplicantController@backFill');


//Tester
Route::get('/email-test', 'MailController@sendV2');
Route::get('/tester', function () {
    return view('tester');
});