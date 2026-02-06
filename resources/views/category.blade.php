<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }} - Samuel News</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="container mx-auto px-4 h-20 flex items-center justify-between">
            <a href="/" class="text-2xl font-extrabold text-blue-700 flex items-center gap-2">
                Samuel<span class="text-slate-900">News</span>
            </a>
            <a href="/" class="text-slate-600 font-bold hover:text-blue-600">&larr; Kembali ke Home</a>
        </div>
    </nav>

    <div class="bg-blue-600 py-12 text-center text-white">
        <h1 class="text-4xl font-bold mb-2">{{ $category->name }}</h1>
        <p class="text-blue-100">Kumpulan artikel terbaru seputar {{ $category->name }}</p>
    </div>

    <div class="container mx-auto px-4 py-12">
        @if($posts->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($posts as $post)
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden group hover:shadow-md transition">
                        <div class="h-48 overflow-hidden">
                            @if($post->featured_image)
                                <img src="{{ asset('storage/' . $post->featured_image) }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                            @else
                                <div class="w-full h-full bg-slate-200 flex items-center justify-center text-slate-400">No Image</div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="font-bold text-lg mb-2 group-hover:text-blue-600 transition">
                                <a href="{{ route('post.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-slate-500 text-sm line-clamp-2 mb-4">{{ strip_tags($post->content) }}</p>
                            <a href="{{ route('post.show', $post->slug) }}" class="text-blue-600 font-bold text-sm">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20 text-slate-500">
                <p>Belum ada artikel di kategori ini.</p>
            </div>
        @endif
    </div>

</body>
</html>