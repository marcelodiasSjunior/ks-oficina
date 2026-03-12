@extends('layouts.app')

@section('title', 'Carrinho de Compras - Peças Land Rover & Jaguar | KS Oficina')
@section('description', 'Finalize sua compra de peças originais para Land Rover e Jaguar. Produtos certificados, garantia especializada e atendimento exclusivo para o seu Land Rover & Jaguar.')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/frontend/cart.css') }}?v={{ filemtime(public_path('css/frontend/cart.css')) }}">
@endsection

@section('content')
<div class="page-header">
    <div class="container">
        <h1>SEU CARRINHO</h1>
        <p>Revise seus itens e finalize o pedido via WhatsApp</p>
    </div>
</div>

<div class="container">
    @if(empty($cart) || count($cart) === 0)
    <div class="empty-cart">
        <span class="empty-cart-icon">🛒</span>
        <h2>Seu carrinho está vazio</h2>
        <p>Adicione produtos para continuar sua compra</p>
        <a href="{{ route('products.index') }}" aria-label="Continuar comprando">
            CONTINUAR COMPRANDO
        </a>
    </div>
    @else
    <div class="cart-container">
        <!-- Cart Items -->
        <section class="cart-items" aria-label="Itens do carrinho">
            @foreach($cart as $item)
            <article class="cart-item" data-product-id="{{ $item['product_id'] }}">
                <div class="cart-item-image" aria-hidden="true">
                    @if(isset($item['image']))
                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}">
                    @else
                    🔧
                    @endif
                </div>

                <div class="cart-item-info">
                    <h3>{{ $item['name'] }}</h3>
                    <div class="cart-item-price" aria-label="Preço unitário: R$ {{ number_format($item['price'], 2, ',', '.') }}">
                        R$ {{ number_format($item['price'], 2, ',', '.') }}
                    </div>

                    <form action="{{ route('cart.update', $item['product_id']) }}"
                        method="POST"
                        class="cart-item-quantity"
                        aria-label="Formulário para atualizar quantidade de {{ $item['name'] }}">
                        @csrf
                        @method('PATCH')
                        <button type="button"
                            class="qty-btn"
                            onclick="updateQuantity(this, -1)"
                            aria-label="Diminuir quantidade de {{ $item['name'] }}">−</button>

                        <input type="number"
                            name="quantity"
                            class="qty-input"
                            value="{{ $item['quantity'] }}"
                            min="1"
                            aria-label="Quantidade de {{ $item['name'] }}: {{ $item['quantity'] }}"
                            readonly>

                        <button type="button"
                            class="qty-btn"
                            onclick="updateQuantity(this, 1)"
                            aria-label="Aumentar quantidade de {{ $item['name'] }}">+</button>

                        <button type="submit" class="btn-update-qty" aria-label="Atualizar quantidade">
                            Atualizar
                        </button>
                    </form>
                </div>

                <div class="cart-item-actions">
                    <div class="cart-item-total"
                        aria-label="Subtotal para {{ $item['name'] }}: R$ {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}">
                        R$ {{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}
                    </div>

                    <form action="{{ route('cart.remove', $item['product_id']) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-remove" aria-label="Remover {{ $item['name'] }} do carrinho">
                            🗑️ Remover
                        </button>
                    </form>
                </div>
            </article>
            @endforeach

            <form action="{{ route('cart.clear') }}"
                method="POST"
                data-confirm="Limpar todo o carrinho?"
                data-confirm-ok="Limpar"
                aria-label="Limpar todo o carrinho">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-clear">
                    🗑️ Limpar Carrinho
                </button>
            </form>
        </section>

        <!-- Cart Summary -->
        <aside class="cart-summary" aria-label="Resumo do pedido">
            <h2>RESUMO DO PEDIDO</h2>

            <div class="summary-row">
                <span>Subtotal:</span>
                <span class="summary-subtotal-value" aria-label="Subtotal: R$ {{ number_format($total, 2, ',', '.') }}">
                    R$ {{ number_format($total, 2, ',', '.') }}
                </span>
            </div>

            <div class="summary-row total">
                <span>Total:</span>
                <span class="summary-total-value" aria-label="Total a pagar: R$ {{ number_format($total, 2, ',', '.') }}">
                    R$ {{ number_format($total, 2, ',', '.') }}
                </span>
            </div>

            <form action="{{ route('cart.checkout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-checkout" aria-label="Finalizar pedido via WhatsApp">
                    📱 FINALIZAR VIA WHATSAPP
                </button>
            </form>

            <a href="{{ route('products.index') }}" class="btn-continue" aria-label="Voltar para continuar comprando">
                CONTINUAR COMPRANDO
            </a>

            <div class="info-box">
                <h3>📱 Como funciona?</h3>
                <p>
                    Ao clicar em "Finalizar via WhatsApp", você será redirecionado para nosso WhatsApp
                    com um resumo completo do seu pedido. Nossa equipe irá atendê-lo para finalizar a compra!
                </p>
            </div>
        </aside>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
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

    function updateQuantity(button, change) {
        'use strict';

        const form = button.closest('form');
        if (!form) return;

        const input = form.querySelector('input[name="quantity"]');
        if (!input) return;

        const currentValue = parseInt(input.value, 10);
        if (isNaN(currentValue)) return;

        const newValue = currentValue + change;

        if (newValue >= 1) {
            input.value = newValue;
            // Auto-submit ao alterar quantidade
            submitCartUpdate(form);
        }
    }

    function updateSummary(cartTotal) {
        if (cartTotal === undefined || cartTotal === null) {
            return;
        }

        const formattedTotal = 'R$ ' + cartTotal;
        const summarySubtotal = document.querySelector('.summary-subtotal-value');
        const summaryTotal = document.querySelector('.summary-total-value');

        if (summarySubtotal) {
            summarySubtotal.innerHTML = formattedTotal;
            summarySubtotal.setAttribute('aria-label', 'Subtotal: ' + formattedTotal);
        }

        if (summaryTotal) {
            summaryTotal.innerHTML = formattedTotal;
            summaryTotal.setAttribute('aria-label', 'Total a pagar: ' + formattedTotal);
        }
    }

    function submitCartUpdate(form) {
        const formData = new FormData(form);
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn ? submitBtn.innerHTML : 'Atualizar';

        // Mostrar loading
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = 'Atualizando...';
        }

        fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Atualizar total do item
                    const cartItem = form.closest('.cart-item');
                    const totalSpan = cartItem.querySelector('.cart-item-total');
                    if (totalSpan && data.item_total) {
                        totalSpan.innerHTML = 'R$ ' + data.item_total;
                        totalSpan.setAttribute('aria-label', 'Subtotal: R$ ' + data.item_total);
                    }

                    // Atualizar total geral
                    updateSummary(data.cart_total);

                    if (data.cart_count !== undefined) {
                        updateHeaderCartCount(data.cart_count);
                    }

                    showToast('Carrinho atualizado!');
                }
            })
            .catch(error => {
                showToast('Erro ao atualizar carrinho', true);
            })
            .finally(() => {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = originalText;
                }
            });
    }

    // Adicionar confirmação para remover item
    document.querySelectorAll('form[action*="/carrinho/"][method="POST"]').forEach(form => {
        if (!form.querySelector('input[name="_method"][value="DELETE"]')) {
            return;
        }

        if (form.action.endsWith('/carrinho')) {
            return;
        }

        form.addEventListener('submit', async function(e) {
            e.preventDefault();

            const confirmed = await window.ksConfirm('Remover este item do carrinho?', {
                confirmText: 'Remover',
                cancelText: 'Cancelar'
            });

            if (!confirmed) return;

            const formData = new FormData(form);
            const cartItem = form.closest('.cart-item');

            fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': form.querySelector('[name=_token]').value,
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        cartItem.remove();

                        if (data.cart_count !== undefined) {
                            updateHeaderCartCount(data.cart_count);
                        }

                        // Atualizar total geral
                        updateSummary(data.cart_total);

                        // Verificar se carrinho ficou vazio
                        const remainingItems = document.querySelectorAll('.cart-item').length;
                        if (remainingItems === 0) {
                            location.reload(); // Recarrega para mostrar empty state
                        } else {
                            showToast('Item removido!');
                        }
                    }
                })
                .catch(error => {
                    showToast('Erro ao remover item', true);
                });
        });
    });

    // Limpar carrinho com AJAX
    const clearForm = document.querySelector('form[action*="cart.clear"]');
    if (clearForm) {
        clearForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const confirmed = await window.ksConfirm('Limpar todo o carrinho?', {
                confirmText: 'Limpar',
                cancelText: 'Cancelar'
            });

            if (!confirmed) return;

            fetch(clearForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': clearForm.querySelector('[name=_token]').value,
                    },
                    body: new FormData(clearForm)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        updateHeaderCartCount(0);
                        location.reload(); // Recarrega para mostrar empty state
                    }
                })
                .catch(error => {
                    showToast('Erro ao limpar carrinho', true);
                });
        });
    }

    // Toast feedback
    function showToast(message, isError = false) {
        window.ksNotify(message, isError ? 'error' : 'success');
    }

    // Impedir submissão padrão do form de atualização
    document.querySelectorAll('form.cart-item-quantity').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitCartUpdate(this);
        });
    });
</script>
@endsection