<?php

namespace Tests\Feature;

use App\Services\GoogleReviews;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleReviewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google_places.key' => 'test-key',
            'services.google_places.place_id' => 'ChIJtest',
            'services.google_places.cache_minutes' => 180,
        ]);
        Cache::flush();
    }

    private function fakeGoogle(array $reviews, int $status = 200): void
    {
        Http::fake([
            'places.googleapis.com/*' => Http::response($status === 200 ? [
                'displayName' => ['text' => 'Trans Era Legend'],
                'rating' => 4.84,
                'userRatingCount' => 37,
                'googleMapsUri' => 'https://maps.google.com/?cid=123',
                'reviews' => $reviews,
            ] : ['error' => ['message' => 'API key not valid']], $status),
        ]);
    }

    private function review(array $overrides = []): array
    {
        return array_replace_recursive([
            'rating' => 5,
            'text' => ['text' => 'Super expérience avec la Mustang !'],
            'relativePublishTimeDescription' => 'il y a 2 mois',
            'authorAttribution' => [
                'displayName' => 'Marie D.',
                'uri' => 'https://www.google.com/maps/contrib/1',
                'photoUri' => 'https://lh3.googleusercontent.com/a/photo',
            ],
            'googleMapsUri' => 'https://www.google.com/maps/reviews/1',
        ], $overrides);
    }

    public function test_reviews_are_fetched_and_normalised(): void
    {
        $this->fakeGoogle([$this->review()]);

        $data = app(GoogleReviews::class)->get();

        $this->assertSame(4.8, $data['rating']);
        $this->assertSame(37, $data['count']);
        $this->assertSame('Marie D.', $data['reviews'][0]['author']);
        $this->assertSame(5, $data['reviews'][0]['rating']);
        $this->assertSame('Super expérience avec la Mustang !', $data['reviews'][0]['text']);

        Http::assertSent(fn ($request) => $request->hasHeader('X-Goog-Api-Key', 'test-key')
            && $request->hasHeader('X-Goog-FieldMask')
            && str_contains($request->url(), 'places/ChIJtest')
            && str_contains($request->url(), 'languageCode=fr'));
    }

    public function test_result_is_cached(): void
    {
        $this->fakeGoogle([$this->review()]);

        app(GoogleReviews::class)->get();
        app(GoogleReviews::class)->get();
        app(GoogleReviews::class)->get();

        Http::assertSentCount(1);
    }

    public function test_nothing_is_called_without_configuration(): void
    {
        config(['services.google_places.key' => null]);
        Http::fake();

        $this->assertNull(app(GoogleReviews::class)->get());
        Http::assertNothingSent();
    }

    public function test_google_errors_never_break_the_page_and_are_not_retried_on_every_visit(): void
    {
        $this->fakeGoogle([], 403);

        $this->assertNull(app(GoogleReviews::class)->get());
        $this->assertNull(app(GoogleReviews::class)->get());
        Http::assertSentCount(1);

        $this->get('/')->assertOk()->assertDontSee('Ils nous ont fait confiance');
    }

    public function test_network_failure_is_handled(): void
    {
        Http::fake(fn () => throw new \Illuminate\Http\Client\ConnectionException('timeout'));

        $this->assertNull(app(GoogleReviews::class)->get());
        $this->get('/')->assertOk();
    }

    public function test_reviews_without_text_are_skipped_and_unsafe_links_are_dropped(): void
    {
        $this->fakeGoogle([
            $this->review(['text' => ['text' => '   ']]),
            $this->review(['authorAttribution' => ['uri' => 'javascript:alert(1)', 'photoUri' => 'http://insecure.test/p.jpg']]),
        ]);

        $reviews = app(GoogleReviews::class)->get()['reviews'];

        $this->assertCount(1, $reviews);
        $this->assertNull($reviews[0]['author_url']);
        $this->assertNull($reviews[0]['photo']);
    }

    public function test_home_page_shows_the_carousel_and_escapes_review_content(): void
    {
        $this->fakeGoogle([
            $this->review(),
            $this->review(['text' => ['text' => '<script>alert("xss")</script> Top !'], 'authorAttribution' => ['displayName' => 'Paul']]),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Ils nous ont fait confiance')
            ->assertSee('Marie D.')
            ->assertSee('4,8')
            ->assertSee('37 avis sur', false)
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    }

    public function test_home_page_hides_the_section_when_there_are_no_reviews(): void
    {
        $this->fakeGoogle([]);

        $this->get('/')->assertOk()->assertDontSee('Ils nous ont fait confiance');
    }
}
