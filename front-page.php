<?php
/**
 * The template for displaying the front page
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id="primary" class="site-main">
    
    <!-- Hero Carousel -->
    <section id="heroCarousel" class="relative h-screen overflow-hidden pt-16">
        <div class="carousel-container relative h-full">
            <div class="carousel-slide active absolute inset-0 bg-cover bg-center" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/carousels/hero-1.jpg');">
                <div class="absolute inset-0 bg-gradient-to-br from-purple-900/80 via-blue-900/70 to-indigo-900/80"></div>
                <div class="relative z-10 h-full flex items-center justify-center text-center text-white">
                    <div class="max-w-5xl mx-auto px-6">
                        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
                            Transform Your
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-pink-400">Athletic Potential</span>
                        </h1>
                        <p class="text-xl md:text-2xl mb-8 text-gray-200">Professional sports training for schools, communities, and individuals</p>
                        <a href="#programs" class="bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-8 py-4 rounded-full text-lg font-semibold transition-all transform hover:scale-105">Discover Programs</a>
                    </div>
                </div>
            </div>
            
            <div class="carousel-slide absolute inset-0 bg-cover bg-center opacity-0" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/carousels/hero-4.jpg');">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-900/80 via-purple-900/70 to-pink-900/80"></div>
                <div class="relative z-10 h-full flex items-center justify-center text-center text-white">
                    <div class="max-w-5xl mx-auto px-6">
                        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
                            Excellence in
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-blue-400">Every Training</span>
                        </h1>
                        <p class="text-xl md:text-2xl mb-8 text-gray-200">Expert coaches dedicated to your athletic development</p>
                        <a href="#programs" class="bg-gradient-to-r from-green-500 to-blue-600 hover:from-green-600 hover:to-blue-700 text-white px-8 py-4 rounded-full text-lg font-semibold transition-all transform hover:scale-105">View Services</a>
                    </div>
                </div>
            </div>
            
            <div class="carousel-slide absolute inset-0 bg-cover bg-center opacity-0" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/carousels/hero-5.jpg');">
                <div class="absolute inset-0 bg-gradient-to-br from-pink-900/80 via-purple-900/70 to-indigo-900/80"></div>
                <div class="relative z-10 h-full flex items-center justify-center text-center text-white">
                    <div class="max-w-5xl mx-auto px-6">
                        <h1 class="text-5xl md:text-7xl font-extrabold mb-6 leading-tight">
                            Build Champions
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-red-400">Together</span>
                        </h1>
                        <p class="text-xl md:text-2xl mb-8 text-gray-200">Creating stronger communities through sports</p>
                        <a href="#contact" class="bg-gradient-to-r from-yellow-500 to-red-600 hover:from-yellow-600 hover:to-red-700 text-white px-8 py-4 rounded-full text-lg font-semibold transition-all transform hover:scale-105">Get Started</a>
                    </div>
                </div>
            </div>
            
            <button class="carousel-prev absolute left-6 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/30 text-white p-4 rounded-full transition-all backdrop-blur-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button class="carousel-next absolute right-6 top-1/2 transform -translate-y-1/2 bg-white/20 hover:bg-white/30 text-white p-4 rounded-full transition-all backdrop-blur-sm">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>
            
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3">
                <button class="carousel-indicator active w-4 h-4 bg-white rounded-full opacity-50 hover:opacity-100 transition-opacity" data-slide="0"></button>
                <button class="carousel-indicator w-4 h-4 bg-white rounded-full opacity-50 hover:opacity-100 transition-opacity" data-slide="1"></button>
                <button class="carousel-indicator w-4 h-4 bg-white rounded-full opacity-50 hover:opacity-100 transition-opacity" data-slide="2"></button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="programs" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Training Programs</h2>
                <div class="w-20 h-1 bg-gradient-to-r from-pink-500 to-purple-600 mx-auto"></div>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="group">
                    <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">School Programs</h3>
                        <p class="text-gray-600 mb-6">Comprehensive training for educational institutions</p>
                        <a href="#" class="text-purple-600 font-semibold hover:text-purple-700">Learn More →</a>
                    </div>
                </div>
                
                <div class="group">
                    <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-red-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Individual Coaching</h3>
                        <p class="text-gray-600 mb-6">Personalized training for peak performance</p>
                        <a href="#" class="text-purple-600 font-semibold hover:text-purple-700">Learn More →</a>
                    </div>
                </div>
                
                <div class="group">
                    <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-teal-600 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold mb-4">Community Sports</h3>
                        <p class="text-gray-600 mb-6">Building stronger communities through sports</p>
                        <a href="#" class="text-purple-600 font-semibold hover:text-purple-700">Learn More →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-20 bg-gradient-to-r from-purple-900 to-indigo-900">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8 text-center text-white">
                <div>
                    <div class="text-4xl font-bold mb-2">500+</div>
                    <div class="text-purple-200">Students Trained</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">50+</div>
                    <div class="text-purple-200">Schools Partnered</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">10+</div>
                    <div class="text-purple-200">Years Experience</div>
                </div>
                <div>
                    <div class="text-4xl font-bold mb-2">95%</div>
                    <div class="text-purple-200">Success Rate</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Ready to Start?</h2>
                    <p class="text-xl text-gray-600">Get in touch with our team today</p>
                </div>
                
                <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12">
                    <form class="grid md:grid-cols-2 gap-6">
                        <input type="text" placeholder="Your Name" class="w-full px-6 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <input type="email" placeholder="Your Email" class="w-full px-6 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <input type="tel" placeholder="Phone Number" class="w-full px-6 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <select class="w-full px-6 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            <option>Select Program</option>
                            <option>School Training</option>
                            <option>Individual Coaching</option>
                            <option>Community Sports</option>
                        </select>
                        <textarea placeholder="Your Message" rows="4" class="md:col-span-2 w-full px-6 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                        <button type="submit" class="md:col-span-2 bg-gradient-to-r from-pink-500 to-purple-600 hover:from-pink-600 hover:to-purple-700 text-white px-8 py-4 rounded-2xl text-lg font-semibold transition-all transform hover:scale-105">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();