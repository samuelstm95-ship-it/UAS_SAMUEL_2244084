<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - Samuel News</title>
    
    <script src="https://cdn.tailwindcss.com?plugins=typography"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        /* Kustomisasi Typography agar enak dibaca */
        .prose h2 { color: #1e293b; font-weight: 700; margin-top: 2em; }
        .prose p { color: #475569; line-height: 1.8; margin-bottom: 1.5em; }
        .prose strong { color: #0f172a; }
        .prose ul { list-style-type: disc; padding-left: 1.5em; color: #475569; }
        .prose img { border-radius: 0.75rem; margin-top: 2rem; margin-bottom: 2rem; width: 100%; }
        .prose blockquote { border-left-color: #2563eb; color: #334155; font-style: italic; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="container mx-auto px-4 h-20 flex items-center justify-between">
            <a href="/" class="text-2xl font-extrabold text-blue-700 tracking-tight flex items-center gap-2">
                <span class="bg-blue-600 text-white px-2 py-1 rounded-lg text-lg"><i class="fa-solid fa-newspaper"></i></span>
                Samuel<span class="text-slate-900">News</span>
            </a>
            <a href="/" class="text-slate-500 hover:text-blue-600 font-semibold transition flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Home
            </a>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
            
            <div class="p-8 md:p-12 pb-0">
                <div class="flex flex-wrap items-center gap-4 text-sm font-semibold mb-6">
                    @if($post->categoryBlog)
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full uppercase tracking-wide text-xs">
                            {{ $post->categoryBlog->name }}
                        </span>
                    @endif
                    <span class="text-slate-400 flex items-center gap-1">
                        <i class="fa-regular fa-calendar"></i> {{ $post->created_at->format('d F Y') }}
                    </span>
                    <span class="text-slate-400 flex items-center gap-1">
                        <i class="fa-regular fa-clock"></i> 5 Menit Baca
                    </span>
                </div>

                <h1 class="text-3xl md:text-5xl font-extrabold text-slate-900 leading-tight mb-8">
                    {{ $post->title }}
                </h1>
            </div>

            @if($post->featured_image)
                <div class="w-full h-[300px] md:h-[500px] overflow-hidden">
                    <img src="{{ asset('storage/' . $post->featured_image) }}" class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-8 md:p-12">
                <article class="prose prose-lg max-w-none text-slate-600">
                    {!! $post->content !!}
                </article>

                <div class="mt-12 pt-8 border-t border-slate-100">
                    <h3 class="font-bold text-slate-900 mb-4">Bagikan Artikel Ini:</h3>
                    <div class="flex gap-3">
                        <a href="#" class="bg-[#1877F2] text-white px-5 py-2.5 rounded-lg hover:opacity-90 transition flex items-center gap-2">
                            <i class="fa-brands fa-facebook-f"></i> Facebook
                        </a>
                        <a href="#" class="bg-[#1DA1F2] text-white px-5 py-2.5 rounded-lg hover:opacity-90 transition flex items-center gap-2">
                            <i class="fa-brands fa-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($post->title . ' ' . request()->url()) }}" target="_blank" class="bg-[#25D366] text-white px-5 py-2.5 rounded-lg hover:opacity-90 transition flex items-center gap-2">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-slate-900 text-white py-8 mt-12 text-center border-t border-slate-800">
        <p class="text-slate-500 text-sm">&copy; {{ date('Y') }} SamuelNews Network. All rights reserved.</p>
    </footer>

</body>
</html>