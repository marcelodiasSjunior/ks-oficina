@extends('layouts.app')
@php
use Illuminate\Support\Str;
@endphp
@section('title', 'Produtos - Land Rover & Jaguar Parts | KS Oficina')
@section('description', 'Peças e componentes exclusivos para Land Rover e Jaguar. Produtos originais, diagnóstico avançado e garantia. Compre online em CURITIBA.')
@section('keywords', 'peças Land Rover, peças Jaguar, componentes Land Rover Jaguar, diagnóstico, CURITIBA')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/frontend/products.css') }}?v={{ filemtime(public_path('css/frontend/products.css')) }}">
@endsection

@section('content')
<div class="page-header">
    <div class="container">
        <p>Peças originais e componentes especializados para Land Rover e Jaguar. Garantia de qualidade, compatibilidade certificada e atendimento especializado.</p>
    </div>
</div>

<div class="container">
    <!-- Filter Bar -->
    <div class="filter-bar" role="search" aria-label="Filtros de produtos">
        <form action="{{ route('products.index') }}" method="GET">
            <div class="filter-category">
                <label for="category-filter">Categorias:</label>
                <select id="category-filter" name="category" aria-label="Filtrar produtos por categoria" onchange="this.form.submit()">
                    <option value="">Todas as Categorias</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <input type="search" id="search-input" name="search" placeholder="Buscar produtos..." value="{{ request('search') }}" aria-label="Buscar produtos por nome ou descrição">

            <button type="submit" class="filter-search-btn" aria-label="Executar busca de produtos">
                <span class="filter-search-icon" aria-hidden="true">
                    <i data-feather="search"></i>
                </span>
                <span>Buscar</span>
            </button>
        </form>
    </div>

    <!-- Products Grid -->
    @if($products->count() > 0)
    <div class="products-grid" role="region" aria-label="Lista de produtos disponíveis">
        @foreach($products as $product)
        <article class="product-card">
            <a href="{{ route('products.show', $product->slug) }}" class="product-image">
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }} - Peça para Land Rover/Jaguar">
                @else
                <span style="font-size:40px;">🔧</span>
                @endif
                @if($product->hasPromotion())
                <div class="product-badge" aria-label="Produto em promoção">PROMOÇÃO</div>
                @endif
            </a>

            <div class="product-info">
                <div class="product-category">{{ $product->category->name }}</div>
                <h3 class="product-name">{{ $product->name }}</h3>
                <p class="product-description">{{ Str::limit($product->description, 80) }}</p>

                <div class="product-price">
                    <small class="{{ $product->hasPromotion() ? '' : 'price-old-placeholder' }}" aria-hidden="{{ $product->hasPromotion() ? 'false' : 'true' }}">
                        @if($product->hasPromotion())
                        R$ {{ number_format($product->sale_price, 2, ',', '.') }}
                        @else
                        &nbsp;
                        @endif
                    </small>
                    <span aria-label="Preço: R$ {{ number_format($product->getCurrentPrice(), 2, ',', '.') }}">
                        R$ {{ number_format($product->getCurrentPrice(), 2, ',', '.') }}
                    </span>
                </div>

                <div class="product-stock {{ $product->hasStock() ? 'in-stock' : 'out-of-stock' }}" role="status">
                    @if($product->hasStock())
                    ✓ Em estoque ({{ $product->stock_quantity }} unidades)
                    @else
                    ✗ Esgotado
                    @endif
                </div>

                @php
                $cart = session('cart', []);
                $cartQty = isset($cart[$product->id]) ? $cart[$product->id]['quantity'] : 0;
                @endphp

                <div class="product-actions {{ $cartQty > 0 ? 'is-qty-state' : 'is-add-state' }}">
                    <a href="{{ route('products.show', $product->slug) }}" class="btn-view">
                        DETALHES
                    </a>

                    @if($product->hasStock())
                        @if($cartQty > 0)
                        <form action="{{ route('cart.update', $product->id) }}" method="POST" style="margin:0; width: 100%;" class="add-to-cart-form" data-product-id="{{ $product->id }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="cart-quantity-controls">
                                <button type="submit" name="action" value="decrement" class="btn-qty" @if($cartQty <= 1) disabled @endif aria-label="Diminuir quantidade">−</button>
                                <span class="qty-value" data-current-qty="{{ $cartQty }}">{{ $cartQty }}</span>
                                <button type="submit" name="action" value="increment" class="btn-qty" @if($cartQty >= $product->stock_quantity) disabled @endif aria-label="Aumentar quantidade">+</button>
                                <button type="submit" name="action" value="remove" class="btn-remove-cart" aria-label="Remover do carrinho">Remover</button>
                            </div>
                        </form>
                        @else
                        <form action="{{ route('cart.add') }}" method="POST" style="margin:0; width: 100%;" class="add-to-cart-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="btn-add-cart" aria-label="Adicionar {{ $product->name }} ao carrinho">
                                <span style="vertical-align: middle; display: inline-block; margin-right: 8px;">
                                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg" style="position: relative; top: 2px;">
                                        <rect width="22" height="22" rx="6" fill="#27ae60" />
                                        <path d="M7.5 7.5H16L15.1 13.1C14.9 14.2 14.1 15 13 15H8.5C7.7 15 7 14.3 7 13.5V8C7 7.7 7.2 7.5 7.5 7.5Z" fill="white" />
                                        <circle cx="9.5" cy="17" r="1" fill="white" />
                                        <circle cx="13.5" cy="17" r="1" fill="white" />
                                    </svg>
                                </span>
                                COMPRAR
                            </button>
                        </form>
                        @endif
                    @else
                        <button class="btn-add-cart" disabled aria-disabled="true">ESGOTADO</button>
                    @endif
                </div>
            </div>
        </article>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="pagination">
        {{ $products->links() }}
    </div>
    @else
    <div class="empty-state">
        <span class="empty-state-icon">🔍</span>
        <h2>Nenhum produto encontrado</h2>
        <p>Tente buscar por outros termos ou navegue por nossas categorias.</p>
        <a href="{{ route('home') }}">← Voltar para Home</a>
    </div>
    @endif
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.feather) {
            window.feather.replace();
        }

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
        
        function showToast(message, isError = false) {
            window.ksNotify(message, isError ? 'error' : 'success');
        }

        // ===== FUNÇÃO PARA CRIAR BOTÃO "ADICIONAR" =====
        function createAddButton(productId, token) {
            return `
            <form action="/carrinho/adicionar" method="POST" class="add-to-cart-form" style="margin:0; width: 100%;">
                <input type="hidden" name="_token" value="${token}">
                <input type="hidden" name="product_id" value="${productId}">
                <button type="submit" class="btn-add-cart" aria-label="Adicionar ao carrinho">
                    <span style="vertical-align: middle; display: inline-block; margin-right: 8px;">
                        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg" style="position: relative; top: 2px;">
                            <rect width="22" height="22" rx="6" fill="#27ae60"/>
                            <path d="M7.5 7.5H16L15.1 13.1C14.9 14.2 14.1 15 13 15H8.5C7.7 15 7 14.3 7 13.5V8C7 7.7 7.2 7.5 7.5 7.5Z" fill="white"/>
                            <circle cx="9.5" cy="17" r="1" fill="white"/>
                            <circle cx="13.5" cy="17" r="1" fill="white"/>
                        </svg>
                    </span>
                    COMPRAR
                </button>
            </form>
        `;
        }

        // ===== FUNÇÃO PARA REATIVAR EVENTOS EM NOVOS FORMS =====
        function attachFormEvents() {
            document.querySelectorAll('form.add-to-cart-form').forEach(form => {
                // Remove eventos antigos para não duplicar
                form.removeEventListener('submit', handleSubmit);
                // Adiciona novo evento
                form.addEventListener('submit', handleSubmit);
            });
        }

        // ===== HANDLER PRINCIPAL DO SUBMIT =====
        async function handleSubmit(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const form = e.currentTarget;
            const actionUrl = form.getAttribute('action');
            
            console.log('Action URL:', actionUrl);
            
            // Descobrir qual botão foi clicado
            let clickedButton = null;
            let clickedAction = null;
            
            // Método 1: Verificar o activeElement
            if (document.activeElement && document.activeElement.tagName === 'BUTTON' && form.contains(document.activeElement)) {
                clickedButton = document.activeElement;
                clickedAction = clickedButton.getAttribute('value');
            }
            
            // Método 2: Se não achou, procurar por botões com focus
            if (!clickedAction) {
                const buttons = form.querySelectorAll('button[type="submit"]');
                buttons.forEach(btn => {
                });
            }
            
            // Método 3: Fallback pelo texto do botão
            if (!clickedAction && clickedButton) {
                const buttonText = clickedButton.textContent.trim();
                if (buttonText === '+') clickedAction = 'increment';
                else if (buttonText === '−' || buttonText === '-') clickedAction = 'decrement';
                else if (buttonText === 'Remover') clickedAction = 'remove';
                else if (buttonText.includes('ADICIONAR') || buttonText.includes('COMPRAR')) clickedAction = 'add';
            }
            
            console.log('Botão clicado:', clickedAction, clickedButton);

            // 1️⃣ ADICIONAR PRODUTO
            if (actionUrl.includes('/carrinho/adicionar')) {
                console.log('Adicionando produto...');
                
                const btn = form.querySelector('button[type="submit"]');
                const originalText = btn.innerHTML;
                
                btn.disabled = true;
                btn.innerHTML = 'Adicionando...';
                
                fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                    },
                    body: new FormData(form)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('Produto adicionado ao carrinho!');

                        if (data.cart_count !== undefined) {
                            updateHeaderCartCount(data.cart_count);
                        }
                        
                        const productId = form.querySelector('[name="product_id"]').value;
                        const token = form.querySelector('[name=_token]').value;
                        const actionsContainer = form.closest('.product-actions');
                        
                        // Troca para controles de quantidade
                        const controlsHtml = `
                        <form action="/carrinho/${productId}" method="POST" class="add-to-cart-form" style="margin:0; width: 100%;" data-product-id="${productId}">
                            <input type="hidden" name="_token" value="${token}">
                            <input type="hidden" name="_method" value="PATCH">
                            <input type="hidden" name="product_id" value="${productId}">
                            <div class="cart-quantity-controls">
                                <button type="submit" name="action" value="decrement" class="btn-qty" disabled aria-label="Diminuir quantidade">−</button>
                                <span class="qty-value" data-current-qty="1">1</span>
                                <button type="submit" name="action" value="increment" class="btn-qty" aria-label="Aumentar quantidade">+</button>
                                <button type="submit" name="action" value="remove" class="btn-remove-cart" aria-label="Remover do carrinho">Remover</button>
                            </div>
                        </form>
                        `;
                        
                        form.outerHTML = controlsHtml;
                        if (actionsContainer) {
                            actionsContainer.classList.remove('is-add-state');
                            actionsContainer.classList.add('is-qty-state');
                        }
                        attachFormEvents(); // Reativar eventos nos novos forms
                    } else {
                        showToast(data.message || 'Erro ao adicionar', true);
                        btn.disabled = false;
                        btn.innerHTML = originalText;
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    btn.disabled = false;
                    btn.innerHTML = 'Tentar novamente';
                    showToast('Erro ao adicionar ao carrinho.', true);
                });
                
                return;
            }
            
            // 2️⃣ ATUALIZAR QUANTIDADE (PATCH)
            if (actionUrl.match(/\/carrinho\/\d+$/) && form.querySelector('input[name="_method"][value="PATCH"]')) {
                
                if (!clickedAction) {
                    console.error('Não foi possível determinar a ação');
                    return;
                }
                
                console.log('Atualizando carrinho. Ação:', clickedAction);
                
                // Se for remoção, confirmar
                if (clickedAction === 'remove') {
                    const confirmed = await window.ksConfirm('Remover este item do carrinho?', {
                        confirmText: 'Remover',
                        cancelText: 'Cancelar'
                    });

                    if (!confirmed) {
                        return;
                    }
                }

                const formData = new FormData(form);
                formData.append('action', clickedAction);
                
                // Desabilitar APENAS o botão clicado
                if (clickedButton) {
                    clickedButton.disabled = true;
                    clickedButton.style.opacity = '0.5';
                }

                fetch(actionUrl, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Resposta:', data);

                    if (data.success) {
                        showToast(data.message || 'Carrinho atualizado!');

                        if (data.item_removed || clickedAction === 'remove') {
                            // Se o item foi removido, voltar ao botão "ADICIONAR"
                            const productId = form.querySelector('[name="product_id"]').value;
                            const token = form.querySelector('[name=_token]').value;
                            const actionsContainer = form.closest('.product-actions');
                            const newForm = createAddButton(productId, token);
                            form.outerHTML = newForm;
                            if (actionsContainer) {
                                actionsContainer.classList.remove('is-qty-state');
                                actionsContainer.classList.add('is-add-state');
                            }
                            attachFormEvents(); // Reativar eventos
                        } else if (data.cart_qty !== undefined) {
                            // Atualizar a quantidade exibida
                            const qtySpan = form.querySelector('.qty-value');
                            if (qtySpan) {
                                qtySpan.textContent = data.cart_qty;
                                qtySpan.dataset.currentQty = data.cart_qty;
                            }

                            // Atualizar estado dos botões baseado na nova quantidade
                            const decrementBtn = form.querySelector('button[value="decrement"]');
                            const incrementBtn = form.querySelector('button[value="increment"]');
                            
                            if (decrementBtn) {
                                decrementBtn.disabled = data.cart_qty <= 1;
                            }
                            
                            // Reativar o botão clicado (se ainda existir no form)
                            if (clickedButton && form.contains(clickedButton)) {
                                clickedButton.disabled = false;
                                clickedButton.style.opacity = '1';
                            }
                        }
                    } else {
                        showToast(data.message || 'Erro ao atualizar', true);
                        if (clickedButton && form.contains(clickedButton)) {
                            clickedButton.disabled = false;
                            clickedButton.style.opacity = '1';
                        }
                    }
                    
                    // Atualizar contador do carrinho no header
                    if (data.cart_count !== undefined) {
                        updateHeaderCartCount(data.cart_count);
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    showToast('Erro ao atualizar carrinho', true);
                    if (clickedButton && form.contains(clickedButton)) {
                        clickedButton.disabled = false;
                        clickedButton.style.opacity = '1';
                    }
                });
                
                return;
            }
        }

        // ===== INICIALIZAR EVENTOS NOS FORMS EXISTENTES =====
        attachFormEvents();

        // FILTER FORM - AJAX (mantido)
        const filterForm = document.querySelector('.filter-bar form');
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(filterForm);
                const params = new URLSearchParams(formData).toString();
                const grid = document.querySelector('.products-grid');

                if (grid) {
                    grid.innerHTML = '<div style="grid-column: 1/-1; text-align:center; padding:40px 0;">Carregando...</div>';
                }

                fetch(filterForm.getAttribute('action') + '?' + params, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        const temp = document.createElement('div');
                        temp.innerHTML = html;
                        const newGrid = temp.querySelector('.products-grid');
                        if (newGrid && grid) {
                            grid.replaceWith(newGrid);
                        }
                        window.history.pushState({}, '', filterForm.getAttribute('action') + '?' + params);
                        
                        // Reativar eventos dos forms do carrinho após o filtro
                        attachFormEvents();
                    });
            });
        }
    });
</script>
@endsection