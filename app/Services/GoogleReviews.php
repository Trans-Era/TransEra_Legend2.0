<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Récupère les avis Google de l'entreprise via l'API Places (New).
 *
 * - L'appel se fait côté serveur : la clé d'API n'est jamais envoyée au navigateur.
 * - Le résultat est mis en cache (config services.google_places.cache_minutes) pour
 *   limiter les appels payants et ne pas ralentir la page.
 * - En cas d'erreur (clé absente, quota, réseau, fiche suspendue…), on renvoie null
 *   et la section n'est simplement pas affichée : la page ne casse jamais.
 */
class GoogleReviews
{
    public const CACHE_KEY = 'google_places_reviews';


    private const ENDPOINT = 'https://places.googleapis.com/v1/places/';

    private const FIELDS = 'displayName,rating,userRatingCount,googleMapsUri,reviews';

    /**
     * @return array{name: ?string, rating: ?float, count: int, url: ?string, reviews: array<int, array<string, mixed>>}|null
     */
    public function get(): ?array
    {
        $key = config('services.google_places.key');
        $placeId = config('services.google_places.place_id');

        if (blank($key) || blank($placeId)) {
            return null;
        }

        $cached = Cache::get(self::CACHE_KEY);
        if ($cached !== null) {
            return $cached ?: null; // [] = échec récent mis en cache
        }

        $data = $this->fetch($key, $placeId);

        // Succès : cache normal. Échec : cache court pour ne pas réessayer à chaque visite.
        $minutes = $data ? (int) config('services.google_places.cache_minutes', 180) : 15;
        Cache::put(self::CACHE_KEY, $data ?? [], now()->addMinutes($minutes));

        return $data;
    }

    private function fetch(string $key, string $placeId): ?array
    {
        try {
            // IPv4 forcé : la clé est restreinte par adresses IPv4, or une connexion
            // IPv6 (adresse changeante chez les FAI) serait refusée par Google (403).
            $response = Http::timeout(5)
                ->withOptions(['force_ip_resolve' => 'v4'])
                ->withHeaders([
                    'X-Goog-Api-Key' => $key,
                    'X-Goog-FieldMask' => self::FIELDS,
                ])
                ->get(self::ENDPOINT.rawurlencode($placeId), [
                    'languageCode' => config('services.google_places.language', 'fr'),
                ]);
        } catch (Throwable $e) {
            Log::warning('Avis Google : appel impossible.', ['error' => $e->getMessage()]);

            return null;
        }

        if (! $response->successful()) {
            Log::warning('Avis Google : réponse en erreur.', [
                'status' => $response->status(),
                'error' => $response->json('error.message'),
            ]);

            return null;
        }

        $reviews = collect($response->json('reviews', []))
            ->map(fn (array $review) => [
                'author' => data_get($review, 'authorAttribution.displayName', 'Client Google'),
                'author_url' => $this->safeUrl(data_get($review, 'authorAttribution.uri')),
                'photo' => $this->safeUrl(data_get($review, 'authorAttribution.photoUri')),
                'rating' => (int) data_get($review, 'rating', 0),
                'text' => trim((string) (data_get($review, 'text.text') ?? data_get($review, 'originalText.text', ''))),
                'when' => data_get($review, 'relativePublishTimeDescription'),
                'url' => $this->safeUrl(data_get($review, 'googleMapsUri')),
            ])
            ->filter(fn (array $review) => $review['text'] !== '' && $review['rating'] > 0)
            ->values()
            ->all();

        if ($reviews === []) {
            return null;
        }

        return [
            'name' => $response->json('displayName.text'),
            'rating' => $response->json('rating') !== null ? round((float) $response->json('rating'), 1) : null,
            'count' => (int) $response->json('userRatingCount', 0),
            'url' => $this->safeUrl($response->json('googleMapsUri')),
            'reviews' => $reviews,
        ];
    }

    /**
     * N'accepte que des liens https (évite tout "javascript:" ou contenu inattendu dans un href).
     */
    private function safeUrl(?string $url): ?string
    {
        return is_string($url) && str_starts_with($url, 'https://') ? $url : null;
    }
}
