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
</div>
 
    <!--end navbar-->
<!--end header-->

<!-- content menu -->
    <section id="product">
        <div class="container mt-3">
            <livewire:frontend.menu-product />
        </div>
    </section>
<!-- end content menu -->
<!-- footer -->
<div class="mt-3 ">
    <img src="{{ asset('frontend/assets/images/wave-footer.svg') }}" alt="" class=" img-fluid w-100 d-block d-md-none">
</div>
<section id="footer">

        <div class="row d-flex align-items-center">
            <div class="col">
                <h1 class="title-2" style="color:#FAFAFA;">Best food crafted for <br> Modern lifestyle</h1>
            </div>
            <div class="col d-flex flex-column gap-2 align-items-end">
                <a href="https://www.instagram.com/{{ $footer[0]->link }}" class="d-flex justify-content-center align-items-center btn-social">
                    <img src="{{ asset('frontend/assets/images/mdi--instagram (white) 1.svg') }}" alt="" class="social-icon me-2">
                    {{ $footer[0]->title }}
                </a>
                <a href="https://www.tiktok.com/{{ ($footer[1]->link) }}" class="d-flex justify-content-center align-items-center btn-social">
                    <img src="{{ asset('frontend/assets/images/ic--baseline-tiktok (white) 1.svg') }}" alt="" class="social-icon me-2">
                    {{ $footer[1]->title }}
                </a>
                <a href="https://wa.me/{{ $footer[2]->link }}" class="d-flex justify-content-center align-items-center btn-social">
                    <img src="{{ asset('frontend/assets/images/ic--baseline-whatsapp (white) 1.svg') }}" alt="" class="social-icon me-2">
                    {{$footer[2]->title }}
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