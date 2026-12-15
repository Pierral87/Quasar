@extends('layouts.app')

@section('title')
Accueil 
@endsection


@section('content')
<h1> {{$titre}} </h1>
<h1> {!! $titre !!} </h1>

<h2> {{$entreprise . 2000}} </h2>

{{-- Ceci est un commentaire blade --}}

<!-- Commentaire HTML -->

{{-- Les if en blade --}}
@if($admin)
<p>Tu es un administrateur</p>
@else 
<p>Tu es un simple user</p>
@endif

@if($age>=18)
<p>Majeur</p>
@elseif($age >= 16)
<p>Pas majeur mais presque</p>
@else 
<p>Petit mineur</p>
@endif

@unless($admin) 
<p>Je suis dans le unless</p>
@endunless


{{-- @foreach($employes as $employe)
<p>
{{$employe["prenom"]}}
</p>
@endforeach --}}

@forelse($employes as $employe)
<p>
{{$employe["prenom"]}}
</p>
@empty
<p>Aucun employé</p>
@endforelse

@for($i = 0; $i < 5; $i++)
    <p>Le compteur est à : {{$i}} </p>
@endfor

@while($tentative > 0)
<p>Il vous reste {{$tentative}} tentatives </p>
<?php  $tentative--; ?>
@endwhile

{{route('employes.index')}}
{{date('d/m/Y')}}
{{strtoupper($titre)}}

@php 
$var = "une var";
@endphp

{{-- Plein d'autres directives utiles --}}
@isset($age)
La variable $age existe 
@endisset 

{{-- @empty 
@endempty  --}}

@endsection

