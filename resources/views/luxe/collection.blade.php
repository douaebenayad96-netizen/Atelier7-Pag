@extends('luxe.layout')

@section('title', 'Collection')

@section('content')
<section class="collection-page">
    <!-- Hero Collection -->
    <div class="collection-hero">
        <h1>Collection A/W 2026</h1>
        <p>Pièces uniques, savoir-faire exceptionnel</p>
        
        <!-- Barre de recherche -->
        <div class="search-bar">
            <form method="GET" action="{{ route('collection') }}" class="search-form">
                <input type="text" 
                       name="search" 
                       placeholder="Rechercher un produit..." 
                       value="{{ $search }}"
                       class="search-input">
                <button type="submit" class="search-button">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Filtres et Options -->
    <div class="collection-options">
        <div class="options-container">
            <!-- Filtres Catégories -->
            <div class="filter-section">
                <h4>Catégories</h4>
                <div class="filter-buttons">
                    <a href="{{ route('collection', array_merge(request()->except(['categorie', 'page']), ['categorie' => 'tous'])) }}" 
                       class="filter-btn {{ $categorie_id == 'tous' ? 'active' : '' }}">
                        Tous <span class="filter-count">({{ \App\Models\Produit::actif()->count() }})</span>
                    </a>
                    @foreach($categories as $categorie)
                    <a href="{{ route('collection', array_merge(request()->except(['categorie', 'page']), ['categorie' => $categorie->id])) }}" 
                       class="filter-btn {{ $categorie_id == $categorie->id ? 'active' : '' }}">
                        {{ $categorie->nom }} <span class="filter-count">({{ $categorie->produits_count }})</span>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Filtres Marques -->
            <div class="filter-section">
                <h4>Marques</h4>
                <div class="filter-buttons">
                    <a href="{{ route('collection', array_merge(request()->except(['marque', 'page']), ['marque' => 'tous'])) }}" 
                       class="filter-btn {{ $marque_id == 'tous' ? 'active' : '' }}">
                        Toutes <span class="filter-count">({{ \App\Models\Produit::actif()->count() }})</span>
                    </a>
                    @foreach($marques as $marque)
                    <a href="{{ route('collection', array_merge(request()->except(['marque', 'page']), ['marque' => $marque->id])) }}" 
                       class="filter-btn {{ $marque_id == $marque->id ? 'active' : '' }}">
                        {{ $marque->nom }} <span class="filter-count">({{ $marque->produits_count }})</span>
                    </a>
                    @endforeach
                </div>
            </div>

            <!-- Options de tri -->
            <div class="sort-options">
                <div class="sort-section">
                    <h4>Trier par</h4>
                    <div class="sort-select">
                        <select name="tri" id="tri-select" onchange="this.form.submit()" class="sort-dropdown">
                            @foreach($optionsTri as $value => $label)
                            <option value="{{ $value }}" {{ $tri == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Éléments par page -->
                <div class="per-page-section">
                    <h4>Produits par page</h4>
                    <div class="per-page-buttons">
                        @foreach($optionsPerPage as $option)
                        <a href="{{ route('collection', array_merge(request()->except(['per_page', 'page']), ['per_page' => $option])) }}" 
                           class="per-page-btn {{ $perPage == $option ? 'active' : '' }}">
                            {{ $option }}
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Informations de la page -->
    <div class="page-info">
        <p class="results-count">
            Affichage de <strong>{{ $produits->firstItem() ?? 0 }}-{{ $produits->lastItem() ?? 0 }}</strong> 
            sur <strong>{{ $produits->total() }}</strong> produits
        </p>
        @if($search)
        <p class="search-results">
            Résultats pour : "<strong>{{ $search }}</strong>"
            <a href="{{ route('collection', request()->except(['search', 'page'])) }}" class="clear-search">
                <i class="fas fa-times"></i> Effacer
            </a>
        </p>
        @endif
    </div>

    <!-- Grille de produits -->
    @if($produits->count() > 0)
    <div class="collection-grid">
        @foreach($produits as $produit)
        <div class="collection-item">
            <a href="{{ route('produit.details', $produit->id) }}" class="item-link">
                <div class="item-image">
                    <div class="product-image-real" 
                         style="background-image: url('{{ $produit->image_thumb }}');">
                        @if($produit->en_vedette)
                        <span class="badge-vedette">Vedette</span>
                        @endif
                        @if($produit->stock <= 5 && $produit->stock > 0)
                        <span class="badge-stock">Stock limité</span>
                        @endif
                    </div>
                </div>
                <div class="item-info">
                    <div class="item-header">
                        <h3>{{ $produit->marque->nom }}</h3>
                        <p class="item-category">{{ $produit->categorie->nom }}</p>
                    </div>
                    <p class="item-name">{{ $produit->nom }}</p>
                    <p class="item-price">{{ $produit->prix_formate }}</p>
                    @if($produit->stock <= 0)
                    <p class="item-out-of-stock">Rupture de stock</p>
                    @endif
                </div>
            </a>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="collection-pagination">
        <div class="pagination-container">
            <!-- Première page -->
            @if($produits->currentPage() > 1)
            <a href="{{ $produits->url(1) }}" class="pagination-btn first" title="Première page">
                <i class="fas fa-angle-double-left"></i>
            </a>
            @endif

            <!-- Page précédente -->
            @if($produits->currentPage() > 1)
            <a href="{{ $produits->previousPageUrl() }}" class="pagination-btn prev" title="Page précédente">
                <i class="fas fa-angle-left"></i>
            </a>
            @endif

            <!-- Pages numérotées -->
            @php
                $current = $produits->currentPage();
                $last = $produits->lastPage();
                $start = max(1, $current - 2);
                $end = min($last, $current + 2);
                
                if ($start > 1) {
                    echo '<span class="pagination-dots">...</span>';
                }
            @endphp

            @for ($i = $start; $i <= $end; $i++)
                @if ($i == $current)
                <span class="pagination-btn active">{{ $i }}</span>
                @else
                <a href="{{ $produits->url($i) }}" class="pagination-btn">{{ $i }}</a>
                @endif
            @endfor

            @if ($end < $last)
                <span class="pagination-dots">...</span>
            @endif

            <!-- Page suivante -->
            @if($produits->hasMorePages())
            <a href="{{ $produits->nextPageUrl() }}" class="pagination-btn next" title="Page suivante">
                <i class="fas fa-angle-right"></i>
            </a>
            @endif

            <!-- Dernière page -->
            @if($produits->currentPage() < $produits->lastPage())
            <a href="{{ $produits->url($produits->lastPage()) }}" class="pagination-btn last" title="Dernière page">
                <i class="fas fa-angle-double-right"></i>
            </a>
            @endif

            <!-- Informations de page -->
            <div class="pagination-info">
                Page {{ $produits->currentPage() }} sur {{ $produits->lastPage() }}
            </div>
        </div>
    </div>
    @else
    <!-- Aucun résultat -->
    <div class="no-results">
        <div class="no-results-content">
            <i class="fas fa-search fa-3x"></i>
            <h3>Aucun produit trouvé</h3>
            <p>Essayez de modifier vos critères de recherche ou de filtres.</p>
            <a href="{{ route('collection', request()->except(['search', 'categorie', 'marque', 'page'])) }}" 
               class="btn-clear-filters">
                Réinitialiser les filtres
            </a>
        </div>
    </div>
    @endif

    <!-- Form pour le tri -->
    <form method="GET" action="{{ route('collection') }}" id="sort-form" style="display: none;">
        @if(request()->has('categorie'))
        <input type="hidden" name="categorie" value="{{ request('categorie') }}">
        @endif
        @if(request()->has('marque'))
        <input type="hidden" name="marque" value="{{ request('marque') }}">
        @endif
        @if(request()->has('search'))
        <input type="hidden" name="search" value="{{ request('search') }}">
        @endif
        @if(request()->has('per_page'))
        <input type="hidden" name="per_page" value="{{ request('per_page') }}">
        @endif
        <input type="hidden" name="tri" id="tri-value">
    </form>
</section>

<style>
/* Styles pour la pagination et filtres */
.collection-options {
    background: #f9f9f9;
    padding: 2rem;
    margin-bottom: 2rem;
    border-radius: 8px;
}

.options-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}

.filter-section h4, .sort-section h4, .per-page-section h4 {
    font-size: 1rem;
    margin-bottom: 1rem;
    color: #666;
    font-weight: 500;
    letter-spacing: 1px;
}

.filter-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.filter-btn {
    padding: 0.5rem 1.2rem;
    background: white;
    border: 1px solid #ddd;
    border-radius: 20px;
    text-decoration: none;
    color: #666;
    font-size: 0.9rem;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.filter-btn.active {
    background: #1a1a1a;
    color: white;
    border-color: #1a1a1a;
}

.filter-btn:hover:not(.active) {
    border-color: #1a1a1a;
    color: #1a1a1a;
}

.filter-count {
    font-size: 0.8rem;
    opacity: 0.7;
}

.sort-options {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.sort-dropdown {
    width: 100%;
    padding: 0.8rem;
    border: 1px solid #ddd;
    background: white;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.9rem;
    cursor: pointer;
    border-radius: 4px;
}

.per-page-buttons {
    display: flex;
    gap: 0.5rem;
}

.per-page-btn {
    padding: 0.5rem 1rem;
    background: white;
    border: 1px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #666;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.per-page-btn.active {
    background: #1a1a1a;
    color: white;
    border-color: #1a1a1a;
}

.per-page-btn:hover:not(.active) {
    border-color: #1a1a1a;
    color: #1a1a1a;
}

.search-bar {
    max-width: 500px;
    margin: 2rem auto 0;
}

.search-form {
    display: flex;
    gap: 0;
}

.search-input {
    flex: 1;
    padding: 1rem;
    border: 1px solid #ddd;
    border-right: none;
    font-family: 'Montserrat', sans-serif;
    font-size: 0.9rem;
}

.search-button {
    padding: 1rem 1.5rem;
    background: #1a1a1a;
    color: white;
    border: none;
    cursor: pointer;
    transition: background 0.3s;
}

.search-button:hover {
    background: #333;
}

.page-info {
    text-align: center;
    margin-bottom: 2rem;
    color: #666;
}

.results-count {
    font-size: 1rem;
    margin-bottom: 0.5rem;
}

.search-results {
    display: inline-flex;
    align-items: center;
    gap: 1rem;
    background: #f0f0f0;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.9rem;
}

.clear-search {
    color: #ff4444;
    text-decoration: none;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.3rem;
}

.clear-search:hover {
    text-decoration: underline;
}

.badge-vedette, .badge-stock {
    position: absolute;
    top: 1rem;
    left: 1rem;
    padding: 0.3rem 0.8rem;
    font-size: 0.7rem;
    letter-spacing: 1px;
    text-transform: uppercase;
    z-index: 2;
}

.badge-vedette {
    background: #1a1a1a;
    color: white;
}

.badge-stock {
    background: #ff4444;
    color: white;
}

.item-out-of-stock {
    color: #ff4444;
    font-size: 0.9rem;
    margin-top: 0.5rem;
    font-style: italic;
}

.collection-pagination {
    margin-top: 4rem;
    padding-top: 3rem;
    border-top: 1px solid #eee;
}

.pagination-container {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.pagination-btn {
    padding: 0.7rem 1rem;
    min-width: 40px;
    text-align: center;
    background: white;
    border: 1px solid #ddd;
    text-decoration: none;
    color: #666;
    font-size: 0.9rem;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
}

.pagination-btn:hover:not(.active) {
    border-color: #1a1a1a;
    color: #1a1a1a;
}

.pagination-btn.active {
    background: #1a1a1a;
    color: white;
    border-color: #1a1a1a;
    cursor: default;
}

.pagination-dots {
    padding: 0.7rem 0.5rem;
    color: #999;
}

.pagination-info {
    margin-left: 2rem;
    color: #666;
    font-size: 0.9rem;
}

.no-results {
    text-align: center;
    padding: 4rem 2rem;
}

.no-results-content {
    max-width: 400px;
    margin: 0 auto;
}

.no-results i {
    color: #ddd;
    margin-bottom: 1.5rem;
}

.no-results h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    color: #666;
}

.no-results p {
    color: #999;
    margin-bottom: 2rem;
}

.btn-clear-filters {
    display: inline-block;
    padding: 0.8rem 2rem;
    background: #1a1a1a;
    color: white;
    text-decoration: none;
    border-radius: 4px;
    font-size: 0.9rem;
    letter-spacing: 1px;
    transition: background 0.3s;
}

.btn-clear-filters:hover {
    background: #333;
    color: white;
}

/* Responsive */
@media (max-width: 768px) {
    .options-container {
        grid-template-columns: 1fr;
    }
    
    .sort-options {
        flex-direction: column;
    }
    
    .pagination-container {
        gap: 0.3rem;
    }
    
    .pagination-btn {
        padding: 0.5rem 0.8rem;
        min-width: 35px;
    }
    
    .pagination-info {
        margin-left: 1rem;
    }
}

@media (max-width: 480px) {
    .collection-hero h1 {
        font-size: 2.5rem;
    }
    
    .filter-buttons, .per-page-buttons {
        justify-content: center;
    }
    
    .pagination-btn:not(.active):not(.prev):not(.next):not(.first):not(.last) {
        display: none;
    }
    
    .pagination-btn.prev,
    .pagination-btn.next,
    .pagination-btn.first,
    .pagination-btn.last {
        display: flex;
    }
}
</style>

<script>
// Script pour le tri
document.getElementById('tri-select').addEventListener('change', function() {
    document.getElementById('tri-value').value = this.value;
    document.getElementById('sort-form').submit();
});

// Script pour la recherche avec debounce
let searchTimeout;
document.querySelector('.search-input').addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        if (this.value.length >= 2 || this.value.length === 0) {
            this.form.submit();
        }
    }, 500);
});

// Mettre en évidence les produits
document.querySelectorAll('.collection-item').forEach(item => {
    item.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-10px)';
    });
    
    item.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
});
</script>
@endsection