@extends('layouts.app1')

@section('css')
<link rel="stylesheet" href="{{ asset('css/register2.css')}}">
@endsection

@section('content')
<div class="register-box">
    <h2 class="register-box__title">PiGLy</h2>
    <div class="register-box__subtitle1">新規会員登録</div>
    <div class="register-box__subtitle2">STEP2 体重データの入力</div>
    <form class="register-box__form" action="/login" method="post">
        @csrf
        <div class="register-box__form-group">
            <label for="weight" class="register-box__label">現在の体重</label><br/>
            <input type="text" name="weight" id="weight" class="register-box__input" placeholder="現在の体重を入力"><span> kg</span>
            @error('weight')
            {{ $message }}
            @enderror
        </div>
        <div class="register-box__form-group">
            <label for="target_weight" class="register-box__label">目標の体重</label><br/>
            <input type="text" name="target_weight" id="target_weight" class="register-box__input" placeholder="目標の体重を入力"><span> kg</span>
            @error('target_weight')
            {{ $message }}
            @enderror
        </div>
        <button type="submit" class="register-box__button">アカウント作成</button>
    </form>
@endsection