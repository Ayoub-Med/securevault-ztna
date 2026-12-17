@extends('errors.shell')
@section('code', '404')
@section('heading', 'Cette page n\'existe pas')
@section('message', 'Le lien est peut-être incorrect, ou le document a été supprimé. Revenez à l\'accueil pour retrouver votre chemin.')
@section('art')
<svg viewBox="0 0 170 170" fill="none" class="float-slow">
    <circle cx="75" cy="75" r="44" stroke="#fff" stroke-width="9"/>
    <path d="M108 108 l36 36" stroke="#fff" stroke-width="12" stroke-linecap="round"/>
    <path d="M60 62 q15 -14 30 0 M60 92 q15 -12 30 0" stroke="#ff3d8b" stroke-width="7" stroke-linecap="round"/>
</svg>
@endsection
