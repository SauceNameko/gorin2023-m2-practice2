@extends('app')

@section('title')
    派遣情報新規登録画面
@endsection

@section('content')
    <h1>派遣情報新規登録画面</h1>
    <a href="{{route("dispatch_index")}}" class="btn btn-danger">戻る</a>
    <form action="{{route("dispatch_store")}}" method="post">
        @csrf
        <div>
            <span>イベント情報</span>
            <select name="event"  id="">
                @foreach ($events as $event)
                    <option value="{{$event->id}}">{{$event->name}}</option>
                @endforeach
            </select>
            </div>
            <div>
            <span>人材情報</span>
            <select name="workers[]" multiple id="">
                @foreach ($workers as $worker)
                    <option value="{{$worker->id}}">{{$worker->name}}</option>
                @endforeach
            </select>
            </div>
                 <div>
            <label for="">memo</label>
            <input type="text" name="memo" id="">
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