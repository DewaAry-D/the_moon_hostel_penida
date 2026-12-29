<?php

namespace App\Support;

class HostelStructuredData
{
    /**
     * Build Schema.org JSON-LD payload for WebSite to reinforce Google Site Name display.
     *
     * @param  array<string, mixed>  $hostelConfig
     * @return array<string, mixed>
     */
    public function websiteSchema(array $hostelConfig): array
    {
        $siteUrl = rtrim(url('/'), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $siteUrl.'/#website',
            'name' => (string) ($hostelConfig['site_name'] ?? 'The Moon Hostel Penida'),
            'alternateName' => (string) ($hostelConfig['name'] ?? 'The Moon Hostel'),
            'url' => $siteUrl,
        ];
    }

    /**
     * Build Schema.org JSON-LD payload for Hostel/LodgingBusiness, AggregateRating, and Reviews.
     *
     * @param  array<string, mixed>  $hostelConfig
     * @param  array<int, array<string, mixed>>  $facilities
     * @param  array<int, array<string, mixed>>  $reviews
     * @return array<string, mixed>
     */
    public function lodgingSchema(string $locale, array $hostelConfig, array $facilities, array $reviews): array
    {
        $canonicalUrl = route('home', ['locale' => $locale]);
        $links = $hostelConfig['links'] ?? [];
        $coordinates = $hostelConfig['coordinates'] ?? [];
        $rating = $hostelConfig['rating'] ?? [];

        $amenities = collect($facilities)
            ->map(static fn (array $facility): array => [
                '@type' => 'LocationFeatureSpecification',
                'name' => (string) ($facility['schema_name'] ?? $facility['title'] ?? ''),
                'value' => true,
            ])
            ->push([
                '@type' => 'LocationFeatureSpecification',
                'name' => 'Rooftop Lounge',
                'value' => true,
            ])
            ->values()
            ->all();

        $reviewSchemas = collect($reviews)
            ->map(static function (array $review): array {
                $item = [
                    '@type' => 'Review',
                    'author' => [
                        '@type' => 'Person',
                        'name' => (string) ($review['author'] ?? ''),
                    ],
                    'reviewRating' => [
                        '@type' => 'Rating',
                        'ratingValue' => $review['raw_score'] ?? $review['rating'] ?? 5,
                        'bestRating' => $review['best_rating'] ?? 5,
                        'worstRating' => 1,
                    ],
                    'reviewBody' => (string) ($review['quote'] ?? ''),
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => (string) ($review['platform'] ?? ''),
                    ],
                ];

                if (! empty($review['date_published'])) {
                    $item['datePublished'] = (string) $review['date_published'];
                }

                return $item;
            })
            ->values()
            ->all();

        $sameAs = array_values(array_filter([
            $links['instagram'] ?? null,
            $links['booking_com'] ?? null,
            $links['hostelworld'] ?? null,
            $links['google_maps'] ?? null,
        ]));

        return [
            '@context' => 'https://schema.org',
            '@type' => ['Hostel', 'LodgingBusiness', 'LocalBusiness'],
            '@id' => $canonicalUrl.'#hostel',
            'name' => (string) ($hostelConfig['name'] ?? 'The Moon Hostel').' Penida',
            'description' => __('seo.description', [], $locale),
            'url' => $canonicalUrl,
            'image' => asset(ltrim((string) ($hostelConfig['og_image'] ?? '/images/og-cover.webp'), '/')),
            'telephone' => (string) ($hostelConfig['telephone'] ?? '+62 813-3869-1329'),
            'email' => (string) ($hostelConfig['email'] ?? 'themoonhostelpenida@gmail.com'),
            'priceRange' => (string) ($hostelConfig['price_range'] ?? '$'),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Nusa Indah, Jl. Raya Batununggul',
                'addressLocality' => 'Nusa Penida',
                'addressRegion' => 'Bali',
                'postalCode' => '80771',
                'addressCountry' => 'ID',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => (float) ($coordinates['lat'] ?? -8.6745339),
                'longitude' => (float) ($coordinates['lng'] ?? 115.5627878),
            ],
            'amenityFeature' => $amenities,
            'sameAs' => $sameAs,
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => (float) ($rating['value'] ?? 4.8),
                'reviewCount' => (int) ($rating['count'] ?? 311),
                'bestRating' => (int) ($rating['best'] ?? 5),
                'worstRating' => (int) ($rating['worst'] ?? 1),
            ],
            'review' => $reviewSchemas,
        ];
    }

    /**
     * Build Schema.org JSON-LD payload for FAQPage synchronized with rendered FAQ entries.
     *
     * @param  array<int, array<string, string>>  $faqs
     * @return array<string, mixed>
     */
    public function faqSchema(array $faqs): array
    {
        $entities = collect($faqs)
            ->map(static fn (array $faq): array => [
                '@type' => 'Question',
                'name' => (string) ($faq['question'] ?? ''),
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => (string) ($faq['answer'] ?? ''),
                ],
            ])
            ->values()
            ->all();

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }
}
