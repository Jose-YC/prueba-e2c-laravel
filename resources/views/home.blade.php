<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#f4efe6">

        <title>{{ config('app.name', 'Laravel') }} - Soluciones para crecer</title>
        <meta
            name="description"
            content="Landing editorial para empresas que necesitan una presencia clara, seria y flexible."
        >

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=fraunces:600,700|manrope:400,500,600,700" rel="stylesheet" />
        <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    </head>
    <body class="site-shell">
        <div class="site-backdrop" aria-hidden="true"></div>

        <header class="topbar">
            <a class="brand" href="/" aria-label="Inicio">
                <span class="brand-mark">L</span>
                <span>
                    <strong>{{ config('app.name', 'Laravel') }}</strong>
                    <small>estrategia, diseño y operación</small>
                </span>
            </a>

            <nav class="topnav" aria-label="Navegación principal">
                <a href="#servicios">Servicios</a>
                <a href="#metodo">Método</a>
                <a href="#contacto">Contacto</a>
            </nav>

            <div class="topbar-actions">
                @auth
                    <a class="button button-ghost" href="{{ route('dashboard.dashboard') }}">Dashboard</a>
                @else
                    <a class="button button-ghost" href="{{ route('login') }}">Acceder</a>
                    <a class="button button-solid" href="#contacto">Pedir propuesta</a>
                @endauth
            </div>
        </header>

        <main>
            <section class="hero">
                <div class="hero-copy">
                    <p class="eyebrow">Landing para cualquier empresa</p>
                    <h1>Una presencia clara, sobria y creíble desde el primer pantallazo.</h1>
                    <p class="lead">
                        Un punto de entrada pensado para empresas que quieren verse bien sin parecer un catálogo genérico.
                        Texto directo, ritmo visual editorial y una estructura lista para adaptar a servicios, producto o captación.
                    </p>

                    <div class="hero-actions">
                        <a class="button button-solid" href="#contacto">Empezar</a>
                        <a class="button button-link" href="#servicios">Ver estructura</a>
                    </div>

                    <dl class="hero-points" aria-label="Indicadores de valor">
                        <div>
                            <dt>3 semanas</dt>
                            <dd>para una primera versión sólida y presentable.</dd>
                        </div>
                        <div>
                            <dt>24/7</dt>
                            <dd>base lista para operar como sitio principal sin complejidad extra.</dd>
                        </div>
                        <div>
                            <dt>Flexible</dt>
                            <dd>sirve para despacho, estudio, industria o servicios B2B.</dd>
                        </div>
                    </dl>
                </div>

                <aside class="hero-panel" aria-label="Resumen de negocio">
                    <div class="panel-card panel-card-primary">
                        <span class="panel-label">Operación activa</span>
                        <strong>Diseño, desarrollo y soporte en una sola capa.</strong>
                        <p>
                            Una composición pensada para transmitir orden y oficio: suficiente contraste, una jerarquía clara y sin elementos sobrantes.
                        </p>
                    </div>

                    <div class="panel-grid">
                        <article>
                            <span>+42%</span>
                            <p>en consultas cualificadas después de ordenar la propuesta.</p>
                        </article>
                        <article>
                            <span>8 días</span>
                            <p>para pasar de una idea vaga a una home funcional.</p>
                        </article>
                    </div>

                    <div class="panel-card panel-card-secondary">
                        <span class="panel-label">Lo que ve el visitante</span>
                        <p>
                            Una marca con presencia, información útil y una llamada a la acción que no parece plantilla.
                        </p>
                    </div>
                </aside>
            </section>

            <section class="trustbar" aria-label="Capacidades destacadas">
                <p>Consultoría</p>
                <p>Diseño web</p>
                <p>Operación comercial</p>
                <p>Infraestructura web</p>
                <p>Laravel</p>
            </section>

            <section class="content-grid" id="servicios">
                <article class="feature-card feature-card-highlight">
                    <p class="section-label">Servicios</p>
                    <h2>Una base que se deja usar sin pelear con ella.</h2>
                    <p>
                        El contenido está organizado para que puedas cambiar el mensaje sin rehacer el bloque visual. Menos ruido, más estructura.
                    </p>
                </article>

                <article class="feature-card">
                    <span>01</span>
                    <h3>Claridad comercial</h3>
                    <p>Un titular con postura, una promesa entendible y un CTA que no compite con el resto.</p>
                </article>

                <article class="feature-card">
                    <span>02</span>
                    <h3>Estética propia</h3>
                    <p>Paleta cálida, contraste editorial y composición asimétrica para escapar del look IA habitual.</p>
                </article>

                <article class="feature-card">
                    <span>03</span>
                    <h3>Listo para crecer</h3>
                    <p>Se puede ampliar con testimonios, formulario, pricing o páginas secundarias sin perder coherencia.</p>
                </article>
            </section>

            <section class="method" id="metodo">
                <div>
                    <p class="section-label">Método</p>
                    <h2>Construido para una implementación limpia en cualquier entorno estándar.</h2>
                </div>
                <p>
                    El documento principal vive en <strong>public/index.php</strong>, así que solo necesitas apuntar el servidor al directorio público y dejar que Laravel resuelva la ruta raíz.
                </p>
            </section>

            <section class="contact-band" id="contacto">
                <div>
                    <p class="section-label">Contacto</p>
                    <h2>Si mañana necesitas otro giro de negocio, esta base sigue funcionando.</h2>
                </div>
                <div class="contact-actions">
                    <a class="button button-solid" href="{{ route('register') }}">Crear cuenta</a>
                    <a class="button button-ghost" href="mailto:hello@example.com">hello@example.com</a>
                </div>
            </section>
        </main>
    </body>
</html>
