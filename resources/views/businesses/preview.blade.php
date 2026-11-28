<!DOCTYPE html>
<html><head><title>Preview — {{ $business->name }}</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 p-8">
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
<h1 class="text-2xl font-bold mb-4">Preview — {{ $business->name }}</h1>

@if(session('missing_facts'))
<div class="bg-yellow-100 p-3 rounded mb-4">
<strong>Needs your input:</strong>
<ul>@foreach(session('missing_facts') as $f)<li>{{ $f }}</li>@endforeach</ul>
</div>
@endif

@if(session('error'))
<p class="bg-red-100 text-red-700 p-2 rounded mb-4">{{ session('error') }}</p>
@endif

@foreach($business->websiteSections as $section)
<div class="border-b py-4">
<strong>{{ $section->title }} (v{{ $section->version }})</strong>
<pre class="whitespace-pre-wrap text-sm">{{ json_encode($section->content, JSON_PRETTY_PRINT) }}</pre>
<form action="/businesses/{{ $business->id }}/sections/{{ $section->id }}" method="POST" class="mt-2">
@csrf
<textarea name="content" rows="3" class="border w-full p-2 rounded">{{ json_encode($section->content) }}</textarea>
<button class="bg-gray-700 text-white px-3 py-1 rounded mt-1">Save edit</button>
</form>
<form action="/businesses/{{ $business->id }}/sections/{{ $section->id }}/regenerate" method="POST" class="mt-1">
@csrf
<button class="bg-green-600 text-white px-3 py-1 rounded">Regenerate this section</button>
</form>
</div>
@endforeach

<form action="/businesses/{{ $business->id }}/publish" method="POST" class="mt-4">
@csrf
<button class="bg-blue-600 text-white px-4 py-2 rounded">Publish</button>
</form>
</div></body></html>