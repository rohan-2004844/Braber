@extends('layouts.layout')
@section('title', 'Service - Brabar')
@section('content') 
<section class="explode">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="explode-content">
                    <h6>Our Services</h6>
                    <h1>Built on Tradition, Driven by Style</h1>
                </div>
            </div>
            <div class="col-lg-5"></div>
        </div>
    </div>
</section>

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
@endsection