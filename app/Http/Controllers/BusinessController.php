<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\WebsiteSection;
use App\Services\WebsiteGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    public function create()
    {
        return view('businesses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'google_business_url' => 'nullable|url',
            'instagram' => 'nullable|url',
            'facebook' => 'nullable|url',
            'website' => 'nullable|url',
            'files.*' => 'nullable|file|max:10240',
        ]);

        $business = Business::create([
            'name' => $data['name'],
            'city' => $data['city'],
            'slug' => Str::slug($data['name'] . '-' . $data['city']),
            'google_business_url' => $data['google_business_url'] ?? null,
            'social_links' => [
                'instagram' => $data['instagram'] ?? null,
                'facebook' => $data['facebook'] ?? null,
                'website' => $data['website'] ?? null,
            ],
            'status' => 'draft',
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('uploads/' . $business->id, 'public');
                $type = str_ends_with(strtolower($file->getClientOriginalExtension()), 'pdf') ? 'pdf' : 'photo';
                $business->sources()->create([
                    'type' => $type, 'path' => $path, 'status' => 'ok',
                ]);
            }
        }

        if (!empty($data['google_business_url'])) {
            $business->sources()->create([
                'type' => 'google', 'url' => $data['google_business_url'], 'status' => 'ok',
            ]);
        }

        return redirect('/businesses/' . $business->id);
    }

    public function show(Business $business)
    {
        return view('businesses.show', compact('business'));
    }

    public function generate(Business $business, WebsiteGeneratorService $generator)
    {
        $result = $generator->generate($business);
        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }
        return redirect('/businesses/' . $business->id . '/preview')
            ->with('missing_facts', $result['missing_facts'] ?? []);
    }

    public function preview(Business $business)
    {
        return view('businesses.preview', compact('business'));
    }

    public function publish(Business $business)
    {
        $business->update(['status' => 'published']);
        return redirect('/sites/' . $business->slug);
    }

    public function publicSite($slug)
    {
        $business = Business::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('sites.show', compact('business'));
    }

    public function updateSection(Request $request, Business $business, WebsiteSection $section)
    {
        $data = $request->validate(['content' => 'required|string']);
        $section->update([
            'content' => json_decode($data['content'], true) ?? ['text' => $data['content']],
            'version' => $section->version + 1,
        ]);
        return redirect('/businesses/' . $business->id . '/preview');
    }

    public function regenerateSection(Business $business, WebsiteSection $section, WebsiteGeneratorService $generator)
    {
        $result = $generator->regenerateSection($business, $section->section_type);
        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }
        return redirect('/businesses/' . $business->id . '/preview');
    }
}