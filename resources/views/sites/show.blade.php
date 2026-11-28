<!DOCTYPE html>
<html>
<head>
    <title>{{ $business->name }} — {{ $business->city }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="bg-blue-600 text-white text-center py-10">
        <h1 class="text-4xl font-bold">{{ $business->websiteSections->where('section_type', 'hero')->first()->content['heading'] ?? $business->name }}</h1>
        <p class="mt-2">{{ $business->websiteSections->where('section_type', 'hero')->first()->content['subheading'] ?? $business->city }}</p>
    </div>

    <div class="max-w-3xl mx-auto bg-white p-8 mt-6">
        <h2 class="text-2xl font-bold">About</h2>
        <p class="mt-2">{{ $business->websiteSections->where('section_type', 'about')->first()->content['text'] ?? '' }}</p>

        <h2 class="text-2xl font-bold mt-8">Services</h2>
        @foreach($business->websiteSections->where('section_type', 'services')->first()->content['items'] ?? [] as $item)
            <p class="mt-2"><strong>{{ $item['name'] ?? '' }}</strong> — {{ $item['description'] ?? '' }}</p>
        @endforeach

        <h2 class="text-2xl font-bold mt-8">Pricing</h2>
        @foreach($business->websiteSections->where('section_type', 'pricing')->first()->content['items'] ?? [] as $item)
            <p class="mt-2">{{ $item['item'] ?? '' }} — {{ $item['price'] ?? '' }}</p>
        @endforeach

        <h2 class="text-2xl font-bold mt-8">Contact</h2>
        <p class="mt-2">Phone: {{ $business->websiteSections->where('section_type', 'contact')->first()->content['phone'] ?? '' }}</p>
        <p>Address: {{ $business->websiteSections->where('section_type', 'contact')->first()->content['address'] ?? '' }}</p>

        @if(!empty($business->social_links))
            <h2 class="text-2xl font-bold mt-8">Links</h2>
            @foreach($business->social_links as $name => $url)
                <p class="mt-2"><a href="{{ $url }}" target="_blank" class="text-blue-600 underline">{{ ucfirst($name) }}</a></p>
            @endforeach
        @endif

        @if($business->sources->where('type', 'photo')->count())
            <h2 class="text-2xl font-bold mt-8">Photos</h2>
            <div class="grid grid-cols-2 gap-4 mt-4">
                @foreach($business->sources->where('type', 'photo') as $source)
                    <img src="{{ Storage::url($source->path) }}" class="w-full rounded">
                @endforeach
            </div>
        @endif
    </div>
</body>
</html>