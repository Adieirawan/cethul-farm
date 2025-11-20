@extends('layouts.app')

@section('title', 'Blog & Artikel Ikan Hias - Cethul Farm')
@section('meta_description', 'Artikel dan tutorial lengkap tentang perawatan ikan hias, breeding guppy, cupang, molly, dan tips aquascape terbaru.')
@section('meta_keywords', 'artikel ikan hias, tutorial aquascape, breeding guppy, perawatan cupang, tips ikan molly')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <div data-aos="fade-up">
                    <h1 class="display-5 fw-bold text-primary mb-4">Blog & Artikel Ikan Hias</h1>
                    <p class="lead">Temukan tips, tutorial, dan informasi terbaru seputar ikan hias dan aquascape</p>
                </div>

                <div class="row mt-4">
                    @foreach($articles as $article)
                    <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="card h-100 border-0 shadow-sm">
                            @if($article->featured_image)
                            <img src="{{ $article->featured_image }}" class="card-img-top" alt="{{ $article->title }}" style="height: 200px; object-fit: cover;">
                            @else
                            <img src="https://via.placeholder.com/400x200/007bff/ffffff?text=Cethul+Farm" class="card-img-top" alt="{{ $article->title }}">
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">{{ $article->title }}</h5>
                                <p class="card-text text-muted flex-grow-1">{{ $article->excerpt }}</p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <small class="text-muted">{{ $article->created_at->format('d M Y') }}</small>
                                    <a href="{{ route('blog.show', $article) }}" class="read-more">
                                        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-5" data-aos="fade-up">
                    {{ $articles->links() }}
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div data-aos="fade-left">
                    <!-- AdSense Sidebar -->
                    <div class="adsense-sidebar">
                        <!-- AdSense Sidebar Code -->
                        <ins class="adsbygoogle"
                             style="display:block"
                             data-ad-client="ca-pub-XXXXXXXXXXXXXX"
                             data-ad-slot="XXXXXXXXXX"
                             data-ad-format="auto"
                             data-full-width-responsive="true"></ins>
                        <script>
                             (adsbygoogle = window.adsbygoogle || []).push({});
                        </script>
                    </div>

                    <!-- Popular Articles -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="fas fa-fire me-2"></i>Artikel Populer</h6>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <a href="#" class="list-group-item list-group-item-action border-0">
                                    <small class="text-primary">#1</small>
                                    Cara Merawat Ikan Cupang yang Benar
                                </a>
                                <a href="#" class="list-group-item list-group-item-action border-0">
                                    <small class="text-primary">#2</small>
                                    Teknik Breeding Guppy untuk Pemula
                                </a>
                                <a href="#" class="list-group-item list-group-item-action border-0">
                                    <small class="text-primary">#3</small>
                                    Tips Aquascape Murah untuk Pemula
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0"><i class="fas fa-tags me-2"></i>Kategori</h6>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-primary">Guppy</span>
                                <span class="badge bg-success">Cupang</span>
                                <span class="badge bg-info">Molly</span>
                                <span class="badge bg-warning">Aquascape</span>
                                <span class="badge bg-danger">Breeding</span>
                                <span class="badge bg-secondary">Perawatan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection