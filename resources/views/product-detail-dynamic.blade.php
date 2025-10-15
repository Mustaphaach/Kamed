@extends('layouts.app')

@section('title', $product->name . ' - KAMED')

@section('content')
{{-- HEADER --}}
@include('profile.partials.header')

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Arial', sans-serif;
        background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
        color: #144586;
        line-height: 1.6;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .header {
        text-align: center;
        margin-bottom: 30px;
        padding: 20px;
        background: linear-gradient(135deg, #144586, #0f3663);
        color: #ffffff;
        border-radius: 15px;
    }

    .header h1 {
        font-size: 2.5rem;
        font-weight: 900;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
    }

    .back-button {
        display: inline-flex;
        align-items: center;
        padding: 12px 24px;
        background: #b6b4ad;
        color: #ffffff;
        text-decoration: none;
        border-radius: 25px;
        font-weight: 600;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(182, 180, 173, 0.3);
    }

    .back-button:hover {
        background: #a5a39a;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(182, 180, 173, 0.4);
    }

    .back-button i {
        margin-right: 8px;
        font-size: 16px;
    }

    .product-layout {
        display: grid;
        grid-template-columns: 200px 1fr 450px;
        gap: 40px;
        margin-bottom: 40px;
    }

    /* Galerie d'images miniatures */
    .thumbnail-gallery {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .thumbnail-gallery img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border: 3px solid #b6b4ad;
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .thumbnail-gallery img:hover,
    .thumbnail-gallery img.active {
        border-color: #144586;
        box-shadow: 0 8px 20px rgba(20, 69, 134, 0.3);
        transform: translateY(-2px);
    }

    /* Image principale */
    .main-image {
        display: flex;
        justify-content: center;
        align-items: center;
        background: #ffffff;
        border-radius: 20px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 2px solid #144586;
    }

    .main-image img {
        max-width: 100%;
        max-height: 500px;
        object-fit: contain;
        border-radius: 15px;
    }

    /* Informations produit */
    .product-info {
        background: #ffffff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 2px solid #b6b4ad;
    }

    .product-info h2 {
        color: #144586;
        font-size: 1.5rem;
        margin-bottom: 20px;
        border-bottom: 3px solid #144586;
        padding-bottom: 10px;
    }

    .info-list {
        margin-bottom: 25px;
    }

    .info-item {
        display: flex;
        margin-bottom: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f8f9fa;
    }

    .info-label {
        font-weight: 700;
        color: #144586;
        min-width: 120px;
        font-size: 14px;
    }

    .info-value {
        color: #495057;
        font-weight: 500;
    }

    .info-value a {
        color: #144586;
        text-decoration: none;
        font-weight: 600;
    }

    .info-value a:hover {
        text-decoration: underline;
    }

    .description {
        background: rgba(20, 69, 134, 0.05);
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #144586;
        margin: 20px 0;
    }

    /* Section des certifications */
    .certifications {
        display: flex;
        gap: 20px;
        margin: 20px 0;
        flex-wrap: wrap;
    }

    .cert-badge {
        background: linear-gradient(135deg, #144586, #0f3663);
        color: #ffffff;
        padding: 8px 16px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* Bouton d'ajout au panier */
    .cart-section {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-top: 25px;
        padding: 20px;
        background: rgba(20, 69, 134, 0.02);
        border-radius: 15px;
        border: 2px solid #b6b4ad;
    }

    .quantity-selector {
        display: flex;
        align-items: center;
        border: 2px solid #144586;
        border-radius: 8px;
        overflow: hidden;
    }

    .quantity-btn {
        background: #144586;
        color: white;
        border: none;
        width: 40px;
        height: 40px;
        cursor: pointer;
        font-size: 18px;
        font-weight: bold;
        transition: background 0.3s ease;
    }

    .quantity-btn:hover {
        background: #0f3663;
    }

    .quantity-input {
        width: 60px;
        height: 40px;
        border: none;
        text-align: center;
        font-size: 16px;
        font-weight: bold;
        color: #144586;
    }

    .add-to-cart-btn {
        flex: 1;
        background: linear-gradient(135deg, #144586, #0f3663);
        color: #ffffff;
        padding: 15px 30px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 6px 15px rgba(20, 69, 134, 0.3);
    }

    .add-to-cart-btn:hover {
        background: linear-gradient(135deg, #0f3663, #0a2847);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(20, 69, 134, 0.4);
    }

    .price-display {
        font-size: 24px;
        font-weight: 900;
        color: #144586;
        margin-left: 15px;
    }

    /* Tableau des spécifications techniques */
    .tech-specs {
        margin-top: 40px;
        background: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        border: 2px solid #b6b4ad;
    }

    .specs-header {
        background: linear-gradient(135deg, #144586, #0f3663);
        color: #ffffff;
        padding: 20px;
        text-align: center;
    }

    .specs-header h3 {
        font-size: 1.5rem;
        font-weight: 800;
    }

    .specs-table {
        width: 100%;
        border-collapse: collapse;
    }

    .specs-table thead {
        background: #f8f9fa;
    }

    .specs-table th {
        padding: 15px;
        text-align: left;
        font-weight: 700;
        color: #144586;
        border-bottom: 2px solid #144586;
    }

    .specs-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #b6b4ad;
        color: #495057;
    }

    .specs-table tbody tr:hover {
        background: rgba(20, 69, 134, 0.05);
        transform: translateX(5px);
        transition: all 0.3s ease;
    }

    /* Bouton de téléchargement */
    .download-section {
        text-align: center;
        margin-top: 30px;
    }

    .download-btn {
        display: inline-block;
        background: linear-gradient(135deg, #b6b4ad, #a5a39a);
        color: #ffffff;
        padding: 15px 30px;
        text-decoration: none;
        border-radius: 30px;
        font-weight: 700;
        font-size: 16px;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 20px rgba(182, 180, 173, 0.3);
    }

    .download-btn:hover {
        background: linear-gradient(135deg, #a5a39a, #94928a);
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(182, 180, 173, 0.4);
    }

    /* Responsive */
    @media (max-width: 768px) {
        .product-layout {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .thumbnail-gallery {
            flex-direction: row;
            overflow-x: auto;
            gap: 10px;
        }

        .thumbnail-gallery img {
            min-width: 120px;
            height: 120px;
        }

        .header h1 {
            font-size: 1.8rem;
        }

        .cart-section {
            flex-direction: column;
            gap: 15px;
        }

        .quantity-selector {
            align-self: center;
        }
    }
</style>

<div class="container">
    <!-- Bouton Retour -->
    <a href="{{ url()->previous() }}" class="back-button">
        <i class="fas fa-arrow-left"></i>
        Retour
    </a>

    <div class="header">
        <h1>{{ $product->name }}</h1>
        @if($product->subtitle)
            <p>{{ $product->subtitle }}</p>
        @endif
    </div>

    <div class="product-layout">
        <!-- Galerie miniatures -->
        <div class="thumbnail-gallery">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     onclick="changeMainImage(this.src)" 
                     class="active">
            @endif
            
            @if($product->gallery_images && count($product->gallery_images) > 0)
                @foreach($product->gallery_images as $galleryImage)
                    <img src="{{ asset('storage/' . $galleryImage) }}" 
                         alt="{{ $product->name }} - Vue {{ $loop->iteration + 1 }}" 
                         onclick="changeMainImage(this.src)">
                @endforeach
            @endif
        </div>

        <!-- Image principale -->
        <div class="main-image">
            <img id="mainProductImage" 
                 src="{{ $product->image ? asset('storage/' . $product->image) : asset('images/placeholder.png') }}" 
                 alt="{{ $product->name }}">
        </div>

        <!-- Informations produit -->
        <div class="product-info">
            <h2>Détails du Produit</h2>
            
            <div class="info-list">
                @if($product->category)
                    <div class="info-item">
                        <span class="info-label">CATÉGORIE:</span>
                        <span class="info-value">{{ $product->category->name }}</span>
                    </div>
                @endif
                
                @if($product->artikel_nr)
                    <div class="info-item">
                        <span class="info-label">ARTIKEL NR:</span>
                        <span class="info-value">{{ $product->artikel_nr }}</span>
                    </div>
                @endif
                
                @if($product->type)
                    <div class="info-item">
                        <span class="info-label">TYPE:</span>
                        <span class="info-value">{{ $product->type }}</span>
                    </div>
                @endif
                
                @if($product->volume)
                    <div class="info-item">
                        <span class="info-label">VOLUME:</span>
                        <span class="info-value">{{ $product->volume }}</span>
                    </div>
                @endif
                
                @if($product->usage)
                    <div class="info-item">
                        <span class="info-label">UTILISATION:</span>
                        <span class="info-value">{{ $product->usage }}</span>
                    </div>
                @endif
                
                <div class="info-item">
                    <span class="info-label">PRIX:</span>
                    <span class="info-value" style="font-size: 1.5rem; font-weight: 900; color: #144586;">
                        {{ number_format($product->price, 2) }} MAD
                    </span>
                </div>
            </div>

            @if($product->certifications && count($product->certifications) > 0)
                <div class="certifications">
                    @foreach($product->certifications as $certification)
                        <span class="cert-badge">{{ $certification }}</span>
                    @endforeach
                </div>
            @endif

            @if($product->description)
                <div class="description">
                    <p>{!! nl2br(e($product->description)) !!}</p>
                </div>
            @endif

            @if($product->badges && count($product->badges) > 0)
                <div class="certifications">
                    @foreach($product->badges as $badge)
                        <span class="cert-badge" style="background: linear-gradient(135deg, #b6b4ad, #a5a39a);">
                            {{ $badge }}
                        </span>
                    @endforeach
                </div>
            @endif

            <!-- Cart Section (Optional - you can add cart functionality later) -->
            <div class="cart-section">
                <div class="quantity-selector">
                    <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">−</button>
                    <input type="number" id="quantity" class="quantity-input" value="1" min="1" readonly>
                    <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                </div>
                <button type="button" class="add-to-cart-btn" onclick="addToCart()">
                    <i class="fas fa-shopping-cart"></i> Ajouter au Panier
                </button>
                <span class="price-display" id="totalPrice">{{ number_format($product->price, 2) }} MAD</span>
            </div>
        </div>
    </div>

    <!-- Spécifications techniques -->
    @if($product->technical_specs && count($product->technical_specs) > 0)
        <div class="tech-specs">
            <div class="specs-header">
                <h3>Spécifications Techniques</h3>
            </div>
            <table class="specs-table">
                <thead>
                    <tr>
                        <th>Propriété</th>
                        <th>Unité</th>
                        <th>Valeur</th>
                        <th>Norme</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($product->technical_specs as $spec)
                        <tr>
                            <td>{{ $spec['property'] ?? '-' }}</td>
                            <td>{{ $spec['unit'] ?? '-' }}</td>
                            <td>{{ $spec['value'] ?? '-' }}</td>
                            <td>{{ $spec['standard'] ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    @if($product->datasheet_url)
        <div class="download-section">
            <a href="{{ $product->datasheet_url }}" class="download-btn" download target="_blank">
                📄 Télécharger la Fiche Technique
            </a>
        </div>
    @endif
</div>

<script>
let currentQuantity = 1;
const productPrice = {{ $product->price }};

function changeMainImage(src) {
    document.getElementById('mainProductImage').src = src;
    
    // Mettre à jour la classe active
    document.querySelectorAll('.thumbnail-gallery img').forEach(img => {
        img.classList.remove('active');
    });
    event.target.classList.add('active');
}

function changeQuantity(change) {
    const quantityInput = document.getElementById('quantity');
    currentQuantity = Math.max(1, currentQuantity + change);
    quantityInput.value = currentQuantity;
    updatePrice();
}

function updatePrice() {
    const totalPrice = (productPrice * currentQuantity).toFixed(2);
    document.getElementById('totalPrice').textContent = `${totalPrice} MAD`;
}

function addToCart() {
    @guest
        // Redirect to login if not authenticated
        window.location.href = '{{ route('login') }}';
        return;
    @endguest

    const button = document.querySelector('.add-to-cart-btn');
    const originalText = button.innerHTML;
    
    // Animation du bouton
    button.style.transform = 'scale(0.95)';
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ajout...';
    button.disabled = true;
    
    // Send POST request to add to cart
    fetch('{{ route('cart.add', $product) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            quantity: currentQuantity
        })
    })
    .then(response => response.json())
    .then(data => {
        // Success animation
        button.innerHTML = '<i class="fas fa-check"></i> Ajouté!';
        button.style.background = 'linear-gradient(135deg, #28a745, #20c997)';
        
        // Update cart count badge in header
        updateCartCount();
        
        // Restore button after 2 seconds
        setTimeout(() => {
            button.style.transform = 'scale(1)';
            button.innerHTML = originalText;
            button.style.background = 'linear-gradient(135deg, #144586, #0f3663)';
            button.disabled = false;
        }, 2000);
    })
    .catch(error => {
        console.error('Error:', error);
        button.innerHTML = '<i class="fas fa-times"></i> Erreur';
        button.style.background = 'linear-gradient(135deg, #dc3545, #c82333)';
        
        setTimeout(() => {
            button.style.transform = 'scale(1)';
            button.innerHTML = originalText;
            button.style.background = 'linear-gradient(135deg, #144586, #0f3663)';
            button.disabled = false;
        }, 2000);
    });
}

// Update cart count in header
function updateCartCount() {
    fetch('{{ route('cart.count') }}')
        .then(response => response.json())
        .then(data => {
            const cartBadge = document.getElementById('cart-count');
            if (cartBadge) {
                cartBadge.textContent = data.count;
                // Animate the badge
                cartBadge.style.transform = 'scale(1.3)';
                setTimeout(() => {
                    cartBadge.style.transform = 'scale(1)';
                }, 300);
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Effet hover sur les lignes du tableau
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.specs-table tbody tr').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'translateX(5px)';
        });
        row.addEventListener('mouseleave', function() {
            this.style.transform = 'translateX(0)';
        });
    });
});
</script>

@endsection
