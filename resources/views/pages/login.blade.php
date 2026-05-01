
@extends('layouts.profile')
@section('body')
    <div class="px-4 py-5 my-5">
        <form>
            <x-custom-input label="Name" placeholder="Enter your name"></x-custom-input>
            <x-custom-input type="email" label="Email" placeholder="Enter your email"></x-custom-input>
            <x-custom-input type="password" label="Password" placeholder="Enter your password"></x-custom-input>
            <a href="/profile-fake" type="submit" class="btn btn-primary">Submit</a>
        </form>
    </div>
@endsection
