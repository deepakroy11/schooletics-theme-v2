<?php
/**
 * Template Name: About Us
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="relative h-96 bg-gradient-to-r from-blue-600 to-blue-800 flex items-center justify-center">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=1920&h=600&fit=crop');">
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        </div>
        <div class="relative z-10 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4"><?php the_title(); ?></h1>
            <?php if (function_exists('yoast_breadcrumb')) : ?>
                <div class="text-blue-100">
                    <?php yoast_breadcrumb('<p class="text-sm">', '</p>'); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- About Us Content -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <!-- Our Story -->
            <div class="grid lg:grid-cols-2 gap-12 items-center mb-20">
                <div class="order-2 lg:order-1">
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Our Story</h2>
                    <div class="space-y-4 text-gray-600 leading-relaxed">
                        <p>Schooletics was founded in 2010 with a vision to transform sports training and make it accessible to everyone. What started as a small coaching service has grown into a comprehensive sports training company serving schools, apartment communities, and individuals across the country.</p>
                        <p>Our journey began when our founder, a former professional athlete, recognized the need for quality sports training that goes beyond just physical skills. We believe in developing the whole athlete - mind, body, and character.</p>
                        <p>Today, we're proud to have worked with hundreds of schools, dozens of apartment communities, and thousands of individual athletes, helping them achieve their sports and fitness goals.</p>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <img src="https://images.unsplash.com/photo-1544717297-fa95b6ee9643?w=800&h=600&fit=crop" alt="Our Story" class="rounded-2xl shadow-2xl">
                </div>
            </div>
            
            <!-- Mission & Vision -->
            <div class="grid lg:grid-cols-2 gap-12 items-center mb-20">
                <div>
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&h=600&fit=crop" alt="Our Mission" class="rounded-2xl shadow-2xl">
                </div>
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-8">Our Mission & Vision</h2>
                    <div class="space-y-8">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Mission</h3>
                            <p class="text-gray-600 leading-relaxed">To empower individuals through sports training and education, fostering physical excellence, mental resilience, and character development in a supportive and inclusive environment.</p>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-900 mb-4">Vision</h3>
                            <p class="text-gray-600 leading-relaxed">To be the leading sports training provider that transforms lives through the power of sports, creating healthier communities and inspiring the next generation of athletes.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Core Values -->
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Core Values</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">These principles guide everything we do at Schooletics.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-20">
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-blue-600 text-5xl mb-6">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Excellence</h3>
                    <p class="text-gray-600">We strive for excellence in everything we do, from our training programs to our customer service.</p>
                </div>
                
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-blue-600 text-5xl mb-6">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Integrity</h3>
                    <p class="text-gray-600">We operate with honesty, transparency, and ethical conduct in all our interactions.</p>
                </div>
                
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-blue-600 text-5xl mb-6">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Inclusivity</h3>
                    <p class="text-gray-600">We welcome athletes of all backgrounds, abilities, and skill levels in our programs.</p>
                </div>
                
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-blue-600 text-5xl mb-6">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Innovation</h3>
                    <p class="text-gray-600">We continuously improve our methods and embrace new approaches to sports training.</p>
                </div>
            </div>
            
            <!-- Team Section -->
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Meet Our Team</h2>
                <div class="w-24 h-1 bg-blue-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Our team of experienced coaches and staff are dedicated to helping you achieve your athletic goals.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-20">
                <!-- Team Member 1 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">
                    <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=500&fit=crop');"></div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">John Doe</h3>
                        <p class="text-blue-600 font-medium mb-3">Founder & CEO</p>
                        <p class="text-gray-600 text-sm mb-4">Former professional athlete with over 15 years of coaching experience.</p>
                        <div class="flex justify-center space-x-3">
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">
                    <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1494790108755-2616b612b786?w=400&h=500&fit=crop');"></div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">Jane Smith</h3>
                        <p class="text-blue-600 font-medium mb-3">Head Coach</p>
                        <p class="text-gray-600 text-sm mb-4">Olympic medalist with expertise in multiple sports disciplines.</p>
                        <div class="flex justify-center space-x-3">
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">
                    <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=400&h=500&fit=crop');"></div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">Mike Johnson</h3>
                        <p class="text-blue-600 font-medium mb-3">Program Director</p>
                        <p class="text-gray-600 text-sm mb-4">Sports science specialist with a focus on youth athletic development.</p>
                        <div class="flex justify-center space-x-3">
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 4 -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">
                    <div class="h-64 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=400&h=500&fit=crop');"></div>
                    <div class="p-6 text-center">
                        <h3 class="text-xl font-bold text-gray-900 mb-1">Sarah Williams</h3>
                        <p class="text-blue-600 font-medium mb-3">Community Outreach</p>
                        <p class="text-gray-600 text-sm mb-4">Specializes in developing sports programs for apartment communities.</p>
                        <div class="flex justify-center space-x-3">
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-gray-400 hover:text-blue-600 transition-colors">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- CTA Section -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-2xl p-12 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Get Started?</h2>
                <p class="text-xl mb-8 text-blue-100">Join our sports training programs and take your athletic skills to the next level.</p>
                <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="bg-white text-blue-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition-colors">Contact Us Today</a>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();