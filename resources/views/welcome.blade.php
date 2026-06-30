<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Tailwind v4</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

    <div class="min-h-screen flex items-center justify-center">

        <div class="bg-white rounded-2xl shadow-xl p-10 max-w-xl text-center">

            <h1 class="text-4xl font-bold text-blue-600">
                Tailwind v4 Berjalan!
            </h1>

            <p class="mt-4 text-gray-600">
                Jika tampilan ini berwarna biru, memiliki bayangan,
                dan sudut membulat, berarti Tailwind CSS v4 berhasil.
            </p>

            <button
                class="mt-8 px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                Berhasil 🎉
            </button>

        </div>

    </div>

</body>
</html>