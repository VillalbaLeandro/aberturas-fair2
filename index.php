<!DOCTYPE html>
<html class="light" lang="es">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Aberturas Fair - Aberturas Antiguas - Coloniales y Modernas</title>
    <meta name="description"
        content="Aberturas antiguas - Coloniales y Modernas en Cedro y Pinotea - Muebles de Cocina. Todo tipo de trabajos a medida. Ebanistas en carpintería de madera." />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100..900;1,100..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#d47311",
                        "background-light": "#f8f7f6",
                        "background-dark": "#221910",
                    },
                    fontFamily: {
                        "display": ["Work Sans", "Noto Sans", "sans-serif"]
                    },
                    borderRadius: { "DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px" },
                },
            },
        }
    </script>
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
        }

        .slide {
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .slide.active {
            opacity: 1;
            z-index: 2;
        }
    </style>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-[#181411] overflow-x-hidden">
    <div class="relative flex min-h-screen flex-col">
        <!-- Header -->
        <header
            class="sticky top-0 z-50 flex items-center justify-between whitespace-nowrap  bg-[#1a120b] backdrop-blur-md px-4 md:px-10 py-3 shadow-sm">
            <div class="flex items-center gap-4 text-white">
                <div id="logo-container" class="flex w-20 h-20 items-center justify-center transition-all duration-300">
                    <img src="imagenes/logo-af.webp" alt="Aberturas Fair Logo" class="w-full h-full object-contain" />
                </div>
                <!-- <h2 class="text-white text-lg md:text-xl font-bold leading-tight tracking-[-0.015em]">Aberturas Fair</h2> -->
            </div>
            <div class="flex flex-1 justify-end gap-4 md:gap-8">
                <nav class="hidden lg:flex items-center gap-6 md:gap-9">
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="#inicio">Inicio</a>
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="productos.php">Productos</a>
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="#empresa">Empresa</a>
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="#servicios">Servicios</a>
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="#contacto">Contacto</a>
                </nav>
                <div class="flex gap-4">
                    <a href="#contacto"
                        class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 md:px-6 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                        <span class="truncate">Consultar</span>
                    </a>
                    <button id="mobile-menu-btn" class="lg:hidden flex items-center justify-center text-white">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>
            </div>
        </header>

        <!-- Mobile Menu -->
        <div id="mobile-menu"
            class="hidden lg:hidden fixed top-[60px] left-0 right-0 bg-[#1a120b] shadow-lg z-40 border-b border-white/5">
            <nav class="flex flex-col p-4">
                <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors py-3 border-b border-white/10"
                    href="#inicio">Inicio</a>
                <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors py-3 border-b border-white/10"
                    href="productos.php">Productos</a>
                <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors py-3 border-b border-white/10"
                    href="#empresa">Empresa</a>
                <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors py-3 border-b border-white/10"
                    href="#servicios">Servicios</a>
                <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors py-3"
                    href="#contacto">Contacto</a>
            </nav>
        </div>

        <!-- Main Content -->
        <main class="flex flex-col items-center">
            <!-- Hero Section / Inicio -->
            <section id="inicio" class="w-full">
                <div class="@container">
                    <div
                        class="slider relative min-h-screen flex flex-col gap-6 bg-cover bg-center bg-no-repeat items-center justify-center p-4">
                        <!-- Slides -->
                        <div class="slide active absolute inset-0 bg-cover bg-center"
                            style="background-image: url('imagenes/inicio/portada_01.webp');"></div>
                        <div class="slide absolute inset-0 bg-cover bg-center"
                            style="background-image: url('imagenes/inicio/portada_02.webp');"></div>
                        <div class="slide absolute inset-0 bg-cover bg-center"
                            style="background-image: url('imagenes/inicio/portada_03.webp');"></div>
                        <div class="slide absolute inset-0 bg-cover bg-center"
                            style="background-image: url('imagenes/inicio/portada_04.webp');"></div>
                        <div class="slide absolute inset-0 bg-cover bg-center"
                            style="background-image: url('imagenes/inicio/portada_05.webp');"></div>

                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-black/60 bg-gradient-to-t from-black/80 to-transparent z-10">
                        </div>

                        <!-- Content -->
                        <div
                            class="relative z-10 flex flex-col items-center text-center max-w-[800px] animate-fade-in-up px-4">
                            <img src="imagenes/logo3.svg" alt="Aberturas Fair"
                                class="w-64 md:w-80 lg:w-[450px] h-auto mx-auto object-contain drop-shadow-2xl hover:scale-105 transition-transform duration-500 mb-6" />
                            <h2
                                class="text-gray-100 text-base md:text-lg lg:text-xl font-normal leading-relaxed max-w-[650px] mx-auto drop-shadow-md mb-4">
                                Puertas y aberturas a medida en madera. <span class="font-medium">Oficio, detalle y
                                    calidad.</span>
                            </h2>
                            <div
                                class="inline-flex items-center justify-center gap-2 bg-primary/20 backdrop-blur-sm border border-primary/30 px-4 py-1.5 rounded-full mx-auto mb-6">
                                <span class="material-symbols-outlined text-primary text-sm">workspace_premium</span>
                                <span class="text-white text-xs font-bold uppercase tracking-[0.2em]">Artesanos
                                    Ebanistas desde 1995</span>
                            </div>
                            <p
                                class="text-white text-sm md:text-base leading-relaxed max-w-[720px] mx-auto drop-shadow-md mb-8">
                                Aberturas antiguas, coloniales y modernas. Trabajos a medida en Cedro y Pinotea, con
                                herrajes y terminaciones a elección.<br />

                            </p>

                            <div class="flex flex-col items-center gap-2 mt-4">
                                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                                    <a href="https://wa.me/5491162936378" target="_blank"
                                        class="flex items-center justify-center rounded-lg h-12 px-8 bg-primary text-white text-base font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-all hover:scale-105 shadow-xl shadow-primary/30">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="currentColor" class="mr-2">
                                            <path
                                                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                        </svg>
                                        Pedir presupuesto por WhatsApp
                                    </a>

                                    <a href="#trabajos"
                                        class="flex items-center justify-center rounded-lg h-12 px-8 bg-white/10 backdrop-blur-md text-white border border-white/30 text-base font-bold leading-normal tracking-[0.015em] hover:bg-white/20 transition-all">
                                        Ver trabajos terminados
                                    </a>
                                </div>


                            </div>

                        </div>

                        <!-- Slider Controls -->
                        <button id="prev-slide"
                            class="absolute left-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 backdrop-blur-sm text-white p-2 rounded-full hover:bg-white/30 transition-colors">
                            <span class="material-symbols-outlined">chevron_left</span>
                        </button>
                        <button id="next-slide"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 z-20 bg-white/20 backdrop-blur-sm text-white p-2 rounded-full hover:bg-white/30 transition-colors">
                            <span class="material-symbols-outlined">chevron_right</span>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Productos Section -->
            <section id="productos"
                class="w-full py-16 md:py-20 px-4 md:px-10 bg-background-light dark:bg-background-dark">
                <div class="max-w-[1200px] mx-auto">
                    <div class="flex flex-col items-center text-center mb-12">
                        <h2
                            class="text-[#181411] dark:text-white text-3xl font-bold leading-tight tracking-[-0.015em] mb-4">
                            Nuestros Productos</h2>
                        <div class="h-1 w-20 bg-primary rounded-full"></div>
                        <p class="text-gray-600 dark:text-gray-400 text-lg mt-4 max-w-[700px]">Explore nuestra gama de
                            soluciones en
                            madera a medida.</p>
                    </div>


                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <!-- Puertas -->
                        <a href="productos.php?categoria=puertas"
                            class="group relative overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer">
                            <div class="aspect-[4/3] w-full overflow-hidden">
                                <div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    style="background-image: url('imagenes/inicio/pu_03.webp');"></div>
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-80">
                            </div>
                            <div class="absolute bottom-0 left-0 p-6 w-full">
                                <h3 class="text-white text-xl font-bold mb-1">Puertas</h3>
                                <p
                                    class="text-gray-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    Antiguas, coloniales y modernas en cedro.</p>
                            </div>
                        </a>

                        <!-- Ventanas -->
                        <a href="productos.php?categoria=ventanas"
                            class="group relative overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer">
                            <div class="aspect-[4/3] w-full overflow-hidden">
                                <div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    style="background-image: url('imagenes/inicio/vtt_34.webp');"></div>
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-80">
                            </div>
                            <div class="absolute bottom-0 left-0 p-6 w-full">
                                <h3 class="text-white text-xl font-bold mb-1">Ventanas</h3>
                                <p
                                    class="text-gray-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    Diseños clásicos y modernos a medida.</p>
                            </div>
                        </a>

                        <!-- Portones -->
                        <a href="productos.php?categoria=portones"
                            class="group relative overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer">
                            <div class="aspect-[4/3] w-full overflow-hidden">
                                <div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    style="background-image: url('imagenes/inicio/po_04.webp');"></div>
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-80">
                            </div>
                            <div class="absolute bottom-0 left-0 p-6 w-full">
                                <h3 class="text-white text-xl font-bold mb-1">Portones</h3>
                                <p
                                    class="text-gray-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    Entradas imponentes con herrajes artesanales.</p>
                            </div>
                        </a>

                        <!-- Puertas Balcón -->
                        <a href="productos.php?categoria=puertas-balcon"
                            class="group relative overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer">
                            <div class="aspect-[4/3] w-full overflow-hidden">
                                <div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    style="background-image: url('imagenes/inicio/pb_11.webp');"></div>
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-80">
                            </div>
                            <div class="absolute bottom-0 left-0 p-6 w-full">
                                <h3 class="text-white text-xl font-bold mb-1">Puertas Balcón</h3>
                                <p
                                    class="text-gray-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    Elegantes transiciones interior-exterior.</p>
                            </div>
                        </a>

                        <!-- Muebles de Cocina -->
                        <a href="productos.php?categoria=muebles-cocina"
                            class="group relative overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer">
                            <div class="aspect-[4/3] w-full overflow-hidden">
                                <div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    style="background-image: url('imagenes/inicio/mc_20.webp');"></div>
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-80">
                            </div>
                            <div class="absolute bottom-0 left-0 p-6 w-full">
                                <h3 class="text-white text-xl font-bold mb-1">Muebles de Cocina</h3>
                                <p
                                    class="text-gray-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    Arte funcional para el corazón de su hogar.</p>
                            </div>
                        </a>

                        <!-- Muebles de Baño -->
                        <a href="productos.php?categoria=muebles-bano"
                            class="group relative overflow-hidden rounded-xl bg-white shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer">
                            <div class="aspect-[4/3] w-full overflow-hidden">
                                <div class="h-full w-full bg-cover bg-center transition-transform duration-500 group-hover:scale-110"
                                    style="background-image: url('imagenes/inicio/mbt_02.webp');"></div>
                            </div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent opacity-80">
                            </div>
                            <div class="absolute bottom-0 left-0 p-6 w-full">
                                <h3 class="text-white text-xl font-bold mb-1">Muebles de Baño</h3>
                                <p
                                    class="text-gray-300 text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    Calidez y lujo para su santuario.</p>
                            </div>
                        </a>
                    </div>
                </div>
            </section>

            <!-- La Empresa Section -->
            <section id="empresa"
                class="w-full relative py-20 px-4 md:px-10 bg-background-dark text-white overflow-hidden">
                <!-- Background decorative image with overlay -->
                <div class="absolute inset-0 z-0 opacity-20 bg-cover bg-center" data-alt="Wood grain texture detail"
                    style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA5qyKArunapU96RL4S4A4ikIMUISb5e3W4RP4_g4dnyHenwyjskN3gIQPiOJpl85vvnKW5xSYdAlQHx9BNV74OLWaQb8iuIKQ80Lsa-D4c0uBF8dm3hN21pADTy4QOVRn-MXDmnT7kUYwZ41gMTNaz6iVlRX6U9roCPorHCgyrNHtLurzcIZECAMgEjN3eGTVlnarhDZbUf9O9hJ6nkwJOjtX7vHuWxLGIsl7gm3bHpEQfR_XKooMx6dvM5j4xd5nH02xV1WH8G7zu");'>
                </div>

                <!-- Retrato lateral (derecha) -->
                <div class="absolute inset-y-0 right-0 w-[55%] md:w-[45%] lg:w-[40%] z-0 pointer-events-none"
                    style="border-left: solid 8px #140e05;">
                    <img src="imagenes/empresa/retrato2.webp" alt=""
                        class="h-full w-full object-cover opacity-25 md:opacity-30" loading="lazy" decoding="async" />
                    <!-- Fade hacia el contenido -->
                    <div
                        class="absolute inset-0 bg-gradient-to-l from-transparent via-background-dark/70 to-background-dark">
                    </div>
                    <!-- Fade vertical suave (opcional) -->
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-background-dark/40 via-transparent to-background-dark/20">
                    </div>
                </div>

                <div class="relative z-10 max-w-[1200px] mx-auto">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                        <!-- Content Left -->
                        <div class="space-y-8">
                            <div>
                                <span class="text-primary font-bold tracking-widest uppercase text-sm">Nuestra
                                    Historia</span>
                                <h2 class="text-white text-4xl md:text-5xl font-bold leading-tight mt-2">Puertas a
                                    medida y restauración, con oficio de verdad.</h2>
                                <div class="h-1.5 w-24 bg-primary rounded-full mt-6"></div>
                            </div>

                            <blockquote class="text-xl italic text-gray-300 border-l-4 border-primary pl-6 my-6">
                                "Somos un equipo de profesionales que comparte una misma pasión: la Arquitectura
                                Antigua."
                            </blockquote>

                            <div class="space-y-4 text-gray-300 leading-relaxed text-lg">
                                <p>
                                    Nuestra historia <strong>comienza en 1995</strong>, nace de un interés real por el
                                    diseño, la madera y las piezas de época.
                                    Con <strong>más de 25 años de trayectoria</strong>, trabajamos tanto en la
                                    <strong>restauración de piezas antiguas</strong> como en la
                                    <strong>fabricación a medida</strong>: puertas, ventanas, portones, herrajes,
                                    molduras y muebles.
                                </p>
                                <p>
                                    En nuestro local de aproximadamente <strong>1200 m²</strong> puede recorrer sectores
                                    temáticos y ver artículos
                                    <strong>catalogados con código, descripción y medidas</strong>, para elegir
                                    materiales y terminaciones con tranquilidad.
                                </p>
                                <p class="text-primary font-bold italic">
                                    Deje volar su imaginación. Usted nos dice qué tipo de puerta o ventana necesita, y
                                    nosotros la llevamos a la realidad.
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                                <a href="https://wa.me/5491162936378" target="_blank"
                                    class="inline-flex items-center justify-center h-12 px-2 rounded-lg bg-primary text-white font-bold hover:bg-primary/90 transition-colors shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                        fill="currentColor" class="mr-2">
                                        <path
                                            d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                    </svg>
                                    Pedir presupuesto por WhatsApp
                                </a>
                                <a href="#trabajos"
                                    class="inline-flex items-center justify-center h-12 px-2 rounded-lg border border-white/30 hover:bg-white/10 transition-colors font-medium">
                                    Ver trabajos terminados
                                </a>
                            </div>
                            <p class="text-sm text-gray-400">
                                * Para responder más rápido: medidas + foto + localidad. Su consulta no nos molesta.
                            </p>
                        </div>

                        <!-- Feature Right (Showroom Card) -->
                        <div class="relative group">
                            <div
                                class="absolute inset-0 bg-primary/20 rounded-2xl transform rotate-3 transition-transform group-hover:rotate-6">
                            </div>
                            <div
                                class="relative bg-[#2a2420] border border-white/10 p-8 md:p-12 rounded-2xl shadow-2xl">
                                <div class="flex items-start justify-between mb-8">
                                    <span class="material-symbols-outlined text-primary text-6xl">storefront</span>
                                    <div class="text-right">
                                        <span class="block text-4xl font-bold text-white">1200m²</span>
                                        <span class="text-sm text-gray-400 uppercase tracking-wider">de
                                            exposición</span>
                                    </div>
                                </div>

                                <!-- <h3 class="text-2xl font-bold text-white mb-4">Exposición de 1200m²</h3> -->
                                <p class="text-gray-300 mb-8">
                                    Ingresando a nuestro local de aproximadamente 1200m2, comenzará un recorrido por los
                                    distintos sectores temáticos donde encontrará los artículos catálogados con su
                                    correspondiente número de código descripción y medidas.
                                </p>

                                <ul class="space-y-3 mb-8">
                                    <li class="flex items-center gap-3 text-gray-300">
                                        <span class="material-symbols-outlined text-primary">check</span>
                                        <span>Stock permanente</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-gray-300">
                                        <span class="material-symbols-outlined text-primary">check</span>
                                        <span>Asesoramiento</span>
                                    </li>
                                    <li class="flex items-center gap-3 text-gray-300">
                                        <span class="material-symbols-outlined text-primary">check</span>
                                        <span>Materiales a la vista</span>
                                    </li>
                                </ul>
                                <p class="text-primary font-bold italic mb-6">¡Deje volar su imaginación!</p>

                                <hr class="border-white/10 mb-6">

                                <div class="flex items-center gap-4">
                                    <div class="bg-primary/10 p-3 rounded-full">
                                        <span class="material-symbols-outlined text-primary">location_on</span>
                                    </div>
                                    <div>
                                        <p class="font-bold text-white">Av. Fair 230</p>
                                        <p class="text-sm text-gray-400">Monte Grande, Buenos Aires</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Servicios Section -->
            <section id="servicios"
                class="w-full py-16 md:py-20 px-4 md:px-10 bg-background-light dark:bg-background-dark">
                <div class="max-w-[1200px] mx-auto">
                    <div class="flex flex-col items-center text-center mb-12">
                        <h2
                            class="text-[#181411] dark:text-white text-3xl font-bold leading-tight tracking-[-0.015em] mb-4">
                            Nuestros Servicios</h2>
                        <div class="h-1 w-20 bg-primary rounded-full"></div>
                        <p class="text-gray-600 dark:text-gray-400 text-lg mt-4 max-w-[700px]">Un mundo en calidad.
                            Trabajamos con particulares, arquitectos, ingenieros, constructoras y country's.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
                            <div class="flex items-start gap-4">
                                <span
                                    class="material-symbols-outlined text-primary text-[28px] mt-1">check_circle</span>
                                <div>
                                    <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Aberturas antiguas
                                        restauradas</h3>
                                    <p class="text-gray-600 dark:text-gray-400">Coloniales y Modernas restauradas a
                                        nuevo con excelentes acabados.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
                            <div class="flex items-start gap-4">
                                <span
                                    class="material-symbols-outlined text-primary text-[28px] mt-1">check_circle</span>
                                <div>
                                    <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Acabados en laca
                                        poliuretánica
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400">Laca poliuretánica de la mejor marca
                                        dando una apariencia delicada y natural.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
                            <div class="flex items-start gap-4">
                                <span
                                    class="material-symbols-outlined text-primary text-[28px] mt-1">check_circle</span>
                                <div>
                                    <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Diseños únicos y
                                        exclusivos
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400">Tallas y molduras exclusivas que hacen
                                        de cada pieza una obra única.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
                            <div class="flex items-start gap-4">
                                <span
                                    class="material-symbols-outlined text-primary text-[28px] mt-1">check_circle</span>
                                <div>
                                    <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Maderas Nobles
                                    </h3>
                                    <p class="text-gray-600 dark:text-gray-400">Trabajos en Cedro, Pinotea y Peteribi de
                                        primera calidad.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
                            <div class="flex items-start gap-4">
                                <span
                                    class="material-symbols-outlined text-primary text-[28px] mt-1">check_circle</span>
                                <div>
                                    <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Rejas y Muebles a
                                        Medida</h3>
                                    <p class="text-gray-600 dark:text-gray-400">Rejas antiguas, puertas, ventanas,
                                        portones y muebles personalizados.</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white dark:bg-white/5 p-6 rounded-xl shadow-sm hover:shadow-md transition-all">
                            <div class="flex items-start gap-4">
                                <span
                                    class="material-symbols-outlined text-primary text-[28px] mt-1">check_circle</span>
                                <div>
                                    <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Muebles de Cocina
                                        y Baño</h3>
                                    <p class="text-gray-600 dark:text-gray-400">Diseños funcionales y elegantes para
                                        cada espacio de su hogar.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 bg-primary/5 border border-primary/20 p-8 rounded-xl">
                        <h3 class="text-2xl font-bold text-primary mb-4 text-center">Formas de Trabajo</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-gray-700 dark:text-gray-300">
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary">workspace_premium</span>
                                <p>Trabajamos con particulares, arquitectos, ingenieros, constructoras y country's</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary">payments</span>
                                <p>Formas de pago a convenir con el cliente, ajuste de obra al finalizar el trabajo</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary">local_shipping</span>
                                <p>Consultar por servicio de flete</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <span class="material-symbols-outlined text-primary">support_agent</span>
                                <p>Atención personalizada y asesoramiento profesional</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Trabajos Terminados Preview -->
            <section id="trabajos" class="w-full py-16 md:py-20 px-4 md:px-10 bg-white dark:bg-[#1a120b]">
                <div class="max-w-[1200px] mx-auto">
                    <div class="flex flex-col items-center text-center mb-12">
                        <h2
                            class="text-[#181411] dark:text-white text-3xl font-bold leading-tight tracking-[-0.015em] mb-4">
                            Trabajos Terminados</h2>
                        <div class="h-1 w-20 bg-primary rounded-full"></div>
                        <p class="text-gray-600 dark:text-gray-400 text-lg mt-4">Algunos ejemplos de nuestros proyectos
                            realizados</p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                        <?php
                        $trabajos = [
                            'imagenes/inicio/tp_23.webp',
                            'imagenes/inicio/portada_06.webp',
                            'imagenes/inicio/portada_07.webp',
                            'imagenes/inicio/portada_08.webp'
                        ];
                        foreach ($trabajos as $trabajo) {
                            echo '<div class="aspect-square overflow-hidden rounded-lg shadow-md hover:shadow-xl transition-all duration-300 cursor-pointer">
                                <img src="' . $trabajo . '" alt="Trabajo terminado" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500"/>
                              </div>';
                        }
                        ?>
                    </div>
                </div>
            </section>

            <!-- How We Work Section -->
            <section class="w-full py-20 px-4 md:px-10 bg-background-light dark:bg-background-dark">
                <div class="max-w-[1200px] mx-auto text-center">
                    <h2 class="text-[#181411] dark:text-white text-3xl font-bold mb-12">Cómo trabajamos</h2>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                        <div class="relative">
                            <div
                                class="flex items-center justify-center w-16 h-16 rounded-full bg-primary text-white text-2xl font-bold mx-auto mb-4 relative z-10 shadow-lg shadow-primary/20">
                                1</div>
                            <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Nos contás tu idea</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm max-w-[200px] mx-auto">Envianos medidas,
                                foto y localidad por WhatsApp.</p>
                            <!-- Connector Line -->
                            <div class="hidden md:block absolute top-8 left-1/2 w-full h-0.5 bg-primary/20 -z-0"></div>
                        </div>

                        <div class="relative">
                            <div
                                class="flex items-center justify-center w-16 h-16 rounded-full bg-primary text-white text-2xl font-bold mx-auto mb-4 relative z-10 shadow-lg shadow-primary/20">
                                2</div>
                            <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Te asesoramos</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm max-w-[200px] mx-auto">Elegimos juntos
                                materiales, estilo y terminaciones.</p>
                            <div class="hidden md:block absolute top-8 left-1/2 w-full h-0.5 bg-primary/20 -z-0"></div>
                        </div>

                        <div class="relative">
                            <div
                                class="flex items-center justify-center w-16 h-16 rounded-full bg-primary text-white text-2xl font-bold mx-auto mb-4 relative z-10 shadow-lg shadow-primary/20">
                                3</div>
                            <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Presupuesto claro</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm max-w-[200px] mx-auto">Te pasamos el
                                costo exacto y tiempos estimados.</p>
                            <div class="hidden md:block absolute top-8 left-1/2 w-full h-0.5 bg-primary/20 -z-0"></div>
                        </div>

                        <div class="relative">
                            <div
                                class="flex items-center justify-center w-16 h-16 rounded-full bg-primary text-white text-2xl font-bold mx-auto mb-4 relative z-10 shadow-lg shadow-primary/20">
                                4</div>
                            <h3 class="font-bold text-lg mb-2 text-[#181411] dark:text-white">Fabricación y Entrega</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm max-w-[200px] mx-auto">
                                Fabricamos/restauramos y coordinamos la entrega.</p>
                        </div>
                    </div>

                    <div class="mt-12">
                        <a href="https://wa.me/5491162936378" target="_blank"
                            class="inline-flex items-center justify-center h-12 px-8 rounded-lg bg-primary text-white font-bold hover:bg-primary/90 transition-colors shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="currentColor" class="mr-2">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            Consultar por WhatsApp
                        </a>
                    </div>
                </div>
            </section>

            <!-- Contacto Section -->
            <section id="contacto"
                class="w-full py-16 md:py-20 px-4 md:px-10 bg-gradient-to-b from-background-light to-white dark:from-background-dark dark:to-[#1a120b]">
                <div class="max-w-[1200px] mx-auto">
                    <div class="flex flex-col items-center text-center mb-12">
                        <h2
                            class="text-[#181411] dark:text-white text-3xl font-bold leading-tight tracking-[-0.015em] mb-4">
                            Contacto</h2>
                        <div class="h-1 w-20 bg-primary rounded-full"></div>
                        <p class="text-gray-600 dark:text-gray-400 text-lg mt-4">Estamos a su completa disposición</p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                        <!-- Contact Info & Quick Quote -->
                        <div class="space-y-8">
                            <div>
                                <h3 class="text-2xl font-bold text-[#181411] dark:text-white mb-6">Pedido de Presupuesto
                                    Rápido
                                </h3>
                                <div class="bg-primary/5 border border-primary/20 rounded-xl p-6">
                                    <p class="text-[#181411] dark:text-gray-200 mb-4 font-medium">
                                        Para responder más rápido, envíe: <br>
                                        <span class="block mt-2 text-primary font-bold">1. Medidas aproximadas</span>
                                        <span class="block text-primary font-bold">2. Foto del lugar (opcional)</span>
                                        <span class="block text-primary font-bold">3. Localidad</span>
                                    </p>
                                    <a href="https://wa.me/5491162936378" target="_blank"
                                        class="flex items-center justify-center w-full rounded-lg h-14 bg-[#25D366] text-white text-lg font-bold hover:bg-[#20bd5a] transition-colors shadow-lg shadow-[#25D366]/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            viewBox="0 0 24 24" fill="currentColor" class="mr-2">
                                            <path
                                                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                        </svg>
                                        Pedir presupuesto por WhatsApp
                                    </a>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <h3 class="text-xl font-bold text-[#181411] dark:text-white">Datos de Contacto</h3>

                                <div
                                    class="flex items-start gap-4 p-4 bg-white dark:bg-white/5 rounded-lg border border-gray-100 dark:border-white/5">
                                    <span class="material-symbols-outlined text-primary text-[24px]">location_on</span>
                                    <div>
                                        <h4 class="font-bold text-[#181411] dark:text-white mb-1">Dirección</h4>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm">Av. Fair 230, Monte
                                            Grande<br />Buenos Aires, Argentina</p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start gap-4 p-4 bg-white dark:bg-white/5 rounded-lg border border-gray-100 dark:border-white/5">
                                    <span class="material-symbols-outlined text-primary text-[24px]">call</span>
                                    <div>
                                        <h4 class="font-bold text-[#181411] dark:text-white mb-1">Teléfonos</h4>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm">
                                            <a href="tel:01142903833" class="hover:text-primary transition-colors">011
                                                4290 3833</a><br />
                                            <a href="tel:+5491162936378"
                                                class="hover:text-primary transition-colors">+54 9 11 6293 6378</a>
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start gap-4 p-4 bg-white dark:bg-white/5 rounded-lg border border-gray-100 dark:border-white/5">
                                    <span class="material-symbols-outlined text-primary text-[24px]">mail</span>
                                    <div>
                                        <h4 class="font-bold text-[#181411] dark:text-white mb-1">Email</h4>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm">
                                            <a href="mailto:madererafair@hotmail.com"
                                                class="hover:text-primary transition-colors">madererafair@hotmail.com</a>
                                        </p>
                                    </div>
                                </div>

                                <div
                                    class="flex items-start gap-4 p-4 bg-white dark:bg-white/5 rounded-lg border border-gray-100 dark:border-white/5">
                                    <span class="material-symbols-outlined text-primary text-[24px]">schedule</span>
                                    <div>
                                        <h4 class="font-bold text-[#181411] dark:text-white mb-1">Horarios</h4>
                                        <p class="text-gray-600 dark:text-gray-400 text-sm">Lunes a Viernes: 8:00 -
                                            18:00<br />Sábados: 9:00 - 13:00</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact Form -->
                        <div class="bg-white dark:bg-white/5 p-8 rounded-xl shadow-lg h-full flex flex-col">
                            <h3 class="text-2xl font-bold text-[#181411] dark:text-white mb-6">Formulario de Contacto
                            </h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-6">Escríbanos su mensaje. Aberturas Fair lo
                                atenderá a la brevedad.</p>

                            <form id="contact-form" class="flex flex-col flex-1 gap-4">
                                <div>
                                    <label for="nombre"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombre</label>
                                    <input type="text" id="nombre" name="nombre" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-white/10 dark:border-gray-600 dark:text-white" />
                                </div>

                                <div>
                                    <label for="email"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dirección
                                        de Email</label>
                                    <input type="email" id="email" name="email" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-white/10 dark:border-gray-600 dark:text-white" />
                                </div>

                                <div>
                                    <label for="telefono"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Número
                                        de teléfono</label>
                                    <input type="tel" id="telefono" name="telefono"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-white/10 dark:border-gray-600 dark:text-white" />
                                </div>

                                <div class="flex flex-col flex-1">
                                    <label for="consulta"
                                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Consulta</label>
                                    <textarea id="consulta" name="consulta" required
                                        placeholder="Escriba su consulta. Se enviará por correo a Aberturas Fair."
                                        class="w-full flex-1 h-full min-h-[220px] resize-none px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent dark:bg-white/10 dark:border-gray-600 dark:text-white"></textarea>
                                </div>

                                <button type="submit"
                                    class="w-full flex items-center justify-center rounded-lg h-12 px-6 bg-primary text-white text-base font-bold hover:bg-primary/90 transition-colors shadow-lg shadow-primary/20">
                                    <span class="material-symbols-outlined mr-2">send</span>
                                    Enviar Mensaje
                                </button>
                                <p class="text-xs text-gray-500 dark:text-gray-400 text-center mt-2">
                                    Al enviar, se generará un correo a nuestro email. Para urgencias, use WhatsApp.
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Map & Social Section -->
        <section class="w-full py-12 px-4 md:px-10 bg-white dark:bg-[#1a120b]">
            <div class="max-w-[1200px] mx-auto">
                <div class="flex flex-col lg:flex-row gap-8 items-stretch">

                    <!-- MAP -->
                    <div
                        class="lg:w-2/3 w-full h-[450px] rounded-2xl overflow-hidden shadow-lg border border-gray-200 dark:border-white/5 relative group">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3275.54123456789!2d-58.468233!3d-34.819444!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x95bcd123456789%3A0x123456789!2sAv.%20Fair%20230%2C%20B1842%20Monte%20Grande%2C%20Provincia%20de%20Buenos%20Aires!5e0!3m2!1ses-419!2sar!4v1700000000000!5m2!1ses-419!2sar"
                            class="w-full h-full border-0 grayscale-[0.2] contrast-[1.1] group-hover:grayscale-0 transition-all duration-700"
                            allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <!-- SOCIAL -->
                    <div class="lg:w-1/3 w-full">
                        <div
                            class="h-[450px] bg-gray-50 dark:bg-white/5 rounded-2xl border border-gray-200 dark:border-white/5 overflow-hidden shadow-lg">
                            <div id="fb-container"
                                class="w-full h-full bg-white dark:bg-black/20 flex items-center justify-center">

                                <div id="fb-root"></div>

                                <div class="fb-page" data-href="https://www.facebook.com/AberturasFair"
                                    data-tabs="timeline" data-width="" data-height="450" data-small-header="false"
                                    data-adapt-container-width="false" data-hide-cover="false"
                                    data-show-facepile="true">
                                    <blockquote cite="https://www.facebook.com/AberturasFair"
                                        class="fb-xfbml-parse-ignore">
                                        <a href="https://www.facebook.com/AberturasFair">Aberturas Fair</a>
                                    </blockquote>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-[#1a120b] border-t border-white/5 pt-16 pb-8 px-4 md:px-10 text-white">
            <div class="max-w-[1200px] mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-16">
                    <!-- Brand -->
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-2">
                            <div class="flex size-10 items-center justify-center">
                                <img src="imagenes/logo3.svg" alt="Aberturas Fair"
                                    class="w-full h-full object-contain" />
                            </div>
                            <span class="text-xl font-bold">Aberturas Fair</span>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            Carpintería artesanal especializada en Cedro, Pinotea y Peteribí.
                        </p>
                    </div>

                    <!-- Productos -->
                    <div>
                        <h4 class="text-white font-bold mb-4">Productos</h4>
                        <ul class="flex flex-col gap-2 text-sm text-gray-400">
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=puertas">Puertas</a></li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=puertas-balcon">Puertas Balcón</a></li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=ventanas">Ventanas</a></li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=portones">Portones</a></li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=muebles-cocina">Muebles de Cocina</a></li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=muebles-bano">Muebles de Baño</a></li>
                        </ul>
                    </div>

                    <!-- Empresa -->
                    <div>
                        <h4 class="text-white font-bold mb-4">Empresa</h4>
                        <ul class="flex flex-col gap-2 text-sm text-gray-400">
                            <li><a class="hover:text-primary transition-colors" href="#empresa">Sobre Nosotros</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#servicios">Servicios</a></li>
                            <li><a class="hover:text-primary transition-colors" href="#contacto">Contacto</a></li>
                        </ul>
                    </div>

                    <!-- Contacto -->
                    <div>
                        <h4 class="text-white font-bold mb-4">Contacto</h4>
                        <ul class="flex flex-col gap-3 text-sm text-gray-400">
                            <li class="flex items-start gap-3">
                                <span
                                    class="material-symbols-outlined text-primary text-[20px] mt-0.5">location_on</span>
                                <span>Av. Fair 230,<br />Monte Grande, Bs.As.</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary text-[20px]">call</span>
                                <span>011 4290 3833</span>
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary text-[20px]">mail</span>
                                <span>madererafair@hotmail.com</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div
                    class="border-t border-white/10 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-gray-500">
                    <p>© <?php echo date('Y'); ?> Aberturas Fair. Todos los derechos reservados.</p>
                    <p>Un Mundo en Calidad</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- JavaScript -->
    <script>
        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Close mobile menu when clicking on a link
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });

        // Slider Functionality
        const slides = document.querySelectorAll('.slide');
        const prevBtn = document.getElementById('prev-slide');
        const nextBtn = document.getElementById('next-slide');
        let currentSlide = 0;

        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            slides[index].classList.add('active');
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        function prevSlide() {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(currentSlide);
        }

        prevBtn.addEventListener('click', prevSlide);
        nextBtn.addEventListener('click', nextSlide);

        // Auto-advance slider every 5 seconds
        setInterval(nextSlide, 5000);

        // Smooth Scroll for Navigation Links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Contact Form Handler
        const contactForm = document.getElementById('contact-form');
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();

            // Here you would typically send the form data to a PHP script
            // For now, we'll just show an alert
            alert('¡Gracias por su consulta! Nos pondremos en contacto con usted a la brevedad.');
            contactForm.reset();
        });

        // Lightbox Functionality
        const galleryImages = document.querySelectorAll('#trabajos img');

        galleryImages.forEach(img => {
            img.addEventListener('click', () => {
                const overlay = document.createElement('div');
                overlay.className = 'fixed inset-0 z-[60] bg-black/90 flex items-center justify-center p-4 cursor-pointer backdrop-blur-sm animate-fade-in-up';

                const largeImg = document.createElement('img');
                largeImg.src = img.src;
                largeImg.className = 'max-w-full max-h-[90vh] object-contain rounded-lg shadow-2xl scale-95 transition-transform duration-300';

                // Wait for DOM to allow transition
                setTimeout(() => largeImg.style.transform = 'scale(1)', 10);

                overlay.appendChild(largeImg);
                document.body.appendChild(overlay);
                // Prevent scrolling
                document.body.style.overflow = 'hidden';

                overlay.addEventListener('click', () => {
                    document.body.removeChild(overlay);
                    document.body.style.overflow = '';
                });
            });
        });
    </script>

    <!-- Sticky WhatsApp Button -->
    <a href="https://wa.me/5491162936378" target="_blank"
        class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 bg-[#25D366] text-white rounded-full shadow-2xl hover:scale-110 transition-transform duration-300 hover:bg-[#20bd5a]"
        aria-label="Chat sur WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
        </svg>
    </a>
    <div id="fb-root"></div>
    <script async defer crossorigin="anonymous"
        src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v18.0"></script>


    <script>
        // Debounce simple
        function debounce(fn, wait) {
            let t;
            return (...args) => {
                clearTimeout(t);
                t = setTimeout(() => fn(...args), wait);
            };
        }

        function renderFbPlugin() {
            const container = document.getElementById('fb-container');
            const page = container?.querySelector('.fb-page');
            if (!container || !page || !window.FB) return;

            // ancho real disponible (con un pequeño margen de seguridad)
            const w = Math.floor(container.clientWidth);
            page.setAttribute('data-width', String(w));

            // re-render del plugin dentro del contenedor
            FB.XFBML.parse(container);
        }

        // Cuando el SDK esté listo
        window.fbAsyncInit = function () {
            FB.init({
                xfbml: true,
                version: 'v20.0' // puede ser otra, pero una actual
            });
            renderFbPlugin();
            window.addEventListener('resize', debounce(renderFbPlugin, 250));
        };
    </script>

    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_LA/sdk.js#xfbml=1&version=v20.0">
    </script>

    <script>
        // Logo Scroll Resize
        const logoContainer = document.getElementById('logo-container');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 10) {
                logoContainer.classList.remove('w-20', 'h-20');
                logoContainer.classList.add('w-14', 'h-14');
            } else {
                logoContainer.classList.remove('w-14', 'h-14');
                logoContainer.classList.add('w-20', 'h-20');
            }
        });
    </script>
</body>


</html>