@extends('frontend::components.layouts.master')

@section('content')
<div id="app">
    <!-- You can use Vue components here -->
    <v-carousal :banners='@json($carousal)'></v-carousal>
    
    <!-- Or mix Blade and Vue -->
    <div class="container">
        <h1>Welcome to {{ config('app.name') }}</h1>
        
        <!-- Vue component -->
        <hello-vue></hello-vue>
        
        <!-- Regular Blade content -->
        <div class="row">
            @foreach($carousal as $banner)
                <div class="col-md-4">
                    <div class="card">
                        <img src="{{ $banner->image }}" class="card-img-top" alt="{{ $banner->title }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $banner->title }}</h5>
                            <p class="card-text">{{ $banner->text }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
