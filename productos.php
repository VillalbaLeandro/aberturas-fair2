<!DOCTYPE html>
<html class="light" lang="es">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Aberturas Fair - Catálogo de Productos</title>
    <meta name="description"
        content="Catálogo de aberturas de madera: puertas, ventanas, portones y muebles a medida en Cedro, Pinotea, Roble y más." />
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
</head>

<body
    class="bg-background-light dark:bg-background-dark font-display text-[#181411] overflow-x-hidden flex flex-col min-h-screen">
    <div class="relative flex min-h-screen flex-col">
        <!-- Header -->
        <header
            class="sticky top-0 z-50 flex items-center justify-between whitespace-nowrap bg-[#1a120b] backdrop-blur-md px-4 md:px-10 py-3 shadow-sm">
            <div class="flex items-center gap-4 text-white">
                <a href="index.php" id="logo-container"
                    class="flex w-14 h-14 items-center justify-center transition-all duration-300">
                    <img src="imagenes/logo-af.webp" alt="Aberturas Fair Logo" class="w-full h-full object-contain" />
                </a>
            </div>
            <div class="flex flex-1 justify-end gap-4 md:gap-8">
                <nav class="hidden lg:flex items-center gap-6 md:gap-9">
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="index.php#inicio">Inicio</a>
                    <a class="text-white text-sm font-bold leading-normal text-primary transition-colors"
                        href="productos.php">Productos</a>
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="index.php#empresa">Empresa</a>
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="index.php#servicios">Servicios</a>
                    <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors"
                        href="index.php#contacto">Contacto</a>
                </nav>
                <div class="flex gap-4">
                    <a href="index.php#contacto"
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
                    href="index.php#inicio">Inicio</a>
                <a class="text-primary text-sm font-bold leading-normal py-3 border-b border-white/10"
                    href="productos.php">Productos</a>
                <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors py-3 border-b border-white/10"
                    href="index.php#empresa">Empresa</a>
                <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors py-3 border-b border-white/10"
                    href="index.php#servicios">Servicios</a>
                <a class="text-white text-sm font-medium leading-normal hover:text-primary transition-colors py-3"
                    href="index.php#contacto">Contacto</a>
            </nav>
        </div>

        <main class="flex-grow flex flex-col items-center w-full">
            <div class="w-full max-w-[1440px] px-6 lg:px-10 py-8 flex flex-col gap-6">

                <!-- Page Header -->
                <div class="flex flex-col max-w-[960px]">
                    <h1
                        class="text-3xl lg:text-4xl font-bold leading-tight tracking-tight text-[#181411] dark:text-white mb-3">
                        Catálogo de Productos</h1>
                    <p class="text-gray-600 dark:text-gray-400 text-lg leading-relaxed max-w-2xl">
                        Explore nuestra colección de aberturas y muebles a medida. Cada pieza es única, fabricada
                        artesanalmente en nuestro taller.
                    </p>
                </div>

                <div class="flex flex-col lg:flex-row gap-8 mt-6">
                    <!-- Sidebar Filters -->
                    <aside class="w-full lg:w-72 shrink-0 space-y-8 self-start sticky top-24">
                        <!-- Desktop Filters -->
                        <div class="flex flex-col gap-8">
                            <div
                                class="flex flex-col gap-4 bg-white dark:bg-[#1a120b] p-6 rounded-xl border border-gray-200 dark:border-white/5 shadow-sm">
                                <div
                                    class="flex justify-between items-baseline border-b border-gray-200 dark:border-white/10 pb-2">
                                    <h3 class="font-bold text-lg dark:text-white">Categorías</h3>
                                    <button id="clear-filters"
                                        class="text-xs text-primary font-medium hover:underline">Limpiar todo</button>
                                </div>

                                <div class="flex flex-col gap-3" id="category-filters">
                                    <!-- Filters injected by JS -->
                                </div>
                            </div>

                            <!-- CTA Promo in Sidebar -->
                            <div
                                class="bg-[#1a120b] p-6 rounded-xl text-center text-white relative overflow-hidden group">
                                <div class="absolute inset-0 bg-primary/20 group-hover:bg-primary/30 transition-colors">
                                </div>
                                <div class="relative z-10">
                                    <h4 class="font-bold text-lg mb-2">¿Diseño a Medida?</h4>
                                    <p class="text-sm text-gray-300 mb-4">Fabricamos la puerta de sus sueños según sus
                                        especificaciones exactas.</p>
                                    <a href="https://wa.me/5491162936378" target="_blank"
                                        class="block w-full py-2 bg-white text-[#1a120b] font-bold text-sm rounded hover:bg-gray-100 transition-colors">
                                        Contactar Ahora
                                    </a>
                                </div>
                            </div>
                        </div>
                    </aside>

                    <!-- Product Grid -->
                    <section class="flex-1">
                        <!-- Sort & Count -->
                        <div class="flex justify-between items-center mb-6">
                            <p class="text-sm text-gray-600 dark:text-gray-400"><span id="product-count"
                                    class="font-bold text-[#181411] dark:text-white">0</span> productos encontrados</p>
                        </div>

                        <!-- Grid -->
                        <div id="product-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                            <!-- Products injected by JS -->
                        </div>

                        <!-- Pagination (Hidden for now as we show all) -->
                        <!-- <div class="mt-12 flex justify-center gap-2" id="pagination"></div> -->
                    </section>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-[#1a120b] border-t border-white/5 pt-16 pb-8 px-4 md:px-10 text-white mt-auto">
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
                                    href="productos.php?categoria=ventanas">Ventanas</a></li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=portones">Portones</a></li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=puertas-balcon">Puertas Balcón</a>
                            </li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=muebles-cocina">Muebles de Cocina</a>
                            </li>
                            <li><a class="hover:text-primary transition-colors"
                                    href="productos.php?categoria=muebles-bano">Muebles de Baño</a>
                            </li>
                        </ul>
                    </div>

                    <!-- Empresa -->
                    <div>
                        <h4 class="text-white font-bold mb-4">Empresa</h4>
                        <ul class="flex flex-col gap-2 text-sm text-gray-400">
                            <li><a class="hover:text-primary transition-colors" href="index.php#empresa">Sobre
                                    Nosotros</a></li>
                            <li><a class="hover:text-primary transition-colors" href="index.php#servicios">Servicios</a>
                            </li>
                            <li><a class="hover:text-primary transition-colors" href="index.php#contacto">Contacto</a>
                            </li>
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
                    <p>©
                        <?php echo date('Y'); ?> Aberturas Fair. Todos los derechos reservados.
                    </p>
                    <p>Un Mundo en Calidad</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/5491162936378" target="_blank"
        class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 bg-[#25D366] text-white rounded-full shadow-2xl hover:scale-110 transition-transform duration-300 hover:bg-[#20bd5a]"
        aria-label="Chat sur WhatsApp">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
        </svg>
    </a>

    <script>
        // --- Data ---
        // Generating products from file lists (simulated)
        const categories = [
            { id: 'puertas', name: 'Puertas', folder: 'puertas', prefix: 'pu', count: 78 },
            { id: 'ventanas', name: 'Ventanas', folder: 'ventanas', prefix: 'vt', count: 44 },
            { id: 'portones', name: 'Portones', folder: 'portones', prefix: 'po', count: 11 },
            { id: 'muebles-cocina', name: 'Muebles de Cocina', folder: 'muebles-cocina', prefix: 'mc', count: 52 },
            { id: 'muebles-bano', name: 'Muebles de Baño', folder: 'muebles-baño', prefix: 'mb', count: 11 },
            { id: 'puertas-balcon', name: 'Puertas Balcón', folder: 'puertas-balcon', prefix: 'pb', count: 16 }
        ];

        let allProducts = [];

        categories.forEach(cat => {
            for (let i = 1; i <= cat.count; i++) {
                const num = String(i).padStart(2, '0');
                allProducts.push({
                    id: `${cat.prefix}_${num}`,
                    category: cat.id,
                    image: `imagenes/productos/${cat.folder}/${cat.prefix}_${num}.webp`,
                    title: `${cat.name} - Modelo ${num}`,
                    desc: 'Fabricación a medida con materiales seleccionados. Consultar por maderas y terminaciones disponibles.'
                });
            }
        });

        // --- Logic ---
        const grid = document.getElementById('product-grid');
        const filterContainer = document.getElementById('category-filters');
        const countLabel = document.getElementById('product-count');
        const clearBtn = document.getElementById('clear-filters');

        // URL Params
        const urlParams = new URLSearchParams(window.location.search);
        let activeCategory = urlParams.get('categoria') || null;

        function renderFilters() {
            filterContainer.innerHTML = '';

            // "All" option could be implicit or a button, but let's stick to radio-like behavior
            const allLabel = document.createElement('label');
            allLabel.className = 'flex items-center gap-3 cursor-pointer group';
            allLabel.innerHTML = `
                <div class="relative flex items-center">
                    <input type="radio" name="category" value="all" ${!activeCategory ? 'checked' : ''} class="peer size-5 appearance-none rounded-full border border-gray-300 dark:border-gray-600 checked:bg-primary checked:border-primary transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-white absolute inset-0 pointer-events-none opacity-0 peer-checked:opacity-100 text-[14px] flex items-center justify-center">circle</span>
                </div>
                <span class="text-sm group-hover:text-primary transition-colors dark:text-gray-300">Ver Todos</span>
            `;
            allLabel.querySelector('input').addEventListener('change', () => filterProducts(null));
            filterContainer.appendChild(allLabel);

            categories.forEach(cat => {
                const label = document.createElement('label');
                label.className = 'flex items-center gap-3 cursor-pointer group';
                label.innerHTML = `
                    <div class="relative flex items-center">
                        <input type="radio" name="category" value="${cat.id}" ${activeCategory === cat.id ? 'checked' : ''} class="peer size-5 appearance-none rounded-full border border-gray-300 dark:border-gray-600 checked:bg-primary checked:border-primary transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-white absolute inset-0 pointer-events-none opacity-0 peer-checked:opacity-100 text-[14px] flex items-center justify-center">circle</span>
                    </div>
                    <span class="text-sm group-hover:text-primary transition-colors dark:text-gray-300">${cat.name}</span>
                    <span class="ml-auto text-xs text-gray-500 bg-gray-100 dark:bg-white/5 px-2 py-0.5 rounded-full">${cat.count}</span>
                `;
                label.querySelector('input').addEventListener('change', () => filterProducts(cat.id));
                filterContainer.appendChild(label);
            });
        }

        function filterProducts(category) {
            activeCategory = category;

            // Update URL without reload
            const newUrl = new URL(window.location);
            if (category) {
                newUrl.searchParams.set('categoria', category);
            } else {
                newUrl.searchParams.delete('categoria');
            }
            window.history.pushState({}, '', newUrl);

            // Filter data
            const filtered = category ? allProducts.filter(p => p.category === category) : allProducts;

            renderGrid(filtered);

            // Update filters UI (re-render to sync checked state if needed, or simple DOM update)
            // Re-rendering needed to ensure "All" vs Specific radio toggle works visually
            // But to avoid flicker, we can just update checkboxes manually if preferred. 
            // For now, simpler to re-run renderFilters is fine, but it might lose focus.
            // Let's just rely on the click event updates, but ensure State is consistent if called externally.
        }

        function renderGrid(products) {
            grid.innerHTML = '';
            countLabel.textContent = products.length;

            if (products.length === 0) {
                grid.innerHTML = '<div class="col-span-full text-center py-12 text-gray-500">No se encontraron productos en esta categoría.</div>';
                return;
            }

            products.forEach(p => {
                const card = document.createElement('div');
                card.className = 'group flex flex-col bg-white dark:bg-[#1a120b] rounded-xl overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 border border-gray-200 dark:border-white/5';

                card.innerHTML = `
                    <div class="relative h-64 overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <img src="${p.image}" alt="${p.title}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                    </div>
                    <div class="p-5 flex flex-col flex-grow">
                        <h3 class="text-lg font-bold text-[#181411] dark:text-white mb-2 group-hover:text-primary transition-colors">${p.title}</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400 line-clamp-3 mb-4 flex-grow">
                            ${p.desc}
                        </p>
                        <div class="mt-auto pt-4 border-t border-gray-100 dark:border-white/5 flex items-center justify-between">
                            <span class="text-sm font-bold text-[#181411] dark:text-white pointer-events-none">Aberturas Fair</span>
                            <a href="https://wa.me/5491162936378?text=Hola,%20quisiera%20consultar%20por%20${encodeURIComponent(p.title)}" target="_blank" class="text-primary hover:text-[#b05d0e] font-bold text-sm flex items-center gap-1 group/btn">
                                Consultar
                                <span class="material-symbols-outlined text-[18px] group-hover/btn:translate-x-1 transition-transform">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        clearBtn.addEventListener('click', () => {
            filterProducts(null);
            // reset radio UI
            const allRadio = document.querySelector('input[value="all"]');
            if (allRadio) allRadio.checked = true;
        });

        // Initialize
        renderFilters();
        renderGrid(activeCategory ? allProducts.filter(p => p.category === activeCategory) : allProducts);

        // Mobile Menu Logic (Copied from index.php)
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>

</html>