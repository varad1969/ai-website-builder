<?php

namespace App\Services;

use App\Models\Business;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Smalot\PdfParser\Parser as PdfParser;

class WebsiteGeneratorService
{
    public function generate(Business $business)
    {
        set_time_limit(180);
        $facts = "Business: {$business->name}, City: {$business->city}\n";

        foreach ($business->sources as $source) {
            if ($source->type === 'pdf' && $source->path) {
                try {
                    $parser = new PdfParser();
                    $pdf = $parser->parseFile(Storage::disk('public')->path($source->path));
                    $source->update(['extracted_text' => $pdf->getText()]);
                } catch (\Exception $e) {
                    $source->update(['status' => 'failed']);
                }
            }
            if ($source->type === 'google' && $source->url) {
                $facts .= "Google Business link: {$source->url}\n";
            }
            if ($source->extracted_text) {
                $facts .= "Source ({$source->type}): " . substr($source->extracted_text, 0, 4000) . "\n";
            }
        }

        $facts .= "Social links: " . json_encode($business->social_links) . "\n";

        $prompt = "You are building a website for a real business. Use ONLY the facts below. Never invent a phone number, price, address, or opening hours. If a fact is missing, leave it blank and list it in missing_facts. Return ONLY valid JSON, no other text.\n\nFACTS:\n{$facts}\n\nJSON format:\n{\"hero\": {\"heading\": \"\", \"subheading\": \"\"}, \"about\": \"\", \"services\": [{\"name\": \"\", \"description\": \"\"}], \"pricing\": [{\"item\": \"\", \"price\": \"\"}], \"contact\": {\"phone\": \"\", \"address\": \"\"}, \"missing_facts\": []}";

        $models = ['llama-3.1-8b-instant', 'llama-3.3-70b-versatile'];
        $lastError = 'AI timed out — try again in a minute.';
        foreach ($models as $model) {
            try {
                $response = Http::timeout(45)->withToken(env('GROQ_API_KEY'))->post(
                    'https://api.groq.com/openai/v1/chat/completions',
                    [
                        'model' => $model,
                        'messages' => [['role' => 'user', 'content' => $prompt]],
                        'temperature' => 0,
                        'response_format' => ['type' => 'json_object'],
                    ]
                );
            } catch (\Exception $e) {
                $lastError = 'AI timed out — try again in a minute.';
                continue;
            }
            if (!$response->successful()) {
                $lastError = 'AI API error: ' . $response->status() . ' — ' . substr($response->body(), 0, 200);
                continue;
            }
            $text = $response->json('choices.0.message.content', '');
            $text = preg_replace('/^```(?:json)?\s*/i', '', trim($text));
            $text = preg_replace('/\s*```$/', '', $text);
            $start = strpos($text, '{');
            $end = strrpos($text, '}');
            if ($start !== false && $end !== false) {
                $text = substr($text, $start, $end - $start + 1);
            }
            $data = json_decode($text, true);
            if (!$data) {
                $lastError = 'AI did not return valid JSON. Raw: ' . substr($text, 0, 200);
                continue;
            }
            $business->websiteSections()->delete();
            $sections = [
                ['hero', 'Hero', ['heading' => $data['hero']['heading'] ?? '', 'subheading' => $data['hero']['subheading'] ?? '']],
                ['about', 'About', ['text' => $data['about'] ?? '']],
                ['services', 'Services', ['items' => $data['services'] ?? []]],
                ['pricing', 'Pricing', ['items' => $data['pricing'] ?? []]],
                ['contact', 'Contact', $data['contact'] ?? []],
            ];
            foreach ($sections as [$type, $title, $content]) {
                $business->websiteSections()->create([
                    'section_type' => $type, 'title' => $title, 'content' => $content, 'version' => 1,
                ]);
            }
            return ['ok' => true, 'missing_facts' => $data['missing_facts'] ?? []];
        }
        return ['error' => $lastError];
    }

    public function regenerateSection(Business $business, string $type)
    {
        set_time_limit(180);
        $facts = "Business: {$business->name}, City: {$business->city}\n";
        foreach ($business->sources as $source) {
            if ($source->extracted_text) {
                $facts .= "Source ({$source->type}): " . substr($source->extracted_text, 0, 4000) . "\n";
            }
        }
        $facts .= "Social links: " . json_encode($business->social_links) . "\n";

        $prompt = "Regenerate ONLY the '{$type}' section for this business. Use ONLY the facts below. Never invent a phone, price, address, or hours. Return ONLY valid JSON for that one section, no other text.\n\nFACTS:\n{$facts}\n\nIf type is hero return {\"heading\": \"\", \"subheading\": \"\"}. If about return {\"text\": \"\"}. If services return {\"items\": [{\"name\": \"\", \"description\": \"\"}]}. If pricing return {\"items\": [{\"item\": \"\", \"price\": \"\"}]}. If contact return {\"phone\": \"\", \"address\": \"\"}.";

        $models = ['llama-3.1-8b-instant', 'llama-3.3-70b-versatile'];
        $lastError = 'AI timed out — try again in a minute.';
        foreach ($models as $model) {
            try {
                $response = Http::timeout(45)->withToken(env('GROQ_API_KEY'))->post(
                    'https://api.groq.com/openai/v1/chat/completions',
                    [
                        'model' => $model,
                        'messages' => [['role' => 'user', 'content' => $prompt]],
                        'temperature' => 0,
                        'response_format' => ['type' => 'json_object'],
                    ]
                );
            } catch (\Exception $e) {
                $lastError = 'AI timed out — try again in a minute.';
                continue;
            }
            if (!$response->successful()) {
                $lastError = 'AI API error: ' . $response->status();
                continue;
            }
            $text = $response->json('choices.0.message.content', '');
            $text = preg_replace('/^```(?:json)?\s*/i', '', trim($text));
            $text = preg_replace('/\s*```$/', '', $text);
            $start = strpos($text, '{');
            $end = strrpos($text, '}');
            if ($start !== false && $end !== false) {
                $text = substr($text, $start, $end - $start + 1);
            }
            $data = json_decode($text, true);
            if (!$data) {
                $lastError = 'AI did not return valid JSON.';
                continue;
            }
            $section = $business->websiteSections()->where('section_type', $type)->first();
            if ($section) {
                $section->update(['content' => $data, 'version' => $section->version + 1]);
            }
            return ['ok' => true];
        }
        return ['error' => $lastError];
    }
}