<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $business->name }} — {{ $business->city }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <!-- Top bar -->
    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
            <span class="text-xl font-bold text-indigo-700">{{ $business->name }}</span>
            <nav class="hidden sm:flex gap-6 text-sm font-medium text-slate-600">
                <a href="#about" class="hover:text-indigo-700">About</a>
                <a href="#services" class="hover:text-indigo-700">Services</a>
                <a href="#pricing" class="hover:text-indigo-700">Pricing</a>
                <a href="#contact" class="hover:text-indigo-700">Contact</a>
            </nav>
        </div>
    </header>

    <!-- Hero -->
    <section class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white">
        <div class="max-w-5xl mx-auto px-6 py-16 text-center">
            <h1 class="text-4xl sm:text-5xl font-extrabold">{{ $business->websiteSections->where('section_type', 'hero')->first()->content['heading'] ?? $business->name }}</h1>
            <p class="mt-4 text-lg text-indigo-100">{{ $business->websiteSections->where('section_type', 'hero')->first()->content['subheading'] ?? $business->city }}</p>
            <a href="#contact" class="inline-block mt-8 bg-white text-indigo-700 font-semibold px-6 py-3 rounded-full shadow hover:bg-indigo-50">Get in touch</a>
        </div>
    </section>

    <main class="max-w-5xl mx-auto px-6 py-10 space-y-10">

        <!-- About -->
        <section id="about" class="bg-white rounded-2xl shadow p-8">
            <h2 class="text-2xl font-bold text-slate-900">About</h2>
            <p class="mt-3 text-slate-600 leading-relaxed">{{ $business->websiteSections->where('section_type', 'about')->first()->content['text'] ?? 'Details coming soon.' }}</p>
        </section>

        <!-- Services -->
        <section id="services">
            <h2 class="text-2xl font-bold text-slate-900 mb-4">Services</h2>
            @if(count($business->websiteSections->where('section_type', 'services')->first()->content['items'] ?? []))
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach($business->websiteSections->where('section_type', 'services')->first()->content['items'] as $item)
                        <div class="bg-white rounded-2xl shadow p-6">
                            <h3 class="font-bold text-lg text-indigo-700">{{ $item['name'] ?? '' }}</h3>
                            <p class="mt-2 text-slate-600 text-sm leading-relaxed">{{ $item['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 bg-white rounded-2xl shadow p-6">Services not provided yet — ask the owner for details.</p>
            @endif
        </section>

        <!-- Pricing -->
        <section id="pricing">
            <h2 class="text-2xl font-bold text-slate-900 mb-4">Pricing</h2>
            @if(count($business->websiteSections->where('section_type', 'pricing')->first()->content['items'] ?? []))
                <div class="bg-white rounded-2xl shadow overflow-hidden">
                    @foreach($business->websiteSections->where('section_type', 'pricing')->first()->content['items'] as $item)
                        <div class="flex justify-between px-6 py-4 border-b last:border-0">
                            <span class="font-medium">{{ $item['item'] ?? '' }}</span>
                            <span class="font-bold text-indigo-700">{{ $item['price'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 bg-white rounded-2xl shadow p-6">Pricing not provided yet — ask the owner for details.</p>
            @endif
        </section>

        <!-- Photos -->
        @if($business->sources->where('type', 'photo')->count())
            <section>
                <h2 class="text-2xl font-bold text-slate-900 mb-4">Photos</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                    @foreach($business->sources->where('type', 'photo') as $source)
                        <img src="{{ Storage::url($source->path) }}" class="w-full h-48 object-cover rounded-2xl shadow">
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Contact + Links -->
        <section id="contact" class="bg-indigo-700 text-white rounded-2xl shadow p-8">
            <h2 class="text-2xl font-bold">Contact</h2>
            <p class="mt-3">Phone: {{ $business->websiteSections->where('section_type', 'contact')->first()->content['phone'] ?? 'Not provided' }}</p>
            <p class="mt-1">Address: {{ $business->websiteSections->where('section_type', 'contact')->first()->content['address'] ?? 'Not provided' }}</p>
            @if(!empty($business->social_links))
                <div class="mt-5 flex flex-wrap gap-3">
                    @foreach($business->social_links as $name => $url)
                        <a href="{{ $url }}" target="_blank" class="bg-white text-indigo-700 font-semibold px-4 py-2 rounded-full text-sm hover:bg-indigo-50">{{ ucfirst($name) }}</a>
                    @endforeach
                </div>
            @endif
        </section>
    </main>

    <footer class="text-center text-sm text-slate-400 py-6">
        {{ $business->name }}, {{ $business->city }} — built with AI Builds My Website
    </footer>
</body>
</html>