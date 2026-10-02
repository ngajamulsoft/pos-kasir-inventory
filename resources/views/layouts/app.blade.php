
<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kedai - @yield('title')</title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/img/logo.svg') }}">
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/owl.carousel/dist/css/owl.carousel.min.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/icons/font-awesome/css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/icons/simple-line-icons/css/simple-line-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.25/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Switchery -->
    <link href="{{ asset('assets/plugins/innoto-switchery/dist/switchery.min.css') }}" rel="stylesheet"/>

    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/backend-style.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/rome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/icomoon/style.css') }}">
    @livewireStyles
    {{-- @vite('resources/js/app.js') --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <livewire:session-checker />

    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <div class="brand-logo">
                <a href="index.html">
                    <b class="logo-abbr">D</b>
                    <span class="brand-title"><b>Drora</b></span>
                </a>
            </div>
            <div class="nav-control">
                <div class="hamburger">
                    <span class="toggle-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 32 32">
                        <path d="M0 0h32v32H0z" fill="none" />
                        <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h22M5 16h22M5 24h22" />
                        </svg>
                    </span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        @include('layouts.include.header')
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        @include('layouts.include.sidebar')
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">


            <!-- row -->

            <div class="container-fluid">
                @isset($slot)
                    {{ $slot }}
                @endisset
                @yield('content')
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
        
        
        <!--**********************************
            Footer start
        ***********************************-->
        <div class="footer">
            <div class="copyright">
                <p><a href="templatespoint.net">Kedai thaitea</a></p>
            </div>
        </div>
        <!--**********************************
            Footer end
        ***********************************-->


    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->

    <!--**********************************
        Scripts
    ***********************************-->
    

    <script src="{{ asset('assets/plugins/common/common.min.js') }}"></script>

    <script>
        window.toastr = window.toastr || {};
        ['clear', 'success', 'error', 'info', 'warning'].forEach(function (method) {
            window.toastr[method] = function () {};
        });
    </script>

    <script src="{{ asset('assets/js/custom.min.js') }}"></script>
    <script src="{{ asset('assets/js/settings.js') }}"></script>
    <script src="{{ asset('assets/js/quixnav.js') }}"></script>


    <!-- MorrisJS -->
    <script src="{{ asset('assets/plugins/raphael/raphael.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/morris/morris.min.js') }}"></script>
    <!-- Owl carousel -->
    <script src="{{ asset('assets/plugins/owl.carousel/dist/js/owl.carousel.min.js') }}"></script>
    <!-- Chartist -->
    <script src="{{ asset('assets/plugins/chartist/js/chartist.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js') }}"></script>


    <!-- Init files -->
    <script src="{{ asset('assets/js/dashboard/dashboard-1.js') }}"></script>

    <!-- Datamap -->
    <script src="{{ asset('assets/plugins/d3v3/index.js') }}"></script>
    <script src="{{ asset('assets/plugins/topojson/topojson.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datamaps/datamaps.world.min.js') }}"></script>
    
    <!-- Switchery -->
    <script src="{{ asset('assets/plugins/innoto-switchery/dist/switchery.min.js') }}"></script>
    <!-- Switchery init -->
    <script src="{{ asset('assets/js/plugins-init/switchery-init.js') }}"></script>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.25/dist/sweetalert2.all.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/qz-tray@2/qz-tray.js"></script>
    


    



    
    @livewireScripts
{{-- toastr script --}}

<script>
document.addEventListener('livewire:init', () => {

    Livewire.on('toast', (event) => {

        toastr[event.type](event.message, event.title ?? '');

    });

});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const mainWrapper = document.getElementById('main-wrapper');
        const menu = window.jQuery ? window.jQuery('#menu') : null;

        if (mainWrapper) {
            mainWrapper.classList.add('show');
        }

        if (menu && menu.length && typeof menu.metisMenu === 'function') {
            menu.metisMenu();
        }
    });
</script>

<script>
    window.addEventListener('load', function () {
        if (window.toastr) {
            window.toastr.clear();
        }

        document.querySelectorAll('.toast, .toast-container, .toast-item, .toast-info, .toast-success').forEach(function (el) {
            el.remove();
        });
    });

    (function () {
        const hamburger = document.querySelector('.hamburger');
        const mobileQuery = window.matchMedia('(max-width: 767.98px)');

        if (!hamburger) {
            return;
        }

        const updateHamburgerState = function (event) {
            hamburger.classList.toggle('is-active', event.matches);
        };

        updateHamburgerState(mobileQuery);
        window.addEventListener('load', function () {
            updateHamburgerState(mobileQuery);
        });
        mobileQuery.addEventListener('change', updateHamburgerState);
    })();

    document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.form-delete').forEach(function(form) {

            form.addEventListener('submit', function(e) {
                e.preventDefault();

                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });
            });

        });

    });
</script>

@stack('scripts')
</body>

</html>