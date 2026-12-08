@php
    $variants = $product->variants;

    $selectedVariantId = request()->query('variant');

    $selectedVariant = $variants->firstWhere('id', (int) $selectedVariantId)
        ?? $variants->first(fn ($v) => $v->stock_quantity > 0)
        ?? $variants->first();

    $mainImgPath = $selectedVariant?->img_path ?? $product->img_path;
    $displayPrice = $selectedVariant?->price ?? $variants->min('price') ?? 0;
    $displayStock = $selectedVariant?->stock_quantity ?? 0;
    $displaySku = $selectedVariant?->sku ?? '';
    $displayAttributes = is_array($selectedVariant?->attributes) ? $selectedVariant->attributes : [];

    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — Boutique VSN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    {{-- Navbar minimale --}}
    <header class="navbar">
        <a href="{{ url('/products') }}" class="logo">Boutique <span>VSN</span></a>
        <a href="{{ route('cart.index') }}" class="btn-discover">
            Carrello ({{ $cartCount }})
        </a>
    </header>

    <main class="vsn-show-container">
        {{-- Breadcrumb --}}
        <nav class="vsn-breadcrumb">
            <a href="{{ url('/products') }}">Catalogo</a>
            @if($product->category)
                <span>/</span>
                <a href="{{ url('/products?categoria=' . $product->category->slug) }}">
                    {{ $product->category->name }}
                </a>
            @endif
            <span>/</span>
            <span>{{ $product->name }}</span>
        </nav>

        {{-- Messaggi di conferma o errore carrello --}}
        @if(session('success'))
            <div class="alert alert-success d-flex justify-content-between align-items-center rounded-4 mb-4" role="alert">
                <span>{{ session('success') }}</span>
                <a href="{{ route('cart.index') }}" class="fw-semibold text-decoration-underline text-reset">
                    Vai al carrello
                </a>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-4 mb-4" role="alert">
                {{ session('error') }}
            </div>
        @endif

        {{-- Scheda Prodotto --}}
        <div class="vsn-show-grid">
            {{-- Colonna sinistra: immagine principale --}}
            <div class="vsn-media-column">
                <div class="vsn-main-image-box">
                    <img
                        src="{{ asset($mainImgPath) }}"
                        alt="{{ $product->name }}"
                        class="vsn-main-image"
                    >
                </div>
            </div>

            {{-- Colonna destra: info, varianti e aggiunta al carrello --}}
            <div class="vsn-info-column">
                @if($product->brand)
                    <p class="vsn-brand">{{ $product->brand }}</p>
                @endif

                <h1 class="vsn-title">{{ $product->name }}</h1>

                <div class="vsn-price-row">
                    <span class="vsn-price">&euro; {{ number_format($displayPrice, 2, ',', '.') }}</span>

                    @if($displayStock > 0)
                        <span class="vsn-stock is-available">Disponibile ({{ $displayStock }} pz.)</span>
                    @else
                        <span class="vsn-stock is-out">Esaurito</span>
                    @endif
                </div>

                @if($displaySku !== '')
                    <p class="vsn-sku">SKU: {{ $displaySku }}</p>
                @endif

                @if($product->description)
                    <p class="vsn-description">{{ $product->description }}</p>
                @endif

                {{-- Selezione varianti tramite URL (?variant=ID) --}}
                @if($variants->isNotEmpty())
                    <div class="vsn-variants">
                        <p class="vsn-variants-title">Varianti disponibili:</p>

                        <div class="vsn-variants-row">
                            @foreach($variants as $variant)
                                @php
                                    $attrs = is_array($variant->attributes) ? $variant->attributes : [];
                                    $label = $attrs['tonalita']
                                        ?? $attrs['shade']
                                        ?? $attrs['formato']
                                        ?? $attrs['linea']
                                        ?? $attrs['finish']
                                        ?? $attrs['tipologia']
                                        ?? $attrs['attivo']
                                        ?? $attrs['attivi']
                                        ?? $variant->sku;

                                    $isOutOfStock = $variant->stock_quantity <= 0;
                                    $isSelected = $selectedVariant && (int) $selectedVariant->id === (int) $variant->id;
                                @endphp

                                @if($isOutOfStock)
                                    <span class="vsn-variant-box is-disabled">
                                        <img src="{{ asset($variant->img_path) }}" alt="{{ $label }}">
                                        <span>{{ $label }}</span>
                                    </span>
                                @else
                                    <a
                                        href="{{ request()->fullUrlWithQuery(['variant' => $variant->id]) }}"
                                        class="vsn-variant-box {{ $isSelected ? 'is-selected' : '' }}"
                                    >
                                        <img src="{{ asset($variant->img_path) }}" alt="{{ $label }}">
                                        <span>{{ $label }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Dettagli tecnici / attributi JSON della variante selezionata --}}
                @if(!empty($displayAttributes))
                    <dl class="vsn-attributes">
                        @foreach($displayAttributes as $attrKey => $attrValue)
                            <div class="vsn-attr-item">
                                <dt>{{ ucfirst(str_replace('_', ' ', $attrKey)) }}</dt>
                                <dd>{{ $attrValue }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                {{-- Form aggiunta al carrello --}}
                @if($selectedVariant && $displayStock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="vsn-cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="variant_id" value="{{ $selectedVariant->id }}">

                        <label for="vsn-qty" class="vsn-qty-label">Quantità</label>
                        <input
                            type="number"
                            id="vsn-qty"
                            name="quantity"
                            value="1"
                            min="1"
                            max="{{ $displayStock }}"
                            class="vsn-qty-input"
                        >

                        <button type="submit" class="vsn-add-btn">
                            Aggiungi al carrello
                        </button>
                    </form>
                @else
                    <div class="vsn-cart-form">
                        <button type="button" disabled class="vsn-add-btn is-disabled">
                            Non disponibile
                        </button>
                    </div>
                @endif
            </div>
        </div>

                {{-- Sezione prodotti correlati --}}
        @isset($relatedProducts)
            @if($relatedProducts->isNotEmpty())
                <section class="mt-5 pt-4">
                    <div class="text-center mb-4">
                        <h2 class="vsn-title" style="font-size: 2rem;">Potrebbe piacerti anche</h2>
                    </div>

                    <div class="grid">
                        @foreach($relatedProducts as $related)
                            @php
                                $relImg = $related->variants->first()?->img_path ?? $related->img_path;
                                $relPrice = $related->variants->min('price') ?? 0;
                            @endphp

                            <article class="card">
                                @if($related->category)
                                    <span class="category-badge">{{ $related->category->name }}</span>
                                @endif

                                <a href="{{ url('/products/' . $related->slug) }}" class="img-container">
                                    <img src="{{ asset($relImg) }}" alt="{{ $related->name }}">
                                </a>

                                <div class="card-body">
                                    @if($related->brand)
                                        <span class="card-brand">{{ $related->brand }}</span>
                                    @endif

                                    <h3 class="card-title">
                                        <a href="{{ url('/products/' . $related->slug) }}">{{ $related->name }}</a>
                                    </h3>

                                    @if($related->description)
                                        <p class="card-desc">{{ $related->description }}</p>
                                    @endif
                                </div>

                                <div class="card-footer">
                                    <span class="price">&euro; {{ number_format($relPrice, 2, ',', '.') }}</span>
                                    <a href="{{ url('/products/' . $related->slug) }}" class="btn-discover">
                                        Scopri
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        @endisset
    </main>
</body>
</html>