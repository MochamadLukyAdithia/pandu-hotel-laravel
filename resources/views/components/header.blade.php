<!-- Header -->
<header class="bg-transparent text-white shadow-2xl animate-fade-in relative z-50">
    <nav class="container mx-auto px-4 py-6 flex items-center justify-between">
        <div class="flex items-center space-x-8">
            <div class="flex items-center space-x-4 nav-item">
                <div class="h-10 w-10  rounded-lg flex items-center justify-center">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Pandu Hotel Logo" class="h-10 w-10">
                </div>
                <span class="font-luxury font-bold text-xl text-white">Pandu Hotel</span>
            </div>
            <div class="hidden lg:flex space-x-8">
                <a href="#"
                    class="nav-item text-white hover:text-orange-400 transition-all duration-300 font-medium">Home</a>

                <!-- Rooms Dropdown -->
                <div class="nav-item relative" onmouseenter="showDropdown('rooms')"
                    onmouseleave="hideDropdown('rooms')">
                    <a href="#"
                        class="text-white hover:text-orange-400 transition-all duration-300 font-medium flex items-center">
                        Rooms
                        <i class="fas fa-chevron-down ml-1 text-xs transition-transform duration-300"
                            id="rooms-arrow"></i>
                    </a>
                    <div id="rooms-dropdown"
                        class="dropdown absolute top-full left-0 mt-2 w-56 bg-white rounded-xl shadow-2xl border border-gray-200 z-50">
                        <a href="{{ route('rooms') }}"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">All</a>
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">Standard
                            Rooms</a>
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">Standard
                            Queen
                            Rooms</a>
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">Quadrupel
                            Rooms</a>
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">Delux
                            Quadrupel
                            Rooms</a>
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">Family
                            Room</a>
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">Delux
                            Family Room</a>
                    </div>
                </div>

                <!-- Booking Dropdown -->
                <div class="nav-item mr-4 relative" onmouseenter="showDropdown('booking')"
                    onmouseleave="hideDropdown('booking')">
                    <a href="#"
                        class="text-white hover:text-orange-400 transition-all duration-300 font-medium flex items-center">
                        Booking
                        <svg class="w-4 h-4 ml-1 transition-transform duration-300" id="booking-arrow" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </a>
                    <div id="booking-dropdown"
                        class="dropdown absolute top-full left-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">Book
                            Now</a>
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">Manage
                            Booking</a>
                        <a href="#"
                            class="block px-4 py-3 text-gray-800 hover:bg-orange-400 rounded-lg hover:text-white transition-colors font-medium">My
                            Cart</a>

                    </div>
                </div>

                <a href="#gallery"
                    class="nav-item text-white hover:text-orange-400 transition-all duration-300 font-medium">Gallery</a>
                <a href="#contact"
                    class="nav-item text-white hover:text-orange-400 transition-all duration-300 font-medium">Contact</a>
            </div>
        </div>

        <div class="flex items-center space-x-6">
            <div class="relative hidden lg:block">
                <input type="text" placeholder="Search ..."
                    class="bg-gray-800 text-white px-6 py-3 pr-12 rounded-full focus:outline-none focus:ring-2 focus:ring-orange-400 border border-gray-700 w-80 transition-all duration-300 focus:w-96">
                <button class="absolute right-3 top-3 text-gray-400 hover:text-accent transition-colors">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            <div class="relative group">
                <button
                    class="text-white px-4 py-2 rounded-full hover:text-orange-400 transition-all duration-300 font-medium flex items-center space-x-2">
                    <i class="fas fa-globe"></i>
                    <span>EN</span>
                    <i class="fas fa-chevron-down text-xs"></i>
                </button>
            </div>

            <button class="text-white hover:text-orange-400 transition-colors font-medium">Sign In</button>
            <button class="btn-luxury  text-white px-8 py-3 rounded-xl font-semibold">Sign Up</button>
        </div>
    </nav>
</header>
