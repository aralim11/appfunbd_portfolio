<?php
$homeUrl = url('/');
$services = \App\Http\Controllers\frontEnd\ServiceController::all();
$products = collect(\App\Http\Controllers\frontEnd\ProductController::catalogue())
    ->map(fn ($item, $slug) => $item + ['slug' => $slug])
    ->values()
    ->all();
?>
<!doctype html>
<html lang="en">

<head>
    @include('partials.google-analytics')
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Page Not Found | AppFunBD</title>
    <meta name="description" content="The page you were looking for could not be found. Explore AppFunBD services and business software instead.">
    <meta name="robots" content="noindex, follow">
    @include('partials.head-icons')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('frontEnd/portfolio/css/appfunbd_style.css') }}" rel="stylesheet" type="text/css" />
    <meta name="theme-color" content="#ffffff">
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    @include('frontEnd.appfunbd.partials.header')

    <main id="main-content">
        <section class="product-hero not-found">
            <div class="container">
                <span class="product-code" aria-hidden="true">404</span>
                <h1>Sorry, this page could not be found</h1>
                <p class="lead">The link may be old or mistyped. Here is where you can go instead.</p>
                <div class="hero-actions">
                    <a class="btn-main" href="{{ $homeUrl }}">Go to Home</a>
                    <a class="btn-outline" href="{{ $homeUrl }}#contact">Contact Us</a>
                </div>
            </div>
        </section>

        <section class="products" aria-labelledby="nf-services-title">
            <div class="container">
                <div class="section-title">
                    <h2 id="nf-services-title">Our Services</h2>
                </div>
                <div class="product-grid">
                    @foreach ($services as $service)
                        <article class="product-card" style="--cat: {{ $service['accent'] }}">
                            <span class="product-code" aria-hidden="true">{{ $service['code'] }}</span>
                            <h3><a href="{{ route('services.show', $service['slug']) }}">{{ $service['title'] }}</a></h3>
                            <p>{{ $service['summary'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="products" aria-labelledby="nf-products-title">
            <div class="container">
                <div class="section-title">
                    <h2 id="nf-products-title">Business Software &amp; Websites</h2>
                </div>
                <div class="product-grid">
                    @foreach ($products as $product)
                        <article class="product-card" style="--cat: {{ $product['accent'] }}">
                            <span class="product-code" aria-hidden="true">{{ $product['code'] }}</span>
                            <h3><a href="{{ route('products.show', $product['slug']) }}">{{ $product['title'] }}</a></h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    @include('frontEnd.appfunbd.partials.footer', ['footerProducts' => $products])
</body>

</html>
