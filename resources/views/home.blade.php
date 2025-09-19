@extends('app')

@section('title')
   メニュー画面
@endsection

@section('content')
    <h1>メニュー画面</h1>
    <a href="{{route("logout")}}" class="btn btn-danger">ログアウト</a>
    <a href="{{route("event_index")}}" class="btn btn-primary">イベント情報管理</a>
    <a href="{{route("worker_index")}}" class="btn btn-success">人材管理</a>
    <a href="{{route("dispatch_index")}}" class="btn btn-danger">派遣情報管理</a>
@endsection