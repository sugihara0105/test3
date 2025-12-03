@extends('layouts.app1')

@section('css')
<link rel="stylesheet" href="{{ asset('css/login.css')}}">
@endsection

@section('content')
<div class="register-box">
    <h2 class="register-box__title">PiGLy</h2>
    <div class="register-box__subtitle">ログイン</div>
    <form class="register-box__form" action="/weight_logs" method="post">
        @csrf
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
        <button type="submit" class="register-box__button">ログイン</button>
        <a class="register-box__login-link" href="/register/step1">アカウント作成はこちら</a>
    </form>
@endsection