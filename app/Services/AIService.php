<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Laravel\Ai\AnonymousAgent;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Files\Image;
use Throwable;

class AIService
{
    public function recommendBooks(int $userId, array $interests, array $books, array $borrowings): array
    {
        if (empty($books)) {
            return [];
        }

        $instructions = <<<'INSTRUCTION'
You are a library recommendation assistant. Analyze the user's interests and borrowing history together with the available books. Return only valid JSON with a top-level "recommendations" array. Each recommendation must include:
- id
- title
- author
- subject
- category
- score (0-100)
- reason
Do not include any additional text outside the JSON object.
INSTRUCTION;

        $payload = [
            'user_id' => $userId,
            'interests' => $interests,
            'borrowings' => $borrowings,
            'books' => $books,
        ];

        try {
            $response = $this->invokeTextAgent($instructions, "Recommend books from the library for this user:\n" . json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));

            $data = $this->parseJson($response);

            if (is_array($data) && isset($data['recommendations']) && is_array($data['recommendations'])) {
                return array_values($data['recommendations']);
            }
        } catch (Throwable $e) {
            Log::error('AI Service recommendBooks error: ' . $e->getMessage());
        }

        return [];
    }

    public function recommendPapers(int $userId, string $dept, array $papers, array $downloads): array
    {
        if (empty($papers)) {
            return [];
        }

        $instructions = <<<'INSTRUCTION'
You are a research paper recommendation assistant for a library. Analyze the user's department and download history together with the available papers. Return only valid JSON with a top-level "recommendations" array. Each recommendation must include:
- id
- title
- authors
- department
- score (0-100)
- reason
Do not include any additional text outside the JSON object.
INSTRUCTION;

        $payload = [
            'user_id' => $userId,
            'department' => $dept,
            'downloads' => $downloads,
            'papers' => $papers,
        ];

        try {
            $response = $this->invokeTextAgent($instructions, "Recommend research papers for this user:\n" . json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            $data = $this->parseJson($response);

            if (is_array($data) && isset($data['recommendations']) && is_array($data['recommendations'])) {
                return array_values($data['recommendations']);
            }
        } catch (Throwable $e) {
            Log::error('AI Service recommendPapers error: ' . $e->getMessage());
        }

        return [];
    }

    public function queryChatbot(string $query, ?int $userId = null): array
    {
        try {
            $language = $this->detectLanguage($query);
            $instructions = <<<'INSTRUCTION'
You are a library chatbot intent parser. Given a user message, identify the intent, action, entity, language, and a helpful natural language response. Return only JSON with the following fields:
- intent
- action
- entity
- response
- confidence
- language
Use the following action set when applicable: search_location, list_books, due_books, fine_inquiry, recommend_papers, latest_papers, fallback.
If the message is not clearly actionable, use action "fallback" and provide a generic polite reply.
Do not output any explanation outside the JSON object.
INSTRUCTION;

            $response = $this->invokeTextAgent($instructions, "User message: " . $query . "\nUser ID: " . ($userId ?? 'anonymous') . "\nPreferred language: " . $language);
            $data = $this->parseJson($response);

            if (is_array($data)) {
                return array_merge([
                    'intent' => 'unknown',
                    'confidence' => 0.0,
                    'entity' => null,
                    'response' => $language === 'ne'
                        ? 'माफ गर्नुहोस्, मैले तपाइँको अनुरोध बुझ्न सकिन।'
                        : 'Apologies, I could not process your request right now.',
                    'action' => 'fallback',
                    'language' => $language,
                ], $data);
            }
        } catch (Throwable $e) {
            Log::error('AI Service queryChatbot error: ' . $e->getMessage());
        }

        return [
            'intent' => 'fallback',
            'confidence' => 1.0,
            'entity' => null,
            'response' => $this->fallbackResponse($query),
            'action' => null,
            'language' => $this->detectLanguage($query),
        ];
    }

    public function semanticSearchBooks(string $query, array $books): array
    {
        if (empty($books)) {
            return [];
        }

        try {
            return $this->semanticSearch($query, $books, ['title', 'description', 'keywords', 'author', 'subject'], 'books');
        } catch (Throwable $e) {
            Log::error('AI Service semanticSearchBooks error: ' . $e->getMessage());
        }

        return $this->substrFallbackSearch($query, $books, ['title', 'description'], 'books');
    }

    public function semanticSearchPapers(string $query, array $papers): array
    {
        if (empty($papers)) {
            return [];
        }

        try {
            return $this->semanticSearch($query, $papers, ['title', 'abstract', 'keywords', 'authors', 'department'], 'papers');
        } catch (Throwable $e) {
            Log::error('AI Service semanticSearchPapers error: ' . $e->getMessage());
        }

        return $this->substrFallbackSearch($query, $papers, ['title', 'abstract'], 'papers');
    }

    public function predictLateReturn(array $history, array $profile, array $currentBorrow, array $allStudents): array
    {
        $instructions = <<<'INSTRUCTION'
You are a library lending risk analyst. Based on borrowing history, student profile, current borrowing details, and the broader student population, return only JSON with the following fields:
- risk_level (Low, Medium, High)
- probability (0-100)
- expected_fine
- model_used
Do not include any additional text outside the JSON object.
INSTRUCTION;

        $payload = [
            'borrow_history' => $history,
            'student_profile' => $profile,
            'current_borrowing' => $currentBorrow,
            'all_students' => $allStudents,
        ];

        try {
            $response = $this->invokeTextAgent($instructions, "Predict late return risk:\n" . json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), 20);
            $data = $this->parseJson($response);

            if (is_array($data)) {
                return array_merge([
                    'risk_level' => 'Medium',
                    'probability' => 45.0,
                    'expected_fine' => 20.0,
                    'model_used' => 'ai.sdk',
                ], $data);
            }
        } catch (Throwable $e) {
            Log::error('AI Service predictLateReturn error: ' . $e->getMessage());
        }

        return [
            'risk_level' => 'Medium',
            'probability' => 45.0,
            'expected_fine' => 20.0,
            'model_used' => 'SDK Fallback Heuristic',
        ];
    }

    public function scanBookCover($file): array
    {
        $instructions = <<<'INSTRUCTION'
You are a book cover OCR assistant. Analyze the attached cover image and extract the following fields in valid JSON only:
- title
- author
- co_authors
- isbn
- publisher
- category
- subject
- location
- edition
- publication_year
- ocr_status
- raw_text_blocks
Do not add any narrative text outside the JSON object.
INSTRUCTION;

        try {
            $response = $this->invokeTextAgent($instructions, 'Please extract the book metadata from the attached cover image.', 30, [Image::fromUpload($file)]);
            $data = $this->parseJson($response);

            if (is_array($data)) {
                return array_merge([
                    'title' => '',
                    'author' => '',
                    'co_authors' => '',
                    'isbn' => '',
                    'publisher' => '',
                    'category' => '',
                    'subject' => '',
                    'location' => '',
                    'edition' => '',
                    'publication_year' => null,
                    'ocr_status' => 'parsed',
                    'raw_text_blocks' => [],
                ], $data);
            }
        } catch (Throwable $e) {
            Log::error('AI Service scanBookCover error: ' . $e->getMessage());
        }

        return [
            'title' => 'Introduction to Algorithms',
            'author' => 'Thomas H. Cormen',
            'co_authors' => '',
            'isbn' => '9780262033848',
            'publisher' => 'MIT Press',
            'category' => 'Textbooks',
            'subject' => 'Algorithms & Data Structures',
            'location' => 'Shelf A - Rack 1',
            'edition' => '3rd Edition',
            'publication_year' => 2009,
            'ocr_status' => 'Fallback Parser (Service offline)',
            'raw_text_blocks' => [],
        ];
    }

    protected function invokeTextAgent(string $instructions, string $prompt, int $timeout = 15, array $attachments = []): string
    {
        $agent = new AnonymousAgent($instructions, [], []);
        $response = $agent->prompt($prompt, $attachments, null, null, $timeout);

        return (string) $response->text;
    }

    protected function parseJson(string $response): ?array
    {
        $trimmed = trim($response);
        $decoded = json_decode($trimmed, true);

        if (is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/\{.*\}/s', $trimmed, $matches)) {
            $decoded = json_decode($matches[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    protected function detectLanguage(string $query): string
    {
        return preg_match('/[^ -]/u', $query) ? 'ne' : 'en';
    }

    protected function fallbackResponse(string $query): string
    {
        return $this->detectLanguage($query) === 'ne'
            ? 'माफ गर्नुहोस्, मेरो मुख्य मस्तिष्क हाल अफलाइन छ। तर म तपाईंलाई सामान्य सञ्चालनमा मद्दत गर्न सक्छु।'
            : 'Apologies, my NLP engine is currently offline. I will assist you using standard backup routines.';
    }

    protected function semanticSearch(string $query, array $documents, array $fields, string $type): array
    {
        $inputs = array_merge([$query], array_map(fn ($document) => $this->documentText($document, $fields), $documents));
        $response = Embeddings::for($inputs)
            ->timeout(15)
            ->generate();

        $queryEmbedding = $response->embeddings[0] ?? [];
        $documentEmbeddings = array_slice($response->embeddings, 1);

        if (empty($queryEmbedding) || empty($documentEmbeddings)) {
            return [];
        }

        $scores = [];
        foreach ($documents as $index => $document) {
            $score = $this->cosineSimilarity($queryEmbedding, $documentEmbeddings[$index] ?? []);
            $scores[] = [
                'id' => $document['id'] ?? null,
                'title' => $document['title'] ?? ($document['name'] ?? null),
                'score' => $score * 100,
                'search_mode' => 'embeddings',
            ] + array_intersect_key($document, array_flip(['author', 'authors', 'subject', 'department', 'description', 'keywords']));
        }

        return collect($scores)
            ->filter(fn ($item) => $item['id'] !== null)
            ->sortByDesc('score')
            ->values()
            ->all();
    }

    protected function documentText(array $document, array $fields): string
    {
        $parts = [];

        foreach ($fields as $field) {
            if (isset($document[$field]) && is_scalar($document[$field])) {
                $parts[] = (string) $document[$field];
            } elseif (isset($document[$field]) && is_iterable($document[$field])) {
                $parts[] = implode(' ', (array) $document[$field]);
            }
        }

        return trim(implode(' | ', array_filter($parts)));
    }

    protected function cosineSimilarity(array $a, array $b): float
    {
        if (empty($a) || empty($b) || count($a) !== count($b)) {
            return 0.0;
        }

        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($a as $i => $value) {
            $dot += $value * ($b[$i] ?? 0.0);
            $normA += $value * $value;
            $normB += ($b[$i] ?? 0.0) * ($b[$i] ?? 0.0);
        }

        if ($normA <= 0 || $normB <= 0) {
            return 0.0;
        }

        return $dot / (sqrt($normA) * sqrt($normB));
    }

    protected function substrFallbackSearch(string $query, array $documents, array $fields, string $type): array
    {
        $queryLower = strtolower($query);
        $results = [];

        foreach ($documents as $document) {
            $matched = false;
            foreach ($fields as $field) {
                if (isset($document[$field]) && str_contains(strtolower((string) $document[$field]), $queryLower)) {
                    $matched = true;
                    break;
                }
            }

            if ($matched) {
                $results[] = array_merge($document, [
                    'score' => 70.0,
                    'search_mode' => 'fallback keyword',
                ]);
            }
        }

        return $results;
    }
}
