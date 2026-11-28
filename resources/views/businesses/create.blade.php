<!DOCTYPE html>
<html><head><title>AI Builds My Website</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 p-8">
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
<h1 class="text-2xl font-bold mb-4">AI Builds My Website</h1>
<form action="/businesses" method="POST" enctype="multipart/form-data">
@csrf
<label class="block mb-2">Business name <input name="name" required class="border w-full p-2 rounded"></label>
<label class="block mb-2">City <input name="city" required class="border w-full p-2 rounded"></label>
<label class="block mb-2">Google Business link <input name="google_business_url" class="border w-full p-2 rounded"></label>
<label class="block mb-2">Instagram <input name="instagram" class="border w-full p-2 rounded"></label>
<label class="block mb-2">Facebook <input name="facebook" class="border w-full p-2 rounded"></label>
<label class="block mb-2">Website <input name="website" class="border w-full p-2 rounded"></label>
<label class="block mb-4">Files — PDF, price list, photos <input type="file" name="files[]" multiple class="border w-full p-2 rounded"></label>
<button class="bg-blue-600 text-white px-4 py-2 rounded">Create business</button>
</form></div></body></html>