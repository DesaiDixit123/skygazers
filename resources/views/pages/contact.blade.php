@extends('layouts.app')

@section('title', 'Contact Us | PANACHE Talents')

@section('content')
    <x-hero 
        title="Get In Touch" 
        subtitle="We're always looking for new faces and professional collaborations." 
    />

    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row gap-16">
                <!-- Info -->
                <div class="lg:w-1/3">
                    <h2 class="text-3xl font-display font-bold mb-8">Contact Information</h2>
                    <div class="space-y-10">
                        <div class="flex items-start gap-6">
                            <div class="w-12 h-12 bg-panache-gray rounded-xl flex items-center justify-center shrink-0">
                                <i data-lucide="map-pin" class="text-panache-gold h-6 w-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold mb-1">Our Location</h4>
                                <p class="text-gray-600 text-sm">Goregaon West, Mumbai, Maharashtra 400104</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-6">
                            <div class="w-12 h-12 bg-panache-gray rounded-xl flex items-center justify-center shrink-0">
                                <i data-lucide="phone" class="text-panache-gold h-6 w-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold mb-1">Call Us</h4>
                                <p class="text-gray-600 text-sm">+91 9004672311</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-6">
                            <div class="w-12 h-12 bg-panache-gray rounded-xl flex items-center justify-center shrink-0">
                                <i data-lucide="mail" class="text-panache-gold h-6 w-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold mb-1">Email Us</h4>
                                <p class="text-gray-600 text-sm">info@panachetalents.com</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-16 p-8 bg-panache-black text-white rounded-3xl">
                        <h4 class="text-xl font-bold mb-4">Office Hours</h4>
                        <ul class="space-y-3 text-sm text-gray-400">
                            <li class="flex justify-between"><span>Mon - Sat</span><span>10:00 AM - 07:00 PM</span></li>
                            <li class="flex justify-between"><span>Sunday</span><span>Closed</span></li>
                        </ul>
                    </div>
                </div>

                <!-- Form -->
                <div class="lg:w-2/3">
                    <div class="bg-gray-50 p-10 md:p-16 rounded-3xl border border-gray-100">
                        <h3 class="text-2xl font-bold mb-10">Send us a Message</h3>
                        <form action="#" method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            @csrf
                            <div class="space-y-2">
                                <label class="text-xs font-bold uppercase tracking-widest text-gray-500">Full Name</label>
                                <input type="text" placeholder="John Doe" class="w-full px-6 py-4 bg-white border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-panache-gold/20 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold uppercase tracking-widest text-gray-500">Email Address</label>
                                <input type="email" placeholder="john@example.com" class="w-full px-6 py-4 bg-white border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-panache-gold/20 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold uppercase tracking-widest text-gray-500">Phone Number</label>
                                <input type="text" placeholder="+91 00000 00000" class="w-full px-6 py-4 bg-white border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-panache-gold/20 transition-all">
                            </div>
                            <div class="space-y-2">
                                <label class="text-xs font-bold uppercase tracking-widest text-gray-500">Subject</label>
                                <select class="w-full px-6 py-4 bg-white border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-panache-gold/20 transition-all">
                                    <option>New Submission</option>
                                    <option>Business Collaboration</option>
                                    <option>General Inquiry</option>
                                </select>
                            </div>
                            <div class="md:col-span-2 space-y-2">
                                <label class="text-xs font-bold uppercase tracking-widest text-gray-500">Your Message</label>
                                <textarea rows="5" placeholder="How can we help you?" class="w-full px-6 py-4 bg-white border border-gray-100 rounded-xl focus:outline-none focus:ring-2 focus:ring-panache-gold/20 transition-all"></textarea>
                            </div>
                            <div class="md:col-span-2 pt-4">
                                <button type="submit" class="inline-flex items-center justify-center px-12 py-5 bg-panache-black text-white rounded-full font-bold hover:bg-panache-gold hover:text-panache-black transition-all shadow-lg">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map -->
    <section class="h-[500px] w-full bg-gray-200">
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d120610.74130097103!2d72.77123689453228!3d19.14772175200684!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b7d156828557%3A0xc3f8374d89006962!2sGoregaon%20West%2C%20Mumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1710325000000!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    </section>
@endsection
