@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')

<div class="thanks__content">
    <div class="thanks__bg-text">
        Thank you
    </div>


    <div class="thanks__heading">
        <h2>お問い合わせありがとうございました</h2>
    </div>

    <div class="form__button-home-wrapper">
        <a href="{{ route('home') }}" class="form__button-home">HOME</a>
    </div>

</div>
    
@endsection