@extends('layouts.layout')
@section('title', 'About - Brabar')
@section('content') 

<section class="explode">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="explode-content">
                    <h6>About Us</h6>
                    <h1>Shaping Styles, Building Confidence</h1>
                </div>
            </div>
            <div class="col-lg-5"></div>
        </div>
    </div>
</section>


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
@endsection