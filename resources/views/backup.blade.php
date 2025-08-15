<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pandu Hotel </title>
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/logo.png') }}">
    {{-- @vite('resources/css/app.css') --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1a1a1a',
                        accent: '#f59e0b',
                        header: '#111827',
                    }
                }
            }
        }
    </script>
    <style>
        .dropdown {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .dropdown-active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-item {
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-item:hover {
            transform: translateY(-2px);
        }

        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        .animate-slide-up {
            animation: slideUp 1s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-overlay {
            background: linear-gradient(45deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.4));
        }
    </style>
</head>

<body class="">
    <!-- Header -->
    <header class="bg-header text-white shadow-lg animate-fade-in relative z-50">
        <nav class="container mx-auto px-4 py-6 flex items-center justify-between">
            <div class="flex items-center space-x-8">
                <div class="flex items-center space-x-4 nav-item">
                    <img src="{{ asset('assets/logo.png') }}" alt="Pandu Hotel Logo" class="h-10 w-10">
                    <span class="font-bold text-xl text-white">Pandu Hotel</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#"
                        class="nav-item text-white mr-4 hover:text-accent transition-all duration-300 font-medium">Home</a>

                    <!-- Rooms Dropdown -->
                    <div class="nav-item mr-4 relative" onmouseenter="showDropdown('rooms')"
                        onmouseleave="hideDropdown('rooms')">
                        <a href="#"
                            class="text-white hover:text-accent transition-all duration-300 font-medium flex items-center">
                            Rooms
                            <svg class="w-4 h-4 ml-1 transition-transform duration-300" id="rooms-arrow" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </a>
                        <div id="rooms-dropdown"
                            class="dropdown absolute top-full left-0 mt-2 w-[230px] bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                            <a href="{{ route('rooms') }}"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">All</a>
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Standard
                                Rooms</a>
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Standard
                                Queen
                                Rooms</a>
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Quadrupel
                                Rooms</a>
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Delux
                                Quadrupel
                                Rooms</a>
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Family
                                Room</a>
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Delux
                                Family Room</a>
                        </div>
                    </div>

                    <!-- Booking Dropdown -->
                    <div class="nav-item mr-4 relative" onmouseenter="showDropdown('booking')"
                        onmouseleave="hideDropdown('booking')">
                        <a href="#"
                            class="text-white hover:text-accent transition-all duration-300 font-medium flex items-center">
                            Booking
                            <svg class="w-4 h-4 ml-1 transition-transform duration-300" id="booking-arrow"
                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </a>
                        <div id="booking-dropdown"
                            class="dropdown absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Book
                                Now</a>
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Manage
                                Booking</a>
                            <a href="#"
                                class="block px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">My
                                Cart</a>

                        </div>
                    </div>

                    <a href="#"
                        class="nav-item text-white hover:text-accent transition-all duration-300 font-medium">About</a>
                </div>
            </div>
            <div class="flex items-center space-x-8">
                <div class="relative hidden md:block mr-24">
                    <input type="text" placeholder="Search rooms..."
                        class="bg-gray-800 text-white px-4 py-2 pr-10 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent border border-gray-700 w-80 transition-all duration-700 focus:w-96">
                    <button class="absolute right-2 top-2 text-gray-400 hover:text-accent transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </div>
                <div class="relative group">
                    <button id="lang-toggle"
                        class="lang-selector text-white px-3 py-2 rounded-lg hover:text-accent transition-all duration-300 font-medium flex items-center space-x-2 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129">
                            </path>
                        </svg>
                        <span id="current-lang">EN</span>
                        <svg id="lang-arrow" class="w-4 h-4 transition-transform duration-300" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <div id="lang-dropdown"
                        class="dropdown absolute top-full right-0 mt-2 w-32 bg-white rounded-lg shadow-xl border border-gray-200 z-50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 origin-top">
                        <button onclick="changeLanguage('en')"
                            class="block w-full text-left px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">English</button>
                        <button onclick="changeLanguage('id')"
                            class="block w-full text-left px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">Indonesia</button>
                        <button onclick="changeLanguage('zh')"
                            class="block w-full text-left px-4 py-3 text-gray-800 hover:bg-accent rounded-lg hover:text-white transition-colors font-medium">中文</button>
                    </div>
                </div>
                <button class="text-white mr-4 hover:text-accent transition-colors font-medium">Log In</button>
                <button
                    class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-yellow-500 transition-all duration-300 font-semibold shadow-lg hover:shadow-xl transform hover:scale-105">Sign
                    Up</button>
            </div>
        </nav>
    </header>

    <main class="flex">
        <div class="flex-1">

            <section
                class="relative h-screen bg-gradient-to-br from-gray-900 to-gray-700 flex items-center overflow-hidden z-0">

                <div class="absolute inset-0 hero-overlay"></div>
                <div class="absolute inset-0 bg-cover bg-center animate-fade-in"
                    style="background-image: url('/assets/view.png')"></div>
                <div class="absolute inset-0 hero-overlay bg-black-500 opacity-75"></div>
                <div class="relative z-10 container mx-auto px-4 items-center ml-36">
                    <div class="max-w-2xl">
                        <h1
                            class="text-6xl  mix-blend-difference font-bold text-white mb-8  animate-slide-up text-shadow-lg/30 ">
                            Find Your Best Staycation</h1>
                        <p class="text-xl  mix-blend-difference text-gray-200 mb-8 animate-slide-up opacity-90"
                            style="animation-delay: 0.2s;">Discover luxury accommodations and unforgettable experiences
                            at the finest destinations worldwide.</p>
                        <button
                            class="bg-accent text-white px-6 py-3 rounded-xl hover:bg-yellow-500 text-xl font-semibold shadow-lg hover:shadow-xl 
         transform transition-all duration-300 hover:scale-105 hover:px-8 opacity-0 animate-slide-up"
                            style="animation-delay: 0.4s;">
                            Start Your Journey
                        </button>



                    </div>
                </div>


            </section>
            <section class="px-8 py-16 bg-gray-200">
                <div class="max-w-7xl mx-auto">
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">Discover your destination</h2>
                    <p class="text-gray-500 mb-8">Explore our range of property types for every traveler's preference.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

                        <!-- Villas -->
                        <div
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:scale-105 transition-transform duration-300">
                            <img src="{{ asset('assets/view6.png') }}" alt="Villas"
                                class="w-full h-40 object-cover">
                            <div class="p-4 flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-lg text-gray-700">Villas</h3>
                                    <p class="text-sm text-gray-500">12,984 available</p>
                                </div>
                                <button class="text-gray-500 hover:text-gray-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Apartments -->
                        <div
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:scale-105 transition-transform duration-300">
                            <img src="{{ asset('assets/view3.png') }}" alt="Villas"
                                class="w-full h-40 object-cover">
                            <div class="p-4 flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-lg text-gray-700">Apartments</h3>
                                    <p class="text-sm text-gray-500">10,627 available</p>
                                </div>
                                <button class="text-gray-500 hover:text-gray-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Resorts -->
                        <div
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:scale-105 transition-transform duration-300">
                            <img src="{{ asset('assets/view4.png') }}" alt="Villas"
                                class="w-full h-40 object-cover">
                            <div class="p-4 flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-lg text-gray-700">Resorts</h3>
                                    <p class="text-sm text-gray-500">367 available</p>
                                </div>
                                <button class="text-gray-500 hover:text-gray-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Cottages -->
                        <div
                            class="bg-white rounded-lg shadow-md overflow-hidden hover:scale-105 transition-transform duration-300">
                            <img src="{{ asset('assets/view5.png') }}" alt="Villas"
                                class="w-full h-40 object-cover">
                            <div class="p-4 flex items-center justify-between">
                                <div>
                                    <h3 class="font-semibold text-lg text-gray-700">Cottages</h3>
                                    <p class="text-sm text-gray-500">263 available</p>
                                </div>
                                <button class="text-gray-500 hover:text-gray-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </section>

        </div>
    </main>

    <script>
        function showDropdown(type) {
            const dropdown = document.getElementById(`${type}-dropdown`);
            const arrow = document.getElementById(`${type}-arrow`);
            dropdown.classList.add('dropdown-active');
            arrow.style.transform = 'rotate(180deg)';
        }

        function hideDropdown(type) {
            const dropdown = document.getElementById(`${type}-dropdown`);
            const arrow = document.getElementById(`${type}-arrow`);
            dropdown.classList.remove('dropdown-active');
            arrow.style.transform = 'rotate(0deg)';
        }


        window.addEventListener('load', function() {
            const elements = document.querySelectorAll('.animate-slide-up');
            elements.forEach((el, index) => {
                setTimeout(() => {
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });

        function changeLanguage(langCode) {
            const currentLangSpan = document.getElementById('current-lang');
            const langArrow = document.getElementById('lang-arrow');
            switch (langCode) {
                case 'en':
                    currentLangSpan.textContent = 'EN';
                    break;
                case 'id':
                    currentLangSpan.textContent = 'ID';
                    break;
                case 'zh':
                    currentLangSpan.textContent = 'ZH';
                    break;
                default:
                    currentLangSpan.textContent = 'EN';
                    hideLanguageDropdown();
            }
            langArrow.style.transform = 'rotate(0deg)';
        }

        function hideLanguageDropdown() {

            const dropdown = document.getElementById('lang-dropdown');
            if (dropdown) {
                dropdown.classList.remove('opacity-100');
                dropdown.classList.add('opacity-0');
                dropdown.classList.remove('visible');
                dropdown.classList.add('invisible');
            }
        }


        document.querySelector('.group').addEventListener('mouseenter', function() {
            document.getElementById('lang-arrow').style.transform = 'rotate(180deg)';
        });

        document.querySelector('.group').addEventListener('mouseleave', function() {
            document.getElementById('lang-arrow').style.transform = 'rotate(0deg)';
        });
    </script>
</body>

</html>
