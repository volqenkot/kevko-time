@extends('layouts.portal')

@section('title', 'Kein Profil — '.config('app.name'))
@section('header-title', 'Hinweis')

@section('content')
    <div class="rounded-xl border border-amber-900/50 bg-amber-950/30 p-6 text-sm text-amber-100/90">
        <p class="font-medium">Kein Mitarbeiterprofil verknüpft</p>
        <p class="mt-2 text-amber-200/80">
            Ihr Benutzerkonto ist keinem Mitarbeiter-Datensatz zugeordnet. Bitte wenden Sie sich an die Administration.
        </p>
    </div>
@endsection
