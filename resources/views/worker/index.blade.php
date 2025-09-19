@extends('app')

@section('title')
   人材情報一覧画面
@endsection

@section('content')
    <h1>人材情報一覧画面</h1>
    <a href="{{route("home")}}" class="btn btn-danger">戻る</a>
    <a href="{{route("worker_create")}}" class="btn btn-primary">人材情報新規登録</a>

    <table class="table table-bordered">
        <tr>
            <th>氏名</th>
            <th>メールアドレス</th>
            <th></th>
            <th></th>
        </tr>
        @foreach ($workers as $worker)
        <tr>
            <td>{{ $worker->name}}</td>
            <td>{{ $worker->place}}</td>
            <td>{{ $worker->date}}</td>
            <td><a href="{{route("worker_edit",$worker->id)}}" class="btn btn-success">編集</a></td>
            <td>
                <form action="{{route("worker_destroy",$worker->id)}}" method="post">
                    @csrf
                    <input class="btn btn-danger" type="submit" value="削除" onclick="return confirm('削除してもよろしいですか？')">
                </form>
            </td>
        </tr>
            
        @endforeach
    </table>
@endsection