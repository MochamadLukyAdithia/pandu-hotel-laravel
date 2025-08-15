@extends('layouts.app')
@section('content')
    <!-- Hero Section -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 bg-cover bg-center parallax" style="background-image: url('assets/images/view.png');">
        </div>
        {{-- <div class="absolute inset-0 hero-overlay"></div> --}}

        <div class="relative z-10 text-center text-white px-4">
            <h1 class="font-luxury text-7xl lg:text-8xl font-bold mb-8 animate-slide-up text-shadow"
                style="animation-delay: 0.2s;">
                Find Your <span class="text-[]">Best Experience</span>
            </h1>
            <p class="text-2xl lg:text-3xl mb-12 animate-slide-up opacity-90 font-light" style="animation-delay: 0.4s;">
                Experience unparalleled elegance in the heart of paradise
            </p>
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center animate-slide-up"
                style="animation-delay: 0.6s;">
                <button class="btn-luxury px-12 py-4 rounded-full text-xl font-semibold text-white">
                    <i class="fas fa-calendar-check mr-2"></i>Reserve Your Stay
                </button>
                <button
                    class="glass-effect px-12 py-4 rounded-full text-xl font-semibold text-white hover:bg-white hover:text-gray-900 transition-all duration-300">
                    <i class="fas fa-play mr-2"></i>Virtual Tour
                </button>
            </div>
        </div>

        <!-- Floating Elements -->
        {{-- <div class="absolute bottom-10 left-1/2 transform -translate-x-1/2 animate-bounce">
            <i class="fas fa-chevron-down text-white text-2xl opacity-70"></i>
        </div> --}}
    </section>

    <!-- Quick Booking Bar -->
    <section class="relative -mt-20 z-20 px-8">
        <div class="container mx-auto">
            <div class="glass-effect rounded-2xl p-8 max-w-6xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-end">
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Check-in</label>
                        <input type="date"
                            class="w-full px-4 py-3 rounded-lg bg-white/20 text-white border border-white/30 focus:border-accent focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Check-out</label>
                        <input type="date"
                            class="w-full px-4 py-3 rounded-lg bg-white/20 text-white border border-white/30 focus:border-accent focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Guests</label>
                        <select
                            class="w-full px-4 py-3 rounded-lg bg-white/20 text-white border border-white/30 focus:border-accent focus:outline-none">
                            <option class="text-black">1 Guest</option>
                            <option class="text-black">2 Guests</option>
                            <option class="text-black">3 Guests</option>
                            <option class="text-black">4+ Guests</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-white text-sm font-medium mb-2">Room Type</label>
                        <select
                            class="w-full px-4 py-3 rounded-lg bg-white/20 text-white border border-white/30 focus:border-accent focus:outline-none">
                            <option class="text-black" value="all">All</option>
                            <option class="text-black" value="standard">Standard Rooms</option>
                            <option class="text-black" value="standard_queen">Standard Queen Rooms</option>
                            <option class="text-black" value="quadrupel">Quadrupel Rooms</option>
                            <option class="text-black" value="delux_quadrupel">Delux Quadrupel Rooms</option>
                            <option class="text-black" value="family">Family Room</option>
                            <option class="text-black" value="delux_family">Delux Family Room</option>
                        </select>
                    </div>
                    <button class="btn-luxury px-8 py-3 rounded-lg text-white font-semibold">
                        <i class="fas fa-search mr-2"></i>Search
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-40 bg-gray-900 ">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 text-center">
                <div class="transform hover:scale-105 transition duration-300 ease-out">
                    <div class="stats-counter text-6xl font-extrabold text-orange-400 drop-shadow-lg mb-3">10+</div>
                    <p class="text-gray-100 text-lg font-medium">Luxury Suites</p>
                </div>
                <div class="transform hover:scale-105 transition duration-300 ease-out">
                    <div class="stats-counter text-6xl font-extrabold text-orange-400 drop-shadow-lg mb-3">1000+</div>
                    <p class="text-gray-100 text-lg font-medium">Happy Guests</p>
                </div>
                <div class="transform hover:scale-105 transition duration-300 ease-out">
                    <div class="stats-counter text-6xl font-extrabold text-orange-400 drop-shadow-lg mb-3">27+</div>
                    <p class="text-gray-100 text-lg font-medium">Years Experience</p>
                </div>
                <div class="transform hover:scale-105 transition duration-300 ease-out">
                    <div class="stats-counter text-6xl font-extrabold text-orange-400 drop-shadow-lg mb-3">98%</div>
                    <p class="text-gray-100 text-lg font-medium">Satisfaction Rate</p>
                </div>
            </div>
        </div>
    </section>

    <!--  Rooms -->
    <section class="py-24 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="font-luxury text-5xl font-bold text-gray-800 mb-6">Elegant and Comfortable Rooms</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Explore our beautifully designed suites, each made for
                    your comfort and offering stunning views.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="room-card rounded-2xl overflow-hidden hover-lift" data-animation-delay="0.1s">
                    <div class="relative">
                        <img src="{{ asset('assets/images/familyroom.jpg') }}" alt="Presidential Suite"
                            class="w-full h-64 object-cover">
                        <div
                            class="absolute top-4 left-4 bg-accent text-white px-4 py-2 rounded-full text-sm font-semibold">
                            Most Popular
                        </div>
                    </div>
                    <div class="p-8">
                        <h3 class="font-luxury text-2xl font-bold text-gray-800 mb-2">Family Room</h3>
                        <p class="text-gray-600 mb-4">Unmatched luxury with panoramic city views, private terrace, and
                            dedicated butler service</p>
                        <div class="flex items-center mb-4">
                            <div class="text-orange-400 text-lg mr-2">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <span class="text-gray-600">(124 reviews)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-3xl font-bold text-accent">Rp545,000<span
                                    class="text-lg text-gray-600">/night</span></div>
                            <button class="bg-accent text-white px-6 py-2 rounded-full hover:bg-darkGold transition-colors">
                                Book Now
                            </button>
                        </div>
                    </div>
                </div>

                <div class="room-card rounded-2xl overflow-hidden hover-lift" data-animation-delay="0.2s">
                    <div class="relative">
                        <img src="{{ asset('assets/images/standarqueenroom.jpg') }}" alt="Ocean View Suite"
                            class="w-full h-64 object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="font-luxury text-2xl font-bold text-gray-800 mb-2">Standard Queen Room</h3>
                        <p class="text-gray-600 mb-4">Wake up to stunning ocean views with premium amenities and
                            spacious living area</p>
                        <div class="flex items-center mb-4">
                            <div class="text-orange-400 text-lg mr-2">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <span class="text-gray-600">(89 reviews)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-3xl font-bold text-accent">350,000<span
                                    class="text-lg text-gray-600">/night</span></div>
                            <button
                                class="bg-accent text-white px-6 py-2 rounded-full hover:bg-darkGold transition-colors">
                                Book Now
                            </button>
                        </div>
                    </div>
                </div>

                <div class="room-card rounded-2xl overflow-hidden hover-lift" data-animation-delay="0.3s">
                    <div class="relative">
                        <img src="{{ asset('assets/images/seperiorroom.jpg') }}" alt="Garden Villa"
                            class="w-full h-64 object-cover">
                    </div>
                    <div class="p-8">
                        <h3 class="font-luxury text-2xl font-bold text-gray-800 mb-2">Superior Room</h3>
                        <p class="text-gray-600 mb-4">Room surrounded by lush gardens with pool and outdoor
                            dining area</p>
                        <div class="flex items-center mb-4">
                            <div class="text-orange-400 text-lg mr-2">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                                    class="fas fa-star"></i><i class="fas fa-star"></i>
                            </div>
                            <span class="text-gray-600">(156 reviews)</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-3xl font-bold text-accent">225,000<span
                                    class="text-lg text-gray-600">/night</span></div>
                            <button
                                class="bg-accent text-white px-6 py-2 rounded-full hover:bg-darkGold transition-colors">
                                Book Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <button class="btn-luxury px-10 py-4 rounded-full text-lg font-semibold text-white">
                    View All Rooms <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="py-24 bg-gray-950 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-gray-950 via-gray-900 to-gray-950 opacity-75"></div>

        <div class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="text-center mb-20">
                <h2 class="font-luxury text-5xl lg:text-6xl font-bold text-white mb-6 tracking-tight drop-shadow-lg">
                    Premium Amenities</h2>
                <p class="text-xl lg:text-2xl text-gray-400 max-w-4xl mx-auto leading-relaxed">
                    Experience exceptional comfort and elegance with world-class facilities designed to make your stay
                    unforgettable.
                </p>
            </div>

            <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
                <div class="feature-card text-center bg-gray-800 rounded-xl p-8 border border-gray-700 
                        hover:bg-gray-700 hover:border-gold-500 transition-all duration-300 
                        hover:transform hover:scale-105 hover:shadow-2xl hover:shadow-gold-700/50 group"
                    data-animation-delay="0.1s">
                    <div
                        class="feature-icon w-20 h-20 bg-gold-600 rounded-full flex items-center justify-center 
                            mx-auto mb-6 shadow-xl group-hover:bg-gold-500 transition-colors duration-300">
                        <i class="fas fa-spa text-white text-3xl"></i>
                    </div>
                    <h3
                        class="font-luxury text-2xl font-semibold text-white mb-4 group-hover:text-gold-200 transition-colors duration-300">
                        Relaxing Spa</h3>
                    <p class="text-gray-300 leading-relaxed group-hover:text-gray-100 transition-colors duration-300">
                        Refresh yourself with professional treatments and wellness services in a peaceful environment.
                    </p>
                </div>

                <div class="feature-card text-center bg-gray-800 rounded-xl p-8 border border-gray-700 
                        hover:bg-gray-700 hover:border-gold-500 transition-all duration-300 
                        hover:transform hover:scale-105 hover:shadow-2xl hover:shadow-gold-700/50 group"
                    data-animation-delay="0.2s">
                    <div
                        class="feature-icon w-20 h-20 bg-gold-600 rounded-full flex items-center justify-center 
                            mx-auto mb-6 shadow-xl group-hover:bg-gold-500 transition-colors duration-300">
                        <i class="fas fa-utensils text-white text-3xl"></i>
                    </div>
                    <h3
                        class="font-luxury text-2xl font-semibold text-white mb-4 group-hover:text-gold-200 transition-colors duration-300">
                        Fine Dining</h3>
                    <p class="text-gray-300 leading-relaxed group-hover:text-gray-100 transition-colors duration-300">
                        Enjoy delicious meals prepared by skilled chefs using fresh, high-quality ingredients.
                    </p>
                </div>

                <div class="feature-card text-center bg-gray-800 rounded-xl p-8 border border-gray-700 
                        hover:bg-gray-700 hover:border-gold-500 transition-all duration-300 
                        hover:transform hover:scale-105 hover:shadow-2xl hover:shadow-gold-700/50 group"
                    data-animation-delay="0.3s">
                    <div
                        class="feature-icon w-20 h-20 bg-gold-600 rounded-full flex items-center justify-center 
                            mx-auto mb-6 shadow-xl group-hover:bg-gold-500 transition-colors duration-300">
                        <i class="fas fa-concierge-bell text-white text-3xl"></i>
                    </div>
                    <h3
                        class="font-luxury text-2xl font-semibold text-white mb-4 group-hover:text-gold-200 transition-colors duration-300">
                        24/7 Service</h3>
                    <p class="text-gray-300 leading-relaxed group-hover:text-gray-100 transition-colors duration-300">
                        Our friendly staff team is ready to help you with anything you need, anytime.
                    </p>
                </div>

                <div class="feature-card text-center bg-gray-800 rounded-xl p-8 border border-gray-700 
                        hover:bg-gray-700 hover:border-gold-500 transition-all duration-300 
                        hover:transform hover:scale-105 hover:shadow-2xl hover:shadow-gold-700/50 group"
                    data-animation-delay="0.4s">
                    <div
                        class="feature-icon w-20 h-20 bg-gold-600 rounded-full flex items-center justify-center 
                            mx-auto mb-6 shadow-xl group-hover:bg-gold-500 transition-colors duration-300">
                        <i class="fas fa-swimming-pool text-white text-3xl"></i>
                    </div>
                    <h3
                        class="font-luxury text-2xl font-semibold text-white mb-4 group-hover:text-gold-200 transition-colors duration-300">
                        Beautiful Pools</h3>
                    <p class="text-gray-300 leading-relaxed group-hover:text-gray-100 transition-colors duration-300">
                        Relax in stunning infinity pools with amazing views and comfortable private areas.
                    </p>
                </div>

                <div class="feature-card text-center bg-gray-800 rounded-xl p-8 border border-gray-700 
                        hover:bg-gray-700 hover:border-gold-500 transition-all duration-300 
                        hover:transform hover:scale-105 hover:shadow-2xl hover:shadow-gold-700/50 group"
                    data-animation-delay="0.5s">
                    <div
                        class="feature-icon w-20 h-20 bg-gold-600 rounded-full flex items-center justify-center 
                            mx-auto mb-6 shadow-xl group-hover:bg-gold-500 transition-colors duration-300">
                        <i class="fas fa-dumbbell text-white text-3xl"></i>
                    </div>
                    <h3
                        class="font-luxury text-2xl font-semibold text-white mb-4 group-hover:text-gold-200 transition-colors duration-300">
                        Modern Fitness</h3>
                    <p class="text-gray-300 leading-relaxed group-hover:text-gray-100 transition-colors duration-300">
                        Stay fit with our modern gym, personal trainers, and complete wellness facilities.
                    </p>
                </div>

                <div class="feature-card text-center bg-gray-800 rounded-xl p-8 border border-gray-700 
                        hover:bg-gray-700 hover:border-gold-500 transition-all duration-300 
                        hover:transform hover:scale-105 hover:shadow-2xl hover:shadow-gold-700/50 group"
                    data-animation-delay="0.6s">
                    <div
                        class="feature-icon w-20 h-20 bg-gold-600 rounded-full flex items-center justify-center 
                            mx-auto mb-6 shadow-xl group-hover:bg-gold-500 transition-colors duration-300">
                        <i class="fas fa-car text-white text-3xl"></i>
                    </div>
                    <h3
                        class="font-luxury text-2xl font-semibold text-white mb-4 group-hover:text-gold-200 transition-colors duration-300">
                        Premium Transport</h3>
                    <p class="text-gray-300 leading-relaxed group-hover:text-gray-100 transition-colors duration-300">
                        Travel comfortably with complimentary premium vehicles and optional helicopter rides.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="py-36 bg-gray-100" id="testimonials">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="font-luxury text-5xl font-bold text-gray-800 mb-6">What Our Guests Say</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">See why travelers love staying at Pandu Hotel
                    and making wonderful memories with us</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                <div class="testimonial-card bg-white shadow-xl rounded-2xl p-8 border border-gray-200 hover:shadow-2xl transition-all duration-300 hover:transform hover:-translate-y-2"
                    data-animation-delay="0.1s">
                    <div class="text-orange-400 text-2xl mb-6">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                            class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-700 text-lg mb-8 italic leading-relaxed">"Amazing experience! The presidential
                        suite was better than we expected. The staff paid attention to every detail and made our
                        anniversary very special."</p>
                    <div class="flex items-center">
                        <img src="{{asset('assets/images/image.png')}}"
                            alt="Guest" class="w-14 h-14 rounded-full mr-4 border-2 border-gray-200">
                        <div>
                            <h4 class="font-semibold text-gray-800 text-lg">Luky</h4>
                           
                        </div>
                    </div>
                </div>

                <div class="testimonial-card bg-white shadow-xl rounded-2xl p-8 border border-gray-200 hover:shadow-2xl transition-all duration-300 hover:transform hover:-translate-y-2"
                    data-animation-delay="0.2s">
                    <div class="text-orange-400 text-2xl mb-6">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                            class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-700 text-lg mb-8 italic leading-relaxed">"The spa treatments were wonderful and the
                        ocean view
                        from our room was beautiful. The staff knew what we needed before we asked. Perfect stay!"</p>
                    <div class="flex items-center">
                        <img src="{{asset('assets/images/image.png')}}"
                            alt="Guest" class="w-14 h-14 rounded-full mr-4 border-2 border-gray-200">
                        <div>
                             <h4 class="font-semibold text-gray-800 text-lg">Luky</h4>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card bg-white shadow-xl rounded-2xl p-8 border border-gray-200 hover:shadow-2xl transition-all duration-300 hover:transform hover:-translate-y-2"
                    data-animation-delay="0.3s">
                    <div class="text-orange-400 text-2xl mb-6">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i
                            class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-gray-700 text-lg mb-8 italic leading-relaxed">"Outstanding service and comfort. The fine
                        dining restaurant
                        and infinity pool were incredible. Everything was perfect. We will come back!"</p>
                    <div class="flex items-center">
                        <img src="{{asset('assets/images/image.png')}}"
                            alt="Guest" class="w-14 h-14 rounded-full mr-4 border-2 border-gray-200">
                        <div>
                            <h4 class="font-semibold text-gray-800 text-lg">Luky</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Special Offers -->
    {{-- <section class="py-24 bg-gradient-to-r from-accent via-gold to-darkGold">
        <div class="container mx-auto px-4 text-center">
            <div class="animate-slide-up">
                <h2 class="font-luxury text-5xl font-bold text-white mb-6">Exclusive Offers</h2>
                <p class="text-2xl text-white/90 mb-12 max-w-3xl mx-auto">Limited-time packages designed to create unforgettable memories</p>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 max-w-6xl mx-auto">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white/20">
                        <div class="text-6xl mb-4">🥂</div>
                        <h3 class="font-luxury text-3xl font-bold text-white mb-4">Romance Package</h3>
                        <p class="text-white/80 text-lg mb-6">3 nights in our Presidential Suite, couples spa treatment, private dinner, and champagne service</p>
                        <div class="text-4xl font-bold text-white mb-4">$2,999 <span class="text-xl line-through opacity-70">$3,999</span></div>
                        <button class="bg-white text-accent px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition-colors">
                            Book Romance Package
                        </button>
                    </div>

                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-8 border border-white/20">
                        <div class="text-6xl mb-4">🏖️</div>
                        <h3 class="font-luxury text-3xl font-bold text-white mb-4">Paradise Escape</h3>
                        <p class="text-white/80 text-lg mb-6">5 nights Ocean View Suite, daily breakfast, airport transfers, and exclusive beach access</p>
                        <div class="text-4xl font-bold text-white mb-4">$1,899 <span class="text-xl line-through opacity-70">$2,499</span></div>
                        <button class="bg-white text-accent px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition-colors">
                            Book Paradise Escape
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}

    <!-- Gallery -->
    <section class="py-24 bg-gray-900 " id="gallery">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16 animate-slide-up">
                <h2 class="font-luxury text-5xl font-bold text-white mb-6">Visual Journey</h2>
                <p class="text-xl text-gray-300 max-w-3xl mx-auto">Immerse yourself in the beauty and elegance that
                    awaits you</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="group cursor-pointer animate-scale-in" style="animation-delay: 0.1s;">
                    <img src="{{ asset('assets/images/view2.png') }}" alt="Hotel Exterior"
                        class="w-full h-64 object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="group cursor-pointer animate-scale-in" style="animation-delay: 0.2s;">
                    <img src="{{ asset('assets/images/view3.png') }}" alt="Luxury Pool"
                        class="w-full h-64 object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="group cursor-pointer animate-scale-in" style="animation-delay: 0.3s;">
                    <img src="{{ asset('assets/images/view4.png') }}" alt="Fine Dining"
                        class="w-full h-64 object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                </div>
                <div class="group cursor-pointer animate-scale-in" style="animation-delay: 0.4s;">
                    <img src="{{ asset('assets/images/view7.png') }}" alt="Spa Treatment"
                        class="w-full h-64 object-cover rounded-lg group-hover:scale-105 transition-transform duration-300">
                </div>
            </div>

            <div class="text-center mt-12">
                <button class="btn-luxury px-10 py-4 rounded-full text-lg font-semibold text-white">
                    <i class="fas fa-images mr-2"></i>View Full Gallery
                </button>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
<section class="py-24 bg-gray-100" id="contact">
    <div class="container mx-auto px-4 text-center">
        <div class="max-w-4xl mx-auto animate-slide-up">
            <h2 class="font-luxury text-5xl font-bold text-gray-800 mb-6">Stay Connected</h2>
            <p class="text-xl text-gray-600 mb-10">Send us your thoughts, requests, or inquiries</p>

            <form action="mailto:info@pandu-hotel.com" method="POST" enctype="text/plain" class="space-y-4 max-w-xl mx-auto">
                <input type="email" name="email" placeholder="Your email address"
                    class="w-full px-6 py-4 rounded-2xl border border-gray-300 focus:border-accent focus:outline-none text-lg" required>

                <input type="text" name="title" placeholder="Message Title"
                    class="w-full px-6 py-4 rounded-2xl border border-gray-300 focus:border-accent focus:outline-none text-lg" required>

                <textarea name="description" placeholder="Write your message here..." rows="5"
                    class="w-full px-6 py-4 rounded-3xl border border-gray-300 focus:border-accent focus:outline-none text-lg resize-none" required></textarea>

                <button type="submit"
                    class="btn-luxury px-8 py-4 rounded-full text-white font-semibold whitespace-nowrap">
                    Send Message
                </button>
            </form>

            <p class="text-gray-500 text-sm mt-4">We respect your privacy. We won't share your email with anyone.</p>
        </div>
    </div>
</section>


    <!-- Back to Top Button -->
    <div class="fixed bottom-8 left-8 z-50">
        <button onclick="scrollToTop()"
            class="bg-gray-800 text-white w-12 h-12 rounded-full opacity-70 hover:opacity-100 transition-opacity">
            <i class="fas fa-chevron-up"></i>
        </button>
    </div>
@endsection
