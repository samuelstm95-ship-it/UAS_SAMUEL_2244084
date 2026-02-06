<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Samuel News - Pusat Wawasan E-Commerce</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800">

    <nav class="bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-20">
                <a href="/" class="text-2xl font-extrabold text-blue-700 tracking-tight flex items-center gap-2">
                    <span class="bg-blue-600 text-white px-2 py-1 rounded-lg text-lg"><i class="fa-solid fa-newspaper"></i></span>
                    Samuel<span class="text-slate-900">News</span>
                </a>

                <div class="hidden md:flex space-x-8 text-sm font-semibold text-slate-600">
                    <a href="/" class="{{ request()->is('/') ? 'text-blue-600' : 'hover:text-blue-600' }} transition">Home</a>
                    <a href="{{ url('/kategori/trend-pasar') }}" class="hover:text-blue-600 transition">Trend Pasar</a>
                    <a href="{{ url('/kategori/tips-jualan') }}" class="hover:text-blue-600 transition">Tips Jualan</a>
                    <a href="{{ url('/kategori/teknologi') }}" class="hover:text-blue-600 transition">Teknologi</a>
                    <a href="{{ url('/kategori/case-study') }}" class="hover:text-blue-600 transition">Case Study</a>
                </div>

                <div class="flex items-center gap-4">
                    <button class="text-slate-500 hover:text-blue-600"><i class="fa-solid fa-magnifying-glass text-lg"></i></button>
                    <a href="/admin" class="hidden md:inline-block px-5 py-2.5 bg-slate-900 hover:bg-blue-700 text-white text-sm font-bold rounded-full transition">
                        Masuk Penulis
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 mt-8 mb-12">
        @if($banners->count() > 0)
            <div x-data="{ 
                    activeSlide: 0, 
                    slides: {{ $banners->count() }},
                    loop() {
                        setInterval(() => { this.next() }, 6000); 
                    },
                    next() {
                        this.activeSlide = (this.activeSlide === this.slides - 1) ? 0 : this.activeSlide + 1;
                    },
                    prev() {
                        this.activeSlide = (this.activeSlide === 0) ? this.slides - 1 : this.activeSlide - 1;
                    }
                }" 
                x-init="loop()"
                class="relative w-full group">

                <div class="relative overflow-hidden rounded-3xl shadow-2xl h-[400px] md:h-[500px] bg-slate-900">
                    
                    <div class="flex transition-transform duration-700 ease-in-out h-full"
                         :style="'transform: translateX(-' + (activeSlide * 100) + '%)'">

                        @foreach($banners as $banner)
                        <div class="w-full flex-shrink-0 relative h-full">
                            
                            @if($banner->image_url)
                                <img src="{{ asset('storage/' . $banner->image_url) }}" 
                                     alt="{{ $banner->title }}" 
                                     class="absolute inset-0 w-full h-full object-cover transition duration-1000 transform hover:scale-105">
                            @else
                                <div class="absolute inset-0 bg-gradient-to-r from-blue-800 to-slate-900"></div>
                            @endif
                            
                            <div class="absolute inset-0 bg-slate-900/60"></div>

                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-6 md:p-12">
                                
                                <span class="bg-blue-600 text-white text-xs font-bold px-4 py-1.5 rounded-full mb-6 shadow-lg tracking-wider transform transition hover:scale-105">
                                    HEADLINE
                                </span>
                                
                                <h2 class="text-4xl md:text-6xl font-extrabold text-white mb-4 tracking-tight drop-shadow-md">
                                    {{ $banner->title }}
                                </h2>
                                
                                <p class="text-lg md:text-xl text-slate-200 max-w-2xl font-light leading-relaxed">
                                    {{ $banner->subtitle }}
                                </p>
                                
                                </div>
                        </div>
                        @endforeach

                    </div>

                    <button @click="prev()" 
                            class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white w-12 h-12 flex items-center justify-center rounded-full transition border border-white/20 opacity-0 group-hover:opacity-100">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>

                    <button @click="next()" 
                            class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white w-12 h-12 flex items-center justify-center rounded-full transition border border-white/20 opacity-0 group-hover:opacity-100">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>

                    <div class="absolute bottom-6 left-0 right-0 flex justify-center space-x-3">
                        <template x-for="slideIndex in slides" :key="slideIndex">
                            <button @click="activeSlide = slideIndex - 1" 
                                    class="h-2 rounded-full transition-all duration-300 shadow-sm"
                                    :class="activeSlide === slideIndex - 1 ? 'w-8 bg-blue-500' : 'w-2 bg-white/50 hover:bg-white'">
                            </button>
                        </template>
                    </div>

                </div>
            </div>
        @endif
    </div>

    <div class="container mx-auto px-4 mb-16">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <div class="lg:w-2/3">
                <div class="flex items-center justify-between mb-8 pb-4 border-b border-slate-200">
                    <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                        <span class="w-3 h-8 bg-blue-600 rounded-sm block"></span>
                        Artikel Terbaru
                    </h2>
                </div>

                @if($posts->count() > 0)
                    <div class="space-y-8">
                        @foreach($posts as $post)
                            <article class="flex flex-col md:flex-row gap-6 group">
                                <div class="w-full md:w-5/12 overflow-hidden rounded-xl h-56 relative shadow-sm border border-slate-100">
                                    @if($post->featured_image)
                                        <img src="{{ asset('storage/' . $post->featured_image) }}" class="w-full h-full object-cover transition duration-500 group-hover:scale-110">
                                    @else
                                        <div class="w-full h-full bg-slate-200 flex items-center justify-center text-slate-400">No Image</div>
                                    @endif
                                    
                                    @if($post->categoryBlog)
                                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur text-blue-700 text-xs font-bold px-3 py-1 rounded shadow-sm">
                                            {{ $post->categoryBlog->name }}
                                        </span>
                                    @endif
                                </div>

                                <div class="w-full md:w-7/12 flex flex-col justify-center">
                                    <div class="flex items-center text-xs text-slate-500 mb-2 gap-3">
                                        <span><i class="fa-regular fa-calendar mr-1"></i> {{ $post->created_at->format('d M Y') }}</span>
                                        <span><i class="fa-regular fa-user mr-1"></i> Admin</span>
                                    </div>
                                    
                                    <h3 class="text-xl font-bold text-slate-900 mb-3 leading-snug group-hover:text-blue-600 transition">
                                        <a href="{{ route('post.show', $post->slug) }}">
                                            {{ $post->title }}
                                        </a>
                                    </h3>
                                    
                                    <p class="text-slate-600 text-sm mb-4 line-clamp-2">
                                        {{ Str::limit(strip_tags($post->content), 120) }}
                                    </p>
                                    
                                    <a href="{{ route('post.show', $post->slug) }}" class="text-blue-600 font-bold text-sm hover:underline decoration-2 flex items-center gap-1">
                                        Baca Selengkapnya <i class="fa-solid fa-arrow-right text-xs"></i>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="bg-blue-50 p-8 rounded-xl text-center border border-blue-100">
                        <p class="text-blue-600 font-semibold">Belum ada artikel berita yang dipublish.</p>
                    </div>
                @endif

                <div class="mt-12 flex justify-center">
                    <button class="px-8 py-3 border border-slate-300 rounded-full hover:bg-slate-50 text-sm font-semibold transition shadow-sm">Muat Lebih Banyak</button>
                </div>
            </div>

            <div class="lg:w-1/3">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mb-8 sticky top-24">
                    <h3 class="font-bold text-lg mb-4 text-slate-800 border-b border-slate-100 pb-2">Topik Populer</h3>
                    
                    <div class="flex flex-wrap gap-2">
                        @if(isset($categories) && count($categories) > 0)
                            @foreach($categories as $category)
                                <a href="{{ route('category.show', $category->slug) }}" class="px-4 py-2 bg-slate-100 hover:bg-blue-100 hover:text-blue-600 rounded-lg text-sm font-medium transition">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        @else
                            <p class="text-sm text-slate-400">Belum ada kategori.</p>
                        @endif
                    </div>
                </div>

                <div class="bg-blue-600 p-8 rounded-2xl text-white text-center relative overflow-hidden shadow-lg">
                    <div class="absolute top-0 right-0 opacity-10 transform translate-x-1/4 -translate-y-1/4">
                        <i class="fa-solid fa-paper-plane text-9xl"></i>
                    </div>
                    <h3 class="font-bold text-2xl mb-2 relative z-10">Subscribe Newsletter</h3>
                    <p class="text-blue-100 text-sm mb-6 relative z-10">Dapatkan tips e-commerce eksklusif langsung ke inbox Anda.</p>
                    <input type="email" placeholder="Alamat Email Anda" class="w-full px-4 py-3 rounded-lg text-slate-900 mb-3 focus:outline-none focus:ring-2 focus:ring-blue-300 relative z-10">
                    <button class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3 rounded-lg transition relative z-10 hover:shadow-lg">Langganan Sekarang</button>
                </div>
            </div>

        </div>
    </div>

    <footer class="bg-slate-900 text-white pt-16 pb-8 border-t border-slate-800">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-12 border-b border-slate-800 pb-12">
                <div class="md:col-span-1">
                    <a href="/" class="text-2xl font-bold flex items-center gap-2 mb-4">
                        <span class="bg-blue-600 px-2 py-1 rounded text-lg"><i class="fa-solid fa-newspaper"></i></span>
                        SamuelNews
                    </a>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Sumber informasi terpercaya seputar perkembangan industri e-commerce, tips bisnis online, dan tren pasar digital di Indonesia.
                    </p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Jelajahi</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-white transition">Berita Terbaru</a></li>
                        <li><a href="#" class="hover:text-white transition">Review Gadget Bisnis</a></li>
                        <li><a href="#" class="hover:text-white transition">Wawancara Eksklusif</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-sm text-slate-400">
                        <li><a href="#" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white transition">Pedoman Media Siber</a></li>
                        <li><a href="#" class="hover:text-white transition">Kontak & Iklan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Ikuti Kami</h4>
                    <div class="flex gap-4">
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-blue-600 transition"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-sky-500 transition"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-pink-600 transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center hover:bg-red-600 transition"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>
            <div class="text-center text-slate-500 text-sm">
                &copy; {{ date('Y') }} Samuel News Network. All rights reserved.
            </div>
        </div>
    </footer>

</body>
</html>