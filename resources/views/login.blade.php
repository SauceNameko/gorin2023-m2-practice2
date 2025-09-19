@extends('app')

@section('title')
    ログイン画面
@endsection

@section('content')
    <h1>ログイン画面</h1>
    <form action="{{route("check")}}" method="post">
        @csrf
        <div>
            <label for="">Email</label>
            <input type="email" name="email" id="">
        </div>
         <div>
            <label for="">Password</label>
            <input type="password" name="password" id="">
        </div>
        <input type="submit" value="ログイン" class="btn btn-primary">
        @if (session("message"))
            <div class="alert alert-danger">{{ session("message") }}</div>
            
        @endif
    </form>
@endsection