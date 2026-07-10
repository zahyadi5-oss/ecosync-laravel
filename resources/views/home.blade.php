@extends('layouts.app')

@section('title', 'Home')

@section('content')

<section class="hero">

    <div class="container">

        <!-- Logo Client -->
        <div class="client-logo">

            <img src="{{ asset('assets/images/client/logo1.png') }}" alt="Logo 1">
            <img src="{{ asset('assets/images/client/logo2.png') }}" alt="Logo 2">
            <img src="{{ asset('assets/images/client/logo3.png') }}" alt="Logo 3">
            <img src="{{ asset('assets/images/client/logo4.png') }}" alt="Logo 4">
            <img src="{{ asset('assets/images/client/logo5.png') }}" alt="Logo 5">
            <img src="{{ asset('assets/images/client/logo6.png') }}" alt="Logo 6">

        </div>

        <!-- Badge -->

        <div class="hero-badge">
            <i class="fa-solid fa-bolt"></i>
            The Next Generation of Energy Efficiency
        </div>

        <!-- Judul -->

        <h1>
            Hybrid Energy for the
            <span>DC Revolution</span>
        </h1>

        <!-- Deskripsi -->

        <p>
            Delivering clean portable energy solutions with Hybrid Solar-Wind
            integration and pure DC ecosystem for maximum efficiency without
            power loss.
        </p>

        <!-- Tombol -->

        <div class="hero-button">

            <a href="{{ route('mobile-power') }}" class="btn btn-primary-custom">
                Explore Mobile Power
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>

            <a href="{{ route('dc-ecosystem') }}" class="btn btn-secondary-custom">
                Explore DC Ecosystem
                <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>

        </div>

    </div>

</section>

@endsection