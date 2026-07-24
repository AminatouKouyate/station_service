@extends('adminlte::master')

@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')
@inject('preloaderHelper', 'JeroenNoten\LaravelAdminLte\Helpers\PreloaderHelper')

@section('adminlte_css')
    @vite('resources/css/dashboard.css')
    @stack('css')
    @yield('css')
    <link rel="stylesheet" href="{{ asset('css/page-layout.css') }}">
    <style>.content-wrapper::before { background-image: url('{{ asset("logo-principal.png") }}'); }</style>
@stop

@section('classes_body', $layoutHelper->makeBodyClasses())

@section('body_data', $layoutHelper->makeBodyData())

@section('content_top_nav_right')
@stop

@section('body')
    <div class="wrapper">

        {{-- Animation de préchargement (mode plein écran) --}}
        @if($preloaderHelper->isPreloaderEnabled())
            @include('adminlte::partials.common.preloader')
        @endif

        {{-- Barre de navigation supérieure --}}
        @if($layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.navbar.navbar-layout-topnav')
        @else
            @include('adminlte::partials.navbar.navbar')
        @endif

        {{-- Barre latérale principale gauche --}}
        @if(!$layoutHelper->isLayoutTopnavEnabled())
            @include('adminlte::partials.sidebar.left-sidebar')
        @endif

        {{-- Conteneur de contenu --}}
        @empty($iFrameEnabled)
            @include('adminlte::partials.cwrapper.cwrapper-default')
        @else
            @include('adminlte::partials.cwrapper.cwrapper-iframe')
        @endempty

        {{-- Pied de page --}}
        @hasSection('footer')
            @include('adminlte::partials.footer.footer')
        @endif

        {{-- Barre latérale de contrôle droite --}}
        @if($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.sidebar.right-sidebar')
        @endif

    </div>

    {{-- Modal de suppression global --}}
    @include('components.delete-modal')
@stop

@section('adminlte_js')
    @stack('js')
    @yield('js')

    {{-- Script global pour le modal de suppression --}}
    <script src="{{ asset('js/delete-modal.js') }}"></script>
@stop
