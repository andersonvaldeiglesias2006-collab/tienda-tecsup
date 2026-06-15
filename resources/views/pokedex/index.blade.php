<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokédex — Tienda Tecsup</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Inter:wght@400;600;700&display=swap');

        :root {
            --rojo:    #e3350d;
            --rojo2:   #cc2200;
            --negro:   #1a1a2e;
            --gris:    #16213e;
            --panel:   #0f3460;
            --blanco:  #f0f0f0;
            --amarillo:#ffd700;
            --verde:   #4ade80;
            --azul:    #60a5fa;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--negro);
            color: var(--blanco);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            background: var(--rojo);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        }
        nav .logo {
            font-family: 'Press Start 2P', monospace;
            font-size: 0.75rem;
            color: white;
            text-decoration: none;
            letter-spacing: 1px;
        }
        nav a.nav-link {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 6px;
            transition: background 0.2s;
        }
        nav a.nav-link:hover { background: rgba(255,255,255,0.15); }
        nav a.nav-link.active { background: rgba(255,255,255,0.25); color: white; }

        /* ── CONTENEDOR ── */
        .container {
            max-width: 860px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* ── TÍTULO ── */
        .page-title {
            font-family: 'Press Start 2P', monospace;
            font-size: 1.3rem;
            color: var(--amarillo);
            text-align: center;
            margin-bottom: 8px;
            text-shadow: 2px 2px 0 var(--rojo2);
        }
        .page-subtitle {
            text-align: center;
            color: #94a3b8;
            font-size: 0.9rem;
            margin-bottom: 36px;
        }

        /* ── FORMULARIO DE BÚSQUEDA ── */
        .search-box {
            background: var(--gris);
            border: 2px solid var(--panel);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 36px;
        }
        .search-row {
            display: flex;
            gap: 12px;
        }
        .search-row input {
            flex: 1;
            background: var(--negro);
            border: 2px solid var(--panel);
            border-radius: 10px;
            color: var(--blanco);
            padding: 14px 18px;
            font-size: 1rem;
            font-family: 'Inter', sans-serif;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-row input:focus { border-color: var(--amarillo); }
        .search-row input::placeholder { color: #64748b; }
        .search-row button {
            background: var(--rojo);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 14px 28px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            white-space: nowrap;
        }
        .search-row button:hover  { background: var(--rojo2); }
        .search-row button:active { transform: scale(0.97); }

        .hints {
            margin-top: 12px;
            font-size: 0.78rem;
            color: #64748b;
        }
        .hints span {
            display: inline-block;
            background: var(--panel);
            border-radius: 20px;
            padding: 3px 10px;
            margin: 3px 3px 0 0;
            cursor: pointer;
            transition: background 0.2s;
        }
        .hints span:hover { background: #1e4080; color: var(--blanco); }

        /* ── ERROR ── */
        .error-box {
            background: #3b0d0d;
            border: 2px solid var(--rojo);
            border-radius: 12px;
            padding: 18px 22px;
            color: #fca5a5;
            font-size: 0.9rem;
            margin-bottom: 24px;
        }

        /* ── CARD DEL POKÉMON ── */
        .pokemon-card {
            background: var(--gris);
            border: 2px solid var(--panel);
            border-radius: 20px;
            overflow: hidden;
            animation: fadeIn 0.4s ease;
        }
        @keyframes fadeIn { from { opacity:0; transform:translateY(16px); } to { opacity:1; transform:none; } }

        .card-header {
            background: linear-gradient(135deg, var(--panel) 0%, #1a3a6b 100%);
            padding: 32px 24px;
            display: flex;
            align-items: center;
            gap: 32px;
        }
        .pokemon-img-wrap {
            flex-shrink: 0;
            width: 160px;
            height: 160px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid rgba(255,255,255,0.1);
        }
        .pokemon-img-wrap img {
            width: 140px;
            height: 140px;
            object-fit: contain;
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.5));
            transition: transform 0.3s;
        }
        .pokemon-img-wrap img:hover { transform: scale(1.08); }

        .pokemon-info-main h2 {
            font-family: 'Press Start 2P', monospace;
            font-size: 1.1rem;
            color: var(--amarillo);
            margin-bottom: 6px;
        }
        .pokemon-id {
            color: #64748b;
            font-size: 0.85rem;
            margin-bottom: 16px;
        }
        .tipos-wrap { display: flex; gap: 8px; flex-wrap: wrap; }
        .tipo-badge {
            padding: 5px 16px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* colores por tipo */
        .tipo-fire     { background:#f97316; color:#fff; }
        .tipo-water    { background:#3b82f6; color:#fff; }
        .tipo-grass    { background:#22c55e; color:#fff; }
        .tipo-electric { background:#eab308; color:#000; }
        .tipo-psychic  { background:#ec4899; color:#fff; }
        .tipo-ice      { background:#67e8f9; color:#000; }
        .tipo-dragon   { background:#7c3aed; color:#fff; }
        .tipo-dark     { background:#374151; color:#fff; }
        .tipo-fairy    { background:#f9a8d4; color:#000; }
        .tipo-normal   { background:#9ca3af; color:#000; }
        .tipo-fighting { background:#b45309; color:#fff; }
        .tipo-flying   { background:#a5b4fc; color:#000; }
        .tipo-poison   { background:#a855f7; color:#fff; }
        .tipo-ground   { background:#d97706; color:#fff; }
        .tipo-rock     { background:#78716c; color:#fff; }
        .tipo-bug      { background:#84cc16; color:#000; }
        .tipo-ghost    { background:#4b5563; color:#fff; }
        .tipo-steel    { background:#94a3b8; color:#000; }

        /* ── GRID DE DATOS ── */
        .card-body { padding: 28px 24px; }

        .data-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 28px;
        }
        .data-item {
            background: var(--negro);
            border-radius: 10px;
            padding: 14px 18px;
        }
        .data-item .label {
            font-size: 0.7rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .data-item .value {
            font-size: 1rem;
            font-weight: 700;
            color: var(--blanco);
        }

        /* ── HABILIDADES ── */
        .section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #64748b;
            margin-bottom: 12px;
        }
        .habilidades-wrap { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 28px; }
        .habilidad-badge {
            background: var(--negro);
            border: 1px solid var(--panel);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.8rem;
            color: var(--azul);
            text-transform: capitalize;
        }

        /* ── STATS ── */
        .stats-list { display: flex; flex-direction: column; gap: 10px; }
        .stat-row { display: flex; align-items: center; gap: 12px; }
        .stat-name {
            width: 120px;
            font-size: 0.75rem;
            color: #94a3b8;
            text-transform: capitalize;
            flex-shrink: 0;
        }
        .stat-bar-wrap {
            flex: 1;
            background: var(--negro);
            border-radius: 10px;
            height: 10px;
            overflow: hidden;
        }
        .stat-bar {
            height: 100%;
            border-radius: 10px;
            transition: width 1s ease;
        }
        .stat-valor {
            width: 36px;
            text-align: right;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--blanco);
        }

        /* ── ESTADO VACÍO ── */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #475569;
        }
        .empty-state .pokeball {
            font-size: 5rem;
            margin-bottom: 20px;
            opacity: 0.3;
        }
        .empty-state p { font-size: 0.95rem; }

        @media (max-width: 600px) {
            .card-header { flex-direction: column; text-align: center; }
            .data-grid   { grid-template-columns: 1fr; }
            .search-row  { flex-direction: column; }
        }
    </style>
</head>
<body>

    {{-- NAV --}}
    <nav>
        <a href="/" class="logo">🛒 Tienda</a>
        <a href="/" class="nav-link">Catálogo</a>
        <a href="/pokedex" class="nav-link active">Pokédex</a>
    </nav>

    <div class="container">

        <h1 class="page-title">POKÉDEX</h1>
        <p class="page-subtitle">Busca cualquier Pokémon por nombre o número de la Pokédex</p>

        {{-- FORMULARIO --}}
        <div class="search-box">
            <form method="GET" action="/pokedex/buscar">
                <div class="search-row">
                    <input
                        type="text"
                        name="pokemon"
                        placeholder="Ej: pikachu, charizard, 25, 6..."
                        value="{{ $busqueda ?? old('pokemon') }}"
                        autofocus
                    >
                    <button type="submit">🔍 Buscar</button>
                </div>
            </form>
            <div class="hints">
                Prueba:
                <span onclick="buscar('pikachu')">pikachu</span>
                <span onclick="buscar('charizard')">charizard</span>
                <span onclick="buscar('mewtwo')">mewtwo</span>
                <span onclick="buscar('ditto')">ditto</span>
                <span onclick="buscar('eevee')">eevee</span>
                <span onclick="buscar('bulbasaur')">bulbasaur</span>
                <span onclick="buscar('gengar')">gengar</span>
                <span onclick="buscar('snorlax')">snorlax</span>
            </div>
        </div>

        {{-- ERROR --}}
        @if(isset($error))
            <div class="error-box">⚠️ {{ $error }}</div>
        @endif

        {{-- RESULTADO --}}
        @if(isset($pokemon))
            <div class="pokemon-card">

                {{-- HEADER con imagen e info básica --}}
                <div class="card-header">
                    <div class="pokemon-img-wrap">
                        <img src="{{ $pokemon['imagen'] }}" alt="{{ $pokemon['nombre'] }}">
                    </div>
                    <div class="pokemon-info-main">
                        <h2>{{ $pokemon['nombre'] }}</h2>
                        <p class="pokemon-id">#{{ str_pad($pokemon['id'], 4, '0', STR_PAD_LEFT) }}</p>
                        <div class="tipos-wrap">
                            @foreach($pokemon['tipos'] as $tipo)
                                <span class="tipo-badge tipo-{{ $tipo }}">{{ $tipo }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card-body">

                    {{-- DATOS BÁSICOS --}}
                    <div class="data-grid">
                        <div class="data-item">
                            <div class="label">Altura</div>
                            <div class="value">{{ $pokemon['altura'] }}</div>
                        </div>
                        <div class="data-item">
                            <div class="label">Peso</div>
                            <div class="value">{{ $pokemon['peso'] }}</div>
                        </div>
                        <div class="data-item">
                            <div class="label">Exp. base</div>
                            <div class="value">{{ $pokemon['exp_base'] ?? '—' }}</div>
                        </div>
                        <div class="data-item">
                            <div class="label">N° Tipos</div>
                            <div class="value">{{ count($pokemon['tipos']) }}</div>
                        </div>
                    </div>

                    {{-- HABILIDADES --}}
                    <p class="section-title">Habilidades</p>
                    <div class="habilidades-wrap">
                        @foreach($pokemon['habilidades'] as $hab)
                            <span class="habilidad-badge">{{ $hab }}</span>
                        @endforeach
                    </div>

                    {{-- ESTADÍSTICAS --}}
                    <p class="section-title">Estadísticas base</p>
                    <div class="stats-list">
                        @php
                            $colores = [
                                'hp'              => '#ef4444',
                                'attack'          => '#f97316',
                                'defense'         => '#eab308',
                                'special-attack'  => '#3b82f6',
                                'special-defense' => '#8b5cf6',
                                'speed'           => '#22c55e',
                            ];
                        @endphp
                        @foreach($pokemon['stats'] as $stat)
                            @php $pct = min(100, round($stat['valor'] / 255 * 100)); @endphp
                            <div class="stat-row">
                                <span class="stat-name">{{ $stat['nombre'] }}</span>
                                <div class="stat-bar-wrap">
                                    <div class="stat-bar" style="
                                        width: {{ $pct }}%;
                                        background: {{ $colores[$stat['nombre']] ?? '#60a5fa' }};
                                    "></div>
                                </div>
                                <span class="stat-valor">{{ $stat['valor'] }}</span>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

        @elseif(!isset($error))
            {{-- ESTADO VACÍO (primera vez) --}}
            <div class="empty-state">
                <div class="pokeball">⚪</div>
                <p>Escribe el nombre o número de un Pokémon para comenzar.</p>
            </div>
        @endif

    </div>

    <script>
        // Al hacer clic en los chips de sugerencia, pone el nombre y envía el form
        function buscar(nombre) {
            const input = document.querySelector('input[name="pokemon"]');
            input.value = nombre;
            input.closest('form').submit();
        }
    </script>

</body>
</html>