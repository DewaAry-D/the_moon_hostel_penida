<?php

namespace App\Support;

class HostelMarkdownRenderer
{
    /**
     * Render a clean, structured Markdown representation of the localized hostel page.
     *
     * @param  array<string, mixed>  $hostelConfig
     * @param  array<string, mixed>  $hostelContent
     * @param  array<int, array<string, mixed>>  $reviews
     */
    public function render(string $locale, array $hostelConfig, array $hostelContent, array $reviews): string
    {
        $canonicalUrl = route('home', ['locale' => $locale]);
        $links = $hostelConfig['links'] ?? [];
        $coordinates = $hostelConfig['coordinates'] ?? [];
        $rating = $hostelConfig['rating'] ?? [];
        $telephone = (string) ($hostelConfig['telephone'] ?? '+62 813-3869-1329');
        $telHref = 'tel:'.preg_replace('/[^+\d]/', '', $telephone);
        $email = (string) ($hostelConfig['email'] ?? 'themoonhostelpenida@gmail.com');
        $whatsappBase = strtok((string) ($links['whatsapp'] ?? 'https://wa.me/6281338691329'), '?');

        $lines = [
            '# '.($hostelConfig['name'] ?? 'The Moon Hostel').' '.($hostelConfig['tagline'] ?? 'Nusa Penida'),
            '',
            '> '.(string) __('seo.description', [], $locale),
            '',
            '- **Canonical URL:** '.$canonicalUrl,
            '- **Languages:** [English]('.route('home', ['locale' => 'en']).') | [Bahasa Indonesia]('.route('home', ['locale' => 'id']).')',
            '- **Editorial Mention:** ['.(string) __('hero.editorial_mention', [], $locale).']('.(string) ($links['broke_backpacker'] ?? '').')',
            '- **Price Range:** '.(string) ($hostelConfig['price_range'] ?? '$'),
            '',
            '## '.(string) __('about.eyebrow', [], $locale).' — '.(string) __('about.title', [], $locale),
            '',
            (string) __('about.paragraph_1', [], $locale),
            '',
            (string) __('about.paragraph_2', [], $locale),
            '',
            '## '.(string) __('facilities.eyebrow', [], $locale).' — '.(string) __('facilities.title', [], $locale),
            '',
            (string) __('facilities.subtitle', [], $locale),
            '',
        ];

        foreach ($hostelContent['facilities'] ?? [] as $facility) {
            $title = (string) ($facility['title'] ?? '');
            $description = (string) ($facility['description'] ?? '');
            $lines[] = "- **{$title}:** {$description}";
        }

        $lines[] = '';
        $lines[] = '## '.(string) __('rooftop.eyebrow', [], $locale).' — '.(string) __('rooftop.title', [], $locale);
        $lines[] = '';
        $lines[] = (string) __('rooftop.body', [], $locale);
        $lines[] = '';
        $lines[] = '## '.(string) __('location.eyebrow', [], $locale).' — '.(string) __('location.title', [], $locale);
        $lines[] = '';
        $lines[] = (string) __('location.subtitle', [], $locale);
        $lines[] = '';
        $lines[] = '- **'.(string) __('location.address_label', [], $locale).':** '.(string) ($hostelConfig['address'] ?? '');
        $lines[] = '- **Coordinates:** '.(string) ($coordinates['lat'] ?? -8.6745339).', '.(string) ($coordinates['lng'] ?? 115.5627878);
        $lines[] = '- **Google Maps:** ['.(string) __('location.maps_cta', [], $locale).']('.(string) ($links['google_maps'] ?? '').')';

        foreach ($hostelContent['nearby'] ?? [] as $place) {
            $name = (string) ($place['name'] ?? '');
            $distance = (string) ($place['distance'] ?? '');
            $lines[] = "- **{$name}:** {$distance}";
        }

        $lines[] = '';
        $lines[] = '## '.(string) __('reviews.eyebrow', [], $locale).' — '.(string) __('reviews.title', [], $locale);
        $lines[] = '';
        $lines[] = '- **Aggregate Rating:** '.(string) ($rating['value'] ?? 4.8).' / '.(string) ($rating['best'] ?? 5).' ('.(string) ($rating['count'] ?? 311).' '.(string) __('reviews.summary', [], $locale).')';

        foreach ($hostelContent['platform_ratings'] ?? [] as $platformRating) {
            $platform = (string) ($platformRating['name'] ?? '');
            $score = (string) ($platformRating['score'] ?? '');
            $lines[] = "- **{$platform}:** {$score}";
        }

        $lines[] = '';

        foreach ($reviews as $review) {
            $author = (string) ($review['author'] ?? '');
            $country = (string) ($review['country'] ?? '');
            $platform = (string) ($review['platform'] ?? '');
            $rawScore = (string) ($review['raw_score'] ?? $review['rating'] ?? 5);
            $bestRating = (string) ($review['best_rating'] ?? 5);
            $quote = (string) ($review['quote'] ?? '');
            $lines[] = "- **{$author}** ({$country} · {$platform} {$rawScore}/{$bestRating}): \"{$quote}\"";
        }

        $lines[] = '';
        $lines[] = '## '.(string) __('faq.eyebrow', [], $locale).' — '.(string) __('faq.title', [], $locale);
        $lines[] = '';

        foreach ($hostelContent['faqs'] ?? [] as $faq) {
            $question = (string) ($faq['question'] ?? '');
            $answer = (string) ($faq['answer'] ?? '');
            $lines[] = "### {$question}";
            $lines[] = $answer;
            $lines[] = '';
        }

        $lines[] = '## '.(string) __('reservation.eyebrow', [], $locale).' — '.(string) __('reservation.title', [], $locale);
        $lines[] = '';
        $lines[] = (string) __('reservation.subtitle', [], $locale);
        $lines[] = '';
        $lines[] = '- **'.(string) __('reservation.whatsapp.title', [], $locale).":** [{$whatsappBase}]({$whatsappBase}) — ".(string) __('reservation.whatsapp.description', [], $locale);
        $lines[] = '- **'.(string) __('reservation.booking.title', [], $locale).':** ['.($links['booking_com'] ?? '').']('.($links['booking_com'] ?? '').') — '.(string) __('reservation.booking.description', [], $locale);
        $lines[] = '- **'.(string) __('reservation.hostelworld.title', [], $locale).':** ['.($links['hostelworld'] ?? '').']('.($links['hostelworld'] ?? '').') — '.(string) __('reservation.hostelworld.description', [], $locale);
        $lines[] = '';
        $lines[] = '## '.(string) __('footer.info', [], $locale).' & '.(string) __('footer.legal', [], $locale);
        $lines[] = '';
        $lines[] = '- **'.(string) __('footer.hours_label', [], $locale).':** '.(string) ($hostelConfig['reception_hours'] ?? '07:00 – 22:00 WITA');
        $lines[] = "- **Telephone:** [{$telephone}]({$telHref})";
        $lines[] = "- **Email:** [{$email}](mailto:{$email})";
        $lines[] = '- **Instagram:** [@themoonhostelpenida]('.(string) ($links['instagram'] ?? '').')';
        $lines[] = '- **'.(string) __('footer.about', [], $locale).':** ['.route('about', ['locale' => $locale]).']('.route('about', ['locale' => $locale]).')';
        $lines[] = '- **'.(string) __('footer.contact', [], $locale).':** ['.route('contact', ['locale' => $locale]).']('.route('contact', ['locale' => $locale]).')';
        $lines[] = '- **'.(string) __('footer.terms', [], $locale).':** ['.route('terms', ['locale' => $locale]).']('.route('terms', ['locale' => $locale]).')';
        $lines[] = '- **'.(string) __('footer.privacy', [], $locale).':** ['.route('privacy', ['locale' => $locale]).']('.route('privacy', ['locale' => $locale]).')';
        $lines[] = '';

        return implode("\n", $lines);
    }
}
