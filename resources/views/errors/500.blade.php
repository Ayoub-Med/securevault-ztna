@extends('errors.shell')
@section('code', '500')
@section('heading', 'Un incident est survenu')
@section('message', 'Ce n\'est pas de votre faute. L\'erreur a été notée : réessayez dans un instant.')
@section('art')
<svg viewBox="0 0 170 170" fill="none" class="float-slow">
    <path d="M85 20 l70 124 h-140 z" stroke="#fff" stroke-width="9" stroke-linejoin="round"/>
    <path d="M85 66 v34" stroke="#ffcf4a" stroke-width="10" stroke-linecap="round"/>
    <circle cx="85" cy="122" r="6" fill="#ffcf4a"/>
</svg>
@endsection
