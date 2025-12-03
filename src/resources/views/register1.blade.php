@extends('layouts.app1')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register1.css')}}">
@endsection

@section('content')
<div class="register-box">
    <h2 class="register-box__title">PiGLy</h2>
    <div class="register-box__subtitle1">新規会員登録</div>
    <div class="register-box__subtitle2">STEP1 アカウント情報の登録</div>
    <form class="register-box__form" action="/register/step2" method="post">
        @csrf
        <div class="register-box__form-group">
            <label for="name" class="register-box__label">名前</label><br/>
            <input type="text" name="name" id="name" class="register-box__input" placeholder="名前を入力">
            @error('name')
            {{ $message }}
            @enderror
        </div>
        <div class="register-box__form-group">
            <label for="email" class="register-box__label">メールアドレス</label><br/>
            <input type="email" name="email" id="email" class="register-box__input" placeholder="メールアドレスを入力">
            @error('email')
            {{ $message }}
            @enderror
        </div>
        <div class="register-box__form-group">
            <label for="password" class="register-box__label">パスワード</label><br/>
            <input type="password" name="password" id="password" class="register-box__input" placeholder="パスワードを入力">
            @error('password')
            {{ $message }}
            @enderror
        </div>
        <button type="submit" class="register-box__button">次に進む</button>
        <a class="register-box__login-link" href="/login">ログインはこちら</a>
    </form>
@endsection