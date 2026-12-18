<?php

namespace App\View\Components\Home;

use App\Services\GoogleReviews as GoogleReviewsService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class GoogleReviews extends Component
{
    /**
     * @var array{name: ?string, rating: ?float, count: int, url: ?string, reviews: array<int, array<string, mixed>>}|null
     */
    public ?array $google;

    public function __construct(GoogleReviewsService $service)
    {
        $this->google = $service->get();
    }

    /**
     * Pas d'avis (clé absente, erreur Google, aucun avis) : la section disparaît.
     */
    public function shouldRender(): bool
    {
        return ! empty($this->google['reviews']);
    }

    public function render(): View|Closure|string
    {
        return view('components.home.google-reviews');
    }
}
