<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <!--Roboto font-->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <!--CSS styling-->
    <link rel="stylesheet" href="{{ asset('frontend/style.css') }}">

    <!--Bootstrap-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>


    <!--header-->
<div class="header">
        
    <!--navbar-->
    @include('frontend.layout.navbar')
    <!--end navbar-->
    <!--hero section-->
    <div class="hero">

        <div class="container">
            <div class="row d-flex justify-content-center p-3 position-relative">
                <img src="{{ asset('frontend/assets/images/img-arrow-green.svg') }}" alt="" class="custom-arrow-header" >
                <h1 class="title-1">{{ $header->title1 }}</h1> 
                <h1 class="title-2">{{ $header->title2 }}</h1> 
                <p class="subtitle">{{ $header->subtitle }}</p>
                <img src="{{ asset('frontend/assets/images/capucino-botol.png') }}" alt="capucino" class="img-fluid capucino d-none d-md-block">
                <img src="{{ asset('frontend/assets/images/kebab tuna.png') }}" alt="kebab" class="img-fluid kebab d-none d-md-block">
                <div class="d-flex justify-content-center">
                    <a href="" class="btn btn-warning d-flex align-items-center justify-content-center">
                        <img src="{{ asset('frontend/assets/images/bag.svg') }}" alt="" class="img-fluid pe-1">
                        Order
                    </a>
                    <a href="" class="btn btn-light d-flex align-items-center ms-3 rounded-5">
                        Explore Menu
                        <img src="{{ asset('frontend/assets/images/arrow-top-right.svg') }}" alt="" class="img-fluid ps-1">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--end hero section-->
    

</div>
 <svg
    viewBox="0 0 1440 60"
    xmlns="http://www.w3.org/2000/svg"
    preserveAspectRatio="none"
    class="wave-divider"
    style="height: 55px; background-color: #004122;"
  >
    <path d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z" fill="#ffffff"/>
  </svg>
  
  <div class="ribbon-white">
    <div class="ticker-track">

      <!-- ★ SET 1: Konten asli ★ -->
      <span class="ticker-item">Fresh Ingredients</span>
      <span class="ticker-dot">•</span>
      <span class="ticker-item">Tasty Meals</span>
      <span class="ticker-dot">•</span>
      <span class="ticker-item">Loved by Customers</span>
      <span class="ticker-dot">•</span>
      <span class="ticker-item">Best Beverages</span>
      <span class="ticker-dot">•</span>

      <!-- ★ SET 2: DUPLIKAT (wajib untuk seamless loop!) ★
           Tanpa ini, saat SET 1 habis akan ada "loncatan" -->
      <span class="ticker-item">Fresh Ingredients</span>
      <span class="ticker-dot">•</span>
      <span class="ticker-item">Tasty Meals</span>
      <span class="ticker-dot">•</span>
      <span class="ticker-item">Loved by Customers</span>
      <span class="ticker-dot">•</span>
      <span class="ticker-item">Best Beverages</span>
      <span class="ticker-dot">•</span>

    </div>
  </div>

    <!--end navbar-->
    <!--end header-->

    <!--about section-->
    <section id="about">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-12 col-md-6">
                    <div id="carouselExampleCaptions" class="carousel slide">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner">
                            @foreach($imageSliders as $slider)
                                
                                <div class="carousel-item active">
                                <img src="{{ $slider->image }}" class="d-block w-100" alt="...">
                                <div class="carousel-caption d-none d-md-block">
                                    <h5>{{ $slider->title }}</h5>
                                    <p>{{ $slider->description }}</p>
                                </div>
                                </div>
                            @endforeach

                            

                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="p-3 about-content">
                        <h1 class="title-2">{{ $about->title }}</h1>
                        <p class="mt-3">{{ $about->description }}</p>
                        <a href="#" class="btn btn-warning">Our Menu</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end about section -->
    <!-- why section -->

  
<section id="why" class="py-5">
    <div class="container">
        <h1 class="title-2 mb-5" style="color: #0A0C0B;" >Why Choose Us</h1>
        <div class="row">
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card mb-3">
                    <div class="d-flex align-items-center justify-content-center p-3">
                        <img src="{{ asset('frontend/assets/images/pixel-coin.svg') }}" alt="" style="width: 100px; ">
                        <div class="col text-center">
                            <h5 class="fw-bold " style="color: #0A0C0B;"  >Affordable Price</h5>
                            <p>Harga Terjangkau</p>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card mb-3">
                    <div class="d-flex align-items-center justify-content-center p-3">
                        <img src="{{ asset('frontend/assets/images/kebab-spit.svg') }}" alt="" style="width: 100px; ">
                        <div class="col text-center">
                            <h5 class="fw-bold " style="color: #0A0C0B;"  >Best Kebab</h5>
                            <p>Kebab Terbaik</p>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card mb-3">
                    <div class="d-flex align-items-center justify-content-center p-3">
                        <img src="{{ asset('frontend/assets/images/burger-solid.svg') }}" alt="" style="width: 100px; ">
                        <div class="col text-center">
                            <h5 class="fw-bold " style="color: #0A0C0B;"  >Many Options</h5>
                            <p>Pilihan Menu Banyak</p>
                        </div>
                    </div>
                </div>
                
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="card mb-3">
                    <div class="d-flex align-items-center justify-content-center p-3">
                        <img src="{{ asset('frontend/assets/images/drink-fill.svg') }}" alt="" style="width: 100px; ">
                        <div class="col text-center">
                            <h5 class="fw-bold " style="color: #0A0C0B;"  >Best Thaitea</h5>
                            <p>Minuman Terbaik terutama Thaitea nya</p>
                        </div>
                    </div>
                </div>
                
            </div>

            
        </div>

</section>

<!-- End why section -->
<!-- signature -->

<section id="signature">
    <div class="container">
        <div class="row">
            <h1 class="title-2 mt-5" style="color: #0A0C0B;">Our Signature Dishes</h1>
            <div class="d-flex justify-content-center mt-3">
                <ul class="nav gap-2">
                    <li>
                        <a href="" class="btn btn-outline-warning rounded-5 border-0 active">All</a>
                    </li>
                    <li>
                        <a href="" class="btn btn-outline-warning rounded-5 border-0">Makanan</a>
                    </li>
                    <li>
                        <a href="" class="btn btn-outline-warning rounded-5 border-0">Minuman</a>
                    </li>
                </ul>
            </div>
            
        </div>
        <div class="row mt-3">

                <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                    <div class="d-flex flex-column align-items-center justify-content-center">

                        <a href="" class="btn-menu">
                            <img src="assets/images/kebab-sapi-big 1.png" alt="img-fluid">
                        </a>
                        <p class="mt-2 mb-0">Kebab Sapi</p>
                        <p class="fw-bold" style="color: #004122;">Rp. 20.000</p>
                    </div>
                </div>

                <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                    <div class="d-flex flex-column align-items-center justify-content-center">

                        <a href="" class="btn-menu">
                            <img src="assets/images/kebab-sapi-big 1.png" alt="img-fluid">
                        </a>
                        <p class="mt-2 mb-0">Kebab Sapi</p>
                        <p class="fw-bold" style="color: #004122;">Rp. 20.000</p>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                    <div class="d-flex flex-column align-items-center justify-content-center">

                        <a href="" class="btn-menu">
                            <img src="assets/images/kebab-sapi-big 1.png" alt="img-fluid">
                        </a>
                        <p class="mt-2 mb-0">Kebab Sapi</p>
                        <p class="fw-bold" style="color: #004122;">Rp. 20.000</p>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                    <div class="d-flex flex-column align-items-center justify-content-center">

                        <a href="" class="btn-menu">
                            <img src="assets/images/kebab-sapi-big 1.png" alt="img-fluid">
                        </a>
                        <p class="mt-2 mb-0">Kebab Sapi</p>
                        <p class="fw-bold" style="color: #004122;">Rp. 20.000</p>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                    <div class="d-flex flex-column align-items-center justify-content-center">

                        <a href="" class="btn-menu">
                            <img src="assets/images/kebab-sapi-big 1.png" alt="img-fluid">
                        </a>
                        <p class="mt-2 mb-0">Kebab Sapi</p>
                        <p class="fw-bold" style="color: #004122;">Rp. 20.000</p>
                    </div>
                </div>
                
                <div class="col-6 col-md-4 col-lg-2 d-flex justify-content-center">
                    <div class="d-flex flex-column align-items-center justify-content-center">

                        <a href="" class="btn-menu">
                            <img src="assets/images/kebab-sapi-big 1.png" alt="img-fluid">
                        </a>
                        <p class="mt-2 mb-0">Kebab Sapi</p>
                        <p class="fw-bold" style="color: #004122;">Rp. 20.000</p>
                    </div>
                </div>
                
        </div>
    </div>
</section>
<!-- end signature -->
<!-- footer -->
<div class="mt-3 ">
    <img src="assets/images/wave-footer.svg" alt="" class=" img-fluid w-100 d-block d-md-none">
</div>
<section id="footer">

        <div class="row d-flex align-items-center">
            <div class="col">
                <h1 class="title-2" style="color:#FAFAFA;">Best food crafted for <br> Modern lifestyle</h1>
            </div>
            <div class="col d-flex flex-column gap-2 align-items-end">
                <a href="" class="d-flex justify-content-center align-items-center btn-social">
                    <img src="assets/images/mdi--instagram (white) 1.svg" alt="" class="social-icon me-2">
                    kedaithaitealmj
                </a>
                <a href="" class="d-flex justify-content-center align-items-center btn-social">
                    <img src="assets/images/ic--baseline-tiktok (white) 1.svg" alt="" class="social-icon me-2">
                    kedaithaitea
                </a>
                <a href="" class="d-flex justify-content-center align-items-center btn-social">
                    <img src="assets/images/ic--baseline-whatsapp (white) 1.svg" alt="" class="social-icon me-2">
                    085257703314
                </a>
            </div>
        </div>

</section>
<!-- end footer -->

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>
  </body>
</html>