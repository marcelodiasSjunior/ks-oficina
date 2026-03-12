// public/js/frontend/cart.js

/**
 * Gerenciamento do Carrinho de Compras
 * KS Oficina - Frontend
 */

// ===== FUNÇÕES DE UTILIDADE =====
function showToast(message, isError = false) {
    const toast = document.getElementById('cart-toast');
    if (!toast) return;

    toast.textContent = message;
    toast.style.background = isError ? '#dc2626' : '#27ae60';
    toast.style.opacity = '1';

    setTimeout(() => {
        toast.style.opacity = '0';
    }, 2000);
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
            ADICIONAR
        </button>
    </form>
    `;
}

// ===== HANDLER PRINCIPAL DO SUBMIT DO CARRINHO =====
function handleCartSubmit(e) {
    e.preventDefault();
    e.stopPropagation();
    
    const form = e.currentTarget;
    const actionUrl = form.getAttribute('action');
    
    console.log('Cart Action URL:', actionUrl);
    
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
            if (btn === document.activeElement || btn.matches(':focus')) {
                clickedButton = btn;
                clickedAction = btn.getAttribute('value');
            }
        });
    }
    
    // Método 3: Fallback pelo texto do botão
    if (!clickedAction && clickedButton) {
        const buttonText = clickedButton.textContent.trim();
        if (buttonText === '+') clickedAction = 'increment';
        else if (buttonText === '−' || buttonText === '-') clickedAction = 'decrement';
        else if (buttonText === 'Remover') clickedAction = 'remove';
        else if (buttonText.includes('ADICIONAR')) clickedAction = 'add';
    }
    
    console.log('Botão clicado:', clickedAction);

    // 1️⃣ ADICIONAR PRODUTO
    if (actionUrl.includes('/carrinho/adicionar')) {
        handleAddToCart(form, clickedButton);
        return;
    }
    
    // 2️⃣ ATUALIZAR QUANTIDADE (PATCH)
    if (actionUrl.match(/\/carrinho\/\d+$/) && form.querySelector('input[name="_method"][value="PATCH"]')) {
        handleUpdateCart(form, clickedButton, clickedAction);
        return;
    }
}

// ===== HANDLER DE ADICIONAR AO CARRINHO =====
function handleAddToCart(form, clickedButton) {
    console.log('Adicionando produto...');
    
    const btn = form.querySelector('button[type="submit"]');
    const originalText = btn.innerHTML;
    
    btn.disabled = true;
    btn.innerHTML = 'Adicionando...';
    
    fetch(form.getAttribute('action'), {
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
            
            const productId = form.querySelector('[name="product_id"]').value;
            const token = form.querySelector('[name=_token]').value;
            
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
            attachCartFormEvents(); // Reativar eventos nos novos forms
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
}

// ===== HANDLER DE ATUALIZAR CARRINHO =====
function handleUpdateCart(form, clickedButton, clickedAction) {
    if (!clickedAction) {
        console.error('Não foi possível determinar a ação');
        return;
    }
    
    console.log('Atualizando carrinho. Ação:', clickedAction);
    
    // Se for remoção, confirmar
    if (clickedAction === 'remove' && !confirm('Remover este item do carrinho?')) {
        return;
    }

    const formData = new FormData(form);
    formData.append('action', clickedAction);
    
    // Desabilitar APENAS o botão clicado
    if (clickedButton) {
        clickedButton.disabled = true;
        clickedButton.style.opacity = '0.5';
    }

    fetch(form.getAttribute('action'), {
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
                const newForm = createAddButton(productId, token);
                form.outerHTML = newForm;
                attachCartFormEvents(); // Reativar eventos
            } else if (data.cart_qty !== undefined) {
                // Atualizar a quantidade exibida
                const qtySpan = form.querySelector('.qty-value');
                if (qtySpan) {
                    qtySpan.textContent = data.cart_qty;
                    qtySpan.dataset.currentQty = data.cart_qty;
                }

                // Atualizar estado dos botões baseado na nova quantidade
                const decrementBtn = form.querySelector('button[value="decrement"]');
                
                if (decrementBtn) {
                    decrementBtn.disabled = data.cart_qty <= 1;
                }
                
                // Reativar o botão clicado (se ainda existir no form)
                if (clickedButton && form.contains(clickedButton)) {
                    clickedButton.disabled = false;
                    clickedButton.style.opacity = '1';
                }
            }
            
            // Atualizar contador do carrinho no header
            updateCartCounter(data.cart_count);
            
        } else {
            showToast(data.message || 'Erro ao atualizar', true);
            if (clickedButton && form.contains(clickedButton)) {
                clickedButton.disabled = false;
                clickedButton.style.opacity = '1';
            }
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
}

// ===== ATUALIZAR CONTADOR DO CARRINHO =====
function updateCartCounter(count) {
    const cartCounter = document.querySelector('.cart-counter');
    if (cartCounter && count !== undefined) {
        cartCounter.textContent = count;
    }
}

// ===== FUNÇÃO PARA REATIVAR EVENTOS EM NOVOS FORMS =====
function attachCartFormEvents() {
    document.querySelectorAll('form.add-to-cart-form').forEach(form => {
        form.removeEventListener('submit', handleCartSubmit);
        form.addEventListener('submit', handleCartSubmit);
    });
}

// ===== INICIALIZAÇÃO =====
document.addEventListener('DOMContentLoaded', function() {
    attachCartFormEvents();
});