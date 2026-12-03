<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Listado completo de años bisiestos desde el año 2000 hasta el 2100">
    <title>Años Bisiestos (2000 – 2100)</title>

    <!-- Bootstrap core CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=Merriweather:wght@700;900&display=swap" rel="stylesheet">

    <style>
      :root {
        --brand-blue: #0d6efd;
        --brand-dark-blue: #0a58ca;
        --brand-dark: #18191a;
        --brand-gray-bg: #f4f5f7;
        --brand-border: #e2e5e9;
      }
      html {
        scroll-behavior: smooth;
      }
      [id] {
        scroll-margin-top: 64px;
      }
      body {
        font-family: 'Roboto', sans-serif;
        background-color: var(--brand-gray-bg);
        color: #1c1e21;
      }
      .top-utility-bar {
        background-color: var(--brand-dark);
        color: #fff;
        font-size: 0.8rem;
        padding: 6px 0;
      }
      .status-badge {
        background-color: #28a745;
        color: #fff;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 3px;
        font-size: 0.72rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
      }
      .main-header {
        background-color: #ffffff;
        border-bottom: 3px solid var(--brand-blue);
        padding: 16px 0;
      }
      .brand-logo {
        font-family: 'Roboto', sans-serif;
        font-weight: 900;
        font-size: 1.9rem;
        color: var(--brand-blue) !important;
        letter-spacing: -1px;
        text-decoration: none !important;
        text-transform: uppercase;
        line-height: 1;
      }
      .brand-subtitle {
        font-size: 0.82rem;
        font-weight: 700;
        color: #4b5563;
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-top: 4px;
      }
      .nav-custom {
        background-color: var(--brand-blue);
        box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        position: sticky;
        top: 0;
        z-index: 1000;
      }
      .nav-custom .nav-link {
        color: #ffffff !important;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        padding: 10px 14px;
        transition: background 0.2s;
      }
      .nav-custom .nav-link:hover {
        background-color: var(--brand-dark-blue);
      }
      .hero-portada {
        background: linear-gradient(135deg, #18191a 0%, #2c2f33 100%);
        border-left: 6px solid var(--brand-blue);
        color: #ffffff;
        border-radius: 6px;
        padding: 2.5rem 2rem;
        margin-top: 1.25rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
      }
      .hero-kicker {
        display: inline-block;
        background-color: var(--brand-blue);
        color: #fff;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        padding: 3px 10px;
        border-radius: 2px;
        margin-bottom: 10px;
        letter-spacing: 0.6px;
      }
      .hero-portada h1 {
        font-family: 'Merriweather', serif;
        font-weight: 900;
        font-size: 2.1rem;
        margin-bottom: 0.6rem;
      }
      .hero-portada p.lead {
        font-size: 1.05rem;
        color: #e5e7eb;
        font-weight: 400;
        margin-bottom: 0;
      }
      .info-card {
        background-color: #ffffff;
        border: 1px solid var(--brand-border);
        border-top: 3px solid var(--brand-blue);
        border-radius: 4px;
        height: 100%;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
      }
      .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.08);
      }
      .section-tag {
        color: var(--brand-blue);
        font-weight: 800;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
        display: block;
      }
      .card-title-custom {
        font-family: 'Merriweather', serif;
        font-weight: 700;
        font-size: 1.25rem;
        line-height: 1.35;
        margin-bottom: 6px;
      }
      .section-divider {
        border-left: 4px solid var(--brand-blue);
        padding-left: 10px;
        font-weight: 900;
        font-size: 1.1rem;
        text-transform: uppercase;
        color: #111827;
        margin: 2rem 0 1rem 0;
        padding-top: 4px;
      }
      .year-pill {
        background-color: #ffffff;
        border: 1px solid var(--brand-border);
        border-top: 3px solid var(--brand-blue);
        border-radius: 4px;
        padding: 14px 10px;
        text-align: center;
        font-family: 'Merriweather', serif;
        font-weight: 900;
        font-size: 1.25rem;
        color: #111827;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
      }
      .year-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0,0,0,0.08);
      }
      .year-pill small {
        display: block;
        font-family: 'Roboto', sans-serif;
        font-weight: 700;
        font-size: 0.7rem;
        text-transform: uppercase;
        color: var(--brand-blue);
        margin-top: 4px;
      }
      .year-pill.non-leap {
        border-top-color: #dc3545;
        background-color: #fff8f8;
      }
      .year-pill.non-leap small {
        color: #dc3545;
      }
      .site-footer {
        background-color: var(--brand-dark);
        color: #9ca3af;
        padding: 2rem 0;
        margin-top: 3rem;
        border-top: 4px solid var(--brand-blue);
        font-size: 0.88rem;
      }
    </style>
  </head>

  <body>
    <!-- Barra superior -->
    <div class="top-utility-bar">
      <div class="container d-flex justify-content-between align-items-center">
        <div>
          <span class="status-badge mr-2">CALENDARIO GREGORIANO</span>
          <span>Rango analizado: Año 2000 al 2100</span>
        </div>
        <div class="d-none d-md-block">
          <span>Total: 25 años bisiestos</span>
        </div>
      </div>
    </div>

    <!-- Cabecera Principal -->
    <header class="main-header">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-8 text-center text-md-left">
            <a class="brand-logo" href="#inicio">Años Bisiestos 2000 – 2100</a>
            <div class="brand-subtitle">Cálculo exacto según las reglas del Calendario Gregoriano</div>
          </div>
          <div class="col-md-4 text-center text-md-right mt-2 mt-md-0">
            <span class="badge badge-primary px-3 py-2" style="font-size: 0.85rem;">366 días (29 de febrero)</span>
          </div>
        </div>
      </div>
    </header>

    <!-- Menú de Navegación -->
    <nav class="navbar navbar-expand-lg nav-custom p-0">
      <div class="container">
        <button class="navbar-toggler text-white py-2" type="button" data-toggle="collapse" data-target="#navbarSecciones" aria-controls="navbarSecciones" aria-expanded="false" aria-label="Alternar navegación">
          &#9776; Menú
        </button>
        <div class="collapse navbar-collapse" id="navbarSecciones">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item"><a class="nav-link" href="#inicio">Resumen</a></li>
            <li class="nav-item"><a class="nav-link" href="#listado">Listado 2000 – 2100</a></li>
            <li class="nav-item"><a class="nav-link" href="#regla">Regla y Caso 2100</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <main class="container" id="inicio">
      <!-- Presentación -->
      <section class="hero-portada">
        <span class="hero-kicker">Cálculo Cronológico</span>
        <h1>Años Bisiestos del 2000 al 2100</h1>
        <p class="lead">Entre los años 2000 y 2100 existen exactamente <strong>25 años bisiestos</strong>. Cada uno cuenta con 366 días al incluir el 29 de febrero. El año <strong>2100</strong> no es bisiesto por ser múltiplo de 100 y no de 400.</p>
      </section>

      <!-- LISTADO DE AÑOS BISIESTOS -->
      <div class="section-divider" id="listado">Listado Completo de Años Bisiestos (2000 – 2100)</div>
      <div class="row" id="grid-bisiestos">
        <!-- Se genera dinámicamente con JavaScript -->
      </div>

      <!-- REGLA DEL CALENDARIO GREGORIANO -->
      <div class="section-divider" id="regla">Regla de Cálculo y Excepción Secular</div>
      <div class="row">
        <div class="col-md-6 mb-4">
          <article class="card info-card p-4">
            <span class="section-tag">Condición Matemática</span>
            <h3 class="card-title-custom">¿Cuándo un año es bisiesto?</h3>
            <ul class="mb-0 pl-3" style="font-size: 0.92rem; color: #374151; line-height: 1.6;">
              <li>Debe ser <strong>divisible entre 4</strong> (ej. 2004, 2024, 2028).</li>
              <li>Si es divisible entre 100 (fin de siglo), <strong>no es bisiesto</strong>, a menos que también sea <strong>divisible entre 400</strong>.</li>
            </ul>
          </article>
        </div>
        <div class="col-md-6 mb-4">
          <article class="card info-card p-4">
            <span class="section-tag">Comparación de Siglos</span>
            <h3 class="card-title-custom">¿Por qué 2000 sí y 2100 no?</h3>
            <p class="mb-0" style="font-size: 0.92rem; color: #374151; line-height: 1.6;">
              <strong>2000</strong> es divisible entre 400 ($2000 \div 400 = 5$), por lo que fue bisiesto. En cambio, <strong>2100</strong> es divisible entre 100 pero no entre 400 ($2100 \div 400 = 5.25$), por lo que tendrá 365 días.
            </p>
          </article>
        </div>
      </div>
    </main>

    <!-- Pie de Página -->
    <footer class="site-footer">
      <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center text-center text-md-left">
        <div>
          <strong class="text-white">Tabla de Años Bisiestos (2000 – 2100)</strong> &bull; Calendario Gregoriano
        </div>
        <div class="mt-2 mt-md-0">
          Generado dinámicamente con JavaScript
        </div>
      </div>
    </footer>

    <!-- Script para calcular y renderizar los años bisiestos -->
    <script>
      function esBisiesto(anio) {
        return (anio % 4 === 0 && anio % 100 !== 0) || (anio % 400 === 0);
      }

      const contenedor = document.getElementById('grid-bisiestos');
      let contador = 0;

      for (let anio = 2000; anio <= 2100; anio++) {
        if (esBisiesto(anio)) {
          contador++;
          const col = document.createElement('div');
          col.className = 'col-6 col-sm-4 col-md-3 col-lg-2 mb-3';
          col.innerHTML = `
            <div class="year-pill">
              ${anio}
              <small>#${contador} &bull; Bisiesto</small>
            </div>
          `;
          contenedor.appendChild(col);
        }
      }

      // Tarjeta informativa para el año límite 2100
      const col2100 = document.createElement('div');
      col2100.className = 'col-6 col-sm-4 col-md-3 col-lg-2 mb-3';
      col2100.innerHTML = `
        <div class="year-pill non-leap" title="2100 es divisible por 100 pero no por 400">
          2100
          <small>No bisiesto</small>
        </div>
      `;
      contenedor.appendChild(col2100);
    </script>

    <!-- Bootstrap JS y jQuery -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
