@extends('app')

@section('title')
    人材情報新規登録画面
@endsection

@section('content')
    <h1>人材情報新規登録画面</h1>
    <a href="{{route("worker_index")}}" class="btn btn-danger">戻る</a>
    <form action="{{route("worker_store")}}" method="post">
        @csrf
        <div>
            <label for="">氏名</label>
            <input type="text" name="name" id="">
        </div>
         <div>
            <label for="">メールアドレス</label>
            <input type="email" name="email" id="">
        </div>
                 <div>
            <label for="">パスワード</label>
            <input type="password" name="password" id="">
        </div>
                 <div>
            <label for="">メモ</label>
            <input type="memo" name="memo" id="">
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