@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <h1>Contact Us</h1>

    <form action="/contact" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Enter name">
        <button type="submit">Submit</button>
    </form>
@endsection