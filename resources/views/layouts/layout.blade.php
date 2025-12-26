<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Epilogue:ital,wght@0,100..900;1,100..900&family=Public+Sans:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Zen+Dots&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/css/bootstrap.min.css" integrity="sha384-r4NyP46KrjDleawBgD5tp8Y7UzmLA05oM1iAEQ17CSuDqnUK2+k9luXQOfXJCJ4I" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
     <!-- Slick CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css"/>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css"/>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <title>Braber</title>
    <link rel="website icon" type="png" href="{{ asset('img/cropped-fav-32x32.png') }}">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top navbar-transparent">
      <div class="container-fluid">

        <a class="navbar-brand" href="{{ route('frontend.home') }}"><img src="{{ asset('img/wthw.png') }}" width="150px" alt=""></a>

        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

        <ul class="navbar-nav m-auto ">
                    <li class="nav-item active"><a class="nav-link" href="{{ route('frontend.home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('frontend.about') }}">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('frontend.service') }}">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('frontend.blog') }}">Blog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('frontend.pricing') }}">Pricing</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('frontend.contact') }}">Contact</a></li>
                </ul>


          <form class="d-flex">
            
           <a href="#" class="btn btn-primary">Book Now</a>
          </form>
        </div>
      </div>
    </nav>

    @yield('content')
    <!-- Optional JavaScript -->
    <!-- Popper.js first, then Bootstrap JS -->

     <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Slick JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.0.0-alpha1/js/bootstrap.min.js" integrity="sha384-oesi62hOLfzrys4LxRF63OJCXdXDipiYWBnvTl9Y9/TRlw5xlKIEHpNyvvDShgf/" crossorigin="anonymous"></script>
    <script src="{{ asset('js/main.js') }}"></script>


    <!-- =========== Footer section start ========= -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <div class="footer-logo mb-4">
                    <h2>Braber Salon</h2>
                </div>
                <p class="text-dark">Our expert stylists blend tradition with innovation, using premium products and advanced techniques to deliver cutting-edge styles.</p>
            </div>
            <div class="col-lg-4">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#">Home</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">Gallery</a></li>
                    <li><a href="#">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-4">
                <h4>Contact Info</h4>
                <p class="text-dark">1234 Broadway Avenue, Suite 101 New York, NY 10027</p>
                <p class="text-dark">+1 (555) 123-4567</p>
                <p class="text-dark">+1 (555) 123-4567</p>
            </div>
        </div>
        <hr />
        <div class="row">
            <div class="col text-center">
                &copy; 2025 Braber Salon. All rights reserved.
            </div>
        </div>
    </div>

</footer>

  </body>
</html>