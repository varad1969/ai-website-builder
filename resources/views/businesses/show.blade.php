<!DOCTYPE html>
<html><head><title>{{ $business->name }}</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 p-8">
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
<h1 class="text-2xl font-bold">{{ $business->name }} — {{ $business->city }}</h1>
<p>Status: {{ $business->status }}</p>
<p>Sources saved: {{ $business->sources()->count() }}</p>

@if(session('error'))
<p class="bg-red-100 text-red-700 p-2 rounded mt-4">{{ session('error') }}</p>
@endif

<form action="/businesses/{{ $business->id }}/generate" method="POST" class="mt-4">
@csrf
<button class="bg-green-600 text-white px-4 py-2 rounded">Generate website with AI</button>
</form>

@if($business->websiteSections()->count())
<p class="mt-4">Sections generated: {{ $business->websiteSections()->count() }}</p>
<a href="/businesses/{{ $business->id }}/preview" class="text-blue-600 underline">Preview website</a>
@endif
</div></body></html>