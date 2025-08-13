<?php
/**
 * Template Name: Our Works
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="relative h-96 bg-gradient-to-r from-purple-600 to-purple-800 flex items-center justify-center">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1552674605-db6ffd4facb5?w=1920&h=600&fit=crop');">
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        </div>
        <div class="relative z-10 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4"><?php the_title(); ?></h1>
            <p class="text-xl text-purple-100">Showcasing our successful sports training programs</p>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Success Stories</h2>
                <div class="w-24 h-1 bg-purple-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Take a look at some of our most successful sports training programs and events we've organized for our clients across different sectors.</p>
            </div>
            
            <!-- Filter Tabs -->
            <div class="flex flex-wrap justify-center mb-12 space-x-2 space-y-2">
                <button class="filter-btn active bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors" data-filter="all">All Projects</button>
                <button class="filter-btn bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold transition-colors" data-filter="school">School Programs</button>
                <button class="filter-btn bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold transition-colors" data-filter="community">Community Sports</button>
                <button class="filter-btn bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold transition-colors" data-filter="individual">Individual Training</button>
                <button class="filter-btn bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold transition-colors" data-filter="corporate">Corporate</button>
            </div>
            
            <!-- Portfolio Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Project 1 -->
                <div class="portfolio-item school group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=11');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-purple-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">School Program</span>
                        <h3 class="text-xl font-bold mb-2">City School Championship</h3>
                        <p class="mb-4 text-sm">Organized and coached the winning team in the city-wide school basketball championship, involving 12 schools and 200+ students.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">Lincoln High School</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 2 -->
                <div class="portfolio-item community group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=12');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-green-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">Community Sports</span>
                        <h3 class="text-xl font-bold mb-2">Community Sports Day</h3>
                        <p class="mb-4 text-sm">Annual sports day event organized for Parkview Apartment Community with over 500 participants across all age groups.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">Parkview Apartments</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 3 -->
                <div class="portfolio-item individual group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=13');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-blue-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">Individual Training</span>
                        <h3 class="text-xl font-bold mb-2">Summer Sports Camp</h3>
                        <p class="mb-4 text-sm">Six-week summer camp program for children ages 8-14 focusing on multiple sports and character development.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">Youth Program</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 4 -->
                <div class="portfolio-item corporate group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=14');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-orange-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">Corporate</span>
                        <h3 class="text-xl font-bold mb-2">Corporate Team Building</h3>
                        <p class="mb-4 text-sm">Sports-based team building program developed for Fortune 500 company with 150+ employees.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">TechCorp Inc.</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 5 -->
                <div class="portfolio-item individual group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=15');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-blue-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">Individual Training</span>
                        <h3 class="text-xl font-bold mb-2">Elite Athlete Training</h3>
                        <p class="mb-4 text-sm">Specialized training program for high-performance athletes preparing for national competitions.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">Elite Program</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 6 -->
                <div class="portfolio-item school group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=16');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-purple-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">School Program</span>
                        <h3 class="text-xl font-bold mb-2">School PE Curriculum</h3>
                        <p class="mb-4 text-sm">Comprehensive physical education curriculum developed for elementary schools district-wide.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">District Schools</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 7 -->
                <div class="portfolio-item community group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=17');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-green-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">Community Sports</span>
                        <h3 class="text-xl font-bold mb-2">Neighborhood League</h3>
                        <p class="mb-4 text-sm">Organized a multi-sport neighborhood league involving 8 apartment complexes and 300+ residents.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">Metro Communities</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 8 -->
                <div class="portfolio-item corporate group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=18');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-orange-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">Corporate</span>
                        <h3 class="text-xl font-bold mb-2">Executive Wellness Program</h3>
                        <p class="mb-4 text-sm">Customized wellness program for C-level executives focusing on stress relief and fitness.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">Executive Program</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
                
                <!-- Project 9 -->
                <div class="portfolio-item school group relative overflow-hidden rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300">
                    <div class="h-80 bg-cover bg-center" style="background-image: url('https://picsum.photos/600/500?random=19');"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-6 text-white transform translate-y-full group-hover:translate-y-0 transition-transform duration-300">
                        <span class="bg-purple-600 text-xs px-3 py-1 rounded-full mb-2 inline-block">School Program</span>
                        <h3 class="text-xl font-bold mb-2">Special Needs Sports Program</h3>
                        <p class="mb-4 text-sm">Inclusive sports program designed for students with special needs, promoting integration and confidence.</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-300">Inclusive Program</span>
                            <a href="#" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100 transition-colors text-sm">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Impact in Numbers</h2>
                <div class="w-24 h-1 bg-purple-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600">These numbers represent the lives we've touched and the communities we've strengthened.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center bg-white rounded-2xl shadow-lg p-8">
                    <div class="text-4xl font-bold text-purple-600 mb-2">150+</div>
                    <div class="text-gray-600">Schools Served</div>
                </div>
                <div class="text-center bg-white rounded-2xl shadow-lg p-8">
                    <div class="text-4xl font-bold text-green-600 mb-2">50+</div>
                    <div class="text-gray-600">Communities</div>
                </div>
                <div class="text-center bg-white rounded-2xl shadow-lg p-8">
                    <div class="text-4xl font-bold text-blue-600 mb-2">5000+</div>
                    <div class="text-gray-600">Athletes Trained</div>
                </div>
                <div class="text-center bg-white rounded-2xl shadow-lg p-8">
                    <div class="text-4xl font-bold text-orange-600 mb-2">100+</div>
                    <div class="text-gray-600">Events Organized</div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="bg-gradient-to-r from-purple-600 to-purple-800 text-white rounded-2xl p-12 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Start Your Success Story?</h2>
                <p class="text-xl mb-8 text-purple-100">Join the hundreds of satisfied clients who have transformed their athletic programs with Schooletics.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="bg-white text-purple-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition-colors">Get Started Today</a>
                    <a href="<?php echo esc_url(home_url('/about-us')); ?>" class="border-2 border-white text-white hover:bg-white hover:text-purple-600 px-8 py-4 rounded-lg font-semibold text-lg transition-colors">Learn More About Us</a>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
// Portfolio filtering functionality
document.addEventListener('DOMContentLoaded', function() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterBtns.forEach(b => {
                b.classList.remove('active', 'bg-purple-600', 'text-white');
                b.classList.add('bg-gray-200', 'hover:bg-gray-300', 'text-gray-700');
            });
            this.classList.add('active', 'bg-purple-600', 'text-white');
            this.classList.remove('bg-gray-200', 'hover:bg-gray-300', 'text-gray-700');
            
            // Filter portfolio items
            portfolioItems.forEach(item => {
                if (filter === 'all' || item.classList.contains(filter)) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 100);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});
</script>

<?php
get_footer();