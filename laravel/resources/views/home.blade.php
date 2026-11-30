<!DOCTYPE html>



<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Serviteca SENA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="{{ route('inicio.asset', ['folder' => 'css', 'file' => 'style.css']) }}?v=20261119-home-redesign-v1">
  <script src="{{ route('inicio.asset', ['folder' => 'js', 'file' => 'form-validation.js']) }}?v=20261109-confirm" defer></script>
</head>
<body>
  <a class="visually-hidden-focusable" href="#contenido">Saltar al contenido</a>

  <nav class="navbar navbar-expand-lg fixed-top home-navbar" aria-label="Navegación principal">
    <div class="container">
      <a class="navbar-brand brand-with-logo" href="#inicio">
        <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'sena_logo_marca.png']) }}" alt="SENA" class="brand-logo" width="58" height="58">
        <span>Serviteca SENA</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal" aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú de navegación">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="menuPrincipal">
        <ul class="navbar-nav me-3">
          <li class="nav-item">
            <a class="nav-link" href="#inicio">Inicio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#nosotros">Nosotros</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#servicios">Servicios</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contacto">Contacto</a>
          </li>
        </ul>
        <a class="btn home-login-btn me-lg-2" href="{{ route('login') }}">Iniciar sesión</a>
        <a class="btn home-register-btn" href="{{ route('register') }}">Registrarse</a>
      </div>
    </div>
  </nav>

  <main id="contenido">
    <section id="inicio" class="hero-section">
      <div id="carouselInicio" class="carousel slide carousel-fade" role="region" aria-roledescription="carrusel" aria-label="Servicios de la Serviteca SENA">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselInicio" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Mostrar diapositiva 1"></button>
          <button type="button" data-bs-target="#carouselInicio" data-bs-slide-to="1" aria-label="Mostrar diapositiva 2"></button>
          <button type="button" data-bs-target="#carouselInicio" data-bs-slide-to="2" aria-label="Mostrar diapositiva 3"></button>
        </div>
        <div class="carousel-inner">
          <div class="carousel-item active" role="group" aria-roledescription="diapositiva" aria-label="1 de 3">
            <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'ima1.png']) }}" class="d-block w-100" alt="Mantenimiento automotriz">
            <div class="carousel-caption hero-caption">
              <span class="hero-kicker">Cuidado automotriz SENA</span>
              <h1>Tu vehículo, en buenas manos</h1>
              <p>Servicios automotrices con atención confiable, procesos claros y seguimiento para cada etapa.</p>
              <div class="hero-actions">
                <a class="hero-cta hero-cta-primary" href="#servicios">Conoce nuestros servicios <span aria-hidden="true">→</span></a>
                <a class="hero-cta hero-cta-secondary" href="{{ route('login') }}">Iniciar sesión</a>
              </div>
            </div>
          </div>
          <div class="carousel-item" role="group" aria-roledescription="diapositiva" aria-label="2 de 3">
            <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'ima2.png']) }}" class="d-block w-100" alt="Diagnóstico de vehículos">
            <div class="carousel-caption hero-caption">
              <span class="hero-kicker">Tecnología y experiencia</span>
              <h2>Diagnósticos claros. Decisiones seguras.</h2>
              <p>Identificamos las necesidades de tu vehículo y te acompañamos con información organizada y transparente.</p>
              <div class="hero-actions">
                <a class="hero-cta hero-cta-primary" href="#servicios">Explora los servicios <span aria-hidden="true">→</span></a>
                <a class="hero-cta hero-cta-secondary" href="{{ route('register') }}">Crear mi cuenta</a>
              </div>
            </div>
          </div>
          <div class="carousel-item" role="group" aria-roledescription="diapositiva" aria-label="3 de 3">
            <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'ima3.png']) }}" class="d-block w-100" alt="Atención técnica especializada">
            <div class="carousel-caption hero-caption">
              <span class="hero-kicker">Acompañamiento de principio a fin</span>
              <h2>El cuidado que te mantiene en movimiento</h2>
              <p>Consulta tus servicios y mantente al tanto de los avances de tu vehículo desde un solo lugar.</p>
              <div class="hero-actions">
                <a class="hero-cta hero-cta-primary" href="{{ route('register') }}">Regístrate ahora <span aria-hidden="true">→</span></a>
                <a class="hero-cta hero-cta-secondary" href="#contacto">Contáctanos</a>
              </div>
            </div>
          </div>
        </div>
        <div class="hero-carousel-count" aria-live="polite">
          <span data-carousel-count>01</span><span class="hero-carousel-count-divider">/</span><span>03</span>
        </div>
        <button class="hero-carousel-toggle" type="button" data-carousel-toggle aria-label="Pausar carrusel" aria-pressed="false">
          <span data-carousel-toggle-label>Pausar</span>
          <span class="hero-carousel-toggle-icon" aria-hidden="true">Ⅱ</span>
        </button>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselInicio" data-bs-slide="prev" aria-label="Mostrar diapositiva anterior">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselInicio" data-bs-slide="next" aria-label="Mostrar diapositiva siguiente">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Siguiente</span>
        </button>
      </div>
    </section>

    <section id="nosotros" class="bg-light-page home-section about-section">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-5" data-reveal>
            <span class="section-kicker">Sobre nosotros</span>
            <h2 class="section-title home-section-title">Conoce nuestra misión, visión y equipo</h2>
            <p class="home-section-intro">La serviteca del SENA busca ofrecer atención integral, segura y organizada para todos nuestros usuarios.</p>
          </div>
          <div class="col-lg-6">
            <div class="row g-3">
              <div class="col-sm-6">
                <div class="card-custom p-3 about-card home-card" data-reveal>
                  <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'mision.png']) }}" alt="Misión" class="about-card-image">
                  <h5 class="texto-verde">Misión</h5>
                  <p class="texto-gris mb-0">Garantizar un servicio técnico eficiente, confiable y con acompañamiento permanente.</p>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="card-custom p-3 about-card home-card" data-reveal>
                  <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'vision.png']) }}" alt="Visión" class="about-card-image">
                  <h5 class="texto-verde">Visión</h5>
                  <p class="texto-gris mb-0">Ser referente en gestión automotriz del SENA, con calidad y trazabilidad.</p>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="card-custom p-3 about-card home-card" data-reveal>
                  <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'objetivo.png']) }}" alt="Objetivos" class="about-card-image">
                  <h5 class="texto-verde">Objetivos</h5>
                  <p class="texto-gris mb-0">Mejorar tiempos, organización, control y seguimiento de cada servicio.</p>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="card-custom p-3 about-card home-card" data-reveal>
                  <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'equipo.png']) }}" alt="Equipo" class="about-card-image">
                  <h5 class="texto-verde">Equipo</h5>
                  <p class="texto-gris mb-0">Profesionales comprometidos con la calidad, la seguridad y la formación técnica.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="servicios" class="home-section services-section">
      <div class="container">
        <div class="section-heading text-center" data-reveal>
          <span class="section-kicker">Cómo podemos ayudarte</span>
          <h2 class="section-title home-section-title">Servicios para cuidar tu vehículo</h2>
          <p class="home-section-intro">Atención técnica y acompañamiento claro en cada etapa.</p>
        </div>
        <div class="row g-4">
          <div class="col-md-4">
            <div class="card-custom p-4 h-100 service-card" data-reveal>
              <span class="service-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M12 3.5 14.2 5l2.7-.3 1.2 2.4 2.4 1.2-.3 2.7 1.5 2.2-1.5 2.2.3 2.7-2.4 1.2-1.2 2.4-2.7-.3L12 21.5 9.8 20l-2.7.3-1.2-2.4-2.4-1.2.3-2.7L2.3 12l1.5-2.2-.3-2.7 2.4-1.2 1.2-2.4 2.7.3L12 3.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="m8.5 12 2.2 2.2 4.8-4.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
              <h3 class="service-title">Mantenimiento Preventivo</h3>
              <p class="service-description">Revisión periódica para evitar fallas y prolongar la vida útil del vehículo.</p>
              <button
                type="button"
                class="btn btn-verde service-action"
                data-bs-toggle="modal"
                data-bs-target="#modalServicio"
                data-service-title="Mantenimiento Preventivo"
                data-service-description="Incluye revisión de líquidos, filtros, frenos, batería y sistema general para prevenir averías."
                data-service-benefits="Evita fallas inesperadas, mejora el desempeño y reduce costos a largo plazo.">Más información</button>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-custom p-4 h-100 service-card" data-reveal>
              <span class="service-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M14.4 6.1a5.2 5.2 0 0 0-6.7 6.7l-4.5 4.5a2 2 0 0 0 2.8 2.8l4.5-4.5a5.2 5.2 0 0 0 6.7-6.7l-3.1 3.1-3.1-3.1 3.4-2.8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
              <h3 class="service-title">Mantenimiento Correctivo</h3>
              <p class="service-description">Solución rápida y especializada para problemas ya detectados en el vehículo.</p>
              <button
                type="button"
                class="btn btn-verde service-action"
                data-bs-toggle="modal"
                data-bs-target="#modalServicio"
                data-service-title="Mantenimiento Correctivo"
                data-service-description="Atendemos fallas específicas como problemas eléctricos, mecánicos o de frenos con diagnóstico oportuno."
                data-service-benefits="Recupera la operación del vehículo, reduce tiempos de inactividad y mejora la seguridad.">Más información</button>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card-custom p-4 h-100 service-card" data-reveal>
              <span class="service-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M3 13h2l2-5h10l2 5h2v5h-2v2h-2v-2H7v2H5v-2H3v-5Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M7 13h10M7.5 16h.01M16.5 16h.01M8 8l1-3h6l1 3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
              </span>
              <h3 class="service-title">Diagnóstico Automotriz</h3>
              <p class="service-description">Análisis profesional del estado del vehículo con reportes claros del taller.</p>
              <button
                type="button"
                class="btn btn-verde service-action"
                data-bs-toggle="modal"
                data-bs-target="#modalServicio"
                data-service-title="Diagnóstico Automotriz"
                data-service-description="Realizamos inspección completa del sistema automotriz para identificar fallas y proponer la mejor solución."
                data-service-benefits="Permite tomar decisiones acertadas, ahorrar tiempo y detectar problemas antes de que empeoren.">Más información</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="contacto" class="bg-light-page home-section contact-section">
      <div class="container">
        <div class="row g-4">
          <div class="col-lg-6" data-reveal>
            <span class="section-kicker">Estamos para ayudarte</span>
            <h2 class="section-title home-section-title">Hablemos de tu vehículo</h2>
            <p class="home-section-intro">Cuéntanos qué necesitas y nuestro equipo se pondrá en contacto contigo.</p>
            <div id="contactoMensaje" class="alert d-none" role="alert" aria-live="assertive"></div>
            <form id="contactoForm" class="contact-form-panel" action="{{ route('api.contacto.store') }}" method="POST" data-skip-confirmation="true">
              <div class="mb-3">
                <label class="form-label" for="contactoNombre">Nombre</label>
                <input
                  class="form-control"
                  id="contactoNombre"
                  name="nombre"
                  type="text"
                  maxlength="100"
                  pattern="(?=.*\p{L})\P{N}+"
                  title="Escribe tu nombre con letras y sin números."
                  autocomplete="name"
                  placeholder="¿Cómo te llamas?"
                  required>
              </div>
              <div class="mb-3">
                <label class="form-label" for="contactoCorreo">Correo</label>
                <input
                  class="form-control"
                  id="contactoCorreo"
                  name="correo"
                  type="email"
                  maxlength="254"
                  pattern="[^@\s]+@[^@\s]+\.[A-Za-z]{2,}"
                  title="Ingresa un correo válido con al menos dos letras después del punto."
                  autocomplete="email"
                  placeholder="nombre@correo.com"
                  required>
              </div>
              <div class="mb-3">
                <label class="form-label" for="contactoTelefono">Teléfono</label>
                <input
                  class="form-control"
                  id="contactoTelefono"
                  name="telefono"
                  type="tel"
                  maxlength="30"
                  pattern="[0-9]{7,30}"
                  inputmode="numeric"
                  data-numeric-only
                  title="Ingresa entre 7 y 30 números, sin espacios ni símbolos."
                  placeholder="Tu número de contacto"
                  autocomplete="tel">
              </div>
              <div class="mb-3">
                <label class="form-label" for="contactoTexto">Mensaje</label>
                <textarea
                  class="form-control"
                  id="contactoTexto"
                  name="mensaje"
                  placeholder="Cuéntanos cómo podemos ayudarte"
                  rows="4"
                  maxlength="5000"
                  required></textarea>
              </div>
              <div class="contacto-antispam" aria-hidden="true">
                <label for="sitioWeb">Deja este campo vacío</label>
                <input id="sitioWeb" name="sitio_web" type="text" tabindex="-1" autocomplete="off">
              </div>
              <button class="btn btn-verde" type="submit">Enviar mensaje</button>
            </form>
          </div>
          <div class="col-lg-6">
            <div class="card-custom p-4 h-100 contacto-ubicacion home-location-card" data-reveal>
              <div class="px-2 pt-2 pb-3">
                <span class="section-kicker">Encuéntranos</span>
                <h3 class="h5 section-title mb-1">SENA Complejo Norte · Medellín</h3>
                <p class="texto-gris mb-2">Calle 104 #69-120, Comuna 5 - Castilla, Medellín, Antioquia.</p>
                <a class="btn btn-outline-verde btn-sm" href="https://www.google.com/maps/search/?api=1&amp;query=SENA+Complejo+Norte+Medellin+Antioquia" target="_blank" rel="noopener noreferrer">Abrir ubicación en Google Maps</a>
              </div>
              <iframe
                class="contacto-mapa"
                title="Mapa de ubicación del SENA Complejo Norte en Medellín"
                src="https://www.openstreetmap.org/export/embed.html?bbox=-75.5710%2C6.2995%2C-75.5650%2C6.3055&amp;layer=mapnik&amp;marker=6.3025112%2C-75.5680472"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
              <small class="texto-gris px-2 pt-2">Mapa © <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a> contributors</small>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="modal fade" id="modalServicio" tabindex="-1" aria-labelledby="modalServicioLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-success" id="modalServicioLabel">Servicio</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <p id="serviceDescription" class="mb-3"></p>
          <div class="fw-semibold text-success mb-2">Beneficios</div>
          <ul id="serviceBenefits" class="mb-0"></ul>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-verde" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>

  <footer class="footer-sena home-footer">
    <div class="container">
      <div class="row g-4 footer-main">
        <div class="col-lg-5">
          <a class="footer-brand" href="#inicio">
            <img src="{{ route('inicio.asset', ['folder' => 'imagenes', 'file' => 'sena_logo_marca.png']) }}" alt="SENA" class="footer-logo" width="76" height="74" loading="lazy">
            <span>Serviteca SENA</span>
          </a>
          <p class="footer-description">Atención automotriz confiable, con procesos claros para el cuidado y seguimiento de cada vehículo.</p>
        </div>
        <div class="col-sm-6 col-lg-3">
          <h2 class="footer-title">Explora</h2>
          <ul class="footer-links">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#nosotros">Nosotros</a></li>
            <li><a href="#servicios">Servicios</a></li>
            <li><a href="#contacto">Contacto</a></li>
          </ul>
        </div>
        <div class="col-sm-6 col-lg-4">
          <h2 class="footer-title">Visítanos</h2>
          <p class="footer-description mb-2">SENA Complejo Norte · Medellín<br>Calle 104 #69-120, Comuna 5 - Castilla.</p>
          <a class="footer-map-link" href="https://www.google.com/maps/search/?api=1&amp;query=SENA+Complejo+Norte+Medellin+Antioquia" target="_blank" rel="noopener noreferrer">Ver ubicación en Google Maps</a>
        </div>
      </div>
      <div class="footer-bottom">
        <p>© 2026 Serviteca SENA. Todos los derechos reservados.</p>
        <a href="#contenido">Volver arriba</a>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ route('inicio.asset', ['folder' => 'js', 'file' => 'main.js']) }}?v=20261119-contact-mail-v1"></script>
</body>
</html>
