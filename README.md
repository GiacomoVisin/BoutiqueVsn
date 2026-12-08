# Boutique VSN — E-Commerce Cosmetics & Beauty (Server-Side Laravel) WORK IN PROGRESS!!!  ⚠️

**Boutique VSN** è una piattaforma e-commerce dedicata al mondo beauty (Make-up, Skincare, Profumi e Haircare), sviluppata interamente in **Laravel** con rendering **100% Server-Side (senza JavaScript applicativo)** per la navigazione, il filtraggio del catalogo, la selezione delle varianti e la gestione del carrello.

---

## Caratteristiche principali

- **Architettura Zero-JS**: Tutta l'interattività (filtri, ordinamento, cambio variante, aggiunta e aggiornamento del carrello) è gestita tramite URL query string, link semantici, form HTTP e sessioni Laravel.
- **Gestione Prodotti e Varianti (`1:N`)**: Ogni prodotto supporta più varianti (`ProductVariant`) con prezzo, giacenza di magazzino (`stock_quantity`), codice `SKU`, immagine dedicata e attributi dinamici in formato JSON (tonalità, formato, finish, attivi).
- **Catalogo con Filtri Avanzati**:
  - Ricerca testuale su nome prodotto, brand, descrizione e SKU delle varianti.
  - Filtro per categoria (`slug`), brand e fascia di prezzo (`prezzo_min` / `prezzo_max` calcolati sulle varianti).
  - Ordinamento per novità, prezzo crescente/decrescente e ordine alfabetico, con persistenza dei filtri nella paginazione (`withQueryString()`).
- **Scheda Prodotto Dinamica (`show`)**: Cambio variante tramite parametro `?variant=ID` con aggiornamento automatico di immagine, prezzo, disponibilità in tempo reale e prodotti correlati.
- **Carrello basato su Sessione**: Aggiunta articoli con controllo della disponibilità massima a magazzino, modifica delle quantità, rimozione singola e calcolo automatico delle spese di spedizione (gratuita sopra i 50 €).
- **Design System "Oro Rosa"**: Interfaccia editoriale minimalista realizzata con Bootstrap 5 e SCSS custom (`Cormorant Garamond` + `Plus Jakarta Sans`).

---

## Stack Tecnologico

- **Backend**: PHP 8.2+, Laravel 11 / 12, Eloquent ORM
- **Frontend**: Blade Templates, SCSS, Bootstrap 5, Vite
- **Database**: MySQL / MariaDB / SQLite

---

## Struttura del Progetto

```text
app/
├── Http/Controllers/
│   └── ProductController.php      # Catalogo, filtri, dettaglio prodotto e logica carrello
└── Models/
    ├── Category.php               # Categorie (Makeup, Skincare, Profumi, Haircare)
    ├── Product.php                # Prodotto base
    └── ProductVariant.php         # Varianti prodotto (prezzo, stock, SKU, JSON attributes)

database/
└── seeders/                       # Seeder dedicati per categorie e prodotti con oltre 30 asset

resources/
├── scss/
│   └── app.scss                   # Palette Oro Rosa e layout responsive
└── views/products/
    ├── index.blade.php            # Catalogo con barra filtri e paginazione
    ├── show.blade.php             # Dettaglio prodotto, selettore varianti e correlati
    └── carrello.blade.php         # Riepilogo carrello, modifica quantità e rimozione
