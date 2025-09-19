@extends('app')

@section('title')
    イベント編集登録画面
@endsection

@section('content')
    <h1>イベント編集登録画面</h1>
    <a href="{{route("event_index")}}" class="btn btn-danger">戻る</a>
    <form action="{{route("event_update",$event->id)}}" method="post">
        @csrf
        <div>
            <label for="">name</label>
            <input type="text" name="name" id="" value="{{$event->name}}">
        </div>
         <div>
            <label for="">place</label>
            <input type="text" name="place" id="" value="{{$event->place}}">
        </div>
                 <div>
            <label for="">date</label>
            <input type="date" name="date" id="" value="{{$event->date}}">
        </div>
        <input type="submit" value="保存" class="btn btn-success">
        @if (session("message"))
            <div class="alert alert-primary">{{ session("message") }}</div>
        @endif

        @if ($errors->first())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
    </form>
@endsection