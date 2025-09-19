@extends('app')

@section('title')
   イベント情報一覧画面
@endsection

@section('content')
    <h1>イベント情報一覧画面</h1>
    <a href="{{route("home")}}" class="btn btn-danger">戻る</a>
    <a href="{{route("event_create")}}" class="btn btn-primary">イベント新規登録</a>

    <table class="table table-bordered">
        <tr>
            <th>イベント名</th>
            <th>開催場所</th>
            <th>開催日時</th>
            <th></th>
            <th></th>
        </tr>
        @foreach ($events as $event)
        <tr>
            <td>{{ $event->name}}</td>
            <td>{{ $event->place}}</td>
            <td>{{ $event->date}}</td>
            <td><a href="{{route("event_edit",$event->id)}}" class="btn btn-success">編集</a></td>
            <td>
                <form action="{{route("event_destroy",$event->id)}}" method="post">
                    @csrf
                    <input class="btn btn-danger" type="submit" value="削除" onclick="return confirm('削除してもよろしいですか？')">
                </form>
            </td>
        </tr>
            
        @endforeach
    </table>
@endsection