<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $cartSessionKey = 'cart';

    public function getCart(): array
    {
        return Session::get($this->cartSessionKey, []);
    }

    public function addItem(int $productId, string $productName, float $price, int $quantity = 1): void
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product_id' => $productId,
                'name' => $productName,
                'price' => $price,
                'quantity' => $quantity,
            ];
        }

        Session::put($this->cartSessionKey, $cart);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }
            Session::put($this->cartSessionKey, $cart);
        }
    }

    public function removeItem(int $productId): void
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put($this->cartSessionKey, $cart);
        }
    }

    public function clear(): void
    {
        Session::forget($this->cartSessionKey);
    }

    /**
     * NOVO MÉTODO: Calcula o total a partir de um carrinho específico
     */
    public function calculateTotal(?array $cart = null): float
    {
        $cart = $cart ?? $this->getCart();
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return $total;
    }

    /**
     * MÉTODO MODIFICADO: Usa o calculateTotal para evitar duplicação
     */
    public function getTotal(): float
    {
        return $this->calculateTotal();
    }

    public function getItemCount(): int
    {
        $cart = $this->getCart();
        $count = 0;

        foreach ($cart as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    public function isEmpty(): bool
    {
        return empty($this->getCart());
    }

    public function generateWhatsAppMessage(): string
    {
        $cart = $this->getCart();
        $message = "*Pedido KS Oficina*\n\n";

        foreach ($cart as $item) {
            $message .= "• {$item['name']}\n";
            $message .= "  Qtd: {$item['quantity']}\n";
            $message .= "  Preço: R$ " . number_format($item['price'], 2, ',', '.') . "\n";
            $message .= "  Subtotal: R$ " . number_format($item['price'] * $item['quantity'], 2, ',', '.') . "\n\n";
        }

        $message .= "*Total: R$ " . number_format($this->getTotal(), 2, ',', '.') . "*";

        return $message; // ✅ REMOVI o urlencode daqui - deve ser feito no controller
    }

    // Em CartService.php, adicione um método para atualizar sem múltiplas leituras
    public function updateQuantityOptimized(int $productId, int $quantity): array
    {
        $cart = Session::get($this->cartSessionKey, []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            Session::put($this->cartSessionKey, $cart);
        }

        return $cart; // Retorna o carrinho atualizado
    }
}
