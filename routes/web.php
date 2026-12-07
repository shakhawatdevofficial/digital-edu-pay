<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ParentController;
use App\Http\Controllers\PublicPaymentController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\SchoolRegisterController;
use App\Http\Controllers\SupportTicketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('homepage');
Route::get('/page/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware(['guest', 'throttle:5,1']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::get('/register', [SchoolRegisterController::class, 'showRegistrationForm'])->name('register')->middleware('guest');
Route::post('/register', [SchoolRegisterController::class, 'register'])->name('register.submit');

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports.index');
    Route::get('/reports/export', [AdminController::class, 'exportReports'])->name('reports.export');
    Route::get('/students', [AdminController::class, 'students'])->name('students.index');
    Route::get('/students/export', [AdminController::class, 'exportStudents'])->name('students.export');
    Route::post('/students', [AdminController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{student}', [AdminController::class, 'showStudent'])->name('students.show');
    Route::put('/students/{student}', [AdminController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [AdminController::class, 'destroyStudent'])->name('students.destroy');

    Route::get('/parents', [AdminController::class, 'parents'])->name('parents.index');
    Route::get('/parents/export', [AdminController::class, 'exportParents'])->name('parents.export');
    Route::get('/ajax/classes', [AdminController::class, 'ajaxClasses'])->name('ajax.classes');
    Route::get('/ajax/students', [AdminController::class, 'ajaxStudents'])->name('ajax.students');
    Route::post('/parents', [AdminController::class, 'storeParent'])->name('parents.store');
    Route::get('/parents/{parent}', [AdminController::class, 'showParent'])->name('parents.show');
    Route::put('/parents/{parent}', [AdminController::class, 'updateParent'])->name('parents.update');
    Route::delete('/parents/{parent}', [AdminController::class, 'destroyParent'])->name('parents.destroy');
    Route::post('/clear-cache', [AdminController::class, 'clearCache'])->name('clear-cache');
    Route::get('/profile', [AdminController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [AdminController::class, 'password'])->name('password');
    Route::put('/change-password', [AdminController::class, 'updatePassword'])->name('password.update');

    Route::get('/settings/general', [AdminController::class, 'generalSettings'])->name('settings.general');
    Route::put('/settings/general', [AdminController::class, 'updateGeneralSettings'])->name('settings.general.update');

    Route::get('/settings/email', [AdminController::class, 'emailSettings'])->name('settings.email');
    Route::put('/settings/email', [AdminController::class, 'updateEmailSettings'])->name('settings.email.update');
    Route::post('/settings/email/test', [AdminController::class, 'sendTestEmail'])->name('settings.email.test');

    Route::get('/settings/sms', [AdminController::class, 'smsSettings'])->name('settings.sms');
    Route::get('/settings/sms/balance', [AdminController::class, 'smsBalance'])->name('settings.sms.balance');
    Route::put('/settings/sms', [AdminController::class, 'updateSmsSettings'])->name('settings.sms.update');
    Route::post('/settings/sms/test', [AdminController::class, 'sendTestSms'])->name('settings.sms.test');

    Route::get('/settings/dgepay', [AdminController::class, 'dgepaySettings'])->name('settings.dgepay');
    Route::put('/settings/dgepay', [AdminController::class, 'updateDgepaySettings'])->name('settings.dgepay.update');

    Route::get('/plans', [AdminController::class, 'plans'])->name('plans.index');
    Route::post('/plans', [AdminController::class, 'storePlan'])->name('plans.store');
    Route::put('/plans/{plan}', [AdminController::class, 'updatePlan'])->name('plans.update');
    Route::delete('/plans/{plan}', [AdminController::class, 'destroyPlan'])->name('plans.destroy');

    Route::get('/testimonials', [AdminController::class, 'testimonials'])->name('testimonials.index');
    Route::post('/testimonials', [AdminController::class, 'storeTestimonial'])->name('testimonials.store');
    Route::put('/testimonials/{testimonial}', [AdminController::class, 'updateTestimonial'])->name('testimonials.update');
    Route::delete('/testimonials/{testimonial}', [AdminController::class, 'destroyTestimonial'])->name('testimonials.destroy');

    Route::get('/faqs', [AdminController::class, 'faqs'])->name('faqs.index');
    Route::post('/faqs', [AdminController::class, 'storeFaq'])->name('faqs.store');
    Route::put('/faqs/{faq}', [AdminController::class, 'updateFaq'])->name('faqs.update');
    Route::delete('/faqs/{faq}', [AdminController::class, 'destroyFaq'])->name('faqs.destroy');

    Route::get('/institution-types', [AdminController::class, 'institutionTypes'])->name('institution-types.index');
    Route::post('/institution-types', [AdminController::class, 'storeInstitutionType'])->name('institution-types.store');
    Route::put('/institution-types/{institutionType}', [AdminController::class, 'updateInstitutionType'])->name('institution-types.update');
    Route::delete('/institution-types/{institutionType}', [AdminController::class, 'destroyInstitutionType'])->name('institution-types.destroy');

    Route::get('/impact-stats', [AdminController::class, 'impactStats'])->name('impact-stats.index');
    Route::post('/impact-stats', [AdminController::class, 'storeImpactStat'])->name('impact-stats.store');
    Route::put('/impact-stats/{impactStat}', [AdminController::class, 'updateImpactStat'])->name('impact-stats.update');
    Route::delete('/impact-stats/{impactStat}', [AdminController::class, 'destroyImpactStat'])->name('impact-stats.destroy');

    Route::get('/features', [AdminController::class, 'features'])->name('features.index');
    Route::post('/features', [AdminController::class, 'storeFeature'])->name('features.store');
    Route::put('/features/{feature}', [AdminController::class, 'updateFeature'])->name('features.update');
    Route::delete('/features/{feature}', [AdminController::class, 'destroyFeature'])->name('features.destroy');

    Route::get('/how-it-works', [AdminController::class, 'howItWorks'])->name('how-it-works.index');
    Route::post('/how-it-works', [AdminController::class, 'storeHowItWork'])->name('how-it-works.store');
    Route::put('/how-it-works/{howItWork}', [AdminController::class, 'updateHowItWork'])->name('how-it-works.update');
    Route::delete('/how-it-works/{howItWork}', [AdminController::class, 'destroyHowItWork'])->name('how-it-works.destroy');

    Route::get('/dashboard-preview', [AdminController::class, 'dashboardPreview'])->name('dashboard-preview.index');
    Route::post('/dashboard-preview', [AdminController::class, 'updateDashboardPreview'])->name('dashboard-preview.update');

    Route::get('/footer', [AdminController::class, 'footer'])->name('footer.index');
    Route::post('/footer', [AdminController::class, 'updateFooter'])->name('footer.update');

    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
    Route::post('/pages', [PageController::class, 'store'])->name('pages.store');
    Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::patch('/pages/{page}/toggle', [PageController::class, 'toggleStatus'])->name('pages.toggle');
    Route::delete('/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');

    Route::get('/navbar', [AdminController::class, 'navbar'])->name('navbar.index');
    Route::post('/navbar', [AdminController::class, 'storeNavbarItem'])->name('navbar.store');
    Route::put('/navbar/{navbarItem}', [AdminController::class, 'updateNavbarItem'])->name('navbar.update');
    Route::delete('/navbar/{navbarItem}', [AdminController::class, 'destroyNavbarItem'])->name('navbar.destroy');

    Route::get('/banner', [AdminController::class, 'banner'])->name('banner.index');
    Route::put('/banner', [AdminController::class, 'updateBanner'])->name('banner.update');

    Route::get('/contacts', [AdminController::class, 'contacts'])->name('contacts.index');
    Route::get('/tickets', [SupportTicketController::class, 'adminIndex'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [SupportTicketController::class, 'adminShow'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [SupportTicketController::class, 'adminReply'])->name('tickets.reply');
    Route::post('/tickets/{ticket}/close', [SupportTicketController::class, 'adminClose'])->name('tickets.close');
    Route::patch('/contacts/{contact}/read', [AdminController::class, 'markContactRead'])->name('contacts.read');
    Route::delete('/contacts/{contact}', [AdminController::class, 'destroyContact'])->name('contacts.destroy');

    Route::get('/institution-categories', [AdminController::class, 'institutionCategories'])->name('institution-categories.index');
    Route::post('/institution-categories', [AdminController::class, 'storeInstitutionCategory'])->name('institution-categories.store');
    Route::put('/institution-categories/{institutionCategory}', [AdminController::class, 'updateInstitutionCategory'])->name('institution-categories.update');
    Route::patch('/institution-categories/{institutionCategory}/toggle', [AdminController::class, 'toggleInstitutionCategoryStatus'])->name('institution-categories.toggle');
    Route::delete('/institution-categories/{institutionCategory}', [AdminController::class, 'destroyInstitutionCategory'])->name('institution-categories.destroy');

    Route::get('/institutions', [AdminController::class, 'institutions'])->name('institutions.index');
    Route::get('/institutions/export', [AdminController::class, 'exportInstitutions'])->name('institutions.export');
    Route::post('/institutions', [AdminController::class, 'storeInstitution'])->name('institutions.store');
    Route::put('/institutions/{institution}', [AdminController::class, 'updateInstitution'])->name('institutions.update');
    Route::patch('/institutions/{institution}/toggle', [AdminController::class, 'toggleInstitutionStatus'])->name('institutions.toggle');
    Route::delete('/institutions/{institution}', [AdminController::class, 'destroyInstitution'])->name('institutions.destroy');

    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications.index');
    Route::get('/notifications/{notification}/read', [AdminController::class, 'readNotification'])->name('notifications.read');
    Route::post('/notifications/read-all', [AdminController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::delete('/notifications/delete-all', [AdminController::class, 'deleteAllNotifications'])->name('notifications.delete-all');
    Route::delete('/notifications/{notification}', [AdminController::class, 'destroyNotification'])->name('notifications.destroy');

    Route::get('/payments', [AdminController::class, 'payments'])->name('payments.index');
    Route::get('/payments/{payment}/invoice', [AdminController::class, 'paymentInvoice'])->name('payments.invoice');
    Route::get('/coupons', [AdminController::class, 'coupons'])->name('coupons.index');
    Route::post('/coupons', [AdminController::class, 'storeCoupon'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [AdminController::class, 'updateCoupon'])->name('coupons.update');
    Route::patch('/coupons/{coupon}/toggle', [AdminController::class, 'toggleCouponStatus'])->name('coupons.toggle');
    Route::delete('/coupons/{coupon}', [AdminController::class, 'destroyCoupon'])->name('coupons.destroy');

    Route::get('/subscriptions', [AdminController::class, 'subscriptions'])->name('subscriptions.index');
    Route::post('/subscriptions', [AdminController::class, 'storeSubscription'])->name('subscriptions.store');
    Route::put('/subscriptions/{subscription}', [AdminController::class, 'updateSubscription'])->name('subscriptions.update');
    Route::delete('/subscriptions/{subscription}', [AdminController::class, 'destroySubscription'])->name('subscriptions.destroy');

    Route::get('/school-sms', [AdminController::class, 'schoolSmsSettings'])->name('school-sms.index');
    Route::post('/school-sms', [AdminController::class, 'storeSchoolSms'])->name('school-sms.store');
    Route::put('/school-sms/{smsSetting}', [AdminController::class, 'updateSchoolSms'])->name('school-sms.update');
    Route::patch('/school-sms/{smsSetting}/toggle', [AdminController::class, 'toggleSchoolSmsStatus'])->name('school-sms.toggle');
    Route::delete('/school-sms/{smsSetting}', [AdminController::class, 'destroySchoolSms'])->name('school-sms.destroy');

    Route::get('/institute-dgepay', [AdminController::class, 'instituteDgepaySettings'])->name('institute-dgepay.index');
    Route::post('/institute-dgepay', [AdminController::class, 'storeInstituteDgepay'])->name('institute-dgepay.store');
    Route::put('/institute-dgepay/{dgePaySetting}', [AdminController::class, 'updateInstituteDgepay'])->name('institute-dgepay.update');
    Route::delete('/institute-dgepay/{dgePaySetting}', [AdminController::class, 'destroyInstituteDgepay'])->name('institute-dgepay.destroy');
});

Route::get('/invoice/{invoice_number}', [SchoolController::class, 'publicInvoice'])->name('invoice.public');
Route::get('/pay/{slug}', [PublicPaymentController::class, 'show'])->name('public.pay.show');
Route::post('/pay/{slug}/initiate', [PublicPaymentController::class, 'initiate'])->name('public.pay.initiate');
Route::match(['get', 'post'], '/pay/{slug}/callback', [PublicPaymentController::class, 'callback'])->name('public.pay.callback');

Route::middleware(['auth', 'role:school', 'school.subscribed'])->prefix('school')->name('school.')->group(function () {
    Route::get('/fee-payments', [SchoolController::class, 'feePayments'])->name('fee-payments.index');
    Route::get('/fee-payments/export', [SchoolController::class, 'exportFeePayments'])->name('fee-payments.export');
    Route::get('/fee-payments/{fee}/invoice', [SchoolController::class, 'feePaymentInvoice'])->name('fee-payments.invoice');
    Route::get('/reports/export', [SchoolController::class, 'exportReports'])->name('reports.export');
    Route::get('/parents/export', [SchoolController::class, 'exportParents'])->name('parents.export');
    Route::get('/students/export', [SchoolController::class, 'exportStudents'])->name('students.export');
    Route::get('/tickets', [SupportTicketController::class, 'schoolIndex'])->name('tickets.index');
    Route::post('/tickets', [SupportTicketController::class, 'schoolStore'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [SupportTicketController::class, 'schoolShow'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [SupportTicketController::class, 'schoolReply'])->name('tickets.reply');
    Route::get('/', [SchoolController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [SchoolController::class, 'reports'])->name('reports.index');
    Route::get('/my-institution', [SchoolController::class, 'myInstitution'])->name('institution');
    Route::put('/my-institution', [SchoolController::class, 'updateMyInstitution'])->name('institution.update');
    Route::get('/my-classes', [SchoolController::class, 'myClasses'])->name('classes.index');
    Route::post('/my-classes', [SchoolController::class, 'storeClass'])->name('classes.store');
    Route::put('/my-classes/{schoolClass}', [SchoolController::class, 'updateClass'])->name('classes.update');
    Route::patch('/my-classes/{schoolClass}/toggle', [SchoolController::class, 'toggleClassStatus'])->name('classes.toggle');
    Route::delete('/my-classes/{schoolClass}', [SchoolController::class, 'destroyClass'])->name('classes.destroy');
    Route::get('/student-groups', [SchoolController::class, 'studentGroups'])->name('student-groups.index');
    Route::post('/student-groups', [SchoolController::class, 'storeStudentGroup'])->name('student-groups.store');
    Route::put('/student-groups/{studentGroup}', [SchoolController::class, 'updateStudentGroup'])->name('student-groups.update');
    Route::delete('/student-groups/{studentGroup}', [SchoolController::class, 'destroyStudentGroup'])->name('student-groups.destroy');
    Route::get('/parents', [SchoolController::class, 'parents'])->name('parents.index');
    Route::post('/parents', [SchoolController::class, 'storeParent'])->name('parents.store');
    Route::get('/parents/{parent}', [SchoolController::class, 'showParent'])->name('parents.show');
    Route::put('/parents/{parent}', [SchoolController::class, 'updateParent'])->name('parents.update');
    Route::delete('/parents/{parent}', [SchoolController::class, 'destroyParent'])->name('parents.destroy');
    Route::get('/students', [SchoolController::class, 'students'])->name('students.index');
    Route::post('/students', [SchoolController::class, 'storeStudent'])->name('students.store');
    Route::get('/students/{student}', [SchoolController::class, 'showStudent'])->name('students.show');
    Route::put('/students/{student}', [SchoolController::class, 'updateStudent'])->name('students.update');
    Route::delete('/students/{student}', [SchoolController::class, 'destroyStudent'])->name('students.destroy');
    Route::get('/send-message', [SchoolController::class, 'sendMessageIndex'])->name('messages.index');
    Route::get('/send-message/balance', [SchoolController::class, 'smsBalance'])->name('messages.balance');
    Route::post('/send-message', [SchoolController::class, 'sendBulkMessage'])->name('messages.send');
    Route::get('/fees', [SchoolController::class, 'studentFees'])->name('fees.index');
    Route::post('/fees/generate', [SchoolController::class, 'generateStudentFees'])->name('fees.generate');
    Route::patch('/fees/{studentFee}/mark-paid', [SchoolController::class, 'markFeePaid'])->name('fees.mark-paid');
    Route::post('/fees/{studentFee}/partial-payment', [SchoolController::class, 'receivePartialPayment'])->name('fees.partial-payment');
    Route::delete('/fees/{studentFee}', [SchoolController::class, 'destroyStudentFee'])->name('fees.destroy');
    Route::get('/fees/{studentFee}/receipt', [SchoolController::class, 'feeReceipt'])->name('fees.receipt');
    Route::get('/cash-collection', [SchoolController::class, 'cashCollection'])->name('cash-collection.index');
    Route::post('/cash-collection', [SchoolController::class, 'collectCashFee'])->name('cash-collection.collect');
    Route::get('/payment-link', [SchoolController::class, 'paymentLink'])->name('payment-link');
    Route::get('/notifications', [SchoolController::class, 'notifications'])->name('notifications.index');
    Route::get('/notifications/{notification}/read', [SchoolController::class, 'readNotification'])->name('notifications.read');
    Route::post('/notifications/read-all', [SchoolController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::delete('/notifications/delete-all', [SchoolController::class, 'deleteAllNotifications'])->name('notifications.delete-all');
    Route::delete('/notifications/{notification}', [SchoolController::class, 'destroyNotification'])->name('notifications.destroy');
    Route::get('/settings/email', [SchoolController::class, 'emailSettings'])->name('settings.email');
    Route::put('/settings/email', [SchoolController::class, 'updateEmailSettings'])->name('settings.email.update');
    Route::post('/settings/email/test', [SchoolController::class, 'sendTestEmail'])->name('settings.email.test');
    Route::get('/settings/sms', [SchoolController::class, 'smsSettings'])->name('settings.sms');
    Route::put('/settings/sms', [SchoolController::class, 'updateSmsSettings'])->name('settings.sms.update');
    Route::post('/settings/sms/test', [SchoolController::class, 'sendTestSms'])->name('settings.sms.test');
    Route::get('/settings/dgepay', [SchoolController::class, 'dgepaySettings'])->name('settings.dgepay');
    Route::put('/settings/dgepay', [SchoolController::class, 'updateDgepaySettings'])->name('settings.dgepay.update');
    Route::get('/pricing-plans', [SchoolController::class, 'pricingPlans'])->name('pricing-plans');
    Route::get('/checkout', [SchoolController::class, 'checkout'])->name('checkout');
    Route::post('/apply-coupon', [SchoolController::class, 'applyCoupon'])->name('apply-coupon');
    Route::post('/payment/initiate', [SchoolController::class, 'initiatePayment'])->name('payment.initiate');
    Route::match(['get', 'post'], '/payment/callback', [SchoolController::class, 'paymentCallback'])->name('payment.callback');
    Route::get('/subscriptions', [SchoolController::class, 'subscriptions'])->name('subscriptions');
    Route::get('/payments', [SchoolController::class, 'payments'])->name('payments');
    Route::get('/payments/{payment}/invoice', [SchoolController::class, 'invoice'])->name('payments.invoice');
    Route::get('/profile', [SchoolController::class, 'profile'])->name('profile');
    Route::put('/profile', [SchoolController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [SchoolController::class, 'password'])->name('password');
    Route::put('/change-password', [SchoolController::class, 'updatePassword'])->name('password.update');
});

Route::middleware(['auth', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/tickets', [SupportTicketController::class, 'parentIndex'])->name('tickets.index');
    Route::post('/tickets', [SupportTicketController::class, 'parentStore'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [SupportTicketController::class, 'parentShow'])->name('tickets.show');
    Route::post('/tickets/{ticket}/reply', [SupportTicketController::class, 'parentReply'])->name('tickets.reply');
    Route::get('/', [ParentController::class, 'dashboard'])->name('dashboard');
    Route::get('/my-children', [ParentController::class, 'myChildren'])->name('children.index');
    Route::get('/fees', [ParentController::class, 'fees'])->name('fees.index');
    Route::post('/fees/{studentFee}/pay', [ParentController::class, 'payFee'])->name('fees.pay');
    Route::match(['get', 'post'], '/fees/callback', [ParentController::class, 'feeCallback'])->name('fees.callback');
    Route::get('/fees/{studentFee}/receipt', [ParentController::class, 'feeReceipt'])->name('fees.receipt');
    Route::get('/payment-history', [ParentController::class, 'paymentHistory'])->name('payments.history');
    Route::get('/notifications', [ParentController::class, 'notifications'])->name('notifications.index');
    Route::get('/notifications/{notification}/read', [ParentController::class, 'readNotification'])->name('notifications.read');
    Route::post('/notifications/read-all', [ParentController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::delete('/notifications/delete-all', [ParentController::class, 'deleteAllNotifications'])->name('notifications.delete-all');
    Route::delete('/notifications/{notification}', [ParentController::class, 'destroyNotification'])->name('notifications.destroy');
    Route::get('/profile', [ParentController::class, 'profile'])->name('profile');
    Route::put('/profile', [ParentController::class, 'updateProfile'])->name('profile.update');
    Route::get('/change-password', [ParentController::class, 'password'])->name('password');
    Route::put('/change-password', [ParentController::class, 'updatePassword'])->name('password.update');
});
