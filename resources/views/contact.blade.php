@extends('layout.applayout')

@section('index')
    <!-- Page content-->
    <section class="py-5">
        <div class="container px-5">
            @if(session('contact_data'))
                @include('partials.contactConfirmation')
            @else
                @include('partials.contactForm')
            @endif
        </div>
    </section>
@endsection
