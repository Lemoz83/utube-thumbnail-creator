<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;
use Config\Services;
use RuntimeException;

class GeminiImageService
{
    private string $apiKey;
    private string $model;
    private string $apiUrl;

    public function __construct()
    {
        $this->apiKey = (string) env('GEMINI_API_KEY');
        $this->model  = (string) env('GEMINI_MODEL', 'gemini-3-pro-image-preview');
        $this->apiUrl = rtrim((string) env('GEMINI_API_URL', 'https://generativelanguage.googleapis.com/v1beta/models'), '/');

        if ($this->apiKey === '') {
            throw new RuntimeException('Gemini API key is not configured.');
        }
    }

    public function buildPrompt(string $extraInstructions = ''): string
    {
        $basePrompt = <<<PROMPT
Perform a professional face swap.

Replace the face in the target thumbnail image with the face from the uploaded portrait image.

Requirements:
- Preserve the original thumbnail composition.
- Maintain realistic facial proportions.
- Blend naturally with existing lighting and shadows.
- Keep skin tones realistic.
- Match thumbnail style and color grading.
- Preserve clothing, pose, and body position.
- Do not distort background.
- Make the face look naturally part of the original image.
- High quality realistic output.
- Preserve thumbnail sharpness and YouTube-style visual appeal.
PROMPT;

        $extraInstructions = trim(strip_tags($extraInstructions));
        if ($extraInstructions === '') {
            return $basePrompt;
        }

        return $basePrompt . "\n\nAdditional Instructions:\n" . $extraInstructions;
    }

    public function generateFaceSwap(UploadedFile $thumbnail, UploadedFile $portrait, string $prompt): string
    {
        $client = Services::curlrequest(['timeout' => 120]);

        $thumbnailBytes = base64_encode(file_get_contents($thumbnail->getTempName()) ?: '');
        $portraitBytes  = base64_encode(file_get_contents($portrait->getTempName()) ?: '');

        if ($thumbnailBytes === '' || $portraitBytes === '') {
            throw new RuntimeException('Failed to read image content.');
        }

        $url = sprintf('%s/%s:generateContent?key=%s', $this->apiUrl, $this->model, $this->apiKey);

        $payload = [
            'contents' => [[
                'parts' => [
                    ['text' => $prompt],
                    ['inline_data' => ['mime_type' => $thumbnail->getMimeType(), 'data' => $thumbnailBytes]],
                    ['inline_data' => ['mime_type' => $portrait->getMimeType(), 'data' => $portraitBytes]],
                ],
            ]],
            'generationConfig' => [
                'responseModalities' => ['IMAGE', 'TEXT'],
            ],
        ];

        try {
            $response = $client->post($url, ['json' => $payload]);
        } catch (\Throwable $e) {
            if (str_contains(strtolower($e->getMessage()), 'timed out')) {
                throw new RuntimeException('AI generation timed out. Please try again.');
            }
            log_message('error', 'Gemini API request failed: {message}', ['message' => $e->getMessage()]);
            throw new RuntimeException('Gemini API failed. Please try again shortly.');
        }

        $body = json_decode($response->getBody(), true);
        $candidates = $body['candidates'][0]['content']['parts'] ?? [];
        foreach ($candidates as $part) {
            if (isset($part['inlineData']['data'])) {
                return $part['inlineData']['data'];
            }
            if (isset($part['inline_data']['data'])) {
                return $part['inline_data']['data'];
            }
        }

        throw new RuntimeException('Please upload a clearer portrait image.');
    }
}
