<x-layout>
<h1>Index DB</h1>

 @foreach ($employes as $employe)
        {{-- <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $employe['prenom'] }}</h5>
            </div>
        </div> --}}
        <x-employe-card 
        :prenom="$employe->prenom" 
        :nom="$employe->nom" 
        :service="$employe->service" 
        :salaire="$employe->salaire" 
        />
    @endforeach

</x-layout>
