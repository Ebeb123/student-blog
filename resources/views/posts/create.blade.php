@extends('layouts.app')
@section('content')
    <h1>Create a New Post</h1>
    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Title">< br>
        <textarea name="body" placeholder="Content"></textarea>< br>
        <button type="submit">Submit Post</button>
    </form>
    
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
@endsection