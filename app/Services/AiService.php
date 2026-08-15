<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Rule-based AI helpers (no external API required).
 * Swap internals for OpenAI/Claude when API keys are configured.
 */
class AiService
{
    public function recommendPackages(array $preferences): array
    {
        $packageModel = new \App\Models\Package();
        $filters = [];

        if (!empty($preferences['budget_max'])) {
            $filters['max_price'] = $preferences['budget_max'];
        }
        if (!empty($preferences['interest'])) {
            $map = [
                'gorillas' => 'gorilla-trekking',
                'wildlife' => 'luxury-safaris',
                'nature' => 'chimpanzee-trekking',
                'relax' => 'lake-kivu',
                'culture' => 'cultural-tours',
                'adventure' => 'adventure-tours',
            ];
            $interest = strtolower((string) $preferences['interest']);
            foreach ($map as $key => $safariType) {
                if (str_contains($interest, $key)) {
                    $filters['safari_type'] = $safariType;
                    break;
                }
            }
        }
        if (!empty($preferences['duration'])) {
            $filters['duration'] = (int) $preferences['duration'];
        }

        return $packageModel->search($filters, 1, 6)['data'];
    }

    public function planTrip(array $input): array
    {
        $days = max(1, (int) ($input['days'] ?? 5));
        $budget = (float) ($input['budget'] ?? 2000);
        $interests = $input['interests'] ?? ['wildlife'];

        $suggestions = [
            ['day' => 1, 'title' => 'Arrive Kigali', 'desc' => 'City tour, Genocide Memorial, craft markets'],
            ['day' => 2, 'title' => 'Volcanoes National Park', 'desc' => 'Transfer north, lodge check-in, briefing'],
            ['day' => 3, 'title' => 'Gorilla Trekking', 'desc' => 'Mountain gorilla encounter, celebration dinner'],
            ['day' => 4, 'title' => 'Akagera Safari', 'desc' => 'Big Five game drive and boat safari'],
            ['day' => 5, 'title' => 'Lake Kivu Relaxation', 'desc' => 'Beach, kayaking, sunset cruise'],
            ['day' => 6, 'title' => 'Nyungwe Forest', 'desc' => 'Chimpanzee trek or canopy walk'],
            ['day' => 7, 'title' => 'Departure', 'desc' => 'Return to Kigali, airport transfer'],
        ];

        $itinerary = array_slice($suggestions, 0, min($days, count($suggestions)));

        $packages = $this->recommendPackages([
            'budget_max' => $budget,
            'interest' => is_array($interests) ? ($interests[0] ?? 'wildlife') : $interests,
            'duration' => $days,
        ]);

        return [
            'itinerary' => $itinerary,
            'recommended_packages' => $packages,
            'estimated_budget' => $budget,
            'checklist' => [
                'Valid passport (6+ months)',
                'Rwanda visa / e-visa',
                'Yellow fever certificate (if required)',
                'Travel insurance',
                'Gorilla/chimp permits (arranged by us)',
                'Comfortable hiking boots',
                'Rain jacket & layers',
                'Binoculars & camera',
                'Insect repellent',
                'Cash (RWF) for tips & souvenirs',
            ],
            'tips' => [
                'Book gorilla permits 3–6 months ahead in peak season.',
                'Dry seasons (Jun–Sep, Dec–Feb) offer best trekking conditions.',
                'Tip guides and porters; it is customary and appreciated.',
            ],
        ];
    }

    public function chat(string $message): string
    {
        $msg = strtolower($message);
        if (str_contains($msg, 'gorilla')) {
            return 'Our Mountain Gorilla Trekking Experience in Volcanoes National Park is our most popular package. Permits are included. Would you like me to check availability?';
        }
        if (str_contains($msg, 'visa')) {
            return 'Most visitors can get a visa on arrival or apply for an e-visa at migration.gov.rw. An East Africa Tourist Visa also covers Kenya and Uganda.';
        }
        if (str_contains($msg, 'best time') || str_contains($msg, 'when')) {
            return 'The best time to visit Rwanda is during the dry seasons: June–September and December–February. Gorilla trekking is available year-round.';
        }
        if (str_contains($msg, 'price') || str_contains($msg, 'cost') || str_contains($msg, 'budget')) {
            return 'Packages start from about $89 for a Kigali city tour up to $1,699+ for gorilla trekking. Share your budget and I will recommend the best options.';
        }
        if (str_contains($msg, 'hello') || str_contains($msg, 'hi')) {
            return 'Muraho! Welcome to Graceland Tourism. I can help you plan safaris, gorilla treks, Lake Kivu escapes, and more. What interests you?';
        }
        return 'Thanks for your message! Our team specializes in Rwanda safaris, gorilla trekking, and Lake Kivu getaways. Tell me your travel dates, group size, and interests for personalized suggestions — or book a free consultation via our contact form.';
    }
}
