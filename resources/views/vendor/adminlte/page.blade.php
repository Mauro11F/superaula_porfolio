@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')

@section('adminlte_css')
    @stack('css')
    @yield('css')
@stop

@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('body')
    <div class="wrapper">

        {{-- Preloader Animation (fullscreen mode) --}}
        @if($preloaderHelper->isPreloaderEnabled())
            @include('adminlte::partials.common.preloader')
        @endif

        {{-- Top Navbar --}}
        @if($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.navbar.navbar-layout-topnav')
        @else
            @include('adminlte::partials.navbar.navbar')
        @endif

        {{-- Left Main Sidebar --}}
        @if(!$layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.sidebar.left-sidebar')
        @endif

        {{-- Content Wrapper --}}
        @empty($iFrameEnabled)
            @include('adminlte::partials.cwrapper.cwrapper-default')
        @else
            @include('adminlte::partials.cwrapper.cwrapper-iframe')
        @endempty

        {{-- Footer --}}
        @hasSection('footer')
            @include('adminlte::partials.footer.footer')
        @endif

        {{-- Right Control Sidebar --}}
        @if($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.sidebar.right-sidebar')
        @endif

    </div>
@stop

@section('adminlte_js')
    @stack('js')
    @yield('js')

    <style>
        /* Toasts personalizados de SweetAlert2 */
        .colored-toast.swal2-icon-success {
            background-color: #198754 !important;
            /* background-color: #a5dc86 !important; */
        }
        .colored-toast.swal2-icon-error {
            background-color: #dc3545 !important;
            /* background-color: #f27474 !important; */
        }
        .colored-toast.swal2-icon-warning {
            background-color: #ffc107 !important;
            /* background-color: #f8bb86 !important; */
        }
        .colored-toast.swal2-icon-info {
            background-color: #0dcaf0 !important;
            /* background-color: #3fc3ee !important; */
        }
        .colored-toast.swal2-icon-question {
            background-color: #6c757d !important;
            /* background-color: #87adbd !important; */
        }
        .colored-toast .swal2-title,
        .colored-toast .swal2-close,
        .colored-toast .swal2-html-container
        {
            color: white;
        }

    </style>

    @if (($message = Session::get('message')) && ($type = Session::get('type')))
        <script>
            Swal.fire({
                toast: true,
                position: 'top-end',
                iconColor: 'white',
                padding: '0.5rem 0.75rem',
                customClass: {
                    popup: 'colored-toast',
                },
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                icon: '{{ $type }}',
                title: '{{ $message }}',
                showCloseButton: true,
            });
        </script>
    @endif
@stop
