
@extends('layouts.profile')
@section('body')
    <div class="px-4 py-5 my-5">
        <h2>Profile page</h2>

            <x-custom-input label="Name" placeholder="Enter your name" value="{{$name}}"></x-custom-input>
            <x-custom-input type="email" label="Email" placeholder="Enter your email" value="{{$email}}"></x-custom-input>
        <a href="/" type="submit" class="btn btn-primary">Back</a>
    </div>
@endsection
