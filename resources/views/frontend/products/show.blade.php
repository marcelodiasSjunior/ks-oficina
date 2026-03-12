@extends('layouts.app')

@section('title', $product->name . ' | Peças para Land Rover & Jaguar - KS Oficina')
@section('description', $product->name . ' - Peça original certificada para Land Rover e Jaguar. Compatibilidade garantida, qualidade certificada e suporte técnico especializado.')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/frontend/products.css') }}?v={{ filemtime(public_path('css/frontend/products.css')) }}">
@endsection

@section('content')
<div class="container">
    <nav class="breadcrumb" aria-label="Caminho de navegação">
        <a href="{{ route('home') }}">Home</a> / 
        <a href="{{ route('products.index') }}">Produtos</a> / 
        <a href="{{ route('products.index', ['category' => $product->category_id]) }}">{{ $product->category->name }}</a> / 
        <span aria-current="page">{{ $product->name }}</span>
    </nav>

    <article class="product-detail">
        <!-- Product Image -->
        <div>
            <div class="product-image-main">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }} - Imagem do produto">
                @else
                    🔧
                @endif
            </div>
        </div>

        <!-- Product Details -->
        <div class="product-details-content">
            <div class="product-category-badge" aria-label="Categoria: {{ $product->category->name }}">
                {{ $product->category->name }}
            </div>
            
            <h1 class="product-title">{{ $product->name }}</h1>
            
            @if($product->sku)
                <div class="product-sku">SKU: <span aria-label="Código SKU: {{ $product->sku }}">{{ $product->sku }}</span></div>
            @endif

            <div class="product-price-section">
                @if($product->hasPromotion())
                    <div class="product-price-old" aria-label="Preço anterior: R$ {{ number_format($product->sale_price, 2, ',', '.') }}">
                        De: R$ {{ number_format($product->sale_price, 2, ',', '.') }}
                    </div>
                @endif
                <div class="product-price-current" aria-label="Preço atual: R$ {{ number_format($product->getCurrentPrice(), 2, ',', '.') }}">
                    R$ {{ number_format($product->getCurrentPrice(), 2, ',', '.') }}
                </div>
                <div class="product-price-installment">
                    ou 3x de R$ {{ number_format($product->getCurrentPrice() / 3, 2, ',', '.') }} sem juros
                </div>
            </div>

            @if($product->hasStock())
                <div class="product-stock-info" role="status" aria-live="polite">
                    ✓ Produto disponível em estoque ({{ $product->stock_quantity }} unidades)
                </div>
            @else
                <div class="product-stock-info out-of-stock" role="status" aria-live="polite">
                    ✗ Produto esgotado
                </div>
            @endif

            <!-- Add to Cart Form -->
            <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-detail-form">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                
                <div class="quantity-selector">
                    <label for="quantity">Quantidade:</label>
                    <div class="quantity-controls">
                        <button type="button" onclick="decrementQty()" aria-label="Diminuir quantidade">−</button>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" aria-label="Selecione a quantidade desejada" readonly>
                        <button type="button" onclick="incrementQty()" aria-label="Aumentar quantidade">+</button>
                    </div>
                </div>

                <button type="submit" class="btn-add-cart-large" @if(!$product->hasStock()) disabled aria-disabled="true" @endif>
                    @if($product->hasStock())
                        🛒 ADICIONAR AO CARRINHO
                    @else
                        PRODUTO ESGOTADO
                    @endif
                </button>
            </form>

            <!-- Product Meta -->
            <div class="product-meta">
                <div class="product-meta-item">
                    <span class="product-meta-label">Categoria:</span>
                    <span>{{ $product->category->name }}</span>
                </div>
                @if($product->supplier)
                    <div class="product-meta-item">
                        <span class="product-meta-label">Fornecedor:</span>
                        <span>{{ $product->supplier->name }}</span>
                    </div>
                @endif
                <div class="product-meta-item">
                    <span class="product-meta-label">Disponibilidade:</span>
                    <span>{{ $product->hasStock() ? 'Em estoque' : 'Esgotado' }}</span>
                </div>
            </div>
        </div>
    </article>

    <!-- Product Description -->
    @if($product->description)
        <section class="product-description-section">
            <h3>DESCRIÇÃO DO PRODUTO</h3>
            <p>{{ $product->description }}</p>
        </section>
    @endif

</div>
@endsection

@section('scripts')
<script>
    // Quantity controls
    function incrementQty() {
        const input = document.getElementById('quantity');
        const max = parseInt(input.getAttribute('max')) || 999;
        const current = parseInt(input.value) || 1;
        if (current < max) {
            input.value = current + 1;
        }
    }

    function decrementQty() {
        const input = document.getElementById('quantity');
        const current = parseInt(input.value) || 1;
        if (current > 1) {
            input.value = current - 1;
        }
    }

    // Add to cart feedback
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('.add-to-cart-detail-form');

        function updateHeaderCartCount(count) {
            if (typeof count === 'undefined' || count === null) {
                return;
            }

            const cartIcon = document.querySelector('.cart-icon');
            if (!cartIcon) {
                return;
            }

            let badge = cartIcon.querySelector('.cart-count');

            if (count > 0) {
                if (!badge) {
                    badge = document.createElement('span');
                    badge.className = 'cart-count';
                    cartIcon.appendChild(badge);
                }
                badge.textContent = String(count);
            } else if (badge) {
                badge.remove();
            }
        }
        
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const btn = form.querySelector('button[type="submit"]');
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = 'Adicionando...';
                
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                    },
                    body: new FormData(form)
                })
                .then(response => response.json().catch(() => null))
                .then(data => {
                    if (!data || data.success === false) {
                        throw new Error((data && data.message) ? data.message : 'Erro ao adicionar ao carrinho.');
                    }

                    btn.disabled = false;
                    btn.innerHTML = 'Adicionado!';

                    if (data.cart_count !== undefined) {
                        updateHeaderCartCount(data.cart_count);
                    }
                    
                    window.ksNotify('Produto adicionado ao carrinho!', 'success');
                    
                    setTimeout(() => {
                        btn.innerHTML = originalText;
                    }, 1200);
                })
                .catch(error => {
                    btn.disabled = false;
                    btn.innerHTML = 'Tentar novamente';
                    
                    window.ksNotify(error.message || 'Erro ao adicionar ao carrinho.', 'error', { duration: 3200 });
                });
            });
        }
    });
</script>
@endsection