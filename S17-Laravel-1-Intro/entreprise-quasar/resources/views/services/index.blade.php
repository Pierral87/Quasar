<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"> 
    <title>Document</title>
</head>
<body>
    


<h1>C'est l'index Service</h1>

<ul>
@foreach($services as $service)

{{-- @dump($service) --}}

<li>
<strong> {{$service["nom"]}} </strong>

<a href="{{ route('services.show', ['id' => $service['id']]) }}">
Voir la fiche service
</a>

</li>

@endforeach
</ul>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>