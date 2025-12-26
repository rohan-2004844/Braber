@extends('layouts.layout')
@section('title', 'Contact - Brabar')
@section('content') 
<section class="explode">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="explode-content">
                    <h6>Contact Us</h6>
                    <h1>Contact Us Today and Step Up Your Style</h1>
                </div>
            </div>
            <div class="col-lg-5"></div>
        </div>
    </div>
</section>

<section class="contact py-5">
    <div class="container">
        <div class="row">

            <div class="col-lg-3"></div>
            <div class="col-lg-6">
               
                <div class="card contact-card">
                    <h1 class="pt-5">We're Here for You – Contact Our Barber Team</h1>
                    <div class="card-body contact-body">
                        <form action="{{ route('contact.store') }}" method="post">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name">
                                @error('name')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email">
                                @error('email')
                                    <div class="text-danger mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message"></textarea>
                                @error('message')
                                    <div class="text-danger mt-2">{{ $message }}</div>

                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Submit</button>
                        </form>
                    </div>
                
            </div>
            </div>
            <div class="col-lg-3"></div>

        </div>
    </div>
</section>

@endsection