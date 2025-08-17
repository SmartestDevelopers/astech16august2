<?php

use Illuminate\Support\Facades\Route;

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

// Route::get('/', function () {
//     return view('welcome');
// });

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/', 'FrontController@index');
Route::get('/courses', 'FrontController@courses')->name('courses');
Route::get('/courses/category/{category}', 'FrontController@coursesByCategory')->name('courses.category');
Route::get('/api/search-courses', 'FrontController@searchCourses')->name('api.search.courses');

// Course Controller Routes - MOVED BEFORE wildcard route to avoid conflicts
Route::prefix('courses')->name('courses.')->group(function () {
    Route::get('/list-1', 'CourseController@coursesList1')->name('list-1');
    Route::get('/list-2', 'CourseController@coursesList2')->name('list-2');
    Route::get('/list-3', 'CourseController@coursesList3')->name('list-3');
    Route::get('/list-4', 'CourseController@coursesList4')->name('list-4');
    Route::get('/list-5', 'CourseController@coursesList5')->name('list-5');
    Route::get('/list-6', 'CourseController@coursesList6')->name('list-6');
    Route::get('/list-7', 'CourseController@coursesList7')->name('list-7');
    Route::get('/list-8', 'CourseController@coursesList8')->name('list-8');
    Route::get('/list-9', 'CourseController@coursesList9')->name('list-9');
    Route::get('/list-all', 'CourseController@coursesListAll')->name('list-all');
    
    Route::get('/single-1', 'CourseController@coursesSingle1')->name('single-1');
    Route::get('/single-2', 'CourseController@coursesSingle2')->name('single-2');
    Route::get('/single-3', 'CourseController@coursesSingle3')->name('single-3');
    Route::get('/single-4', 'CourseController@coursesSingle4')->name('single-4');
    Route::get('/single-5', 'CourseController@coursesSingle5')->name('single-5');
    Route::get('/single-6', 'CourseController@coursesSingle6')->name('single-6');
});

// This wildcard route MUST come after the specific course routes above
Route::get('/courses/{course:slug}', 'FrontController@showCourse')->name('courses.show');

Route::get('/about', 'FrontController@about');
Route::get('/services', 'FrontController@services')->name('services');
Route::get('/events', 'FrontController@events');
Route::get('/blog', 'FrontController@blog');
Route::get('/contact', 'FrontController@contact');
Route::get('/membership-plans', 'FrontController@membershipPlans');
Route::get('/faqs', 'FrontController@faqs');
Route::get('/shop', 'FrontController@shop');

// New routes for the four tabs
Route::get('/freelancers', 'FrontController@freelancers')->name('freelancers');
Route::get('/mentors', 'FrontController@mentors')->name('mentors');
Route::get('/clients', 'FrontController@clients')->name('clients');
Route::get('/charity', 'FrontController@charity')->name('charity');

// Project browsing routes
Route::get('/projects', 'FrontController@projects')->name('projects');
Route::get('/projects/{project}', 'FrontController@showProject')->name('projects.show');

// Community Join Routes
Route::prefix('join-community')->name('community.')->group(function () {
    // Freelancer routes
    Route::get('/freelancer-form', 'CommunityController@freelancerForm')->name('freelancer.form');
    Route::post('/freelancer', 'CommunityController@storeFreelancer')->name('freelancer.store');
    Route::get('/freelancer-login', 'CommunityController@freelancerLogin')->name('freelancer.login');
    Route::post('/freelancer-login', 'CommunityController@authenticateFreelancer')->name('freelancer.authenticate');
    
    // Client routes
    Route::get('/client-form', 'CommunityController@clientForm')->name('client.form');
    Route::post('/client', 'CommunityController@storeClient')->name('client.store');
    Route::get('/client-login', 'CommunityController@clientLogin')->name('client.login');
    Route::post('/client-login', 'CommunityController@authenticateClient')->name('client.authenticate');
    
    // Mentor routes
    Route::get('/mentor-form', 'CommunityController@mentorForm')->name('mentor.form');
    Route::post('/mentor', 'CommunityController@storeMentor')->name('mentor.store');
    Route::get('/mentor-login', 'CommunityController@mentorLogin')->name('mentor.login');
    Route::post('/mentor-login', 'CommunityController@authenticateMentor')->name('mentor.authenticate');
});

// Direct routes for compatibility with your existing URLs
Route::get('/freelancer-form', 'CommunityController@freelancerForm')->name('freelancer.form');
Route::post('/freelancer-form', 'CommunityController@storeFreelancer')->name('freelancer.store');
Route::get('/freelancer-login', 'CommunityController@freelancerLogin')->name('freelancer.login');
Route::post('/freelancer-login', 'CommunityController@authenticateFreelancer')->name('freelancer.authenticate');
Route::get('/client-form', 'CommunityController@clientForm')->name('client.form');
Route::post('/client-form', 'CommunityController@storeClient')->name('client.store');
Route::get('/client-login', 'CommunityController@clientLogin')->name('client.login');
Route::post('/client-login', 'CommunityController@authenticateClient')->name('client.authenticate');
Route::get('/mentor-form', 'CommunityController@mentorForm')->name('mentor.form');
Route::post('/mentor-form', 'CommunityController@storeMentor')->name('mentor.store');
Route::get('/mentor-login', 'CommunityController@mentorLogin')->name('mentor.login');
Route::post('/mentor-login', 'CommunityController@authenticateMentor')->name('mentor.authenticate');

// Page Controller Routes
Route::prefix('pages')->name('pages.')->group(function () {
    Route::get('/home-2', 'PageController@home2')->name('home-2');
    Route::get('/home-3', 'PageController@home3')->name('home-3');
    Route::get('/home-4', 'PageController@home4')->name('home-4');
    Route::get('/home-5', 'PageController@home5')->name('home-5');
    Route::get('/home-6', 'PageController@home6')->name('home-6');
    Route::get('/home-7', 'PageController@home7')->name('home-7');
    Route::get('/home-8', 'PageController@home8')->name('home-8');
    Route::get('/home-9', 'PageController@home9')->name('home-9');
    Route::get('/home-10', 'PageController@home10')->name('home-10');
    
    Route::get('/about-1', 'PageController@about1')->name('about-1');
    Route::get('/about-2', 'PageController@about2')->name('about-2');
    
    Route::get('/contact-1', 'PageController@contact1')->name('contact-1');
    Route::get('/contact-2', 'PageController@contact2')->name('contact-2');
    
    Route::get('/blog-list-1', 'PageController@blogList1')->name('blog-list-1');
    Route::get('/blog-list-2', 'PageController@blogList2')->name('blog-list-2');
    Route::get('/blog-list-3', 'PageController@blogList3')->name('blog-list-3');
    Route::get('/blog-single', 'PageController@blogSingle')->name('blog-single');
    Route::get('/blog-grid', 'PageController@blogGrid')->name('blog-grid');
    Route::get('/blog-archive', 'PageController@blogArchive')->name('blog-archive');
    Route::get('/blog-category', 'PageController@blogCategory')->name('blog-category');
    Route::get('/blog-tag', 'PageController@blogTag')->name('blog-tag');
    Route::get('/blog-author', 'PageController@blogAuthor')->name('blog-author');
    
    Route::get('/instructors-list-1', 'PageController@instructorsList1')->name('instructors-list-1');
    Route::get('/instructors-list-2', 'PageController@instructorsList2')->name('instructors-list-2');
    Route::get('/instructors-single', 'PageController@instructorsSingle')->name('instructors-single');
    Route::get('/instructor-become', 'PageController@instructorBecome')->name('instructor-become');
    Route::get('/instructors-become', 'PageController@instructorsBecome')->name('instructors-become');
    
    Route::get('/event-list-1', 'PageController@eventList1')->name('event-list-1');
    Route::get('/event-list-2', 'PageController@eventList2')->name('event-list-2');
    Route::get('/event-single', 'PageController@eventSingle')->name('event-single');
    
    Route::get('/lesson-single-1', 'PageController@lessonSingle1')->name('lesson-single-1');
    Route::get('/lesson-single-2', 'PageController@lessonSingle2')->name('lesson-single-2');
    Route::get('/lesson-single-dynamic', function() {
        return view('pages.lesson-single-dynamic');
    })->name('lesson-single-dynamic');
    
    Route::get('/login-page', 'PageController@loginPage')->name('login-page');
    Route::get('/signup-page', 'PageController@signupPage')->name('signup-page');
    
    Route::get('/404', 'PageController@error404')->name('404');
    Route::get('/cover-1', 'PageController@cover1')->name('cover-1');
    Route::get('/video-1', 'PageController@video1')->name('video-1');
    Route::get('/pricing', 'PageController@pricing')->name('pricing');
    Route::get('/terms', 'PageController@terms')->name('terms');
    Route::get('/help-center', 'PageController@helpCenter')->name('help-center');
    Route::get('/ui-elements', 'PageController@uiElements')->name('ui-elements');
    
    Route::get('/shop-list', 'PageController@shopList')->name('shop-list');
    Route::get('/shop-single', 'PageController@shopSingle')->name('shop-single');
    Route::get('/shop-cart', 'PageController@shopCart')->name('shop-cart');
    Route::get('/shop-checkout', 'PageController@shopCheckout')->name('shop-checkout');
    Route::get('/shop-order', 'PageController@shopOrder')->name('shop-order');
});


// Dashboard Routes (protected by auth middleware)
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', 'DashboardController@dashboard')->name('index');
    Route::get('/main', 'DashboardController@dshbDashboard')->name('main');
    Route::get('/courses', 'DashboardController@dshbCourses')->name('courses');
    Route::get('/bookmarks', 'DashboardController@dshbBookmarks')->name('bookmarks');
    Route::get('/listing', 'DashboardController@dshbListing')->name('listing');
    Route::get('/reviews', 'DashboardController@dshbReviews')->name('reviews');
    Route::get('/settings', 'DashboardController@dshbSettings')->name('settings');
    Route::get('/administration', 'DashboardController@dshbAdministration')->name('administration');
    Route::get('/assignment', 'DashboardController@dshbAssignment')->name('assignment');
    Route::get('/calendar', 'DashboardController@dshbCalendar')->name('calendar');
    Route::get('/dictionary', 'DashboardController@dshbDictionary')->name('dictionary');
    Route::get('/forums', 'DashboardController@dshbForums')->name('forums');
    Route::get('/grades', 'DashboardController@dshbGrades')->name('grades');
    Route::get('/messages', 'DashboardController@dshbMessages')->name('messages');
    Route::get('/participants', 'DashboardController@dshbParticipants')->name('participants');
    Route::get('/quiz', 'DashboardController@dshbQuiz')->name('quiz');
    Route::get('/survey', 'DashboardController@dshbSurvey')->name('survey');
});

// Project Management API Routes
Route::prefix('api/projects')->middleware('auth')->name('api.projects.')->group(function () {
    // Project CRUD
    Route::get('/', 'ProjectController@index')->name('index');
    Route::post('/', 'ProjectController@store')->name('store');
    Route::get('/{id}', 'ProjectController@show')->name('show');
    Route::put('/{id}', 'ProjectController@update')->name('update');
    Route::delete('/{id}', 'ProjectController@destroy')->name('destroy');
    
    // Project Actions
    Route::post('/{id}/assign', 'ProjectController@assign')->name('assign');
    Route::post('/{id}/start', 'ProjectController@start')->name('start');
    Route::post('/{id}/complete', 'ProjectController@complete')->name('complete');
    Route::post('/{id}/cancel', 'ProjectController@cancel')->name('cancel');
    
    // Project Statistics and Export
    Route::get('/statistics/data', 'ProjectController@statistics')->name('statistics');
    Route::get('/export/csv', 'ProjectController@export')->name('export');
    
    // Project Milestones
    Route::prefix('{projectId}/milestones')->name('milestones.')->group(function () {
        Route::get('/', 'ProjectMilestoneController@index')->name('index');
        Route::post('/', 'ProjectMilestoneController@store')->name('store');
        Route::get('/{milestoneId}', 'ProjectMilestoneController@show')->name('show');
        Route::put('/{milestoneId}', 'ProjectMilestoneController@update')->name('update');
        Route::delete('/{milestoneId}', 'ProjectMilestoneController@destroy')->name('destroy');
        
        // Milestone Actions
        Route::post('/{milestoneId}/start', 'ProjectMilestoneController@start')->name('start');
        Route::post('/{milestoneId}/complete', 'ProjectMilestoneController@complete')->name('complete');
        Route::post('/{milestoneId}/approve', 'ProjectMilestoneController@approve')->name('approve');
        Route::post('/reorder', 'ProjectMilestoneController@reorder')->name('reorder');
    });
    
    // Project Files
    Route::prefix('{projectId}/files')->name('files.')->group(function () {
        Route::get('/', 'ProjectFileController@index')->name('index');
        Route::post('/', 'ProjectFileController@store')->name('store');
        Route::get('/{fileId}', 'ProjectFileController@show')->name('show');
        Route::get('/{fileId}/download', 'ProjectFileController@download')->name('download');
        Route::delete('/{fileId}', 'ProjectFileController@destroy')->name('destroy');
    });
    
    // Project Messages
    Route::prefix('{projectId}/messages')->name('messages.')->group(function () {
        Route::get('/', 'ProjectMessageController@index')->name('index');
        Route::post('/', 'ProjectMessageController@store')->name('store');
        Route::post('/{messageId}/read', 'ProjectMessageController@markAsRead')->name('read');
        Route::post('/mark-all-read', 'ProjectMessageController@markAllAsRead')->name('mark-all-read');
    });
});

// Include Admin Routes (protected by auth middleware - consider adding admin middleware)
Route::middleware('auth')->group(function () {
    require __DIR__.'/admin.php';
});

// Enhanced Freelancer Routes (session-based authentication)
Route::middleware(['freelancer.auth'])->prefix('freelancer')->name('freelancer.')->group(function () {
    Route::get('/dashboard', 'FreelancerController@dashboard')->name('dashboard');
    Route::get('/profile', 'FreelancerController@profile')->name('profile');
    Route::post('/profile', 'FreelancerController@updateProfile')->name('profile.update');
    Route::get('/skills', 'FreelancerController@skills')->name('skills');
    Route::post('/skills', 'FreelancerController@updateSkills')->name('skills.update');
    Route::delete('/skills/{skill}', 'FreelancerController@removeSkill')->name('skills.remove');
    
    // Portfolio management
    Route::get('/portfolio', 'FreelancerController@portfolio')->name('portfolio');
    Route::get('/portfolio/create', 'FreelancerController@createPortfolio')->name('portfolio.create');
    Route::post('/portfolio', 'FreelancerController@storePortfolio')->name('portfolio.store');
    Route::get('/portfolio/{portfolio}/edit', 'FreelancerController@editPortfolio')->name('portfolio.edit');
    Route::put('/portfolio/{portfolio}', 'FreelancerController@updatePortfolio')->name('portfolio.update');
    Route::delete('/portfolio/{portfolio}', 'FreelancerController@deletePortfolio')->name('portfolio.delete');
    
    // Earnings and reviews
    Route::get('/earnings', 'FreelancerController@earnings')->name('earnings');
    Route::get('/reviews', 'FreelancerController@reviews')->name('reviews');
    
    // Project management for freelancers
    Route::get('/projects', 'FreelancerProjectController@index')->name('projects');
    Route::get('/projects/browse', 'FreelancerProjectController@browse')->name('projects.browse');
    Route::get('/projects/{project}', 'FreelancerProjectController@show')->name('projects.show');
    Route::post('/projects/{project}/apply', 'FreelancerProjectController@apply')->name('projects.apply');
    Route::get('/projects/{project}/workspace', 'FreelancerProjectController@workspace')->name('projects.workspace');
    Route::post('/projects/{project}/updates', 'FreelancerProjectController@submitUpdate')->name('projects.updates');
    Route::post('/projects/{project}/messages', 'FreelancerProjectController@sendMessage')->name('projects.messages');
    
    Route::get('/settings', 'FreelancerController@settings')->name('settings');
    Route::post('/settings', 'FreelancerController@updateSettings')->name('settings.update');
    Route::post('/logout', 'FreelancerController@logout')->name('logout');
});

// Enhanced Client Routes (session-based authentication)
Route::middleware(['client.auth'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', 'ClientController@dashboard')->name('dashboard');
    Route::get('/profile', 'ClientController@profile')->name('profile');
    Route::post('/profile', 'ClientController@updateProfile')->name('profile.update');
    
    // Project management for clients
    Route::get('/projects', 'ClientController@projects')->name('projects');
    Route::get('/projects/create', 'ClientController@createProject')->name('projects.create');
    Route::post('/projects', 'ClientController@storeProject')->name('projects.store');
    Route::get('/projects/{project}', 'ClientController@showProject')->name('projects.show');
    Route::post('/projects/{project}/applications/{application}/review', 'ClientController@reviewApplication')->name('projects.applications.review');
    
    // Milestone management
    Route::get('/projects/{project}/milestones', 'ClientController@projectMilestones')->name('projects.milestones');
    Route::post('/projects/{project}/milestones', 'ClientController@storeMilestone')->name('projects.milestones.store');
    
    // Project communication
    Route::post('/projects/{project}/messages', 'ClientController@sendMessage')->name('projects.messages');
    
    Route::post('/logout', 'ClientController@logout')->name('logout');
});

// Legacy dashboard routes for backward compatibility
Route::get('/freelancer-dashboard', function() {
    if (session('freelancer_user')) {
        return redirect()->route('freelancer.dashboard');
    }
    return redirect()->route('freelancer.login');
});

Route::get('/client-dashboard', function() {
    return view('community.client-dashboard');
})->name('client.dashboard');

Route::get('/mentor-dashboard', function() {
    return view('community.mentor-dashboard');
})->name('mentor.dashboard');

// Checkout routes for courses and services
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/course/{course:slug}', 'CheckoutController@buyCourse')->name('course');
    Route::get('/service/{service:slug}', 'CheckoutController@buyService')->name('service');
});
Route::post('/checkout/order', 'CheckoutController@placeOrder')->name('checkout.order');

// Service detail
Route::get('/services/{service:slug}', 'FrontController@showService')->name('services.show');

// Freelancer detail
Route::get('/freelancers/{freelancer}', 'FrontController@showFreelancer')->name('freelancers.show');

// Hire request
Route::post('/freelancers/hire', 'HireController@submit')->name('freelancers.hire');

// Student Routes
Route::get('/student/register', 'StudentController@register')->name('student.register');
Route::post('/student/register', 'StudentController@store')->name('student.store');
Route::get('/student/login', 'StudentController@login')->name('student.login');
Route::post('/student/login', 'StudentController@authenticate')->name('student.authenticate');

Route::middleware(['student.auth'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', 'StudentController@dashboard')->name('dashboard');
    Route::get('/profile', 'StudentController@profile')->name('profile');
    Route::post('/profile', 'StudentController@updateProfile')->name('profile.update');
    Route::get('/courses', 'StudentController@courses')->name('courses');
    Route::post('/courses/{course}/enroll', 'StudentController@enrollCourse')->name('courses.enroll');
    Route::post('/logout', 'StudentController@logout')->name('logout');
});

// Mentor Enhanced Routes
Route::middleware(['mentor.auth'])->prefix('mentor')->name('mentor.')->group(function () {
    Route::get('/dashboard', 'MentorController@dashboard')->name('dashboard');
    Route::get('/profile', 'MentorController@profile')->name('profile');
    Route::post('/profile', 'MentorController@updateProfile')->name('profile.update');
    
    // Courses Management
    Route::get('/courses', 'MentorController@courses')->name('courses');
    Route::get('/courses/create', 'MentorController@createCourse')->name('courses.create');
    Route::post('/courses', 'MentorController@storeCourse')->name('courses.store');
    Route::get('/courses/{course}/edit', 'MentorController@editCourse')->name('courses.edit');
    Route::put('/courses/{course}', 'MentorController@updateCourse')->name('courses.update');
    Route::delete('/courses/{course}', 'MentorController@deleteCourse')->name('courses.delete');
    Route::get('/courses/{course}/students', 'MentorController@courseStudents')->name('courses.students');
    
    // Lesson Management
    Route::get('/courses/{course}/lessons', 'MentorController@courseLessons')->name('courses.lessons');
    Route::get('/courses/{course}/lessons/create', 'MentorController@createLesson')->name('courses.lessons.create');
    Route::post('/courses/{course}/lessons', 'MentorController@storeLesson')->name('courses.lessons.store');
    Route::get('/courses/{course}/lessons/{lesson}/edit', 'MentorController@editLesson')->name('courses.lessons.edit');
    Route::put('/courses/{course}/lessons/{lesson}', 'MentorController@updateLesson')->name('courses.lessons.update');
    Route::delete('/courses/{course}/lessons/{lesson}', 'MentorController@deleteLesson')->name('courses.lessons.delete');
    
    Route::get('/students', 'MentorController@students')->name('students');
    Route::get('/earnings', 'MentorController@earnings')->name('earnings');
    Route::post('/logout', 'MentorController@logout')->name('logout');
});

// Shopping Cart Routes
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', 'CartController@index')->name('index');
    Route::post('/add', 'CartController@addToCart')->name('add');
    Route::put('/update', 'CartController@updateQuantity')->name('update');
    Route::delete('/remove', 'CartController@removeItem')->name('remove');
    Route::delete('/clear', 'CartController@clearCart')->name('clear');
    Route::get('/count', 'CartController@getCartCount')->name('count');
    Route::get('/checkout', 'CartController@checkout')->name('checkout');
});

// External Projects Routes (Public Access)
Route::prefix('external-projects')->name('external-projects.')->group(function () {
    Route::get('/', 'ExternalProjectController@index')->name('index');
    Route::get('/{externalProject}', 'ExternalProjectController@show')->name('show');
    Route::get('/{externalProject}/apply', 'ExternalProjectController@redirect')->name('apply');
    
    // API routes for AJAX requests
    Route::get('/api/search', 'ExternalProjectController@search')->name('api.search');
    Route::get('/api/ajax', 'ExternalProjectController@ajax')->name('api.ajax');
    Route::get('/api/categories', 'ExternalProjectController@categories')->name('api.categories');
    Route::get('/api/skills', 'ExternalProjectController@skills')->name('api.skills');
    Route::get('/api/trending', 'ExternalProjectController@trending')->name('api.trending');
    Route::get('/api/platform-comparison', 'ExternalProjectController@platformComparison')->name('api.platform-comparison');
    Route::get('/api/stats', 'ExternalProjectController@stats')->name('api.stats');
});

// Authenticated External Project Actions
Route::middleware('auth')->prefix('external-projects')->name('external-projects.')->group(function () {
    Route::post('/{externalProject}/favorite', 'ExternalProjectController@favorite')->name('favorite');
    Route::post('/{externalProject}/report', 'ExternalProjectController@report')->name('report');
    Route::post('/refresh', 'ExternalProjectController@refresh')->name('refresh');
});
