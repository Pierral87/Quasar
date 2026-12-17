<x-layout>
<h1>Coucou exo blade</h1>

{{-- - Exercice 1
Afficher la variable --}}
<h1> {{$entreprise}} </h1>

{{-- - Exercice 2
Afficher le nombre d'employés. --}}
<h2>Nombre d'employés : {{count($employes)}} </h2>

{{-- - Exercice 3
Afficher tous les prénoms. --}}
{{-- - Exercice 4
Afficher :
Nom - Prénom
pour chaque employé. --}}
@foreach($employes as $employe)
{{ $employe["prenom"] . " - " . $employe ["nom"]}} 
@endforeach

{{-- - Exercice 5
Afficher uniquement les employés du service Informatique. --}}
<h3>Employés du service informatique : </h3>
@foreach($employes as $employe)
@if($employe["service"] == "informatique")
 {{ $employe["prenom"]}}
@endif
@endforeach


{{-- - Exercice 6
Afficher les salaires supérieurs à 2500 € en vert. --}}
@foreach($employes as $employe)
@if($employe["salaire"] > 2500)
<h3> {{ $employe["prenom"]}}</h3>
<p class="text-success">
 {{ $employe["salaire"]}}
</p>
@endif
@endforeach


{{-- - Exercice 7
Afficher les employés hommes en bleu et les femmes en rose. --}}
@foreach($employes as $employe)
@if($employe["sexe"] == "m")
<span class="text-primary"> {{ $employe["prenom"]}} </span>
@else
<span class="text-danger"> {{ $employe["prenom"]}} </span>
@endif
@endforeach

{{-- - Exercice 8
Afficher un badge Bootstrap selon le service. --}}
@foreach($employes as $employe)
<h3> {{ $employe["prenom"]}}
@if($employe['service'] == 'direction')
    <span class="badge text-bg-primary">Direction</span>
@elseif($employe['service'] == 'informatique')
    <span class="badge text-bg-danger">Informatique</span>
@elseif($employe['service'] == 'comptabilite')
    <span class="badge text-bg-success">Comptabilite</span>
@else
    <span class="badge text-bg-secondary">{{ ucfirst($employe['service']) }}</span>
@endif
</h3> 
@endforeach




</x-layout>
