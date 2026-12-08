<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\MerchController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\WorkshopController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/muc', function () {
    return view('pages.muc');
});

Route::get('/wdc', function () {
    return view('pages.wdc');
});

Route::get('/workshop', function () {
    return view('pages.workshop');
});

Route::get('/sponsorship', function () {
    return view('pages.sponsorship');
});

Route::get('/gallery', function () {
    return view('pages.gallery');
});

Route::get('/about-us', function () {
    return view('pages.about-us');
});

Route::get('/merch', function () {
    return view('pages.merch');
});

Route::get('/dashboard', [AccountController::class, 'dashboard'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/overview', [AdminController::class, 'overview'])->name('admin.overview');

    Route::get('/admin/workshop', [AdminController::class, 'workshop'])->name('admin.workshop');
    Route::patch('/admin/workshop/{workshop_id}/update-status', [AdminController::class, 'workshop_update_status'])->name('admin.workshop.updateStatus');
    Route::patch('/admin/workshop/{workshop_id}/update-presence', [AdminController::class, 'workshop_update_presence'])->name('admin.workshop.updatePresence');
    Route::patch('/admin/workshop/{workshop_id}/update-statusnote', [AdminController::class, 'workshop_update_statusnote'])->name('admin.workshop.updateStatusNote');
    Route::delete('/admin/workshop/{workshop_id}', [AdminController::class, 'workshop_destroy'])->name('admin.workshop.destroy');

    Route::get('/admin/workshop/edit/{workshop_id}', [AdminController::class, 'workshop_edit_index'])->name('admin.workshop.edit.index');
    Route::patch('/admin/workshop/{workshop_id}', [AdminController::class, 'updatePersonal'])->name('admin.workshop.updatePersonal');
    Route::post('/admin/upload/workshop/ktm/{workshop_id}', [AdminController::class, 'uploadKtm'])->name('admin.workshop.upload.ktm');
    Route::post('/admin/upload/workshop/payment/{workshop_id}', [AdminController::class, 'uploadPayment'])->name('admin.workshop.upload.payment');
    Route::post('/admin/upload/workshop/twibbon/{workshop_id}', [AdminController::class, 'uploadTwibbon'])->name('admin.workshop.upload.twibbon');
    Route::post('/admin/upload/workshop/follow-story/{workshop_id}', [AdminController::class, 'uploadFollowStory'])->name('admin.workshop.upload.follow_story');
    Route::get('/admin/workshop/export', [AdminController::class, 'exportWorkshopExcel'])->name('admin.workshop.export');

    Route::get('/admin/wdc', [AdminController::class, 'wdc'])->name('admin.wdc');
    Route::get('/admin/team/edit/{team_id}', [AdminController::class, 'team_edit_index'])->name('admin.team.edit.index');

    Route::patch('/admin/team/edit/{team_id}', [AdminController::class, 'updateTeam'])->name('admin.team.edit.updateTeam');

    Route::post('/admin/team/add-member', [AdminController::class, 'addMember'])->name('admin.team.edit.addMember');
    Route::patch('/admin/team/edit-member', [AdminController::class, 'updateMember'])->name('admin.team.edit.updateMember');
    Route::delete('/admin/team/delete-member', [AdminController::class, 'destroyMember'])->name('admin.team.edit.destroyMember');

    Route::patch('/admin/team/{team_id}/update-status', [AdminController::class, 'team_update_status'])->name('admin.team.updateStatus');
    Route::patch('/admin/team/{team_id}/update-statusnote', [AdminController::class, 'team_update_statusnote'])->name('admin.team.updateStatusNote');
    Route::delete('/admin/team/{team_id}', [AdminController::class, 'team_destroy'])->name('admin.team.destroy');

    Route::post('/admin/upload/wdc/ktm/{team_id}', [AdminController::class, 'uploadKtmWdc'])->name('admin.wdc.upload.ktm');
    Route::post('/admin/upload/wdc/payment/{team_id}', [AdminController::class, 'uploadPaymentWdc'])->name('admin.wdc.upload.payment');
    Route::post('/admin/upload/wdc/approval-letter/{team_id}', [AdminController::class, 'uploadApprovalLetterWdc'])->name('admin.wdc.upload.approval_letter');
    Route::post('/admin/upload/wdc/follow-story-twibbon/{team_id}', [AdminController::class, 'uploadFollowStoryTwibbonWdc'])->name('admin.wdc.upload.follow_story_twibbon');
    Route::get('/admin/wdc/export', [AdminController::class, 'exportWdcExcel'])->name('admin.wdc.export');

    Route::get('/admin/muc', [AdminController::class, 'muc'])->name('admin.muc');

    Route::post('/admin/upload/muc/student-card/{team_id}', [AdminController::class, 'uploadStudentCardMuc'])->name('admin.muc.upload.student_card');
    Route::post('/admin/upload/muc/payment/{team_id}', [AdminController::class, 'uploadPaymentMuc'])->name('admin.muc.upload.payment');
    Route::post('/admin/upload/muc/approval-letter/{team_id}', [AdminController::class, 'uploadApprovalLetterMuc'])->name('admin.muc.upload.approval_letter');
    Route::post('/admin/upload/muc/follow-story-twibbon/{team_id}', [AdminController::class, 'uploadFollowStoryTwibbonMuc'])->name('admin.muc.upload.follow_story_twibbon');
    Route::post('/admin/upload/muc/project/{team_id}', [AdminController::class, 'uploadProjectMuc'])->name('admin.muc.upload.project');
    Route::get('/admin/muc/export', [AdminController::class, 'exportMucExcel'])->name('admin.muc.export');

    Route::post('/admin/announcement', [AnnouncementController::class, 'create'])->name('admin.announcement.create');
    Route::delete('/admin/announcement/{id}', [AnnouncementController::class, 'destroy'])->name('admin.announcement.destroy');

    Route::get('/admin/merch', [MerchController::class, 'merch'])->name('admin.merch');
    Route::post('/admin/merch', [MerchController::class, 'store'])->name('admin.merch.store');
    Route::delete('/admin/merch/{id}', [MerchController::class, 'destroy'])->name('admin.merch.destroy');
    Route::patch('/admin/merch/{id}', [MerchController::class, 'update'])->name('admin.merch.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/files/{filename}', [AccountController::class, 'show'])
        ->where('filename', '[^/]+')
        ->name('files.show');

    Route::get('/akun', [AccountController::class, 'edit'])->name('akun.edit');
    Route::patch('/akun', [AccountController::class, 'update'])->name('akun.update');
    Route::patch('/akun/change-password', [AccountController::class, 'change_pass'])->name('akun.change_pass');

    Route::post('/team', [TeamController::class, 'store'])->name('team.store');

    Route::patch('/team/wdc', [TeamController::class, 'updateTeamWdc'])->name('wdc.team.updateTeam');
    Route::post('/team/wdc/add-member', [TeamController::class, 'addMemberWdc'])->name('wdc.team.addMember');
    Route::delete('/team/wdc/delete-member', [TeamController::class, 'destroyMemberWdc'])->name('wdc.team.destroyMember');
    Route::patch('/team/wdc/update-member', [TeamController::class, 'updateMemberWdc'])->name('wdc.team.updateMember');

    Route::patch('/team/muc', [TeamController::class, 'updateTeamMuc'])->name('muc.team.updateTeam');
    Route::post('/team/muc/add-member', [TeamController::class, 'addMemberMuc'])->name('muc.team.addMember');
    Route::delete('/team/muc/delete-member', [TeamController::class, 'destroyMemberMuc'])->name('muc.team.destroyMember');
    Route::patch('/team/muc/update-member', [TeamController::class, 'updateMemberMuc'])->name('muc.team.updateMember');

    Route::post('/workshop', [WorkshopController::class, 'store'])->name('workshop.store');
    Route::patch('/workshop', [WorkshopController::class, 'updatePersonal'])->name('workshop.updatePersonal');

    Route::post('/upload/workshop/ktm', [WorkshopController::class, 'uploadKtm'])->name('workshop.upload.ktm');
    Route::post('/upload/workshop/payment', [WorkshopController::class, 'uploadPayment'])->name('workshop.upload.payment');
    Route::post('/upload/workshop/twibbon', [WorkshopController::class, 'uploadTwibbon'])->name('workshop.upload.twibbon');
    Route::post('/upload/workshop/follow-story', [WorkshopController::class, 'uploadFollowStory'])->name('workshop.upload.follow_story');

    Route::post('/upload/wdc/ktm', [TeamController::class, 'uploadKtmWdc'])->name('wdc.upload.ktm');
    Route::post('/upload/wdc/payment', [TeamController::class, 'uploadPaymentWdc'])->name('wdc.upload.payment');
    Route::post('/upload/wdc/approval-letter', [TeamController::class, 'uploadApprovalLetterWdc'])->name('wdc.upload.approval_letter');
    Route::post('/upload/wdc/follow-story-twibbon', [TeamController::class, 'uploadFollowStoryTwibbonWdc'])->name('wdc.upload.follow_story_twibbon');

    Route::post('/upload/muc/student-card', [TeamController::class, 'uploadStudentCardMuc'])->name('muc.upload.student_card');
    Route::post('/upload/muc/payment', [TeamController::class, 'uploadPaymentMuc'])->name('muc.upload.payment');
    Route::post('/upload/muc/approval-letter', [TeamController::class, 'uploadApprovalLetterMuc'])->name('muc.upload.approval_letter');
    Route::post('/upload/muc/follow-story-twibbon', [TeamController::class, 'uploadFollowStoryTwibbonMuc'])->name('muc.upload.follow_story_twibbon');
    Route::post('/upload/muc/project', [TeamController::class, 'uploadProjectMuc'])->name('muc.upload.project');
});


require __DIR__ . '/auth.php';
