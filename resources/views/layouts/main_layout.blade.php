<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta http-equiv="x-ua-compatible"
          content="ie=edge">

    <title>
        @yield('title', 'إدارة الأجهزة')
    </title>


    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="{{ asset('admin/plugins/fontawesome-free/css/all.min.css') }}">


    <!-- AdminLTE -->
    <link rel="stylesheet"
          href="{{ asset('admin/dist/css/adminlte.min.css') }}">


    <!-- SansPro -->
    <link rel="stylesheet"
          href="{{ asset('admin/fonts/SansPro/SansPro.min.css') }}">


    <!-- Bootstrap RTL -->
    <link rel="stylesheet"
          href="{{ asset('admin/css/bootstrap_rtl-v4.2.1/bootstrap.min.css') }}">


    <!-- Custom RTL -->
    <link rel="stylesheet"
          href="{{ asset('admin/css/bootstrap_rtl-v4.2.1/custom_rtl.css') }}">


    <!-- Custom CSS -->
    <link rel="stylesheet"
          href="{{ asset('admin/css/mycustomstyle.css') }}">


    @yield('styles')

</head>


<body class="hold-transition sidebar-mini">


<div class="wrapper">


    {{-- ========================================================= --}}
    {{-- Navbar --}}
    {{-- ========================================================= --}}

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">


        {{-- Left navbar --}}
        <ul class="navbar-nav">

            <li class="nav-item">

                <a class="nav-link"
                   data-widget="pushmenu"
                   href="#">

                    <i class="fas fa-bars"></i>

                </a>

            </li>


            <li class="nav-item d-none d-sm-inline-block">

                <a href="{{ route('dashboard') }}"
                   class="nav-link">

                    الرئيسية

                </a>

            </li>


            <li class="nav-item d-none d-sm-inline-block">

                <a href="#"
                   class="nav-link">

                    تواصل معنا

                </a>

            </li>

        </ul>



        {{-- Search --}}
        <form class="form-inline ml-3">

            <div class="input-group input-group-sm">

                <input
                    class="form-control form-control-navbar"
                    type="search"
                    placeholder="البحث"
                    aria-label="Search">


                <div class="input-group-append">

                    <button
                        class="btn btn-navbar"
                        type="submit">

                        <i class="fas fa-search"></i>

                    </button>

                </div>

            </div>

        </form>



        {{-- Right navbar --}}
        <ul class="navbar-nav ml-auto">


            {{-- Messages --}}
            <li class="nav-item dropdown">

                <a class="nav-link"
                   href="#">

                    <i class="far fa-comments"></i>

                    <span class="badge badge-danger navbar-badge">
                        0
                    </span>

                </a>

            </li>



            {{-- Notifications --}}
            <li class="nav-item dropdown">

                <a class="nav-link"
                   data-toggle="dropdown"
                   href="#">

                    <i class="far fa-bell"></i>

                    <span class="badge badge-warning navbar-badge">
                        0
                    </span>

                </a>

            </li>



            {{-- Control Sidebar --}}
            <li class="nav-item">

                <a class="nav-link"
                   data-widget="control-sidebar"
                   data-slide="true"
                   href="#">

                    <i class="fas fa-th-large"></i>

                </a>

            </li>

        </ul>

    </nav>



    {{-- ========================================================= --}}
    {{-- Sidebar --}}
    {{-- ========================================================= --}}

    <aside class="main-sidebar sidebar-dark-primary elevation-4">


        {{-- Logo --}}
        <a href="{{ route('dashboard') }}"
           class="brand-link">


            <img
                src="{{ asset('admin/dist/img/AdminLTELogo.png') }}"
                alt="AdminLTE Logo"
                class="brand-image img-circle elevation-3"
                style="opacity:.8">


            <span class="brand-text font-weight-light">

                إدارة مخزون الأجهزة

            </span>

        </a>



        <div class="sidebar">


            {{-- User --}}
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">

                <div class="image">

                    <img
                        src="{{ asset('admin/dist/img/user2-160x160.jpg') }}"
                        class="img-circle elevation-2"
                        alt="User Image">

                </div>


                <div class="info">

                    <a href="#"
                       class="d-block">

                        {{ auth()->user()->fname . ' '. auth()->user()->tname  }}

                    </a>

                </div>

            </div>



            {{-- ================================================= --}}
            {{-- Sidebar Menu --}}
            {{-- ================================================= --}}

            <nav class="mt-2">

                <ul
                    class="nav nav-pills nav-sidebar flex-column"
                    data-widget="treeview"
                    role="menu"
                    data-accordion="false">



                    {{-- ================================================= --}}
                    {{-- الرئيسية --}}
                    {{-- ================================================= --}}

                    @can('dashboard.view')

                        <li class="nav-item">

                            <a href="{{ route('dashboard') }}"
                               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-tachometer-alt"></i>

                                <p>
                                    الرئيسية
                                </p>

                            </a>

                        </li>

                    @endcan



                    {{-- ================================================= --}}
                    {{-- المستخدمين --}}
                    {{-- ================================================= --}}

                    @can('users.index')

                        <li class="nav-item">

                            <a href="{{ route('users.index') }}"
                               class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-users"></i>

                                <p>
                                    المستخدمين
                                </p>

                            </a>

                        </li>

                    @endcan



                    {{-- ================================================= --}}
                    {{-- المستودعات --}}
                    {{-- ================================================= --}}

                    @can('warehouses.index')

                        <li class="nav-item">

                            <a href="{{ route('warehouses.index') }}"
                               class="nav-link {{ request()->routeIs('warehouses.*') ? 'active' : '' }}">

                                <i class="nav-icon fas fa-store"></i>

                                <p>
                                    المخازن
                                </p>

                            </a>

                        </li>

                    @endcan



                    {{-- ================================================= --}}
                    {{-- الأجهزة --}}
                    {{-- ================================================= --}}

                    @canany([
                        'devices.types.index',
                        'devices.brands.index',
                        'devices.models.index',
                        'devices.index',
                        'device-orders.index'
                    ])

                        <li class="nav-item has-treeview

                            {{ request()->routeIs(
                                'device_types.*',
                                'device_brands.*',
                                'device_models.*',
                                'devices.*',
                                'device-orders.*'
                            ) ? 'menu-open' : '' }}">


                            <a href="#"
                               class="nav-link

                               {{ request()->routeIs(
                                    'device_types.*',
                                    'device_brands.*',
                                    'device_models.*',
                                    'devices.*',
                                    'device-orders.*'
                               ) ? 'active' : '' }}">


                                <i class="nav-icon fas fa-laptop"></i>


                                <p>

                                    الأجهزة

                                    <i class="right fas fa-angle-left"></i>

                                </p>


                            </a>



                            <ul class="nav nav-treeview">


                                {{-- أنواع الأجهزة --}}
                                @can('devices.types.index')

                                    <li class="nav-item">

                                        <a href="{{ route('device_types.index') }}"
                                           class="nav-link {{ request()->routeIs('device_types.*') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                أنواع الأجهزة
                                            </p>

                                        </a>

                                    </li>

                                @endcan



                                {{-- طرازات الأجهزة --}}
                                @can('devices.brands.index')

                                    <li class="nav-item">

                                        <a href="{{ route('device_brands.index') }}"
                                           class="nav-link {{ request()->routeIs('device_brands.*') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                طرازات الأجهزة
                                            </p>

                                        </a>

                                    </li>

                                @endcan



                                {{-- موديلات الأجهزة --}}
                                @can('devices.models.index')

                                    <li class="nav-item">

                                        <a href="{{ route('device_models.index') }}"
                                           class="nav-link {{ request()->routeIs('device_models.*') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                موديلات الأجهزة
                                            </p>

                                        </a>

                                    </li>

                                @endcan



                                {{-- الأجهزة --}}
                                @can('devices.index')

                                    <li class="nav-item">

                                        <a href="{{ route('devices.index') }}"
                                           class="nav-link {{ request()->routeIs('devices.*') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                الأجهزة
                                            </p>

                                        </a>

                                    </li>

                                @endcan



                                {{-- طلبات الأجهزة --}}
                                @can('device-orders.index')

                                    <li class="nav-item">

                                        <a href="{{ route('device-orders.index') }}"
                                           class="nav-link {{ request()->routeIs('device-orders.*') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                طلبات الأجهزة
                                            </p>

                                        </a>

                                    </li>

                                @endcan


                            </ul>

                        </li>

                    @endcanany



                    {{-- ================================================= --}}
                    {{-- الاستمارات --}}
                    {{-- ================================================= --}}

                    @canany([
                        'custody_forms.index',
                        'device_return_forms.index'
                    ])

                        <li class="nav-item has-treeview

                            {{ request()->routeIs(
                                'custody_forms.*',
                                'device_return_forms.*'
                            ) ? 'menu-open' : '' }}">


                            <a href="#"
                               class="nav-link

                               {{ request()->routeIs(
                                    'custody_forms.*',
                                    'device_return_forms.*'
                               ) ? 'active' : '' }}">


                                <i class="nav-icon fas fa-file-alt"></i>


                                <p>

                                    الاستمارات

                                    <i class="right fas fa-angle-left"></i>

                                </p>


                            </a>



                            <ul class="nav nav-treeview">


                                {{-- استمارة عهدة --}}
                                @can('custody_forms.index')

                                    <li class="nav-item">

                                        <a href="{{ route('custody_forms.index') }}"
                                           class="nav-link {{ request()->routeIs('custody_forms.*') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                استمارة عهدة
                                            </p>

                                        </a>

                                    </li>

                                @endcan



                                {{-- إرجاع العهدة --}}
                                @can('device_return_forms.index')

                                    <li class="nav-item">

                                        <a href="{{ route('device_return_forms.index') }}"
                                           class="nav-link {{ request()->routeIs('device_return_forms.*') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                استمارة إرجاع عهدة
                                            </p>

                                        </a>

                                    </li>

                                @endcan


                            </ul>

                        </li>

                    @endcanany



                    {{-- ================================================= --}}
                    {{-- إدارة الصلاحيات --}}
                    {{-- ================================================= --}}

                    @canany([
                        'roles.index',
                        'roles.assign_role'
                    ])

                        <li class="nav-item has-treeview

                            {{ request()->routeIs('roles.*') ? 'menu-open' : '' }}">


                            <a href="#"
                               class="nav-link

                               {{ request()->routeIs('roles.*') ? 'active' : '' }}">


                                <i class="nav-icon fas fa-user-shield"></i>


                                <p>

                                    إدارة الصلاحيات

                                    <i class="right fas fa-angle-left"></i>

                                </p>


                            </a>



                            <ul class="nav nav-treeview">


                                {{-- الأدوار --}}
                                @can('roles.index')

                                    <li class="nav-item">

                                        <a href="{{ route('roles.index') }}"
                                           class="nav-link {{ request()->routeIs('roles.index') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                الأدوار
                                            </p>

                                        </a>

                                    </li>

                                @endcan



                                {{-- تعيين الأدوار --}}
                                @can('roles.assign_role')

                                    <li class="nav-item">

                                        <a href="{{ route('roles.assign_role') }}"
                                           class="nav-link {{ request()->routeIs('roles.assign_role') ? 'active' : '' }}">

                                            <i class="far fa-circle nav-icon"></i>

                                            <p>
                                                تعيين الأدوار للمستخدمين
                                            </p>

                                        </a>

                                    </li>

                                @endcan


                            </ul>

                        </li>

                    @endcanany



                    {{-- ================================================= --}}
                    {{-- تسجيل الخروج --}}
                    {{-- ================================================= --}}

                    <li class="nav-item">

                        <a href="#"
                           class="nav-link"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">


                            <i class="nav-icon fas fa-sign-out-alt text-danger"></i>


                            <p>
                                تسجيل الخروج
                            </p>


                        </a>


                        <form
                            id="logout-form"
                            action="{{ route('logout') }}"
                            method="POST"
                            class="d-none">

                            @csrf

                        </form>

                    </li>


                </ul>

            </nav>

        </div>

    </aside>



    {{-- ========================================================= --}}
    {{-- Content Wrapper --}}
    {{-- ========================================================= --}}

    <div class="content-wrapper">


        {{-- Breadcrumb --}}
        @yield('breadcrumb')


        {{-- Content --}}
        <div class="content">

            <div class="container-fluid">

                <div class="row">

                    @yield('content')

                </div>

            </div>

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- Control Sidebar --}}
    {{-- ========================================================= --}}

    <aside class="control-sidebar control-sidebar-dark">

        <div class="p-3">

            <h5>
                Title
            </h5>

            <p>
                Sidebar content
            </p>

        </div>

    </aside>



    {{-- ========================================================= --}}
    {{-- Footer --}}
    {{-- ========================================================= --}}

    <footer class="main-footer text-center">


        <div class="float-right d-none d-sm-inline">

            نظام إدارة الورشة

        </div>


        <strong>

            &copy; 2026 - {{ now()->format('Y') }}

            <a href="https://nizwa.moe.gov">

                وزارة التعليم - المديرية العامة للتعليم لمحافظة الداخلية

            </a>

            . جميع الحقوق محفوظة.

        </strong>


    </footer>


</div>


{{-- ========================================================= --}}
{{-- Scripts --}}
{{-- ========================================================= --}}

@yield('scripts')


<script src="{{ asset('admin/plugins/jquery/jquery.min.js') }}"></script>

<script src="{{ asset('admin/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('admin/dist/js/adminlte.min.js') }}"></script>


@stack('scripts')


</body>

</html>
