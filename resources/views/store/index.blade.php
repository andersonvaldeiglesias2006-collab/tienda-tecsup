<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tienda Tecsup</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 0 20px; }
        h1 { color: #2d3748; }
        .alert-success { background: #c6f6d5; border: 1px solid #38a169; padding: 12px; border-radius: 6px; margin-bottom: 20px; color: #276749; }
        .product-card { border: 1px solid #e2e8f0; border-radius: 8px; padding: 20px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; }
        .product-name { font-size: 1.1rem; font-weight: bold; }
        .product-price { color: #38a169; font-size: 1.2rem; font-weight: bold; }
        .btn { background: #4f46e5; color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-size: 0.9rem; }
        .btn:hover { background: #4338ca; }
    </style>
</head>
<body>

    <nav style="background:#e3350d; padding:12px 24px; margin-bottom:20px; display:flex; gap:20px; align-items:center;">
        <span style="font-family:monospace; font-weight:bold; color:white; font-size:0.9rem;">🛒 Tienda Tecsup</span>
        <a href="/"        style="color:rgba(255,255,255,0.9); text-decoration:none; font-size:0.85rem; font-weight:600;">Catálogo</a>
        <a href="/pokedex" style="color:rgba(255,255,255,0.9); text-decoration:none; font-size:0.85rem; font-weight:600;">Pokédex</a>
    </nav>

    <h1>🛒 Tienda Tecsup</h1>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @foreach($products as $product)
        <div class="product-card">
            <div>
                <div class="product-name">{{ $product->name }}</div>
                <div class="product-price">S/ {{ number_format($product->price, 2) }}</div>
            </div>
            <a href="/checkout/{{ $product->id }}" class="btn">Comprar</a>
        </div>
    @endforeach

</body>
</html>