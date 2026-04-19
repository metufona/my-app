@extends('layouts.root')

@section('body')

    <div class="px-4 py-5 my-5">
        <h2>Rules</h2>
        <ol>
        @foreach($rules as $rule)
            <li>{{$rule}}</li>
        @endforeach
        </ol>
    </div>
@endsection
