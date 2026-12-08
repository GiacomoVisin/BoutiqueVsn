@php
    $cartCount = collect($cart)->sum('quantity');
@endphp

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Il tuo Carrello — Boutique VSN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    {{-- Navbar minimale --}}
    <header class="navbar">
        <a href="{{ url('/products') }}" class="logo">Boutique <span>VSN</span></a>
        <a href="{{ url('/products') }}" class="btn-discover">
            Continua lo shopping
        </a>
    </header>

    <main class="vsn-show-container">
        <nav class="vsn-breadcrumb">
            <a href="{{ url('/products') }}">Catalogo</a>
            <span>/</span>
            <span>Carrello ({{ $cartCount }})</span>
        </nav>

        <h1 class="vsn-title mb-4">Il tuo Carrello</h1>

        @if(session('success'))
            <div class="alert alert-success rounded-4 mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger rounded-4 mb-4" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @empty($cart)
            <div class="empty-state">
                <h2 class="h4 mb-2" style="color: var(--text-main);">Il tuo carrello è vuoto</h2>
                <p class="mb-4">Esplora il catalogo Boutique VSN per scoprire make-up, skincare e fragranze.</p>
                <a href="{{ url('/products') }}" class="btn-discover">
                    Torna al catalogo
                </a>
            </div>
        @else
            <div class="row g-4 align-items-start">
                {{-- Elenco articoli --}}
                <div class="col-lg-8">
                    <div class="d-flex flex-column gap-3">
                        @foreach($cart as $item)
                            @php
                                $attrs = is_array($item['attributes'] ?? null) ? $item['attributes'] : [];
                                $variantLabel = $attrs['tonalita']
                                    ?? $attrs['shade']
                                    ?? $attrs['formato']
                                    ?? $attrs['linea']
                                    ?? $attrs['finish']
                                    ?? $attrs['tipologia']
                                    ?? $attrs['attivo']
                                    ?? $attrs['attivi']
                                    ?? ($item['sku'] ?? '');
                                $subtotal = $item['price'] * $item['quantity'];
                            @endphp

                            <div class="p-3 p-md-4 rounded-4 bg-white border d-flex flex-wrap align-items-center justify-content-between gap-3" style="border-color: var(--border-light) !important;">
                                {{-- Immagine + Dettagli --}}
                                <div class="d-flex align-items-center gap-3" style="flex: 1 1 240px;">
                                    <a href="{{ url('/products/' . $item['slug'] . '?variant=' . $item['variant_id']) }}"
                                       class="d-flex align-items-center justify-content-center rounded-3 border bg-white p-2 flex-shrink-0"
                                       style="width: 82px; height: 82px; border-color: var(--border-light) !important;">
                                        <img src="{{ asset($item['img_path']) }}" alt="{{ $item['name'] }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                    </a>

                                    <div>
                                        @if(!empty($item['brand']))
                                            <div class="card-brand mb-1">{{ $item['brand'] }}</div>
                                        @endif

                                        <a href="{{ url('/products/' . $item['slug'] . '?variant=' . $item['variant_id']) }}"
                                           class="fw-semibold text-decoration-none d-block"
                                           style="color: var(--text-main);">
                                            {{ $item['name'] }}
                                        </a>

                                        @if($variantLabel !== '')
                                            <small class="d-block" style="color: var(--text-muted);">
                                                Variante: {{ $variantLabel }}
                                            </small>
                                        @endif

                                        <small class="fw-semibold" style="color: var(--accent);">
                                            &euro; {{ number_format($item['price'], 2, ',', '.') }} cad.
                                        </small>
                                    </div>
                                </div>

                                {{-- Form aggiorna quantità --}}
                                <form action="{{ route('cart.update') }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    <input type="hidden" name="variant_id" value="{{ $item['variant_id'] }}">
                                    <input
                                        type="number"
                                        name="quantity"
                                        value="{{ $item['quantity'] }}"
                                        min="1"
                                        max="99"
                                        class="vsn-qty-input"
                                        aria-label="Quantità"
                                    >
                                    <button type="submit" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                                        Aggiorna
                                    </button>
                                </form>

                                {{-- Subtotale + Rimuovi --}}
                                <div class="d-flex align-items-center gap-3 ms-auto">
                                    <span class="fw-bold fs-6" style="color: var(--text-main);">
                                        &euro; {{ number_format($subtotal, 2, ',', '.') }}
                                    </span>

                                    <form action="{{ route('cart.remove') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="variant_id" value="{{ $item['variant_id'] }}">
                                        <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none p-0 fw-semibold">
                                            Rimuovi
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Riepilogo ordine --}}
                <div class="col-lg-4">
                    <div class="p-4 rounded-4 bg-white border" style="border-color: var(--border-light) !important;">
                        <h2 class="h5 fw-bold mb-3" style="font-family: 'Cormorant Garamond', serif; font-size: 1.6rem;">
                            Riepilogo Ordine
                        </h2>

                        <div class="d-flex justify-content-between mb-2" style="color: var(--text-muted);">
                            <span>Articoli ({{ $cartCount }})</span>
                            <span>&euro; {{ number_format($total, 2, ',', '.') }}</span>
                        </div>

                        <div class="d-flex justify-content-between pb-3 mb-3 border-bottom" style="color: var(--text-muted); border-color: var(--border-light) !important;">
                            <span>Spedizione</span>
                            <span>{{ $total >= 50 ? 'Gratuita' : '€ 4,90' }}</span>
                        </div>

                        @php
                            $shipping = $total >= 50 ? 0 : 4.90;
                            $grandTotal = $total + $shipping;
                        @endphp

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold">Totale</span>
                            <span class="fs-4 fw-bold" style="color: var(--text-main);">
                                &euro; {{ number_format($grandTotal, 2, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ url('/products') }}" class="vsn-add-btn d-block text-center text-decoration-none">
                            Continua gli acquisti
                        </a>
                    </div>
                </div>
            </div>
        @endempty
    </main>
</body>
</html>