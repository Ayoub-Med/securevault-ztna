@extends('errors.shell')
@section('code', '403')
@section('heading', 'Accès refusé')
@section('message', 'Votre rôle ne permet pas d\'ouvrir cette page ou ce document. Cette tentative a été enregistrée dans le journal d\'audit.')
@section('art')
<svg viewBox="0 0 170 170" fill="none">
    <circle class="denied-ring" cx="85" cy="85" r="70" stroke="#ff6b57" stroke-width="4"/>
    <g class="shield-shake">
        <path d="M85 22 l50 20 v36 c0 33 -22 56 -50 68 c-28 -12 -50 -35 -50 -68 v-36 z" fill="#2a2563" stroke="#fff" stroke-width="5" stroke-linejoin="round"/>
        <path d="M67 66 l36 36 M103 66 l-36 36" stroke="#ff6b57" stroke-width="10" stroke-linecap="round"/>
    </g>
</svg>
@endsection
