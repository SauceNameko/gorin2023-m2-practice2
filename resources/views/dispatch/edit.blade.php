@extends('app')

@section('title')
    派遣情報更新画面
@endsection

@section('content')
    <h1>派遣情報更新画面</h1>
    <a href="{{route("dispatch_index")}}" class="btn btn-danger">戻る</a>
    <form action="{{route("dispatch_update",$dispatch->id)}}" method="post">
        @csrf
        <div>
            <span>イベント情報</span>
            <select name="event"  id="">
                @foreach ($events as $event)
                    <option value="{{$event->id}}" {{ $dispatch->event_id == $event->id ? "selected":""}}>{{$event->name}}</option>
                @endforeach
            </select>
            </div>
            <div>
            <span>人材情報</span>
            <select name="worker" id="">
                @foreach ($workers as $worker)
                    <option value="{{$worker->id}}" {{ $dispatch->worker_id == $worker->id ? "selected":""}} >{{$worker->name}}</option>
                @endforeach
            </select>
            <div>
            <label for="">承諾フラグ</label>
            <input type="checkbox" name="checkbox" {{$dispatch->flag ? "checked" :""}}  id="">
            </div>
            </div>
                 <div>
            <label for="">memo</label>
            <input type="text" name="memo" id="" value="{{ $dispatch->memo}}">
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