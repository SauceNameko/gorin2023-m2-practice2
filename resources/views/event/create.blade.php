@extends('app')

@section('title')
    イベント新規登録画面
@endsection

@section('content')
    <h1>イベント新規登録画面</h1>
    <a href="{{route("event_index")}}" class="btn btn-danger">戻る</a>
    <form action="{{route("event_store")}}" method="post">
        @csrf
        <div>
            <label for="">name</label>
            <input type="text" name="name" id="">
        </div>
         <div>
            <label for="">place</label>
            <input type="text" name="place" id="">
        </div>
                 <div>
            <label for="">date</label>
            <input type="date" name="date" id="">
        </div>
        <input type="submit" value="登録" class="btn btn-primary">
        @if (session("message"))
            <div class="alert alert-primary">{{ session("message") }}</div>
        @endif

        @if ($errors->first())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
    </form>
@endsection