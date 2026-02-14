<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pixora</title>
    <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#5776E5',
                        secondary: '#1F2937',
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="font-sans text-gray-800 bg-gray-50 flex flex-col min-h-screen">

    <!-- Navigation -->
    <header class="fixed top-0 w-full z-50 transition-colors duration-300"
            x-data="{ scrolled: false, mobileMenuOpen: false }"
            @scroll.window="scrolled = (window.pageYOffset > 20)"
            :class="{ 'bg-white/90 backdrop-blur-md shadow-sm border-b border-gray-200': scrolled, 'bg-transparent': !scrolled }">
        <nav class="container mx-auto px-4 sm:px-6 lg:px-8" aria-label="Global">
            <div class="flex items-center justify-between h-16 md:h-20 transform transition-transform duration-300" :class="{ 'scale-95': scrolled, 'scale-100': !scrolled }">
                <!-- Logo -->
                <div class="flex lg:flex-1">
                    <a href="index.php" class="-m-1.5 p-1.5">
                        <span class="sr-only">Pixora</span>
                        <img class="h-10 md:h-12 w-auto transform transition-transform duration-300" :class="{ 'scale-95': scrolled, 'scale-100': !scrolled }" src="assets/Logo.svg" alt="Pixora Logo">
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center gap-x-2">
                    <a href="index.php" class="px-3 py-2 rounded-full text-sm md:text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-100 transition-colors">Home</a>
                    <a href="index.php#about" class="px-3 py-2 rounded-full text-sm md:text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-100 transition-colors">About</a>
                    <a href="index.php#portfolio" class="px-3 py-2 rounded-full text-sm md:text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-100 transition-colors">Portfolio</a>
                    <a href="index.php#contact" class="px-3 py-2 rounded-full text-sm md:text-base font-medium text-gray-700 hover:text-primary hover:bg-gray-100 transition-colors">Contact</a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex lg:hidden">
                    <button type="button"
                            class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-gray-700 hover:text-primary focus:outline-none"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            :aria-expanded="mobileMenuOpen.toString()">
                        <span class="sr-only">Open main menu</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>
            </div>
        </nav>

        <!-- Mobile Menu -->
        <div class="lg:hidden" role="dialog" aria-modal="true" x-show="mobileMenuOpen" style="display: none;">
            <div class="fixed inset-0 z-40 bg-black/40" x-show="mobileMenuOpen" x-transition.opacity.duration.150ms @click="mobileMenuOpen = false"></div>
            <div class="fixed inset-y-0 right-0 z-50 w-full bg-white px-6 py-6 sm:max-w-sm ring-1 ring-gray-900/10 shadow-xl transform transition-transform ease-out duration-200"
                 x-show="mobileMenuOpen"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="translate-x-full opacity-0"
                 x-transition:enter-end="translate-x-0 opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="translate-x-0 opacity-100"
                 x-transition:leave-end="translate-x-full opacity-0">
                <div class="flex items-center justify-between">
                    <a href="index.php" class="-m-1.5 p-1.5">
                        <span class="sr-only">Pixora</span>
                        <img class="h-10 w-auto" src="assets/Logo.svg" alt="Pixora Logo">
                    </a>
                    <button type="button" class="-m-2.5 rounded-md p-2.5 text-gray-700 hover:text-primary" @click="mobileMenuOpen = false">
                        <span class="sr-only">Close menu</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="mt-6 flow-root">
                    <div class="-my-6 divide-y divide-gray-500/10">
                        <div class="space-y-2 py-6">
                            <a href="index.php" @click="mobileMenuOpen = false" class="-mx-3 block rounded-xl px-4 py-3 text-lg font-semibold text-gray-900 hover:bg-gray-50 hover:text-primary transition-colors">Home</a>
                            <a href="index.php#about" @click="mobileMenuOpen = false" class="-mx-3 block rounded-xl px-4 py-3 text-lg font-semibold text-gray-900 hover:bg-gray-50 hover:text-primary transition-colors">About</a>
                            <a href="index.php#portfolio" @click="mobileMenuOpen = false" class="-mx-3 block rounded-xl px-4 py-3 text-lg font-semibold text-gray-900 hover:bg-gray-50 hover:text-primary transition-colors">Portfolio</a>
                            <a href="index.php#contact" @click="mobileMenuOpen = false" class="-mx-3 block rounded-xl px-4 py-3 text-lg font-semibold text-gray-900 hover:bg-gray-50 hover:text-primary transition-colors">Contact</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <main class="flex-grow">
