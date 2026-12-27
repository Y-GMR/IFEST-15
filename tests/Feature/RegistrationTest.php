<?php

use App\Models\Sandbox;
use App\Models\Team;
use App\Models\User;

beforeEach(function () {
    foreach (['ctf', 'sandbox'] as $event) {
        config(["events.$event.start" => now()->subDay(), "events.$event.end" => now()->addDay()]);
    }
});

test('sandbox requires a high school grade on registration and edit', function () {
    $user = User::factory()->create();
    $data = ['institution' => 'SMA Contoh', 'phone' => '0812345678', 'gender' => 'pria', 'birth_date' => '2009-03-10'];
    $this->actingAs($user)->post('/sandbox', $data)->assertSessionHasErrors('grade');
    $this->post('/sandbox', $data + ['grade' => 10])->assertSessionHasNoErrors();
    $this->get('/dashboard')->assertOk()
        ->assertSee('Asal Sekolah')
        ->assertDontSee('sandbox/upload')
        ->assertDontSee('Bukti Upload Twibbon')
        ->assertDontSee('Bukti Follow & Upload Story', false);
    $this->patch('/sandbox', $data + ['grade' => 9])->assertSessionHasErrors('grade');
    $this->patch('/sandbox', $data + ['grade' => 11])->assertSessionHasNoErrors();
    $entry = Sandbox::sole();
    expect($entry->grade)->toBe(11);
    foreach (['/upload/sandbox/ktm', '/upload/sandbox/payment', '/upload/sandbox/twibbon', '/upload/sandbox/follow-story'] as $removed) {
        $this->post($removed)->assertNotFound();
    }
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $this->actingAs($admin)->get(route('admin.sandbox.edit.index', $entry))->assertOk()
        ->assertSee('Kelas')
        ->assertDontSee('admin/upload/sandbox');
    $this->get(route('admin.sandbox'))->assertOk()
        ->assertDontSee('Kartu Pelajar')
        ->assertDontSee('Twibbon');
    $this->patch(route('admin.sandbox.updatePersonal', $entry), $data + ['grade' => 12])->assertSessionHasNoErrors();
    expect($entry->refresh()->grade)->toBe(12);
    expect((new \App\Exports\SandboxesExport)->headings())->not->toContain('Kartu Pelajar', 'Pembayaran', 'Twibbon', 'Follow & Upload Story');
});

test('CTF counts the leader and two members and rejects a fourth person', function () {
    $owner = User::factory()->create();
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
    $this->actingAs($owner)->post('/team', ['name' => 'Tim IFEST', 'institution' => 'SMA Contoh', 'competition' => 'ctf'])->assertSessionHasNoErrors();
    $team = Team::sole();
    $status = route('admin.team.updateStatus', $team);
    $this->actingAs($admin)->patch($status, ['status' => 'verified'])->assertSessionHasNoErrors();
    expect($team->refresh()->status)->toBe('verified');
    $data = ['team_id' => $team->id, 'phone' => '0812345678', 'gender' => 'pria', 'birth_date' => '2009-03-10'];
    $this->actingAs($owner)->post(route('ctf.team.addMember'), $data + ['name' => 'A'])->assertSessionHasNoErrors();
    $this->actingAs($admin)->patch($status, ['status' => 'verified'])->assertSessionHasNoErrors();
    $this->actingAs($owner)->post(route('ctf.team.addMember'), $data + ['name' => 'B'])->assertSessionHasNoErrors();
    $this->post(route('ctf.team.addMember'), $data + ['name' => 'C'])->assertSessionHasErrors('error');
    $this->get('/dashboard')->assertOk()->assertSee('3/3')->assertDontSee('Proyek [Karya]');
    $this->actingAs($admin)->post(route('admin.team.edit.addMember'), $data + ['name' => 'D'])->assertSessionHasErrors('error');
    $this->patch($status, ['status' => 'verified'])->assertSessionHasNoErrors();
    $this->get(route('admin.team.edit.index', $team))->assertOk();
    expect($team->members()->count())->toBe(3);
    expect($team->refresh()->status)->toBe('verified');
});

test('CTF shows the JCS link only when configured with HTTPS', function () {
    config(['ifest.jcs_url' => null]);
    $this->get('/ctf')->assertOk()->assertSee('XX:XX:XX')->assertSee('Tautan platform JCS');
    config(['ifest.jcs_url' => 'https://example.org/ctf']);
    $this->get('/ctf')->assertOk()->assertSee('href="https://example.org/ctf"', false);
});
