@extends('layouts.layout')
@section('title', 'Blog - Brabar')
@section('content') 
<section class="explode">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="explode-content">
                    <h1>Blog Classic</h1>
                    <a class="text-dark" href="{{ route('frontend.home') }}">Home / </a><span>Blog</span>
                </div>
            </div>
            <div class="col-lg-5"></div>
        </div>
    </div>
</section>

<section class="blog-single py-5">
    <div class="container">
        <div class="row">

           <div class="col">
                <div class="blog-inix">
                    <div class="card text-left">
                        <div class="c-image">
                             <img class="card-img-top" src="{{ asset('img/5856.jpg') }}" alt="">
                        </div>
                      <div class="card-body">
                        <h4 class="card-title">Top 10 Men’s Haircuts Trending This Season</h4>
                        <p class="card-text">Donec vel pellentesque nisl, molestie tempus ligula. Cras massa turpis, pretium nec placerat ornare, sodales ac urna. Sed commodo semper fermentum. Phasellus bibendum lorem nisi, et efficitur sapien dapibus sed. Suspendisse iaculis erat ut enim tincidunt, vitae bibendum lorem mattis. Quisque sed nunc quis nisi aliquam dictum at ac velit. Suspendisse orci nunc, condimentum sit […]</p>
                      </div>
                    </div>
                </div>
           </div>

           <div class="col">
                <div class="blog-inix">
                    <div class="card text-left">
                        <div class="c-image">
                             <img class="card-img-top" src="{{ asset('img/26258.jpg') }}" alt="">
                        </div>
                      <div class="card-body">
                        <h4 class="card-title">Top 10 Men’s Haircuts Trending This Season</h4>
                        <p class="card-text">Donec vel pellentesque nisl, molestie tempus ligula. Cras massa turpis, pretium nec placerat ornare, sodales ac urna. Sed commodo semper fermentum. Phasellus bibendum lorem nisi, et efficitur sapien dapibus sed. Suspendisse iaculis erat ut enim tincidunt, vitae bibendum lorem mattis. Quisque sed nunc quis nisi aliquam dictum at ac velit. Suspendisse orci nunc, condimentum sit […]</p>
                      </div>
                    </div>
                </div>
           </div>

           <div class="col">
                <div class="blog-inix">
                    <div class="card text-left">
                        <div class="c-image">
                             <img class="card-img-top" src="{{ asset('img/6691.jpg') }}" alt="">
                        </div>
                      <div class="card-body">
                        <h4 class="card-title">Top 10 Men’s Haircuts Trending This Season</h4>
                        <p class="card-text">Donec vel pellentesque nisl, molestie tempus ligula. Cras massa turpis, pretium nec placerat ornare, sodales ac urna. Sed commodo semper fermentum. Phasellus bibendum lorem nisi, et efficitur sapien dapibus sed. Suspendisse iaculis erat ut enim tincidunt, vitae bibendum lorem mattis. Quisque sed nunc quis nisi aliquam dictum at ac velit. Suspendisse orci nunc, condimentum sit […]</p>
                      </div>
                    </div>
                </div>
           </div>

        </div>
    </div>
</section>
@endsection