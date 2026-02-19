<?php

use App\Enums\ReleaseStatus;
use App\Models\Release;
use App\Models\ReleaseTranslation;
use App\Events\ReleaseSaved;
use Illuminate\Support\Facades\Event;

it('can create a release', function () {
    $release = Release::factory()->create([
        'version' => 'v1.0.0',
        'status' => ReleaseStatus::PUBLISHED,
    ]);

    expect($release->version)->toBe('v1.0.0')
        ->and($release->status)->toBe(ReleaseStatus::PUBLISHED);

    $this->assertDatabaseHas('releases', [
        'version' => 'v1.0.0',
        'status' => ReleaseStatus::PUBLISHED,
    ]);
});

it('can create release translations', function () {
    $release = Release::factory()->create();
    $translation = ReleaseTranslation::factory()->create([
        'release_id' => $release->id,
        'locale' => 'en',
        'title' => 'Release 1.0',
        'content' => 'Content here',
    ]);

    expect($release->translations)->toHaveCount(1)
        ->and($release->translations->first()->title)->toBe('Release 1.0');
});

it('prevent duplicate translations for the same release and locale', function () {
    $release = Release::factory()->create();
    ReleaseTranslation::factory()->create([
        'release_id' => $release->id,
        'locale' => 'en',
    ]);

    expect(fn() => ReleaseTranslation::factory()->create([
        'release_id' => $release->id,
        'locale' => 'en',
    ]))->toThrow(\Illuminate\Database\QueryException::class);
});

it('correctly retrieves a translation by locale', function () {
    $release = Release::factory()->create();
    ReleaseTranslation::factory()->create([
        'release_id' => $release->id,
        'locale' => 'fr',
        'title' => 'Version Française',
    ]);

    // Create English as well to ensure it picks specific one
    ReleaseTranslation::factory()->create([
        'release_id' => $release->id,
        'locale' => 'en',
        'title' => 'English Version',
    ]);

    $translation = $release->getTranslation('fr');
    expect($translation->title)->toBe('Version Française');
});

it('falls back to english translation if requested locale is missing', function () {
    $release = Release::factory()->create();
    ReleaseTranslation::factory()->create([
        'release_id' => $release->id,
        'locale' => 'en',
        'title' => 'English Fallback',
    ]);

    $translation = $release->getTranslation('es');
    expect($translation->title)->toBe('English Fallback');
});

it('returns null if neither requested locale nor english translation exists', function () {
    $release = Release::factory()->create();
    ReleaseTranslation::factory()->create([
        'release_id' => $release->id,
        'locale' => 'fr',
        'title' => 'French Only',
    ]);

    $translation = $release->getTranslation('es');
    // Spec says "If it doesn't exist, it must fallback to the 'en' (English) locale."
    // It implies if 'en' is missing, it might return null (based on nullable return type) 
    // or arguably just null. Our implementation returns null if 'en' is also missing.
    expect($translation)->toBeNull();
});

it('dispatches ReleaseSaved event on save', function () {
    Event::fake();

    $release = Release::factory()->create();

    Event::assertDispatched(ReleaseSaved::class, function ($event) use ($release) {
        return $event->release->id === $release->id;
    });
});
