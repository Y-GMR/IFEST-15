<?php

use App\Exports\WdcExport;
use App\Models\Team;
use App\Models\User;
use App\Models\Workshop;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('all public pages render cleanly without errors', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/',
    '/muc',
    '/wdc',
    '/workshop',
    '/sponsorship',
    '/gallery',
    '/about-us',
    '/merch',
    '/login',
    '/register',
    '/forgot-password',
]);

test('uploaded team documents are stored privately and protected from IDOR', function () {
    Storage::fake('local');
    Storage::fake('public');

    // Keep registration window open during test regardless of calendar date
    config(['events.wdc.start' => now()->subDay(), 'events.wdc.end' => now()->addDay()]);

    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $admin = User::factory()->create();
    $admin->role = User::ROLE_ADMIN;
    $admin->save();

    $team = Team::create([
        'name' => 'Tim Alpha',
        'institution' => 'UAJY',
        'competition' => 'wdc',
        'user_id' => $owner->id,
    ]);

    $pdf = UploadedFile::fake()->create('ktm_alpha.pdf', 100, 'application/pdf');

    $this->actingAs($owner)
        ->post(route('wdc.upload.ktm'), ['file' => $pdf])
        ->assertRedirect();

    $team->refresh();
    expect($team->ktm)->not->toBeNull();
    Storage::disk('local')->assertExists($team->ktm);
    Storage::disk('public')->assertMissing($team->ktm);

    $filename = basename($team->ktm);

    // Owner and Admin can access the private document
    $this->actingAs($owner)->get(route('files.show', $filename))->assertOk();
    $this->actingAs($admin)->get(route('files.show', $filename))->assertOk();

    // Another authenticated participant is strictly blocked (IDOR prevented)
    $this->actingAs($otherUser)->get(route('files.show', $filename))->assertForbidden();

    // Missing file returns 404
    $this->actingAs($admin)->get(route('files.show', 'nonexistent_file.pdf'))->assertNotFound();
});

test('role cannot be mass assigned and non-admins are blocked from admin routes', function () {
    $attacker = User::create([
        'name' => 'Attacker',
        'email' => 'attacker@example.com',
        'password' => 'Password123!',
        'role' => User::ROLE_ADMIN,
    ]);

    expect($attacker->isAdmin())->toBeFalse();

    $this->actingAs($attacker)->get(route('admin.overview'))->assertForbidden();

    $admin = User::factory()->create();
    $admin->role = User::ROLE_ADMIN;
    $admin->save();

    $this->actingAs($admin)->get(route('admin.overview'))->assertOk();
});

test('admin null-id routes return 404 or error instead of 500', function () {
    $admin = User::factory()->create();
    $admin->role = User::ROLE_ADMIN;
    $admin->save();

    $this->actingAs($admin)->get(route('admin.team.edit.index', 999999))->assertNotFound();
    $this->actingAs($admin)->get(route('admin.workshop.edit.index', 999999))->assertNotFound();
    $this->actingAs($admin)->patch(route('admin.team.edit.updateTeam', 999999), [
        'institution' => 'UAJY',
        'address' => 'Yogyakarta',
    ])->assertNotFound();
});

test('excel export neutralizes formula injection and links via protected files route', function () {
    $owner = User::factory()->create(['email' => 'team@example.com']);
    $team = Team::create([
        'name' => '=CMD|"/C calc"!A0',
        'institution' => '+SUM(1,2)',
        'competition' => 'wdc',
        'user_id' => $owner->id,
        'ktm' => 'docs/wdc/ktm/test_ktm.pdf',
        'link_proj' => 'javascript:alert(1)',
        'link_deploy' => 'https://example.com',
    ]);
    $team->members()->create(['name' => '@malicious']);

    $rows = (new WdcExport())->collection();
    $firstRow = $rows->first();

    expect($firstRow[1])->toBe("'=CMD|\"/C calc\"!A0");
    expect($firstRow[2])->toBe("'+SUM(1,2)");
    expect($firstRow[3])->toBe("'@malicious");
    expect($firstRow[8])->toContain('/files/test_ktm.pdf');
    expect($firstRow[15])->toBe('javascript:alert(1)');
    expect($firstRow[16])->toStartWith('=HYPERLINK("https://example.com"');
});

test('admin overview, team management, workshop, and account routes render cleanly', function () {
    $admin = User::factory()->create();
    $admin->role = User::ROLE_ADMIN;
    $admin->save();

    $user = User::factory()->create();
    Workshop::create([
        'user_id' => $user->id,
        'institution' => 'UAJY',
        'phone' => '08123456789',
        'gender' => 'pria',
        'birth_date' => '2004-05-01',
    ]);

    $team = Team::create([
        'name' => 'Demo Team',
        'institution' => 'UAJY',
        'competition' => 'wdc',
        'user_id' => $user->id,
    ]);
    $team->members()->create([
        'name' => $user->name,
        'phone' => '08123456789',
        'gender' => 'pria',
        'birth_date' => '2004-05-01',
    ]);

    $this->actingAs($user)->get(route('dashboard'))->assertOk();
    $this->actingAs($user)->get(route('akun.edit'))->assertOk();

    $this->actingAs($admin)->get(route('admin.overview'))->assertOk();
    $this->actingAs($admin)->get(route('admin.workshop'))->assertOk();
    $this->actingAs($admin)->get(route('admin.wdc'))->assertOk();
    $this->actingAs($admin)->get(route('admin.muc'))->assertOk();
    $this->actingAs($admin)->get(route('admin.merch'))->assertOk();
    $this->actingAs($admin)->get(route('admin.team.edit.index', $team->id))->assertOk();
});
