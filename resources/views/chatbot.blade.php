<!DOCTYPE html>
<html>
<head>
    <title>AI Product Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

    <h1 class="text-3xl font-bold mb-6">AI Product Catalog</h1>

    <!-- Prompt Form -->
    <form method="POST" action="/chatbot" class="mb-6">
        @csrf
        <input type="text" name="prompt" placeholder="Typ je vraag..." class="p-2 border border-gray-300 rounded w-1/3">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Verstuur</button>
    </form>

    <!-- Product Cards -->
    @if(session('products'))
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach(session('products') as $product)
                <div class="bg-white shadow-md rounded overflow-hidden">
                    <img src="{{ $product['image'] }}" alt="{{ $product['title'] }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h2 class="text-xl font-semibold mb-2">{{ $product['title'] }}</h2>
                        <p class="text-gray-700 mb-2">{{ $product['description'] }}</p>
                        <p class="text-lg font-bold mb-2">{{ $product['price'] }} EUR</p>
                        <a href="{{ $product['link'] }}" class="text-blue-600 hover:underline" target="_blank">Bekijk product</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</body>
</html>