<!DOCTYPE html>
<html>
<head>
    <title>AI Builds My Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-xl mx-auto bg-white p-8 mt-10 rounded shadow">
        <h1 class="text-3xl font-bold mb-2">AI Builds My Website</h1>
        <p class="text-gray-600 mb-6">Share what your business has — we'll turn it into a ready-to-publish website.</p>

        @if(session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/businesses" method="POST" enctype="multipart/form-data">
            @csrf

            <label class="block font-semibold mb-1">Business name</label>
            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border rounded px-3 py-2 mb-4">

            <label class="block font-semibold mb-1">City</label>
            <input type="text" name="city" value="{{ old('city') }}" required class="w-full border rounded px-3 py-2 mb-4">

            <label class="block font-semibold mb-1">Google Business link</label>
            <input type="url" name="google_business_url" value="{{ old('google_business_url') }}" class="w-full border rounded px-3 py-2 mb-4">

            <label class="block font-semibold mb-1">Instagram</label>
            <input type="url" name="instagram" value="{{ old('instagram') }}" class="w-full border rounded px-3 py-2 mb-4">

            <label class="block font-semibold mb-1">Facebook</label>
            <input type="url" name="facebook" value="{{ old('facebook') }}" class="w-full border rounded px-3 py-2 mb-4">

            <label class="block font-semibold mb-1">Website</label>
            <input type="url" name="website" value="{{ old('website') }}" class="w-full border rounded px-3 py-2 mb-4">

            <label class="block font-semibold mb-1">Files — PDF, price list, photos</label>
            <input type="file" name="files[]" multiple class="w-full border rounded px-3 py-2 mb-6">

            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded font-semibold hover:bg-blue-700">Create business</button>
        </form>
    </div>
</body>
</html>