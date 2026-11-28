<!DOCTYPE html>
<html><head><title>{{ $business->name }} — {{ $business->city }}</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-white">
@php $s = $business->websiteSections->keyBy('section_type'); @endphp
<header class="bg-blue-600 text-white p-10 text-center">
<h1 class="text-4xl font-bold">{{ $s['hero']->content['heading'] ?? $business->name }}</h1>
<p class="mt-2">{{ $s['hero']->content['subheading'] ?? '' }}</p>
</header>
<main class="max-w-2xl mx-auto p-8">
<h2 class="text-2xl font-bold mb-2">About</h2>
<p>{{ $s['about']->content['text'] ?? 'Not provided' }}</p>
<h2 class="text-2xl font-bold mt-6 mb-2">Services</h2>
<ul>@foreach($s['services']->content['items'] ?? [] as $item)<li><strong>{{ $item['name'] ?? '' }}</strong> — {{ $item['description'] ?? '' }}</li>@endforeach</ul>
<h2 class="text-2xl font-bold mt-6 mb-2">Pricing</h2>
<ul>@foreach($s['pricing']->content['items'] ?? [] as $item)<li>{{ $item['item'] ?? '' }} — {{ $item['price'] ?? 'Not provided' }}</li>@endforeach</ul>
<h2 class="text-2xl font-bold mt-6 mb-2">Contact</h2>
<p>Phone: {{ $s['contact']->content['phone'] ?? 'Not provided' }}</p>
<p>Address: {{ $s['contact']->content['address'] ?? 'Not provided' }}</p>
</main></body></html>