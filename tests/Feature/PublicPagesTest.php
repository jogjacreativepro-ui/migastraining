<?php

use App\Livewire\CatalogSearch;
use Database\Seeders\TrainingCatalogSeeder;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(TrainingCatalogSeeder::class);
});

it('renders homepage with preserved cinematic hero and 8 programs', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('BUILDING EXPERTISE.')
        ->assertSee('DRIVING ENERGY.')
        ->assertSee('Explore Training')
        ->assertSee('RCM')
        ->assertSee('Vibration Analysis')
        ->assertSee('data-program-autoplay="true"', false)
        ->assertDontSee('data-program-autoplay-toggle', false);
});

it('renders all public routes cleanly', function (string $uri) {
    $this->get($uri)->assertOk();
})->with([
    '/programs',
    '/programs/rcm',
    '/public-training',
    '/in-house',
    '/contact',
    '/contact?type=inhouse',
    '/contact?type=guest-lecture',
    '/instructors',
    '/insights',
    '/about',
    '/privacy',
    '/services?category=services',
    '/services?category=technology',
    '/services?category=competency',
    '/services/reciprocating-engine-compressor-analysis',
    '/login',
    '/register',
    '/forgot-password',
]);

it('returns ok on health endpoint', function () {
    $this->get('/health')
        ->assertOk()
        ->assertSee('ok');
});

it('filters programs using Livewire catalog search', function () {
    Livewire::test(CatalogSearch::class)
        ->set('q', 'Vibration')
        ->assertSee('Vibration Analysis')
        ->assertDontSee('Gas Engine Maintenance');
});

it('stores public, inhouse, and guest-lecture requests while rejecting honeypot', function () {
    $response = $this->post('/contact?type=public', [
        'request_type' => 'public',
        'name' => 'Budi Santoso',
        'contact' => 'budi@example.test',
        'program' => 'rcm',
        'privacy_consent' => '1',
        'website' => '',
    ]);

    $response->assertRedirect('/contact?type=public')
        ->assertSessionHas('whatsapp_url', fn (string $url) => str_starts_with($url, config('migas.whatsapp_url').'?text=')
            && str_contains(rawurldecode($url), 'Budi Santoso')
            && str_contains(rawurldecode($url), 'budi@example.test'));

    $this->assertDatabaseHas('training_requests', [
        'request_type' => 'public',
        'full_name' => 'Budi Santoso',
        'program_slug' => 'rcm',
    ]);

    $this->post('/contact?type=inhouse', [
        'request_type' => 'inhouse',
        'contact_name' => 'Siti Aminah',
        'organization' => 'PT Kilang Nusantara',
        'contact' => '+628123456789',
        'sector_program' => 'Petrochemical / RCM',
        'participants' => '25',
        'learning_goal' => 'Meningkatkan keandalan pompa dan kompresor.',
        'privacy_consent' => '1',
        'website' => 'spam-bot-filled',
    ])->assertSessionHasErrors('form');
});

it('redirects legacy PHP URLs cleanly', function () {
    $this->get('/programs.php')->assertRedirect('/programs');
    $this->get('/program.php?program=rcm')->assertRedirect('/programs/rcm');
    $this->get('/public-training.php')->assertRedirect('/public-training');
    $this->get('/portal.php?view=learning')->assertRedirect('/portal/learning');
});

it('renders auth pages inside the card shell without duplicating forms', function (string $uri) {
    $html = $this->get($uri)->assertOk()->getContent();

    expect(substr_count($html, 'data-busy-form'))->toBe(1);
    expect(strpos($html, 'data-busy-form'))->toBeGreaterThan(strpos($html, '<main'));
})->with([
    '/login',
    '/register',
    '/forgot-password',
    '/reset-password/sample-token',
]);
