<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Checkout — {{ $product->name }}</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 40px auto; padding: 0 20px; }
        h1 { color: #2d3748; }
        .product-info { background: #f7fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 16px; margin-bottom: 24px; }
        label { display: block; margin-bottom: 6px; font-weight: bold; color: #4a5568; }
        input[type="text"] { width: 100%; padding: 10px; border: 1px solid #cbd5e0; border-radius: 6px; font-size: 1rem; box-sizing: border-box; }
        .btn { background: #4f46e5; color: white; padding: 12px 24px; border: none; border-radius: 6px; font-size: 1rem; cursor: pointer; width: 100%; margin-top: 16px; }
        .btn:hover { background: #4338ca; }
        .back { display: inline-block; margin-top: 16px; color: #718096; text-decoration: none; }
        .error { color: #e53e3e; background: #fff5f5; border: 1px solid #fc8181; padding: 10px; border-radius: 6px; margin-bottom: 16px; }
        .test-cards { background: #fffbeb; border: 1px solid #f6e05e; border-radius: 6px; padding: 12px; margin-top: 20px; font-size: 0.85rem; }
        .test-cards code { background: #fef08a; padding: 2px 6px; border-radius: 3px; font-family: monospace; }
    </style>
</head>
<body>

    <h1>💳 Checkout</h1>

    <div class="product-info">
        <strong>Producto:</strong> {{ $product->name }}<br>
        <strong>Total a pagar:</strong> S/ {{ number_format($product->price, 2) }}
    </div>

    @if($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="/checkout/{{ $product->id }}">
        @csrf
        <label for="customer_name">Tu nombre completo:</label>
        <input type="text" id="customer_name" name="customer_name" placeholder="Ej: Anderson Valdeiglesias" required>

        <button type="submit" class="btn">🔒 Pagar con Stripe (modo prueba)</button>
    </form>

    <div class="test-cards">
        <strong>🧪 Tarjetas de prueba:</strong><br>
        ✅ Pago exitoso: <code>4242 4242 4242 4242</code><br>
        ❌ Pago rechazado: <code>4000 0000 0000 0002</code><br>
        <em>Fecha: cualquiera futura (ej. 12/30) | CVC: cualquier 3 dígitos</em>
    </div>

    <a href="/" class="back">← Volver al catálogo</a>

</body>
</html>