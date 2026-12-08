<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Collezione - Boutique VSN</title>
    <!-- Font Eleganti Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <nav class="navbar">
        <a href="{{ route('products.index') }}" class="logo">Boutique <span>VSN</span></a>
        <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted);">
            Beauty - Skincare - Fragrances
        </div>
    </nav>

    <div class="hero">
        <span class="hero-subtitle">La Nostra Selezione</span>
        <h1>Esplora l'Eccellenza Beauty</h1>
        <p>Fragranze iconiche, skincare coreana e make-up selezionato per esaltare la tua unicità.</p>
    </div>

    <form action="{{ url()->current() }}" method="GET" class="vsn-filters">
        <div class="vsn-filter-group">
            <label for="filter-q" class="vsn-filter-label">Cerca</label>
            <input type="text" id="filter-q" name="q" value="{{ request('q') }}" placeholder="Nome, brand, SKU..."
                class="vsn-filter-input">
        </div>

        <div class="vsn-filter-group">
            <label for="filter-categoria" class="vsn-filter-label">Categoria</label>
            <select id="filter-categoria" name="categoria" class="vsn-filter-select">
                <option value="">Tutte le categorie</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('categoria') === $cat->slug)>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="vsn-filter-group">
            <label for="filter-brand" class="vsn-filter-label">Brand</label>
            <select id="filter-brand" name="brand" class="vsn-filter-select">
                <option value="">Tutti i brand</option>
                @foreach($brands as $brandName)
                    <option value="{{ $brandName }}" @selected(request('brand') === $brandName)>
                        {{ $brandName }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="vsn-filter-group vsn-filter-price">
            <label class="vsn-filter-label">Prezzo (€)</label>
            <div class="vsn-price-inputs">
                <input type="number" step="0.50" min="0" name="prezzo_min" value="{{ request('prezzo_min') }}"
                    placeholder="Min" class="vsn-filter-input vsn-num-input">
                <span>-</span>
                <input type="number" step="0.50" min="0" name="prezzo_max" value="{{ request('prezzo_max') }}"
                    placeholder="Max" class="vsn-filter-input vsn-num-input">
            </div>
        </div>

        <div class="vsn-filter-group">
            <label for="filter-sort" class="vsn-filter-label">Ordina per</label>
            <select id="filter-sort" name="sort" class="vsn-filter-select">
                <option value="newest" @selected(request('sort', 'newest') === 'newest')>Più recenti</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Prezzo: crescente</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Prezzo: decrescente</option>
                <option value="name" @selected(request('sort') === 'name')>Nome A-Z</option>
            </select>
        </div>

        <div class="vsn-filter-actions">
            <button type="submit" class="vsn-btn-apply">Applica</button>
            @if(request()->hasAny(['q', 'categoria', 'brand', 'prezzo_min', 'prezzo_max', 'sort']))
                <a href="{{ url()->current() }}" class="vsn-btn-reset">Reset</a>
            @endif
        </div>
    </form>

    <div class="container">
        <div class="grid">
            @forelse($products as $product)
                <div class="card">
                    <div>
                        @if($product->category)
                            <span class="category-badge">{{ $product->category->name }}</span>
                        @endif

                        <a href="{{ route('products.show', $product->slug) }}" class="img-container">
                            @if($product->img_path)
                                <img src="{{ asset($product->img_path) }}" alt="{{ $product->name }}">
                            @else
                                <span style="color: #a8a29e; font-size: 0.85rem;">Immagine non disponibile</span>
                            @endif
                        </a>

                        <div class="card-body">
                            <span class="card-brand">{{ $product->brand }}</span>
                            <h2 class="card-title">
                                <a href="{{ route('products.show', $product->slug) }}">
                                    {{ $product->name }}
                                </a>
                            </h2>
                            <p class="card-desc">{{ $product->description }}</p>
                            @if($product->variants->count() > 1)
                                <span
                                    style="display: inline-block; margin-top: 10px; font-size: 0.75rem; font-weight: 600; color: var(--accent);">
                                    + {{ $product->variants->count() }} varianti disponibili
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="card-footer">
                        <div>
                            @if($product->variants->isNotEmpty())
                                <span class="price">€{{ number_format($product->variants->first()->price, 2, ',', '.') }}</span>
                            @else
                                <span style="font-size: 0.8rem; color: #a8a29e;">Esaurito</span>
                            @endif
                        </div>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn-discover">
                            Scopri
                        </a>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <h3 style="margin-bottom: 8px; color: var(--text-main);">Nessun prodotto trovato</h3>
                    <p>Al momento non ci sono articoli disponibili in questa selezione.</p>
                </div>
            @endforelse
        </div>

        <div class="pagination-wrapper">
            {{ $products->links() }}
        </div>
    </div>

</body>

</html>