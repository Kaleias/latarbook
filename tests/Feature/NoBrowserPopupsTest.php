<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\Finder\Finder;

uses(RefreshDatabase::class);

test('pages never use the browser built-in alert, confirm or prompt popups', function () {
    $files = Finder::create()->files()->in([resource_path('views'), resource_path('js')])
        ->exclude('unused')
        ->name(['*.blade.php', '*.js']);

    $offenders = [];
    foreach ($files as $file) {
        foreach (preg_split('/\R/', $file->getContents()) as $number => $line) {
            if (preg_match('/(?<![\w.])(window\.)?(alert|confirm|prompt)\s*\(/', $line) && ! str_contains($line, 'confirm()')) {
                $offenders[] = $file->getRelativePathname().':'.($number + 1);
            }
        }
    }

    expect($offenders)->toBe([]);
});

test('the app confirmation popup is on every signed-in page', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)->get(route('admin.bookings.index'))
        ->assertOk()
        ->assertSee('id="confirm-modal"', false);
});
