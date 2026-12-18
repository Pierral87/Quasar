{{-- @dd($services) --}}

@foreach($services as $service)

    <h2>Service : {{$service->nom}} </h2>
    <h3>Responsable : {{$service->responsable}} </h3>
    <hr>

@endforeach