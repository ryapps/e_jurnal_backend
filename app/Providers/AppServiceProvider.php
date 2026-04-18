<?php

namespace App\Providers;

use App\Contracts\Interfaces\Assignment\MarkAssignmentInterface;
use App\Contracts\Interfaces\AssignmentInterface;
use App\Contracts\Interfaces\AttendanceInterface;
use App\Contracts\Interfaces\AuthInterface;
use App\Contracts\Interfaces\BackgroundInterface;
use App\Contracts\Interfaces\ClassroomInterface;
use App\Contracts\Interfaces\ClassroomStudentInterface;
use App\Contracts\Interfaces\JournalInterface;
use App\Contracts\Interfaces\LessonInterface;
use App\Contracts\Interfaces\LessonStudentInterface;
use App\Contracts\Interfaces\NoteInterface;
use App\Contracts\Interfaces\PaymentChannelInterface;
use App\Contracts\Interfaces\QuotaPremiumInterface;
use App\Contracts\Interfaces\ReminderInterface;
use App\Contracts\Interfaces\StudentInterface;
use App\Contracts\Interfaces\TransactionInterface;
use App\Contracts\Interfaces\User\AssignTeacherToSchoolInterface;
use App\Contracts\Interfaces\User\ProfileInterface;
use App\Contracts\Interfaces\User\UserInterface;
use App\Contracts\Repositories\AssignmentRepository;
use App\Contracts\Repositories\AttendanceRepository;
use App\Contracts\Repositories\AuthRepository;
use App\Contracts\Repositories\BackgroundRepository;
use App\Contracts\Repositories\ClassroomRepository;
use App\Contracts\Repositories\JournalRepository;
use App\Contracts\Repositories\LessonRepository;
use App\Contracts\Repositories\LessonStudentRepository;
use App\Contracts\Repositories\MarkRepository;
use App\Contracts\Repositories\NoteRepository;
use App\Contracts\Repositories\PaymentChannelRepository;
use App\Contracts\Repositories\QuotaPremiumRepository;
use App\Contracts\Repositories\ReminderRepository;
use App\Contracts\Repositories\StudentRepository;
use App\Contracts\Repositories\TransactionRepository;
use App\Contracts\Repositories\ClassroomStudentRepository;
use App\Contracts\Repositories\User\ProfileRepository;
use App\Contracts\Repositories\User\TeacherSchoolRepository;
use App\Contracts\Repositories\User\UserRepository;
use App\Models\Journal;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use App\Contracts\Repositories\SectionRepository;
use App\Contracts\Interfaces\SectionInterface;
use App\Observers\SectionObserver;
use App\Models\Section;
use App\Models\Banner;
use App\Contracts\Repositories\BannerRepository;
use App\Contracts\Interfaces\BannerInterface;
use App\Observers\BannerObserver;
use App\Contracts\Repositories\ApplicationRepository;
use App\Contracts\Interfaces\ApplicationInterface;
use App\Observers\ApplicationObserver;
use App\Models\Application;
use App\Contracts\Repositories\HighlightRepository;
use App\Contracts\Interfaces\HighlightInterface;
use App\Models\Highlight;
use App\Observers\HighlightObserver;
use App\Models\Faq;
use App\Contracts\Interfaces\FaqInterface;
use App\Contracts\Repositories\FaqRepository;
use App\Observers\FaqObserver;
use App\Contracts\Interfaces\TestimonialInterface;
use App\Contracts\Repositories\TestimonialRepository;
use App\Models\Testimonial;
use App\Observers\TestimonialObserver;
use App\Models\Benefit;
use App\Contracts\Repositories\BenefitRepository;
use App\Contracts\Interfaces\BenefitInterface;
use App\Observers\BenefitObserver;
use App\Contracts\Interfaces\StatisticAttendanceInterface;
use App\Contracts\Repositories\StatisticAttendanceRepository;
use App\Models\Promotion;
use App\Contracts\Repositories\PromotionRepository;
use App\Contracts\Interfaces\PromotionInterface;
use App\Observers\PromotionObserver;
use App\Models\Footer;
use App\Contracts\Interfaces\FooterInterface;
use App\Contracts\Repositories\FooterRepository;
use App\Contracts\Interfaces\FeatureInterface;
use App\Contracts\Repositories\FeatureRepository;
use App\Models\Feature;
use App\Observers\FeatureObserver;
use App\Models\About;
use App\Contracts\Interfaces\AboutInterface;
use App\Contracts\Repositories\AboutRepository;
use App\Contracts\Interfaces\SponsorInterface;
use App\Contracts\Repositories\SponsorRepository;
use App\Contracts\Interfaces\OtpInterface;
use App\Contracts\Repositories\OtpRepository;
use App\Contracts\Interfaces\TeamInterface;
use App\Contracts\Repositories\TeamRepository;
use App\Contracts\Interfaces\LandingPageAppsInterface;
use App\Contracts\Repositories\LandingPageAppsRepository;
use Illuminate\Support\Facades\URL;
use App\Contracts\Interfaces\HistoryInterface;
use App\Contracts\Repositories\HistoryRepository;
use App\Contracts\Interfaces\ContactSettingInterface;
use App\Contracts\Repositories\ContactSettingRepository;
use App\Contracts\Interfaces\ContactInterface;
use App\Contracts\Repositories\ContactRepository;
use App\Contracts\Interfaces\NewsInterface;
use App\Contracts\Repositories\NewsRepository;
use App\Models\News;
use App\Observers\NewsObserver;
use App\Contracts\Interfaces\CategoryInterface;
use App\Contracts\Interfaces\DashboardAdminInterface;
use App\Contracts\Interfaces\SponsorImageInterface;
use App\Contracts\Interfaces\TeamPhotoInterface;
use App\Contracts\Repositories\CategoryRepository;
use App\Contracts\Interfaces\YearHistoryInterface;
use App\Contracts\Repositories\DashboardAdminRepository;
use App\Contracts\Repositories\SponsorImageRepository;
use App\Contracts\Repositories\TeamPhotoRepository;
use App\Contracts\Repositories\YearHistoryRepository;
use App\Contracts\Repositories\PremiumPackageRepository;
use App\Contracts\Interfaces\PremiumPackageInterface;
use App\Contracts\Repositories\DashboardSchoolRepository;
use App\Contracts\Interfaces\DashboardSchoolInterface;
use App\Contracts\Interfaces\StudentAssignmentInterface;
use App\Contracts\Repositories\StudentAssignmentRepository;
use App\Contracts\Interfaces\NotificationLogInterface;
use App\Contracts\Repositories\NotificationLogRepository;

class AppServiceProvider extends ServiceProvider
{
    private array $register = [
        AuthInterface::class => AuthRepository::class,
        ClassroomInterface::class => ClassroomRepository::class,
        LessonInterface::class => LessonRepository::class,
        UserInterface::class => UserRepository::class,
        ProfileInterface::class => ProfileRepository::class,
        StudentInterface::class => StudentRepository::class,
        AssignmentInterface::class => AssignmentRepository::class,
        MarkAssignmentInterface::class => MarkRepository::class,
        StatisticAttendanceInterface::class => StatisticAttendanceRepository::class,
        ReminderInterface::class => ReminderRepository::class,
        JournalInterface::class => JournalRepository::class,
        BackgroundInterface::class => BackgroundRepository::class,
        AttendanceInterface::class => AttendanceRepository::class,
        UserInterface::class => UserRepository::class,
        AssignTeacherToSchoolInterface::class => TeacherSchoolRepository::class,
        TransactionInterface::class => TransactionRepository::class,
        PaymentChannelInterface::class => PaymentChannelRepository::class,
        QuotaPremiumInterface::class => QuotaPremiumRepository::class,
        LessonStudentInterface::class => LessonStudentRepository::class,
        NoteInterface::class => NoteRepository::class,
        ClassroomStudentInterface::class => ClassroomStudentRepository::class,
        SectionInterface::class => SectionRepository::class,
        BannerInterface::class => BannerRepository::class,
        ApplicationInterface::class => ApplicationRepository::class,
        HighlightInterface::class => HighlightRepository::class,
        FaqInterface::class => FaqRepository::class,
        TestimonialInterface::class => TestimonialRepository::class,
        BenefitInterface::class => BenefitRepository::class,
        PromotionInterface::class => PromotionRepository::class,
        FooterInterface::class => FooterRepository::class,
        FeatureInterface::class => FeatureRepository::class,
        AboutInterface::class => AboutRepository::class,
        SponsorInterface::class => SponsorRepository::class,
        OtpInterface::class => OtpRepository::class,
        TeamInterface::class => TeamRepository::class,
        LandingPageAppsInterface::class => LandingPageAppsRepository::class,
        HistoryInterface::class => HistoryRepository::class,
        ContactSettingInterface::class => ContactSettingRepository::class,
        ContactInterface::class => ContactRepository::class,
        ContactInterface::class => ContactRepository::class,
        NewsInterface::class => NewsRepository::class,
        CategoryInterface::class => CategoryRepository::class,
        DashboardAdminInterface::class => DashboardAdminRepository::class,
        YearHistoryInterface::class => YearHistoryRepository::class,
        YearHistoryInterface::class => YearHistoryRepository::class,
        ContactSettingInterface::class => ContactSettingRepository::class,
        SponsorImageInterface::class => SponsorImageRepository::class,
        TeamPhotoInterface::class => TeamPhotoRepository::class,
        PremiumPackageInterface::class => PremiumPackageRepository::class,
        DashboardSchoolInterface::class => DashboardSchoolRepository::class,
        StudentAssignmentInterface::class => StudentAssignmentRepository::class,
        NotificationLogInterface::class => NotificationLogRepository::class,
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        foreach ($this->register as $index => $value) $this->app->bind($index, $value);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        JsonResource::withoutWrapping();
        Section::observe(SectionObserver::class);
        Banner::observe(BannerObserver::class);
        Application::observe(ApplicationObserver::class);
        Highlight::observe(HighlightObserver::class);
        Benefit::observe(BenefitObserver::class);
        Promotion::observe(PromotionObserver::class);
        Feature::observe(FeatureObserver::class);
        News::observe(NewsObserver::class);

        if (config('app.env') === 'production' || config('app.env') === 'development') {
            URL::forceScheme('https');
        }
    }
}
