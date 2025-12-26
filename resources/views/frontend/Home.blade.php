@extends('layouts.layout')
@section('content')
<section class="hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="hero-text ">
                    <h6>Transform Your Look</h6>
                    <h1>Experience the Art of the Perfect Cut</h1>
                    <p>Step in for a transformative experience that leaves you feeling confident and refreshed.</p>
                    <a href="#" class="btn btn-primary mt-5">Book an Appointment</a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-image ">
                    <img src="{{ asset('img/tejuek-1753566486.png') }}" width="680px" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============= Our storry section start ============= -->
<section class="our-story py-5">
    <div class="container story-container">
        <div class="row">
            <div class="col-lg-4">
                <div class="story-text">
                    <h6>Our Story</h6>
                    <h1>Discover Works of Our Barbers</h1>
                    <p>Our talented stylists blend tradition with innovation, using premium products and advanced techniques to deliver cutting-edge styles.</p>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="slider">
                <div><img src="{{ asset('img/img 1.png') }}" alt="1"></div>
                <div><img src="{{ asset('img/img 2.png') }}" alt="2"></div>
                <div><img src="{{ asset('img/img 3.png') }}" alt="3"></div>
                <div><img src="{{ asset('img/img 4.png') }}" alt="4"></div>
                <div><img src="{{ asset('img/img 5.png') }}" alt="5"></div>
                <div><img src="{{ asset('img/img 6.png') }}" alt="6"></div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============= Our storry section end ============= -->

<!-- ============== cut style section start ============= -->
<section class="cut-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="cut-image">
                    <img src="{{ asset('img/2150668471-1753566496.jpg') }}" width="535px" height="700px" alt="">
                </div>
            </div>
            <div class="col-lg-7">
                <div class="price-list">

                    <div class="price-head mb-4">
                        <h6>Our Price</h6>
                    <h1>Quality Cuts at Honest Prices</h1>
                    </div>

                    <div class="price-item d-flex justify-content-between align-items-center mb-4">
                        <div class="price-text ">
                        <h4>Classic Haircut</h4>
                        <p>A timeless cut tailored to your personal style.</p>
                    </div>
                    <div class="price-num"><h4>$25</h4></div>
                    </div>

                     <div class="price-item d-flex justify-content-between align-items-center mb-4">
                        <div class="price-text ">
                        <h4>Classic Haircut</h4>
                        <p>A timeless cut tailored to your personal style.</p>
                    </div>
                    <div class="price-num"><h4>$25</h4></div>
                    </div>

                     <div class="price-item d-flex justify-content-between align-items-center mb-4">
                        <div class="price-text ">
                        <h4>Classic Haircut</h4>
                        <p>A timeless cut tailored to your personal style.</p>
                    </div>
                    <div class="price-num"><h4>$25</h4></div>
                    </div>

                     <div class="price-item d-flex justify-content-between align-items-center mb-4">
                        <div class="price-text ">
                        <h4>Classic Haircut</h4>
                        <p>A timeless cut tailored to your personal style.</p>
                    </div>
                    <div class="price-num"><h4>$25</h4></div>
                    </div>

                     <div class="price-item d-flex justify-content-between align-items-center mb-4">
                        <div class="price-text ">
                        <h4>Classic Haircut</h4>
                        <p>A timeless cut tailored to your personal style.</p>
                    </div>
                    <div class="price-num"><h4>$25</h4></div>
                    </div>

                     <div class="price-items d-flex justify-content-between align-items-center mb-4">
                        <div class="price-text ">
                        <h4>Classic Haircut</h4>
                        <p>A timeless cut tailored to your personal style.</p>
                    </div>
                    <div class="price-num"><h4>$25</h4></div>
                    </div>
                    

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ============== cut style section end ============= -->

<!-- -============= About us section start ============= -->
<section class="about-us">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-image">
                    <img src="{{ asset('img/yfuky-1753566497.png') }}" width="525px" height="590px" alt="">
                    <div class="about-exp ">
                        <h1>150+</h1>
                        <p>Barbershops around the Country</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-text">
                    <h6>About us</h6>
                    <h1>Experience the Best in Hair Care</h1>
                    <p>Welcome to Our Barber Shop, where every detail is about you. From the moment you step through our doors, our expert team is dedicated to delivering a personalized hair experience that enhances your natural beauty. Let us create a look that turns heads and leaves a lasting impression.</p>
                    <a href="#" class="btn btn-primary">Book Now</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- -============= About us section end ============= -->

<!-- ========== servies ssction start ============ -->
<section class="service-section py-5">
    <div class="container">
        <div class="row">
            <div class="col">
                 <div class="price-head mb-4">
                        <h6>Our Services</h6>
                    <h1 class="text-white">Enjoy a relaxing atmosphere and impeccable service designed just for you. Experience the perfect balance of precision and creativity every time you visit</h1>
                    </div>
            </div>
        </div>
        <div class="row">

            <div class="col-lg-4">
                <div class="service-item">
                    <img src="{{ asset('img/scissors-1753566498.png') }}" alt="">
                    <h3>Classic Haircuts</h3>
                    <p class="text-muted">Experience a precision cut tailored to your unique style. Experience a precision cut tailored to your unique style.</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-item">
                    <img src="{{ asset('img/i3jn5tb-1753566501.png') }}" alt="">
                    <h3>Hair Styling </h3>
                    <p class="text-muted"> Experience a precision cut tailored to your unique style. Experience a precision cut tailored to your unique style.</p>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-item">
                    <img src="{{ asset('img/rwthw5h-1753566499.png') }}" alt="">
                    <h3>Beard Trimming & Shaping</h3>
                    <p class="text-muted"> Experience a precision cut tailored to your unique style. Experience a precision cut tailored to your unique style.</p>
                </div>
            </div>

            <div class="col-lg-4 mt-4">
                <div class="service-item">
                    <img src="{{ asset('img/shampoo-1753566501.png') }}" alt="">
                    <h3>Scalp Treatments & Massages</h3>
                    <p class="text-muted">Experience a precision cut tailored to your unique style. Experience a precision cut tailored to your unique style.</p>
                </div>
            </div>

            <div class="col-lg-4 mt-4">
                <div class="service-item">
                    <img src="{{ asset('img/towel-1753566500.png') }}" alt="">
                    <h3>Hot Towel Shaves</h3>
                    <p class="text-muted">Experience a precision cut tailored to your unique style. Experience a precision cut tailored to your unique style.</p>
                </div>
            </div>

            <div class="col-lg-4 mt-4">
                <div class="service-item">
                    <img src="{{ asset('img/wig-1753566499.png') }}" alt="">
                    <h3>Modern Fades & Tapers</h3>
                    <p class="text-muted">Experience a precision cut tailored to your unique style. Experience a precision cut tailored to your unique style.</p>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="exper-section ">
    <div class="container expert-container">
        <div class="row">
            <div class="col-lg-4">
                <div class="price-head mb-4">
                        <h6>Our Barbers</h6>
                        <h1>Meet Our Experts</h1>
                        <p class="w-75 text-muted">Our talented stylists blend tradition with innovation, using premium products and advanced techniques to deliver cutting-edge styles.</p>
                    </div>
            </div>
            <div class="col-lg-8">
                <div class="row">

                    <div class="col-lg-4">
                        <div class="expert-content">
                            <div class="img-box">
                                <img src="{{ asset('img/exp1.png') }}" width="340px" height="427px" alt="">
                                <div class="overlay">
                                <div class="social-icons">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            </div>
                             
                            <div class="expert-text text-center mt-3">
                                <h4>John Thompson</h4>
                                <p>Head Barber</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="expert-content">
                             <div class="img-box">
                                <img src="{{ asset('img/exp2.png') }}" width="340px" height="427px" alt="">
                                <div class="overlay">
                                <div class="social-icons">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            </div>
                            <div class="expert-text text-center mt-3">
                                <h4>Michael Adams</h4>
                                <p>Head Barber</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="expert-content">
                            <div class="img-box">
                                <img src="{{ asset('img/exp3.png') }}" width="340px" height="427px" alt="">
                                <div class="overlay">
                                <div class="social-icons">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            </div>
                            <div class="expert-text text-center mt-3">
                                <h4>Ryan Martinez</h4>
                                <p>Head Barber</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="expert-content">
                             <div class="img-box">
                                <img src="{{ asset('img/exp4.png') }}" width="340px" height="427px" alt="">
                                <div class="overlay">
                                <div class="social-icons">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            </div>
                            <div class="expert-text text-center mt-3">
                                <h4>Alex Johnson</h4>
                                <p>Head Barber</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="expert-content">
                             <div class="img-box">
                                <img src="{{ asset('img/exp5.png') }}" width="340px" height="427px" alt="">
                                <div class="overlay">
                                <div class="social-icons">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            </div>
                            <div class="expert-text text-center mt-3">
                                <h4>Steven Le</h4>
                                <p>Head Barber</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="expert-content">
                             <div class="img-box">
                                <img src="{{ asset('img/exp6.png') }}" width="340px" height="427px" alt="">
                                <div class="overlay">
                                <div class="social-icons">
                                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#"><i class="fab fa-instagram"></i></a>
                                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                </div>
                            </div>
                            </div>
                            <div class="expert-text text-center mt-3">
                                <h4>Anthony Rivera</h4>
                                <p>Head Barber</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ========== servies ssction end ============ -->

<!-- ========== Find us section start ============ -->
<section class="find-us">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="price-head mb-4">
                        <h6>Find Us</h6>
                        <h1>Where Every Detail Matters</h1>
                        <p class="w-75 text-muted">Our talented stylists blend tradition with innovation, using premium products and advanced techniques to deliver cutting-edge styles.</p>
                        <a href="#" class="btn btn-primary">Submit Request</a>
                    </div>
            </div>
            <div class="col-lg-4">
                <div class="map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d118076.69070936459!2d91.73663617111464!3d22.35753336924797!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30acd8a64095dfd3%3A0x5015cc5bcb6905d9!2sChattogram!5e0!3m2!1sen!2sbd!4v1765918030581!5m2!1sen!2sbd" width="428" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="find-info">

                    <div class="find-content d-flex mb-4">
                        <div class="find-icon mr-3"><span><i class="fas fa-map-marker-alt"></i></span></div>
                        <div class="find-text">
                            <h3>Location</h3>
                            <p class="text-muted">1234 Broadway Avenue, Suite 101 New York, NY 10027</p>
                        </div>
                    </div>

                    <div class="find-content d-flex mb-4">
                        <div class="find-icon mr-3"><span><i class="fas fa-phone-alt"></i></span></div>
                        <div class="find-text">
                            <h3>Phone</h3>
                            <p class="text-muted">+1 (555) 123-4567</p>
                        </div>
                    </div>

                    <div class="find-content d-flex mb-4">
                        <div class="find-icon mr-3"><span><i class="fab fa-whatsapp"></i></span></div>
                        <div class="find-text">
                            <h3>WhatsApp</h3>
                            <p class="text-muted">+1 (555) 123-4567</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ========== Find us section end ============ -->

<!-- =========== Transform section start ========= -->
<section class="transform">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="transform-info text-center">
                    <h1>Transforming Looks, Boosting Confidence</h1>
                    <p class="text-muted w-50 m-auto mb-3">Our expert stylists are dedicated to creating looks that are uniquely you, combining personalized consultations with the latest trends and techniques. Leave with a look that’s polished, refined, and entirely original.</p>
                    <a href="#" class="btn btn-primary">Book Now</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- =========== Transform section end ========= -->


@endsection