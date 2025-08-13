<?php
/**
 * Template Name: Contact Us
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="relative h-96 bg-gradient-to-r from-green-600 to-green-800 flex items-center justify-center">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1517649763962-0c623066013b?w=1920&h=600&fit=crop');">
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        </div>
        <div class="relative z-10 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4"><?php the_title(); ?></h1>
            <p class="text-xl text-green-100">Get in touch with our team today</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Let's Start a Conversation</h2>
                <div class="w-24 h-1 bg-green-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Have questions about our sports training programs? Ready to get started? We'd love to hear from you!</p>
            </div>
            
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Contact Form -->
                <div class="bg-white rounded-2xl shadow-2xl p-8 lg:p-12">
                    <h3 class="text-2xl font-bold text-gray-900 mb-8">Send Us a Message</h3>
                    <form class="space-y-6" method="post" action="">
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
                                <input type="text" id="first_name" name="first_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors" required>
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
                                <input type="text" id="last_name" name="last_name" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors" required>
                            </div>
                        </div>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                                <input type="email" id="email" name="email" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors" required>
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors">
                            </div>
                        </div>
                        <div>
                            <label for="service" class="block text-sm font-medium text-gray-700 mb-2">Service Interest</label>
                            <select id="service" name="service" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors">
                                <option value="">Select a service...</option>
                                <option value="school-programs">School Training Programs</option>
                                <option value="apartment-community">Apartment Community Sports</option>
                                <option value="individual-coaching">Individual Coaching</option>
                                <option value="sports-events">Sports Events</option>
                                <option value="summer-camps">Summer Camps</option>
                                <option value="corporate-wellness">Corporate Wellness</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="subject" class="block text-sm font-medium text-gray-700 mb-2">Subject *</label>
                            <input type="text" id="subject" name="subject" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors" required>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
                            <textarea id="message" name="message" rows="6" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent transition-colors" required></textarea>
                        </div>
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-lg font-semibold text-lg transition-colors btn-hover-lift">
                            Send Message
                        </button>
                    </form>
                </div>
                
                <!-- Contact Information -->
                <div class="space-y-8">
                    <!-- Contact Details -->
                    <div class="bg-white rounded-2xl shadow-2xl p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-8">Contact Information</h3>
                        <div class="space-y-6">
                            <div class="flex items-start space-x-4">
                                <div class="bg-green-100 p-4 rounded-xl">
                                    <i class="fas fa-map-marker-alt text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Our Location</h4>
                                    <p class="text-gray-600">123 Sports Avenue<br>New York, NY 10001</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="bg-green-100 p-4 rounded-xl">
                                    <i class="fas fa-phone-alt text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Phone Number</h4>
                                    <p class="text-gray-600">+1 (555) 123-4567</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="bg-green-100 p-4 rounded-xl">
                                    <i class="fas fa-envelope text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Email Address</h4>
                                    <p class="text-gray-600">info@schooletics.com</p>
                                </div>
                            </div>
                            
                            <div class="flex items-start space-x-4">
                                <div class="bg-green-100 p-4 rounded-xl">
                                    <i class="fas fa-clock text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900 mb-1">Working Hours</h4>
                                    <div class="text-gray-600 space-y-1">
                                        <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                                        <p>Saturday: 10:00 AM - 4:00 PM</p>
                                        <p>Sunday: Closed</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Social Media -->
                    <div class="bg-white rounded-2xl shadow-2xl p-8">
                        <h3 class="text-2xl font-bold text-gray-900 mb-8">Follow Us</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <a href="#" class="flex items-center space-x-3 bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-xl transition-colors">
                                <i class="fab fa-facebook-f text-xl"></i>
                                <span class="font-medium">Facebook</span>
                            </a>
                            <a href="#" class="flex items-center space-x-3 bg-blue-400 hover:bg-blue-500 text-white p-4 rounded-xl transition-colors">
                                <i class="fab fa-twitter text-xl"></i>
                                <span class="font-medium">Twitter</span>
                            </a>
                            <a href="#" class="flex items-center space-x-3 bg-pink-600 hover:bg-pink-700 text-white p-4 rounded-xl transition-colors">
                                <i class="fab fa-instagram text-xl"></i>
                                <span class="font-medium">Instagram</span>
                            </a>
                            <a href="#" class="flex items-center space-x-3 bg-blue-700 hover:bg-blue-800 text-white p-4 rounded-xl transition-colors">
                                <i class="fab fa-linkedin-in text-xl"></i>
                                <span class="font-medium">LinkedIn</span>
                            </a>
                        </div>
                    </div>
                    
                    <!-- Quick Info -->
                    <div class="bg-gradient-to-r from-green-600 to-green-800 text-white rounded-2xl p-8">
                        <h3 class="text-2xl font-bold mb-6">Need Immediate Assistance?</h3>
                        <p class="mb-6 text-green-100">For urgent inquiries or immediate support, don't hesitate to call us directly.</p>
                        <a href="tel:+15551234567" class="bg-white text-green-600 hover:bg-gray-100 px-6 py-3 rounded-lg font-semibold transition-colors inline-flex items-center">
                            <i class="fas fa-phone mr-2"></i>
                            Call Now: (555) 123-4567
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Find Us</h2>
                <p class="text-xl text-gray-600">Visit our training facility in the heart of New York</p>
            </div>
            
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="h-96 bg-gray-200 flex items-center justify-center">
                    <div class="text-center text-gray-500">
                        <i class="fas fa-map-marked-alt text-6xl mb-4"></i>
                        <p class="text-lg">Interactive map would be embedded here</p>
                        <p class="text-sm">123 Sports Avenue, New York, NY 10001</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();