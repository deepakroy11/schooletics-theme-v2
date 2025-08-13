<?php
/**
 * Template Name: Career
 *
 * @package schooletics-v2
 */

get_header();
?>

<main id="primary" class="site-main">
    <!-- Hero Section -->
    <section class="relative h-96 bg-gradient-to-r from-indigo-600 to-indigo-800 flex items-center justify-center">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1549476464-37392f717541?w=1920&h=600&fit=crop');">
            <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        </div>
        <div class="relative z-10 text-center text-white">
            <h1 class="text-4xl md:text-6xl font-bold mb-4"><?php the_title(); ?></h1>
            <p class="text-xl text-indigo-100">Join our team and make a difference in sports training</p>
        </div>
    </section>

    <!-- Why Work With Us Section -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Why Work With Schooletics?</h2>
                <div class="w-24 h-1 bg-indigo-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Join a team that's passionate about transforming lives through sports. We offer more than just a job – we offer a career that makes a real impact.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-indigo-600 text-5xl mb-6">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Meaningful Work</h3>
                    <p class="text-gray-600">Make a real difference in people's lives by helping them achieve their athletic and fitness goals.</p>
                </div>
                
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-indigo-600 text-5xl mb-6">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Great Team</h3>
                    <p class="text-gray-600">Work alongside passionate professionals who share your commitment to excellence in sports training.</p>
                </div>
                
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-indigo-600 text-5xl mb-6">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Growth Opportunities</h3>
                    <p class="text-gray-600">Advance your career with ongoing training, certifications, and leadership development programs.</p>
                </div>
                
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-indigo-600 text-5xl mb-6">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Work-Life Balance</h3>
                    <p class="text-gray-600">Enjoy flexible schedules and a supportive environment that values your personal well-being.</p>
                </div>
                
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-indigo-600 text-5xl mb-6">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Great Benefits</h3>
                    <p class="text-gray-600">Comprehensive benefits package including health insurance, retirement plans, and professional development.</p>
                </div>
                
                <div class="text-center bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="text-indigo-600 text-5xl mb-6">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Recognition</h3>
                    <p class="text-gray-600">Your contributions are valued and recognized through our employee appreciation and reward programs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Current Openings Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Current Openings</h2>
                <div class="w-24 h-1 bg-indigo-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600">Explore our current job opportunities and find your perfect fit.</p>
            </div>
            
            <div class="space-y-6">
                <!-- Job Opening 1 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                <h3 class="text-2xl font-bold text-gray-900 mr-4">Sports Coach - Basketball</h3>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Full-time</span>
                            </div>
                            <div class="flex items-center text-gray-600 mb-4 space-x-6">
                                <span><i class="fas fa-map-marker-alt mr-2"></i>New York, NY</span>
                                <span><i class="fas fa-dollar-sign mr-2"></i>$45,000 - $60,000</span>
                                <span><i class="fas fa-calendar mr-2"></i>Posted 3 days ago</span>
                            </div>
                            <p class="text-gray-600 mb-4">We're looking for an experienced basketball coach to lead our school programs. You'll work with students aged 12-18, developing their skills and fostering teamwork.</p>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Basketball</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Youth Coaching</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Team Leadership</span>
                            </div>
                        </div>
                        <div class="mt-6 lg:mt-0 lg:ml-8">
                            <a href="#" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">Apply Now</a>
                        </div>
                    </div>
                </div>
                
                <!-- Job Opening 2 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                <h3 class="text-2xl font-bold text-gray-900 mr-4">Community Program Coordinator</h3>
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">Full-time</span>
                            </div>
                            <div class="flex items-center text-gray-600 mb-4 space-x-6">
                                <span><i class="fas fa-map-marker-alt mr-2"></i>New York, NY</span>
                                <span><i class="fas fa-dollar-sign mr-2"></i>$40,000 - $55,000</span>
                                <span><i class="fas fa-calendar mr-2"></i>Posted 1 week ago</span>
                            </div>
                            <p class="text-gray-600 mb-4">Coordinate and manage sports programs for apartment communities. Build relationships with property managers and residents to create engaging sports activities.</p>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Program Management</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Community Outreach</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Event Planning</span>
                            </div>
                        </div>
                        <div class="mt-6 lg:mt-0 lg:ml-8">
                            <a href="#" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">Apply Now</a>
                        </div>
                    </div>
                </div>
                
                <!-- Job Opening 3 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                <h3 class="text-2xl font-bold text-gray-900 mr-4">Fitness Trainer - Individual Coaching</h3>
                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">Part-time</span>
                            </div>
                            <div class="flex items-center text-gray-600 mb-4 space-x-6">
                                <span><i class="fas fa-map-marker-alt mr-2"></i>New York, NY</span>
                                <span><i class="fas fa-dollar-sign mr-2"></i>$25 - $40/hour</span>
                                <span><i class="fas fa-calendar mr-2"></i>Posted 5 days ago</span>
                            </div>
                            <p class="text-gray-600 mb-4">Provide personalized fitness training and sports coaching to individual clients. Flexible schedule with opportunities for growth.</p>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Personal Training</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Fitness Coaching</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Flexible Schedule</span>
                            </div>
                        </div>
                        <div class="mt-6 lg:mt-0 lg:ml-8">
                            <a href="#" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">Apply Now</a>
                        </div>
                    </div>
                </div>
                
                <!-- Job Opening 4 -->
                <div class="bg-white rounded-2xl shadow-lg p-8 hover:shadow-2xl transition-shadow duration-300">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <div class="flex-1">
                            <div class="flex items-center mb-4">
                                <h3 class="text-2xl font-bold text-gray-900 mr-4">Marketing Specialist</h3>
                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-medium">Full-time</span>
                            </div>
                            <div class="flex items-center text-gray-600 mb-4 space-x-6">
                                <span><i class="fas fa-map-marker-alt mr-2"></i>New York, NY</span>
                                <span><i class="fas fa-dollar-sign mr-2"></i>$50,000 - $65,000</span>
                                <span><i class="fas fa-calendar mr-2"></i>Posted 2 weeks ago</span>
                            </div>
                            <p class="text-gray-600 mb-4">Drive our marketing efforts across digital and traditional channels. Help us reach more schools, communities, and individuals with our sports programs.</p>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Digital Marketing</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Social Media</span>
                                <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm">Content Creation</span>
                            </div>
                        </div>
                        <div class="mt-6 lg:mt-0 lg:ml-8">
                            <a href="#" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg font-semibold transition-colors">Apply Now</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12">
                <p class="text-gray-600 mb-6">Don't see a position that fits? We're always looking for talented individuals.</p>
                <a href="#" class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-4 rounded-lg font-semibold transition-colors">Send Us Your Resume</a>
            </div>
        </div>
    </section>

    <!-- Application Process Section -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Our Hiring Process</h2>
                <div class="w-24 h-1 bg-indigo-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600">We've designed a straightforward process to help us get to know you better.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl font-bold text-indigo-600">1</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Apply Online</h3>
                    <p class="text-gray-600">Submit your application and resume through our online portal. We review all applications carefully.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl font-bold text-indigo-600">2</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Phone Screening</h3>
                    <p class="text-gray-600">If your background matches our needs, we'll schedule a brief phone conversation to learn more about you.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl font-bold text-indigo-600">3</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">In-Person Interview</h3>
                    <p class="text-gray-600">Meet with our team to discuss your experience, goals, and how you'd contribute to our mission.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-2xl font-bold text-indigo-600">4</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Welcome Aboard</h3>
                    <p class="text-gray-600">If we're a mutual fit, we'll extend an offer and help you get started on your journey with us.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Employee Testimonials Section -->
    <section class="py-20 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">What Our Team Says</h2>
                <div class="w-24 h-1 bg-indigo-600 mx-auto mb-6"></div>
                <p class="text-xl text-gray-600">Hear from our current employees about their experience working at Schooletics.</p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <img src="https://picsum.photos/200/200?random=20" alt="Sarah Johnson" class="w-16 h-16 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Sarah Johnson</h4>
                            <p class="text-indigo-600">Basketball Coach</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"Working at Schooletics has been incredibly rewarding. I love seeing the progress my students make, and the support from management is outstanding."</p>
                </div>
                
                <!-- Testimonial 2 -->
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <img src="https://picsum.photos/200/200?random=21" alt="Mike Chen" class="w-16 h-16 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Mike Chen</h4>
                            <p class="text-indigo-600">Community Coordinator</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"The variety in my work keeps every day interesting. From organizing events to building relationships with communities, I'm always learning something new."</p>
                </div>
                
                <!-- Testimonial 3 -->
                <div class="bg-white rounded-2xl shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <img src="https://picsum.photos/200/200?random=22" alt="Emily Rodriguez" class="w-16 h-16 rounded-full object-cover mr-4">
                        <div>
                            <h4 class="font-bold text-gray-900">Emily Rodriguez</h4>
                            <p class="text-indigo-600">Fitness Trainer</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">"The flexible schedule allows me to maintain a great work-life balance while doing what I'm passionate about - helping people achieve their fitness goals."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20">
        <div class="container mx-auto px-4">
            <div class="bg-gradient-to-r from-indigo-600 to-indigo-800 text-white rounded-2xl p-12 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Ready to Join Our Team?</h2>
                <p class="text-xl mb-8 text-indigo-100">Take the first step towards a rewarding career in sports training and community building.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#" class="bg-white text-indigo-600 hover:bg-gray-100 px-8 py-4 rounded-lg font-semibold text-lg transition-colors">View Open Positions</a>
                    <a href="<?php echo esc_url(home_url('/contact-us')); ?>" class="border-2 border-white text-white hover:bg-white hover:text-indigo-600 px-8 py-4 rounded-lg font-semibold text-lg transition-colors">Contact HR</a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
get_footer();