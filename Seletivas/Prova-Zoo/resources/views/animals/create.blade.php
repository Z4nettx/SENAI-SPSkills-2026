<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Create Animal</title>
    <link rel="stylesheet" href="{{asset('storage/css/bootstrap.min.css')}}">
</head>
<body>
@error('msg')
{{ $message }}
@enderror
@if ($errors->any())
    @foreach($errors->all() as $error)
        {{$error}}
    @endforeach
@endif
<h1></h1>
<form action="{{route('animals.store')}}" method="post" enctype="multipart/form-data" class="col-6 ms-5">
    @csrf
    <label class="form-text" for="name">Nome</label>
    <input type="text" id="name" name="name" class="form-control">
    <label class="form-text" for="scientific_name">Nome cientifico</label>
    <input type="text" id="scientific_name" name="scientific_name" class="form-control">
    <label class="form-text" for="description">Descrição</label>
    <textarea name="description" id="description" cols="30" rows="10" class="form-control"></textarea>
    <label class="form-text" for="size">Tamanho</label>
    <input type="number" min="0.01" max="9999.99" step="0.01" id="size" name="size" class="form-control">
    <label class="form-text" for="weight">Peso</label>
    <input type="number" min="0.01" max="9999.99" step="any" id="weight" name="weight" class="form-control">
    <label class="form-text" for="feed_class_id">Classificação alimentar</label>
    <select name="feed_class_id" id="feed_class_id" class="form-select">
        <option value="" selected disabled>Selecione uma opção</option>
        @foreach($feedClasses as $feedClass)
            <option value="{{$feedClass->id}}">{{$feedClass->name}}</option>
        @endforeach
    </select>
    <label class="form-text" for="extinction_risk_id">Risco de extinção</label>
    <select name="extinction_risk_id" id="extinction_risk_id" class="form-select">
        <option value="" selected disabled>Selecione uma opção</option>
        @foreach($extinction_risks as $extinction_risk)
            <option value="{{$extinction_risk->id}}">{{$extinction_risk->name}}</option>
        @endforeach
    </select>
    <label class="form-text" for="status_id">Status atual de operação</label>
    <select name="status_id" id="status_id" class="form-select">
        <option value="" selected disabled>Selecione uma opção</option>
        @foreach($status as $stats)
            <option value="{{$stats->id}}">{{$stats->name}}</option>
        @endforeach
    </select>
    <label class="form-text" for="category_id">Categoria</label>
    <select name="category_id" id="category_id" class="form-select">
        <option value="" selected disabled>Selecione uma opção</option>
        @foreach($categories as $category)
            <option value="{{$category->id}}">{{$category->name}}</option>
        @endforeach
    </select>
    <label class="form-text" for="images">Imagens</label>
    <input type="file" id="images" name="images[]" class="form-control" multiple>
    <button type="submit" class="btn btn-primary">Enviar</button>
</form>
</body>
</html>
