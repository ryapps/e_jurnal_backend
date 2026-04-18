<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\OtpController;
use App\Http\Resources\DefaultResource;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\ExportController;
// use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\FooterController;
use App\Http\Controllers\BenefitController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FeatureController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\Journal\JournalController;
use App\Http\Controllers\LandingPageAppsController;
use App\Http\Controllers\Notificationcontroller;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HighlightController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\YearHistoryController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Note\NoteController;
use App\Http\Controllers\ContactSettingController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\PremiumPackageController;
use App\Http\Controllers\DashboardSchoolController;
use App\Http\Controllers\Api\Lesson\LessonController;
use App\Http\Controllers\StudentAssignmentController;
use App\Http\Controllers\Api\Assignment\MarkController;
use App\Http\Controllers\Api\Student\StudentController;
use App\Http\Controllers\StatisticAttendanceController;
use App\Http\Controllers\Api\Reminder\ReminderController;
use App\Http\Controllers\Api\Classrooms\ClassroomController;
use App\Http\Controllers\Api\Lesson\LessonStudentController;
use App\Http\Controllers\Api\Assignment\AssignmentController;
use App\Http\Controllers\Api\Background\BackgroundController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// callback route response
Route::get('unauthorized', function () {
    return (DefaultResource::make(['code' => 401, 'message' => 'Unauthorized']))->response()->setStatusCode(401);
})->name('unauthorized');

    Route::prefix('auth')->group(function () {
        Route::post('login-teacher', [AuthController::class, 'loginTeacher']);
        Route::post('login-student', [AuthController::class, 'loginStudent']);
        Route::post('login', [AuthController::class, 'loginWeb']);
        Route::post('login-school', [AuthController::class, 'loginSchoolEmail']);
        Route::post('register-teacher', [AuthController::class, 'registerTeacher']);
        Route::post('register-student', [AuthController::class, 'registerStudent']);
        Route::post('register-school', [AuthController::class, 'registerSchool']);
        Route::post('web/forgot-password', [AuthController::class, 'forgotPasswordWeb']);
        Route::post('mobile/forgot-password', [AuthController::class, 'forgotPasswordMobile']);
        Route::post('web/update-password', [UserController::class, 'updatePassword']);
        Route::post('web/update-forgot-password', [UserController::class, 'updateForgotPassword']);
        Route::get('reset-password/{token}', [AuthController::class, 'viewForgotPassword']);
        Route::post('logout-web', [AuthController::class, 'logout']);
        Route::post('mobile/update-forgot-password', [UserController::class, 'updateForgotPassword']);
        Route::post('web/update-profile', [UserController::class, 'updateProfile']);
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('profile', [AuthController::class, 'profile']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('user-info', [UserController::class, 'getUserInfo']);
            Route::post('update-password', [UserController::class, 'updatePassword']);
            Route::put('update-profile', [UserController::class, 'updateProfile']);
            Route::post('users/delete-account', [UserController::class, 'processDeleteAccount']);
            Route::delete('delete-account', [UserController::class, 'deleteAccount']);
        });
    });

    Route::post('callback/tripay', [PaymentController::class, 'callbackTransaction'])->name('callback.tripay');
    Route::middleware(['auth:sanctum'])->group(function () {
        // datatable web
        Route::prefix('data-table')->name('data-table.')->group(function () {
            Route::get('list-users', [UserController::class, 'dataUser'])->name('data-user');
            Route::get('list-students', [UserController::class, 'listStudent'])->name('data-students');
            Route::get('list-journals', [JournalController::class, 'tableJournal'])->name('data-journals');
            Route::get('list-lessons', [LessonController::class, 'tableLessonInClassroom'])->name('data-lessons');
            Route::get('list-marks', [MarkController::class, 'tableMarks'])->name('data-marks');
            Route::get('list-quota-premium', [UserController::class, 'tableListQuota'])->name('data-quota-premium');
            Route::get('v2/list-journals', [JournalController::class, 'tableJournalV2'])->name('v2.data-journals');
        });

        Route::prefix('list')->name('list.')->group(function () {
            Route::get('users', [UserController::class, 'listUser'])->name('user');
            Route::get('classrooms', [ClassroomController::class, 'classSchool'])->name('classrooms');
            Route::get('classrooms-no-paginate', [ClassroomController::class, 'classSchoolNoPaginate'])->name('classrooms.no-paginate');
        });

        Route::prefix('detail')->name('detail.')->group(function () {
            Route::get('classrooms/{id}', [ClassroomController::class, 'detailClassroom'])->name('classroom');
            Route::get('students/{profile_id}', [UserController::class, 'detailStudent'])->name('student');
        });

        Route::prefix('payment')->name('payment.')->group(function () {
            Route::get('instruction', [PaymentController::class, 'instruction'])->name('list-instruction');
            Route::get('channel', [PaymentController::class, 'paymentChannel'])->name('list-channel');
            Route::get('tripay/transaction', [PaymentController::class, 'listTransaction'])->name('list-transaction');
            Route::get('web/transaction', [PaymentController::class, 'listTransactionV2'])->name('v2.list-transaction');
            Route::get('mobile/transaction', [PaymentController::class, 'listTransactionV3'])->name('v3.list-transaction');
            Route::get('mobile/v2/transaction', [PaymentController::class, 'listTransactionV4'])->name('v4.list-transaction');
            Route::post('closed-transaction', [PaymentController::class, 'closedTransaction'])->name('closed-transaction');
            Route::post('callback-transaction', [PaymentController::class, 'callbackTransaction'])->name('callback-transaction');
            Route::get('check-status-transaction', [PaymentController::class, 'checkStatusTransaction'])->name('check-status-transaction');
            Route::get('detail-transaction/{reference}', [PaymentController::class, 'detailClosedTransactionMobile'])->name('detail-transaction');
            Route::get('get-transaction', [PaymentController::class, 'getTransaction']);
        });

        // Tripay Callback Routes (untuk Tripay webhook)
        Route::post('payment/callback-transaction', [PaymentController::class, 'callbackTransaction'])->name('payment.callback-transaction');

        Route::get('assignments/export-marks/{assignmentId}', [AssignmentController::class, 'exportMarks']);
        Route::get('classrooms/export-attendances/{classroomId}', [StudentController::class, 'exportAttendance']);

        //Notifikasi
        Route::post('test-reminders', [Notificationcontroller::class, 'testReminders']);
    
        //FCM Token
        Route::post('fcm-token', [UserController::class, 'FCMToken']);


        // Premium
        Route::middleware('premium')->group(function () {
            Route::put('student-assignments/{id}/grade', [StudentAssignmentController::class, 'grade']);
            Route::get('student-assignments/{id}/assignment', [StudentAssignmentController::class, 'getAssignment']);
            Route::post('classrooms/{id}/change-background', [ClassroomController::class, 'changeBackground']);
            Route::get('backgrounds/get-premium', [BackgroundController::class, 'getPremium']);
            Route::put('reset-code/{id}', [LessonController::class, 'resetCode']);
        });

        Route::prefix('classrooms')->group(function () {
            Route::get('{id}/generate-code', [ClassroomController::class, 'generateCode']);
            Route::post('delete-exported-attendances', [StudentController::class, 'deleteExportedAttendance']);
        });
        Route::prefix('students')->group(function () {
            Route::get('{id}', [StudentController::class, 'index']);
            Route::get('get-student-marks/{id}', [MarkController::class, 'index']);
            Route::post('join-classroom', [StudentController::class, 'joinClassroom']);
            Route::post('join-lesson', [StudentController::class, 'joinLesson']);
        });
        Route::prefix('lessons')->group(function () {
            Route::get('{classroom_id}/get-all', [LessonController::class, 'index']);
            Route::get('get-lesson-by-user', [LessonController::class, 'getLessonByUser']);
        });
        Route::prefix('assignments')->group(function () {
            Route::get('{id}/get-all', [AssignmentController::class, 'index']);
            Route::post('delete-marks', [AssignmentController::class, 'deleteExportMarks']);
            Route::get('get-by-user', [AssignmentController::class, 'getByUser']);
            Route::post('student-assignment', [AssignmentController::class, 'studentAssignment']);
            Route::post('status-assignment', [AssignmentController::class, 'statusAssignment']);
        });
        Route::prefix('backgrounds')->group(function () {
            Route::get('get-free', [BackgroundController::class, 'getFree']);
        });
        Route::prefix('journals')->group(function () {
            Route::post('delete-export', [JournalController::class, 'deleteExport']);
            Route::get('export', [JournalController::class, 'export'])->name('journals.export');
        });
        Route::prefix('teachers')->name('teachers.')->group(function () {
            Route::post('assign-teacher', [UserController::class, 'assignTeacher'])->name('assign');
            Route::post('unlink-teacher/{user_id}', [UserController::class, 'unlinkTeacher'])->name('unlink');
        });

        Route::prefix('data')->group(function () {
            Route::get('list-dashboard', [UserController::class, 'listDataDashboard'])->name('data-dashboard');
            Route::get('statistic/attandance', [StatisticAttendanceController::class, 'getStatisticAttendance'])->name('statistics.attandance');
        });

        //Dashboard Student
        Route::get('dashboard-student', [DashboardAdminController::class, 'dashboardStudent']);
        //Dashboard Teacher
        Route::get('dashboard-teacher', [DashboardAdminController::class, 'dashboardTeacher']);

        Route::apiResources([
            'backgrounds'     => BackgroundController::class,
            'classrooms'      => ClassroomController::class,
            'lessons'         => LessonController::class,
            'students'        => StudentController::class,
            'lessons'         => LessonController::class,
            'lesson-students' => LessonStudentController::class,
            'assignments'     => AssignmentController::class,
            'marks'           => MarkController::class,
            'reminders'       => ReminderController::class,
            'journals'        => JournalController::class,
            'notes'           => NoteController::class,
        ]);

        Route::post('student-assignments/{id}/links', [StudentAssignmentController::class, 'link']);
        Route::post('student-assignments/{id}/submit', [StudentAssignmentController::class, 'submit']);
        Route::get('student-assignments', [StudentAssignmentController::class, 'Assignment']);
        Route::get('student-assignments/{id}', [StudentAssignmentController::class, 'DetailAssignment']);

         // Get Assignment Detail (judul, deskripsi, tanggal dibuat, list siswa + nilai)
        Route::get('student-assignment/{id}', [StudentAssignmentController::class, 'studentAssignmentDetail']);

        Route::get('lesson-student/{lessonId}', [LessonStudentController::class, 'studentByLesson']);
        Route::get('student-detail/{lessonStudentId}', [LessonStudentController::class, 'detailLessonStudent']);

        Route::post('/contact-settings', [ContactSettingController::class, 'store']);
        Route::put('/contact-settings/{id}', [ContactSettingController::class, 'update']);
        Route::patch('/contact-settings/{id}', [ContactSettingController::class, 'update']);
        Route::delete('/contact-settings/{id}', [ContactSettingController::class, 'destroy']);

        //Dashboard Admin
        Route::get('dashboard-admin', [DashboardAdminController::class, 'dataDashboard']);

        Route::get('user', [UserController::class, 'getUserRole']);
        Route::get('student/{id}', [UserController::class, 'getByIdStudent']);
        Route::get('teacher/{id}', [UserController::class, 'getByIdTeacher']);

        Route::get('student', [UserController::class, 'getStudent']);
        Route::get('teacher', [UserController::class, 'getTeacher']);

        // Sections
        Route::post('sections', [SectionController::class, 'store']);
        Route::get('sections/{id}', [SectionController::class, 'show']);
        Route::put('sections/{id}', [SectionController::class, 'update']);
        Route::delete('sections/{id}', [SectionController::class, 'destroy']);

        // Highlights
        Route::post('highlights', [HighlightController::class, 'store']);
        Route::get('highlights/{id}', [HighlightController::class, 'show']);
        Route::put('highlights/{id}', [HighlightController::class, 'update']);
        Route::delete('highlights/{id}', [HighlightController::class, 'destroy']);

        // Benefit
        Route::post('benefits', [BenefitController::class, 'store']);
        Route::get('benefits/{id}', [BenefitController::class, 'show']);
        Route::put('benefits/{id}', [BenefitController::class, 'update']);
        Route::delete('benefits/{id}', [BenefitController::class, 'destroy']);

        // Promotions
        Route::post('promotions', [PromotionController::class, 'store']);
        Route::get('promotions/{id}', [PromotionController::class, 'show']);
        Route::put('promotions/{id}', [PromotionController::class, 'update']);
        Route::delete('promotions/{id}', [PromotionController::class, 'destroy']);

        // Features
        Route::get('features', [FeatureController::class, 'index']);
        Route::post('features', [FeatureController::class, 'store']);
        Route::get('features/{id}', [FeatureController::class, 'show']);
        Route::put('features/{id}', [FeatureController::class, 'update']);
        Route::delete('features/{id}', [FeatureController::class, 'destroy']);

        // Landing Apps
        Route::post('landing-apps', [LandingPageAppsController::class, 'store']);
        Route::get('landing-apps/{id}', [LandingPageAppsController::class, 'show']);
        Route::put('landing-apps/{id}', [LandingPageAppsController::class, 'update']);
        Route::delete('landing-apps/{id}', [LandingPageAppsController::class, 'destroy']);

        // Category
        Route::get('categories', [CategoryController::class, 'index']);
        Route::post('categories', [CategoryController::class, 'store']);
        Route::get('categories/{id}', [CategoryController::class, 'show']);
        Route::put('categories/{id}', [CategoryController::class, 'update']);
        Route::delete('categories/{id}', [CategoryController::class, 'destroy']);

        // News
        Route::post('news', [NewsController::class, 'store']);
        Route::get('news/{id}', [NewsController::class, 'show']);
        Route::put('news/{id}', [NewsController::class, 'update']);
        Route::delete('news/{id}', [NewsController::class, 'destroy']);
        Route::post('news/{id}/view', [NewsController::class, 'incrementViews']);

        //Contact
        Route::get('contacts', [ContactController::class, 'index']);
        Route::get('contacts/{id}', [ContactController::class, 'show']);
        Route::put('contacts/{id}', [ContactController::class, 'update']);
        Route::delete('contacts/{id}', [ContactController::class, 'destroy']);
        Route::post('contacts/{id}/reply', [ContactController::class, 'reply']);

        // Contact Setting
        Route::post('/contact-settings', [ContactSettingController::class, 'store']);
        Route::put('/contact-settings/{id}', [ContactSettingController::class, 'update']);
        Route::patch('/contact-settings/{id}', [ContactSettingController::class, 'update']);
        Route::delete('/contact-settings/{id}', [ContactSettingController::class, 'destroy']);

        //Premium Package
        Route::get('premium-packages', [PremiumPackageController::class, 'index']);
        Route::post('premium-packages', [PremiumPackageController::class, 'store']);
        Route::get('premium-packages/{id}', [PremiumPackageController::class, 'show']);
        Route::put('premium-packages/{id}', [PremiumPackageController::class, 'update']);
        Route::delete('premium-packages/{id}', [PremiumPackageController::class, 'destroy']);


        Route::get('premium-packages-student', [PremiumPackageController::class, 'preimumPackageByStudent']);
        Route::get('premium-packages-teacher', [PremiumPackageController::class, 'preimumPackageByTeacher']);

        Route::prefix('sections/{section_id}')->group(function () {
            Route::get('banners', [BannerController::class, 'index']);
            Route::get('banners/{id}', [BannerController::class, 'show']);
            Route::post('banners', [BannerController::class, 'store']);
            Route::post('banners/{id}', [BannerController::class, 'update']);
            Route::delete('banners/{id}', [BannerController::class, 'destroy']);

            Route::get('applications/{id}', [ApplicationController::class, 'show']);
            Route::post('applications', [ApplicationController::class, 'store']);
            Route::post('applications/{id}', [ApplicationController::class, 'update']);
            Route::delete('applications/{id}', [ApplicationController::class, 'destroy']);

            Route::get('footers/{id}', [FooterController::class, 'show']);
            Route::post('footers', [FooterController::class, 'store']);
            Route::put('footers/{id}', [FooterController::class, 'update']);
            Route::delete('footers/{id}', [FooterController::class, 'destroy']);

            Route::get('/abouts/{id}', [AboutController::class, 'show']);
            Route::post('/abouts', [AboutController::class, 'store']);
            Route::put('/abouts/{id}', [AboutController::class, 'update']);
            Route::delete('/abouts/{id}', [AboutController::class, 'destroy']);

            Route::get('/sponsors/{id}', [SponsorController::class, 'show']);
            Route::post('/sponsors', [SponsorController::class, 'store']);
            Route::put('/sponsors/{id}', [SponsorController::class, 'update']);
            Route::delete('/sponsors/{id}', [SponsorController::class, 'destroy']);

            Route::get('teams/{id}', [TeamController::class, 'show']);
            Route::post('teams', [TeamController::class, 'store']);
            Route::put('teams/{id}', [TeamController::class, 'update']);
            Route::delete('teams/{id}', [TeamController::class, 'destroy']);

            Route::get('histories/{id}', [HistoryController::class, 'show']);
            Route::post('histories', [HistoryController::class, 'store']);
            Route::put('histories/{id}', [HistoryController::class, 'update']);
            Route::delete('histories/{id}', [HistoryController::class, 'destroy']);

            Route::get('year-histories/{id}', [YearHistoryController::class, 'show']);
            Route::post('year-histories', [YearHistoryController::class, 'store']);
            Route::put('year-histories/{id}', [YearHistoryController::class, 'update']);
            Route::delete('year-histories/{id}', [YearHistoryController::class, 'destroy']);

            Route::get('testimonials/{id}', [TestimonialController::class, 'show']);
            Route::post('testimonials', [TestimonialController::class, 'store']);
            Route::put('testimonials/{id}', [TestimonialController::class, 'update']);
            Route::delete('testimonials/{id}', [TestimonialController::class, 'destroy']);

            Route::get('faqs/{id}', [FaqController::class, 'show']);
            Route::post('faqs', [FaqController::class, 'store']);
            Route::put('faqs/{id}', [FaqController::class, 'update']);
            Route::delete('faqs/{id}', [FaqController::class, 'destroy']);
        });
    

        Route::post('/contacts/{id}/reply', [ContactController::class, 'reply']);

        //Get Classroom for Admin
        Route::get('admin-classrooms', [ClassroomController::class, 'getClassrooms']);
        Route::get('admin-classrooms/{id}', [ClassroomController::class, 'getClassroomById']);

        //Role School
        Route::get('teacher-detail/{id}', [UserController::class, 'DetailTeacher']);
        Route::get('students-detail/{id}', [UserController::class, 'DetailStudents']);

        //Export File
        Route::prefix('export')->group(function () {
            //User
            Route::get('user-excel', [ExportController::class, 'exportUserExcel']);
            Route::get('user-pdf', [ExportController::class, 'exportUserPDF']);
            //Teacher
            Route::get('teacher-pdf', [ExportController::class, 'exportTeacherPDF']);
            Route::get('teacher-excel', [ExportController::class, 'exportTeacherExcel']);
            //Student
            Route::get('student-pdf', [ExportController::class, 'exportStudentPDF']);
            Route::get('student-excel', [ExportController::class, 'exportStudentExcel']);
            //Assigment
            Route::get('assignment-pdf/{id}', [ExportController::class, 'exportAssignmentPDF']);
            Route::get('assignment-excel/{id}', [ExportController::class, 'exportAssignmentExcel']);
            //Detail Assigment
            Route::get('detail-assignment-pdf/{id}', [ExportController::class, 'exportDetailAssignmentPDF']);
            Route::get('detail-assignment-excel/{id}', [ExportController::class, 'exportDetailAssignmentExcel']);
            //Jurnal
            Route::get('jurnal-pdf/{id}', [ExportController::class, 'exportJurnalPDF']);
            Route::get('jurnal-excel/{id}', [ExportController::class, 'exportJurnalExcel']);
            //Attandance
            Route::get('attandance-pdf/{id}', [ExportController::class, 'exportAttandancePDF']);
            Route::get('attandance-excel/{id}', [ExportController::class, 'exportAttandanceExcel']);
            //Student
            Route::get('student-pdf/{id}', [ExportController::class, 'exportListStudentPDF']);
            Route::get('student-excel/{id}', [ExportController::class, 'exportListStudentExcel']);
            //School Transaction
            Route::get('transaction-pdf-school', [ExportController::class, 'exportTransactionPDFSchool']);
            Route::get('transaction-excel-school', [ExportController::class, 'exportTransactionExcelSchool']);
            //Admin Transaction
            Route::get('transaction-pdf-admin', [ExportController::class, 'exportTransactionPDFAdmin']);
            Route::get('transaction-excel-admin', [ExportController::class, 'exportTransactionExcelAdmin']);
        });

        Route::get('school-classrooms', [ClassroomController::class, 'getClassrooms']);
        Route::get('school-classrooms/{id}', [ClassroomController::class, 'getClassroomById']);
        // Get Assignments for Classroom
        Route::get('school-classrooms/{id}/assignments', [AssignmentController::class, 'getAssignmentsByClassroom']);

        // Get Assignment Detail (judul, deskripsi, tanggal dibuat, list siswa + nilai)
        Route::get('assignments/{assignment}', [AssignmentController::class, 'getAssignmentDetail']);

        //Get Detail Journal
        Route::get('journals/{journal}', [JournalController::class, 'getJournalDetail']);

        //Dashboard School
        Route::get('dashboard-school', [DashboardSchoolController::class, 'dataDashboard']);
    });

//route public
Route::get('sections/slug/{slug}', [SectionController::class, 'showBySlug']);
Route::get('sections', [SectionController::class, 'index']);

//Banner
Route::get('sections/{section_id}/banners', [BannerController::class, 'index']);
Route::get('sections/{section_id}/banners/slug/{slug}', [BannerController::class, 'showBySlug']);

//Application
Route::get('sections/{section_id}/applications', [ApplicationController::class, 'index']);
Route::get('sections/{section_id}/applications/slug/{slug}', [ApplicationController::class, 'showBySlug']);
Route::get('applications/all', [ApplicationController::class, 'all']);

//Highlight
Route::get('highlights', [HighlightController::class, 'index']);
Route::get('highlights/slug/{slug}', [HighlightController::class, 'showBySlug']);

//Faq
Route::get('sections/{section_id}/faqs', [FaqController::class, 'index']);
Route::get('faqs/slug/{slug}', [FaqController::class, 'showBySlug']);

//Testimonial
Route::get('sections/{section_id}/testimonials', [TestimonialController::class, 'index']);
Route::get('testimonials/slug/{slug}', [TestimonialController::class, 'showBySlug']);

//Benefit
Route::get('benefits', [BenefitController::class, 'index']);
Route::get('benefits/slug/{slug}', [BenefitController::class, 'showBySlug']);
Route::get('benefits/sections/{section_id}', [BenefitController::class, 'showBySection']);

//Promotion
Route::get('promotions', [PromotionController::class, 'index']);
Route::get('promotions/slug/{slug}', [PromotionController::class, 'showBySlug']);

//Footer
Route::get('sections/{section_id}/footers', [FooterController::class, 'index']);
Route::get('sections/{section_id}/footers/slug/{slug}', [FooterController::class, 'showBySlug']);

//Send Otp
Route::post('/send-otp', [OtpController::class, 'sendOtp']);
Route::post('/verify-otp', [OtpController::class, 'verifyOtp']);
Route::post('/otp/reset-password', [OtpController::class, 'resetPassword']);

//Tentang kami
//About
Route::get('sections/{section_id}/abouts', [AboutController::class, 'index']);
//Team
Route::get('sections/{section_id}/teams', [TeamController::class, 'index']);
//Sponsor
Route::get('sections/{section_id}/sponsors', [SponsorController::class, 'index']);
//History
Route::get('sections/{section_id}/histories', [HistoryController::class, 'index']);
Route::apiResource('contacts', ContactController::class)->only(['store']);

// Contact Settings Routes
Route::get('/contact-settings', [ContactSettingController::class, 'index']);
Route::get('/contact-settings/{id}', [ContactSettingController::class, 'show']);

//Landing App
Route::get('landing-apps', [LandingPageAppsController::class, 'index']);

//Feature
Route::get('features/slug/{slug}', [FeatureController::class, 'showBySlug']);
Route::get('features/applications/{application_id}', [FeatureController::class, 'getByApplicationId']);
Route::get('features/applications/slug/{slug}', [FeatureController::class, 'getByApplicationSlug']);

//News
Route::get('news', [NewsController::class, 'index']);
Route::get('news/slug/{slug}', [NewsController::class, 'showBySlug']);

//Contact
Route::post('contacts', [ContactController::class, 'store']);

Route::apiResource('contacts', ContactController::class)->only(['store']);

//Year History
Route::get('sections/{section_id}/year-histories', [YearHistoryController::class, 'index']);

// Contact Settings Routes
Route::get('/contact-settings', [ContactSettingController::class, 'index']);
Route::get('/contact-settings/{id}', [ContactSettingController::class, 'show']);
