<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log; // <-- Añadimos esta importación

class StoreController extends Controller
{
    // 1. Lista todos los productos
    public function index()
    {
        $products = Product::all();
        return view('store.index', compact('products'));
    }

    // 2. Muestra el formulario de checkout para un producto
    public function checkout(Product $product)
    {
        return view('store.checkout', compact('product'));
    }

    // 3. Procesa el pago: llama a Stripe, guarda pedido, notifica Telegram
    public function processCheckout(Request $request, Product $product)
    {
        // Llamada a la API de Stripe para crear un PaymentIntent
        $response = Http::asForm()
            ->withBasicAuth(config('services.stripe.secret'), '')
            ->post('https://api.stripe.com/v1/payment_intents', [
                'amount'                  => intval($product->price * 100), // en centavos
                'currency'                => 'usd',
                'payment_method_types[]'  => 'card',
                'confirm'                 => 'false',
            ]);

        $stripeData = $response->json();

        if ($response->successful()) {
            // Guardar el pedido en la base de datos
            $order = Order::create([
                'product_id'        => $product->id,
                'customer_name'     => $request->customer_name,
                'total'             => $product->price,
                'status'            => 'paid',
                'stripe_payment_id' => $stripeData['id'],
            ]);

            // Enviar notificación a Telegram
            $this->notifyTelegram($order, $product);

            return redirect('/')->with('success', '✅ Pedido procesado correctamente.');
        }

        return back()->withErrors('❌ Error al procesar el pago: ' . ($stripeData['error']['message'] ?? 'Error desconocido'));
    }

    // Escapa caracteres especiales para MarkdownV2 de Telegram
    private function escapeTelegramMarkdown(string $text): string
    {
        // Caracteres que deben escaparse en MarkdownV2
        $chars = ['_', '*', '[', ']', '(', ')', '~', '`', '>', '#', '+', '-', '=', '|', '{', '}', '.', '!'];
        foreach ($chars as $char) {
            $text = str_replace($char, '\\' . $char, $text);
        }
        return $text;
    }

    // Método privado: envía mensaje al bot de Telegram
    private function notifyTelegram(Order $order, Product $product): void
    {
        $token  = config('services.telegram.token');
        $chatId = config('services.telegram.chat_id');

        // Escapamos los valores dinámicos para evitar errores de parseo
        $nombre    = $this->escapeTelegramMarkdown($order->customer_name);
        $producto  = $this->escapeTelegramMarkdown($product->name);
        $total     = $this->escapeTelegramMarkdown((string) $order->total);
        $estado    = $this->escapeTelegramMarkdown($order->status);
        $stripeId  = $this->escapeTelegramMarkdown($order->stripe_payment_id);

        $mensaje = "🛒 *Nuevo pedido recibido*\n" .
                   "👤 Cliente: {$nombre}\n" .
                   "📦 Producto: {$producto}\n" .
                   "💰 Total: S/ {$total}\n" .
                   "✅ Estado: {$estado}\n" .
                   "🔑 Stripe ID: {$stripeId}";

        $response = Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
            'chat_id'    => $chatId,
            'text'       => $mensaje,
            'parse_mode' => 'MarkdownV2',
        ]);

        // Temporal para depurar — ver en storage/logs/laravel.log
        Log::info('Telegram response: ' . $response->body()); // <-- Le quitamos la barra invertida inicial (\)
    } 
}