@extends('layouts.app')

@section('content')

<h2>Our Courses:</h2>

<ul>
    @foreach ($courses as $c)
  <h5>1. </h5>
        <li>{{ $c->name }}</li>
    @endforeach
</ul>

@endsection
