<x-layout>

    <x-alert>
        Bienvenue sur notre site !
    </x-alert>
    {{-- @dump($employes) --}}

    @foreach ($employes as $employe)
        {{-- <div class="card mb-3">
            <div class="card-body">
                <h5>{{ $employe['prenom'] }}</h5>
            </div>
        </div> --}}
        <x-employe-card :prenom="$employe['prenom']" :nom="$employe['nom']" :service="$employe['service']" :salaire="$employe['salaire']" />

        <form action="{{ route('employes.destroy', $employe) }}" method="POST" class="d-inline">

            @csrf

            @method('DELETE')

            <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet employé ?')">
                Supprimer
            </button>

        </form>
    @endforeach

</x-layout>
