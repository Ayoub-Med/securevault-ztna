@extends('errors.shell')
@section('code', '419')
@section('heading', 'Session expirée')
@section('message', 'Le formulaire est resté ouvert trop longtemps. Rechargez la page et recommencez : rien n\'a été enregistré.')
@section('art')
<svg viewBox="0 0 170 170" fill="none" class="float-slow">
    <circle cx="85" cy="85" r="60" stroke="#fff" stroke-width="9"/>
    <path d="M85 50 v38 l24 16" stroke="#ffcf4a" stroke-width="9" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
@endsection
