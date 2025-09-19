@extends('app')

@section('title')
   派遣情報一覧画面
@endsection

@section('content')
    <h1>派遣情報一覧画面</h1>
    <a href="{{route("home")}}" class="btn btn-danger">戻る</a>
    <a href="{{route("dispatch_create")}}" class="btn btn-primary">派遣情報新規登録</a>

    <table class="table table-bordered">
        <tr>
            <th>イベント名</th>
            <th>人材の氏名</th>
            <th></th>
            <th></th>
        </tr>
        @foreach ($dispatches as $dispatch)
        <tr>
            <td>{{ $dispatch->event->name}}</td>
            <td><a href="{{route("dispatch_edit",$dispatch->id)}}" class="btn btn-success">編集</a></td>
            <td>
                <form action="{{route("dispatch_destroy",$dispatch->id)}}" method="post">
                    @csrf
                    <input class="btn btn-danger" type="submit" value="削除" onclick="return confirm('削除してもよろしいですか？')">
                </form>
            </td>
        </tr>
            
        @endforeach
    </table>
@endsection