<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\WebsiteSection;
use App\Services\WebsiteGeneratorService;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BusinessController extends Controller
{
    public function create()
    {
        return view('businesses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'google_business_url' => 'nullable|url',
            'instagram' => 'nullable|url',
            'facebook' => 'nullable|url',
            'website' => 'nullable|url',
            'files.*' => 'file|max:10240',
        ]);

        $slug = Str::slug($request->name . '-' . $request->city);

        if (Business::where('slug', $slug)->exists()) {
            return back()->withInput()->with('error', 'This business is already registered — "' . $request->name . '" in ' . $request->city . ' already exists. Please use a different name or city.');
        }

        try {
            $business = Business::create([
                'name' => $request->name,
                'city' => $request->city,
                'slug' => $slug,
                'google_business_url' => $request->google_business_url,
                'social_links' => array_filter([
                    'instagram' => $request->instagram,
                    'facebook' => $request->facebook,
                    'website' => $request->website,
                ]),
                'status' => 'draft',
            ]);
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'This business is already registered — "' . $request->name . '" in ' . $request->city . ' already exists. Please use a different name or city.');
        }

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('uploads/' . $business->id, 'public');
                $business->sources()->create([
                    'type' => $file->getClientOriginalExtension() === 'pdf' ? 'pdf' : 'photo',
                    'path' => $path,
                    'status' => 'ok',
                ]);
            }
        }

        if ($request->google_business_url) {
            $business->sources()->create([
                'type' => 'google',
                'url' => $request->google_business_url,
                'status' => 'ok',
            ]);
        }

        return redirect('/businesses/' . $business->id);
    }

    public function show(Business $business)
    {
        return view('businesses.show', compact('business'));
    }

    public function generate(Business $business, WebsiteGeneratorService $service)
    {
        $result = $service->generate($business);
        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }
        return redirect('/businesses/' . $business->id . '/preview')->with('missing_facts', $result['missing_facts'] ?? []);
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
        $request->validate(['content' => 'required|string']);
        $content = json_decode($request->content, true);
        if (!$content) {
            $content = ['text' => $request->content];
        }
        $section->update(['content' => $content, 'version' => $section->version + 1]);
        return redirect('/businesses/' . $business->id . '/preview');
    }

    public function regenerateSection(Business $business, WebsiteSection $section, WebsiteGeneratorService $service)
    {
        $result = $service->regenerateSection($business, $section->section_type);
        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }
        return redirect('/businesses/' . $business->id . '/preview');
    }
}