@php
$themes = [
    'khadilkar-agency-sangli' => ['grad' => 'linear-gradient(135deg,#059669,#10b981)', 'accent' => '#059669', 'soft' => '#ecfdf5', 'dark' => '#064e3b'],
    'ganesh-saloon-sangli' => ['grad' => 'linear-gradient(135deg,#4f46e5,#3b82f6)', 'accent' => '#4f46e5', 'soft' => '#eef2ff', 'dark' => '#1e1b4b'],
    'ustra-saloon-sangli' => ['grad' => 'linear-gradient(135deg,#ea580c,#f59e0b)', 'accent' => '#ea580c', 'soft' => '#fff7ed', 'dark' => '#431407'],
    'dominos-pizza-sangli' => ['grad' => 'linear-gradient(135deg,#dc2626,#f97316)', 'accent' => '#dc2626', 'soft' => '#fef2f2', 'dark' => '#450a0a'],
];
$theme = $themes[$business->slug] ?? ['grad' => 'linear-gradient(135deg,#4f46e5,#3b82f6)', 'accent' => '#4f46e5', 'soft' => '#eef2ff', 'dark' => '#1e1b4b'];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $business->name }} — {{ $business->city }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html { scroll-behavior: smooth; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.6s ease both; }
        .fade-up-1 { animation-delay: 0.05s; } .fade-up-2 { animation-delay: 0.15s; }
        .fade-up-3 { animation-delay: 0.25s; } .fade-up-4 { animation-delay: 0.35s; }
        .card { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
        .hero { background: {{ $theme['grad'] }}; }
        .accent { color: {{ $theme['accent'] }}; }
        .accent-bg { background: {{ $theme['accent'] }}; }
        .soft-bg { background: {{ $theme['soft'] }}; }
        .dark-bg { background: {{ $theme['dark'] }}; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">

    <header class="bg-white/90 backdrop-blur shadow-sm sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-5 sm:px-6 py-4 flex items-center justify-between">
            <span class="text-lg sm:text-xl font-bold accent">{{ $business->name }}</span>
            <nav class="flex gap-4 sm:gap-6 text-sm font-medium text-slate-600">
                <a href="#about" class="hover:opacity-70">About</a>
                <a href="#services" class="hover:opacity-70">Services</a>
                <a href="#pricing" class="hover:opacity-70">Pricing</a>
                <a href="#contact" class="hover:opacity-70">Contact</a>
            </nav>
        </div>
    </header>

    <section class="hero text-white">
        <div class="max-w-5xl mx-auto px-5 sm:px-6 py-14 sm:py-20 text-center fade-up">
            <h1 class="text-4xl sm:text-5xl font-extrabold leading-tight">{{ $business->websiteSections->where('section_type', 'hero')->first()->content['heading'] ?? $business->name }}</h1>
            <p class="mt-4 text-base sm:text-lg text-white/85">{{ $business->websiteSections->where('section_type', 'hero')->first()->content['subheading'] ?? $business->city }}</p>
            <a href="#contact" class="inline-block mt-8 bg-white font-semibold px-6 py-3 rounded-full shadow hover:scale-105 transition" style="color: {{ $theme['accent'] }}">Get in touch</a>
        </div>
    </section>

    <main class="max-w-5xl mx-auto px-5 sm:px-6 py-8 sm:py-10 space-y-8 sm:space-y-10">

        <section id="about" class="bg-white rounded-2xl shadow p-6 sm:p-8 fade-up fade-up-1">
            <h2 class="text-2xl font-bold text-slate-900">About</h2>
            <p class="mt-3 text-slate-600 leading-relaxed">{{ $business->websiteSections->where('section_type', 'about')->first()->content['text'] ?? 'Details coming soon.' }}</p>
        </section>

        <section id="services" class="fade-up fade-up-2">
            <h2 class="text-2xl font-bold text-slate-900 mb-4">Services</h2>
            @if(count($business->websiteSections->where('section_type', 'services')->first()->content['items'] ?? []))
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">
                    @foreach($business->websiteSections->where('section_type', 'services')->first()->content['items'] as $item)
                        <div class="card bg-white rounded-2xl shadow p-6">
                            <h3 class="font-bold text-lg accent">{{ $item['name'] ?? '' }}</h3>
                            <p class="mt-2 text-slate-600 text-sm leading-relaxed">{{ $item['description'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 bg-white rounded-2xl shadow p-6">Services not provided yet — ask the owner for details.</p>
            @endif
        </section>

        <section id="pricing" class="fade-up fade-up-3">
            <h2 class="text-2xl font-bold text-slate-900 mb-4">Pricing</h2>
            @if(count($business->websiteSections->where('section_type', 'pricing')->first()->content['items'] ?? []))
                <div class="bg-white rounded-2xl shadow overflow-hidden">
                    @foreach($business->websiteSections->where('section_type', 'pricing')->first()->content['items'] as $item)
                        <div class="flex justify-between gap-4 px-6 py-4 border-b last:border-0 hover:bg-slate-50 transition">
                            <span class="font-medium">{{ $item['item'] ?? '' }}</span>
                            <span class="font-bold accent whitespace-nowrap">{{ $item['price'] ?? '' }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 bg-white rounded-2xl shadow p-6">Pricing not provided yet — ask the owner for details.</p>
            @endif
        </section>

        @if($business->sources->where('type', 'photo')->count())
            <section class="fade-up fade-up-4">
                <h2 class="text-2xl font-bold text-slate-900 mb-4">Photos</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 sm:gap-4">
                    @foreach($business->sources->where('type', 'photo') as $source)
                        <img src="{{ Storage::url($source->path) }}" class="card w-full h-44 sm:h-48 object-cover rounded-2xl shadow">
                    @endforeach
                </div>
            </section>
        @endif

        <section id="contact" class="dark-bg text-white rounded-2xl shadow p-6 sm:p-8 fade-up fade-up-4">
            <h2 class="text-2xl font-bold">Contact</h2>
            <p class="mt-3 text-white/85">Phone: {{ $business->websiteSections->where('section_type', 'contact')->first()->content['phone'] ?? 'Not provided' }}</p>
            <p class="mt-1 text-white/85">Address: {{ $business->websiteSections->where('section_type', 'contact')->first()->content['address'] ?? 'Not provided' }}</p>
            @if(!empty($business->social_links))
                <div class="mt-5 flex flex-wrap gap-3">
                    @foreach($business->social_links as $name => $url)
                        <a href="{{ $url }}" target="_blank" class="bg-white font-semibold px-4 py-2 rounded-full text-sm hover:scale-105 transition" style="color: {{ $theme['accent'] }}">{{ ucfirst($name) }}</a>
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