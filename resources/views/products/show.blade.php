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
@endphp

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} — Boutique VSN</title>
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <main class="vsn-show-container">
        @if($product->category)
            <nav class="vsn-breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <a href="{{ url('/categoria/' . $product->category->slug) }}">{{ $product->category->name }}</a>
                <span>/</span>
                <span>{{ $product->name }}</span>
            </nav>
        @endif

        <div class="vsn-show-grid">
            <div class="vsn-media-column">
                <div class="vsn-main-image-box">
                    <img
                        src="{{ asset($mainImgPath) }}"
                        alt="{{ $product->name }}"
                        class="vsn-main-image"
                    >
                </div>
            </div>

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

                @if($selectedVariant && $displayStock > 0)
                    <form action="{{ url('/carrello/aggiungi') }}" method="POST" class="vsn-cart-form">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="variant_id" value="{{ $selectedVariant->id }}">

                        <label for="vsn-qty" class="vsn-qty-label">Quantita</label>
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
    </main>
</body>
</html>