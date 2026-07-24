<!DOCTYPE html>
<html>
<head>
    <title>Perpustakaan Digital Cendekia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <h1 class="text-2xl font-bold mb-6">Daftar Buku</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach ($books as $book)
        <div class="bg-white rounded-lg shadow p-4">
            @if ($book->cover)
                <img src="{{ Storage::url($book->cover) }}" class="w-full h-40 object-cover rounded mb-3">
            @else
                <div class="w-full h-40 bg-gray-300 flex items-center justify-center rounded mb-3">
                    Tidak ada gambar
                </div>
            @endif
            <h2 class="font-semibold">{{ $book->title }}</h2>
            <p class="text-sm text-gray-600">{{ $book->author }}</p>
            <p class="text-sm">{{ $book->category }} — {{ $book->publication_year }}</p>
            <p class="text-sm">Stok: {{ $book->stock }}</p>
            @if ($book->stock > 0)
                <span class="inline-block mt-2 px-2 py-1 text-xs bg-green-200 text-green-800 rounded">Tersedia</span>
            @else
                <span class="inline-block mt-2 px-2 py-1 text-xs bg-red-200 text-red-800 rounded">Habis</span>
            @endif
        </div>
        @endforeach
    </div>
</body>
</html>