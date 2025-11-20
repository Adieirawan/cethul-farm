@extends('layouts.app')

@section('title', $article->title . ' - Cethul Farm')
@section('meta_description', $article->meta_description)
@section('meta_keywords', $article->meta_keywords)
@section('og_image', $article->featured_image)

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <article data-aos="fade-up">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/" class="text-decoration-none">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('blog.index') }}" class="text-decoration-none">Blog</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Artikel</li>
                        </ol>
                    </nav>

                    <!-- Article Header -->
                    <header class="mb-4">
                        <h1 class="display-6 fw-bold text-primary">{{ $article->title }}</h1>
                        <div class="d-flex align-items-center text-muted mb-3">
                            <small class="me-3">
                                <i class="far fa-calendar me-1"></i>
                                {{ $article->created_at->format('d M Y') }}
                            </small>
                            <small>
                                <i class="far fa-eye me-1"></i>
                                {{ $article->view_count }} views
                            </small>
                        </div>
                        
                        @if($article->featured_image)
                        <img src="{{ $article->featured_image }}" class="img-fluid rounded shadow-sm w-100 mb-4" alt="{{ $article->title }}" style="max-height: 400px; object-fit: cover;">
                        @endif
                    </header>

                    <!-- AdSense In-Article -->
                    <div class="adsense-in-article mb-4">
                        <!-- AdSense In-Article Code -->
                        <ins class="adsbygoogle"
                             style="display:block; text-align:center;"
                             data-ad-layout="in-article"
                             data-ad-format="fluid"
                             data-ad-client="ca-pub-XXXXXXXXXXXXXX"
                             data-ad-slot="XXXXXXXXXX"></ins>
                        <script>
                             (adsbygoogle = window.adsbygoogle || []).push({});
                        </script>
                    </div>

                    <!-- Article Content -->
                    <div class="article-content">
                        {!! $article->content !!}
                    </div>

                    <!-- AdSense Bottom Article -->
                    <div class="adsense-in-article mt-4">
                        <!-- AdSense Bottom Article Code -->
                        <ins class="adsbygoogle"
                             style="display:block"
                             data-ad-format="autorelaxed"
                             data-ad-client="ca-pub-XXXXXXXXXXXXXX"
                             data-ad-slot="XXXXXXXXXX"></ins>
                        <script>
                             (adsbygoogle = window.adsbygoogle || []).push({});
                        </script>
                    </div>

                    <!-- Article Footer -->
                    <footer class="mt-5 pt-4 border-top">
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach(explode(',', $article->meta_keywords) as $keyword)
                            <span class="badge bg-secondary">{{ trim($keyword) }}</span>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">Terakhir update: {{ $article->updated_at->format('d M Y') }}</small>
                            </div>
                            <div class="social-share">
                                <button class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-share-alt"></i> Bagikan
                                </button>
                            </div>
                        </div>
                    </footer>
                </article>

                <!-- Related Articles -->
                @if($relatedArticles->count() > 0)
                <section class="mt-5" data-aos="fade-up">
                    <h4 class="mb-4">Artikel Terkait</h4>
                    <div class="row">
                        @foreach($relatedArticles as $related)
                        <div class="col-md-6 mb-3">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        <a href="{{ route('blog.show', $related) }}" class="text-decoration-none text-dark">
                                            {{ $related->title }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">{{ $related->created_at->format('d M Y') }}</small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div data-aos="fade-left" data-aos-delay="200">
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

                    <!-- Newsletter -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body text-center">
                            <h6><i class="fas fa-newspaper text-primary me-2"></i>Newsletter</h6>
                            <p class="small text-muted">Dapatkan tips ikan hias langsung di email Anda</p>
                            <form>
                                <div class="mb-2">
                                    <input type="email" class="form-control form-control-sm" placeholder="Email Anda">
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm w-100">Subscribe</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection