<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\MerchController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\SandboxController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/ctf', function () {
    return view('pages.ctf');
});

Route::get('/wdc', function () {
    return view('pages.wdc');
});

Route::get('/sandbox', function () {
    return view('pages.sandbox');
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

    Route::get('/admin/sandbox', [AdminController::class, 'sandbox'])->name('admin.sandbox');
    Route::patch('/admin/sandbox/{sandbox_id}/update-status', [AdminController::class, 'sandbox_update_status'])->name('admin.sandbox.updateStatus');
    Route::patch('/admin/sandbox/{sandbox_id}/update-presence', [AdminController::class, 'sandbox_update_presence'])->name('admin.sandbox.updatePresence');
    Route::patch('/admin/sandbox/{sandbox_id}/update-statusnote', [AdminController::class, 'sandbox_update_statusnote'])->name('admin.sandbox.updateStatusNote');
    Route::delete('/admin/sandbox/{sandbox_id}', [AdminController::class, 'sandbox_destroy'])->name('admin.sandbox.destroy');

    Route::get('/admin/sandbox/edit/{sandbox_id}', [AdminController::class, 'sandbox_edit_index'])->name('admin.sandbox.edit.index');
    Route::patch('/admin/sandbox/{sandbox_id}', [AdminController::class, 'updatePersonal'])->name('admin.sandbox.updatePersonal');
    Route::post('/admin/upload/sandbox/ktm/{sandbox_id}', [AdminController::class, 'uploadKtm'])->name('admin.sandbox.upload.ktm');
    Route::post('/admin/upload/sandbox/payment/{sandbox_id}', [AdminController::class, 'uploadPayment'])->name('admin.sandbox.upload.payment');
    Route::post('/admin/upload/sandbox/twibbon/{sandbox_id}', [AdminController::class, 'uploadTwibbon'])->name('admin.sandbox.upload.twibbon');
    Route::post('/admin/upload/sandbox/follow-story/{sandbox_id}', [AdminController::class, 'uploadFollowStory'])->name('admin.sandbox.upload.follow_story');
    Route::get('/admin/sandbox/export', [AdminController::class, 'exportSandboxExcel'])->name('admin.sandbox.export');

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

    Route::get('/admin/ctf', [AdminController::class, 'ctf'])->name('admin.ctf');

    Route::post('/admin/upload/ctf/student-card/{team_id}', [AdminController::class, 'uploadStudentCardCtf'])->name('admin.ctf.upload.student_card');
    Route::post('/admin/upload/ctf/payment/{team_id}', [AdminController::class, 'uploadPaymentCtf'])->name('admin.ctf.upload.payment');
    Route::post('/admin/upload/ctf/approval-letter/{team_id}', [AdminController::class, 'uploadApprovalLetterCtf'])->name('admin.ctf.upload.approval_letter');
    Route::post('/admin/upload/ctf/follow-story-twibbon/{team_id}', [AdminController::class, 'uploadFollowStoryTwibbonCtf'])->name('admin.ctf.upload.follow_story_twibbon');
    Route::post('/admin/upload/ctf/project/{team_id}', [AdminController::class, 'uploadProjectCtf'])->name('admin.ctf.upload.project');
    Route::get('/admin/ctf/export', [AdminController::class, 'exportCtfExcel'])->name('admin.ctf.export');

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

    Route::patch('/team/ctf', [TeamController::class, 'updateTeamCtf'])->name('ctf.team.updateTeam');
    Route::post('/team/ctf/add-member', [TeamController::class, 'addMemberCtf'])->name('ctf.team.addMember');
    Route::delete('/team/ctf/delete-member', [TeamController::class, 'destroyMemberCtf'])->name('ctf.team.destroyMember');
    Route::patch('/team/ctf/update-member', [TeamController::class, 'updateMemberCtf'])->name('ctf.team.updateMember');

    Route::post('/sandbox', [SandboxController::class, 'store'])->name('sandbox.store');
    Route::patch('/sandbox', [SandboxController::class, 'updatePersonal'])->name('sandbox.updatePersonal');

    Route::post('/upload/sandbox/ktm', [SandboxController::class, 'uploadKtm'])->name('sandbox.upload.ktm');
    Route::post('/upload/sandbox/payment', [SandboxController::class, 'uploadPayment'])->name('sandbox.upload.payment');
    Route::post('/upload/sandbox/twibbon', [SandboxController::class, 'uploadTwibbon'])->name('sandbox.upload.twibbon');
    Route::post('/upload/sandbox/follow-story', [SandboxController::class, 'uploadFollowStory'])->name('sandbox.upload.follow_story');

    Route::post('/upload/wdc/ktm', [TeamController::class, 'uploadKtmWdc'])->name('wdc.upload.ktm');
    Route::post('/upload/wdc/payment', [TeamController::class, 'uploadPaymentWdc'])->name('wdc.upload.payment');
    Route::post('/upload/wdc/approval-letter', [TeamController::class, 'uploadApprovalLetterWdc'])->name('wdc.upload.approval_letter');
    Route::post('/upload/wdc/follow-story-twibbon', [TeamController::class, 'uploadFollowStoryTwibbonWdc'])->name('wdc.upload.follow_story_twibbon');

    Route::post('/upload/ctf/student-card', [TeamController::class, 'uploadStudentCardCtf'])->name('ctf.upload.student_card');
    Route::post('/upload/ctf/payment', [TeamController::class, 'uploadPaymentCtf'])->name('ctf.upload.payment');
    Route::post('/upload/ctf/approval-letter', [TeamController::class, 'uploadApprovalLetterCtf'])->name('ctf.upload.approval_letter');
    Route::post('/upload/ctf/follow-story-twibbon', [TeamController::class, 'uploadFollowStoryTwibbonCtf'])->name('ctf.upload.follow_story_twibbon');
    Route::post('/upload/ctf/project', [TeamController::class, 'uploadProjectCtf'])->name('ctf.upload.project');
});


require __DIR__ . '/auth.php';
