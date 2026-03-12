<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        protected CartService $cartService,
        protected ProductService $productService
    ) {}

    public function index()
    {
        $cart = $this->cartService->getCart();
        $total = $this->cartService->getTotal();

        return view('frontend.cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        // ✅ OTIMIZADO: busca apenas campos necessários
        $product = $this->productService->getProductForCart($productId);

        if (!$product || !$product->is_active || !$product->hasStock()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Produto não disponível.'
                ], 400);
            }
            return redirect()->back()->with('error', 'Produto não disponível.');
        }

        $this->cartService->addItem(
            $product->id,
            $product->name,
            $product->getCurrentPrice(),
            $quantity
        );

        $cart = $this->cartService->getCart();
        $cartQty = isset($cart[$productId]) ? $cart[$productId]['quantity'] : $quantity;

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'cart_qty' => $cartQty,
                'cart_count' => $this->getCartQuantityCount($cart),
                'message' => 'Produto adicionado ao carrinho!'
            ]);
        }

        return redirect()->back()->with('success', 'Produto adicionado ao carrinho!');
    }

    public function update(Request $request, int $productId)
    {
        $cart = $this->cartService->getCart();

        if (!isset($cart[$productId])) {
            return $this->jsonResponse(false, 'Item não encontrado no carrinho', 400, $request);
        }

        $currentQty = $cart[$productId]['quantity'];
        $action = $request->input('action'); // Adicione um campo action
        $requestedQty = (int) $request->input('quantity', 0);

        // Determinar a nova quantidade baseada na ação
        $newQuantity = $currentQty;

        if ($action === 'increment') {
            $newQuantity = $currentQty + 1;
        } elseif ($action === 'decrement') {
            $newQuantity = $currentQty - 1;
        } elseif ($action === 'remove') {
            $newQuantity = 0;
        } elseif ($request->has('quantity')) {
            // Se veio quantity direto, é atualização absoluta
            $newQuantity = $requestedQty;
        }

        // Validações
        if ($newQuantity <= 0) {
            $this->cartService->removeItem($productId);
            $message = 'Produto removido do carrinho!';
            $itemRemoved = true;
            $cartQty = null;
        } else {
            // Valida estoque se aumentou
            if ($newQuantity > $currentQty) {
                $product = $this->productService->getProductForCart($productId);
                if (!$product || !$product->hasStock() || $newQuantity > $product->stock_quantity) {
                    return $this->jsonResponse(false, 'Quantidade maior que o estoque disponível.', 400, $request);
                }
            }

            $this->cartService->updateQuantity($productId, $newQuantity);
            $message = 'Quantidade atualizada!';
            $cartQty = $newQuantity;
            $itemRemoved = false;
        }

        // Recuperar carrinho atualizado apenas uma vez
        $updatedCart = $this->cartService->getCart();
        $total = $this->cartService->calculateTotal($updatedCart); // Crie este método

        return $this->jsonResponse(true, $message, 200, $request, [
            'cart_qty' => $cartQty,
            'cart_count' => $this->getCartQuantityCount($updatedCart),
            'cart_total' => number_format($total, 2, ',', '.'),
            'item_total' => $this->calculateItemTotal($updatedCart, $productId),
            'item_removed' => $itemRemoved
        ]);
    }

    private function jsonResponse($success, $message, $status = 200, $request = null, $extra = [])
    {
        if ($request && $request->ajax()) {
            return response()->json(array_merge([
                'success' => $success,
                'message' => $message
            ], $extra), $status);
        }

        return redirect()->back()->with(
            $success ? 'success' : 'error',
            $message
        );
    }

    private function calculateItemTotal($cart, $productId)
    {
        if (isset($cart[$productId])) {
            return number_format(
                $cart[$productId]['price'] * $cart[$productId]['quantity'],
                2,
                ',',
                '.'
            );
        }
        return null;
    }

    public function remove(int $productId)
    {
        $this->cartService->removeItem($productId);

        $cart = $this->cartService->getCart();
        $total = $this->cartService->getTotal();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'cart_count' => $this->getCartQuantityCount($cart),
                'cart_total' => number_format($total, 2, ',', '.'),
                'item_removed' => true,
                'message' => 'Produto removido do carrinho!'
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produto removido do carrinho!');
    }

    public function clear()
    {
        $this->cartService->clear();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'cart_count' => 0,
                'message' => 'Carrinho limpo!'
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Carrinho limpo!');
    }

    public function checkout()
    {
        if ($this->cartService->isEmpty()) {
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Seu carrinho está vazio!'
                ], 400);
            }
            return redirect()->route('cart.index')->with('error', 'Seu carrinho está vazio!');
        }

        $message = $this->cartService->generateWhatsAppMessage();
        $whatsappNumber = config('app.whatsapp_number', '5541998955302');
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);

        $this->cartService->clear();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'redirect' => $whatsappUrl,
                'message' => 'Redirecionando para WhatsApp...'
            ]);
        }

        return redirect()->away($whatsappUrl);
    }

    private function getCartQuantityCount(array $cart): int
    {
        return array_sum(array_column($cart, 'quantity'));
    }

    
}
