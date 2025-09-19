@extends('app')

@section('title')
    人材情報編集登録画面
@endsection

@section('content')
    <h1>人材情報編集登録画面</h1>
    <a href="{{route("worker_index")}}" class="btn btn-danger">戻る</a>
    <form action="{{route("worker_update",$worker->id)}}" method="post">
        @csrf
        <div>
            <label for="">氏名</label>
            <input type="text" name="name" id="" value="{{$worker->name}}">
        </div>
         <div>
            <label for="">メールアドレス</label>
            <input type="email" name="email" id="" value="{{$worker->email}}">
        </div>
                 <div>
            <label for="">メモ</label>
            <input type="text" name="memo" id="" value="{{$worker->memo}}">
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