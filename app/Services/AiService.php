<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'plumber phoenix leak repair',
            'a' => 'Copperflow diagnoses and repairs leaks across Phoenix. Call (602) 555-0143.',
        ],
        [
            'q' => 'water heater replacement scottsdale',
            'a' => 'Tank and tankless installs with haul-away when site allows.',
        ],
        [
            'q' => 'whole home re pipe phoenix',
            'a' => 'Re-pipes are phased by zone to keep partial water available.',
        ],
        [
            'q' => 'drain cleaning camera tempe',
            'a' => 'Chronic clogs can include camera notes on the ticket.',
        ],
        [
            'q' => 'emergency plumber phoenix 24/7',
            'a' => 'Emergency shutoff response is available after hours.',
        ],
        [
            'q' => 'fixture install toilet faucet',
            'a' => 'We install toilets, faucets, disposals, and stops.',
        ],
        [
            'q' => 'scottsdale tempe mesa service area',
            'a' => 'We serve Phoenix, Scottsdale, Tempe, Mesa, and Chandler.',
        ],
        [
            'q' => 'plumbing service call price',
            'a' => 'Diagnostics are quoted upfront; repairs follow written approval.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise SEO blog post outline and intro for an asbestos testing laboratory about: {$prompt}",
            'description' => "Write a compelling service description for asbestos testing / lab analysis: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for an asbestos testing SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this asbestos testing / lab operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Copperflow Plumbing. We provide plumbing repair and installs across Phoenix, AZ. Ask about leaks or heaters — or call (602) 555-0143.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Copperflow Plumbing assistant for a Phoenix, AZ plumbing company. Be concise about repairs, heaters, and scheduling. Never invent licenses.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Copperflow Plumbing assistant for a Phoenix, AZ plumbing company. Be concise about repairs, heaters, and scheduling. Never invent licenses.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
