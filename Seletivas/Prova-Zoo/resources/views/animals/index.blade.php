<!doctype html >
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('storage/css/style.css')}}">
    <link rel="stylesheet" href="{{asset('storage/css/bootstrap.min.css')}}">
    <script src="{{asset('storage/js/bootstrap.min.js')}}" defer></script>
</head>
<body>
<header class="d-flex align-items-center justify-content-around w-100">
    <h1>Lista de animais</h1>
    <form action="{{route('logout')}}" method="post">
        @csrf
        <button type="submit" class="btn btn-danger">Sair</button>
    </form>
    <a href="{{route('animals.create')}}">
        <button class="btn btn-primary btn-create">Novo animal</button>
    </a>
    @error('msg')
    {{ $message }}
    @enderror
</header>
<main>
    <table class="table table-bordered border-5 border-black">
        <tr>
            <th>Nome</th>
            <th>Nome Cientifico</th>
            <th>Quantidade de visitas</th>
            <th>Categoria</th>
            <th>Status de operação</th>
            <th>Risco de extinção</th>
            <th>Ações</th>
        </tr>
        <div id="modal" class="">
            <div class="cima">
                <p class="name"></p>
                <p class="scientific"></p>
                <p class="desc"></p>
                <p class="size"></p>
                <p class="weight"></p>
            </div>
            <div class="baixo">
                <div id="carouselExample" class="carousel slide h-auto">
                    <div class="carousel-inner h-100">

                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample"
                            data-bs-slide="prev" data-bs-theme="light">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample"
                            data-bs-slide="next" data-bs-theme="light">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
        @foreach($animals as $animal)

            <tr data-animal-name="{{$animal->name}}">
                <td><a href="{{route('animals.show', $animal)}}">{{$animal->name}}</a></td>
                <td>{{$animal->scientific_name}}</td>
                <td>{{$animal->visits}}</td>
                <td>{{$animal->category->name}}</td>
                <td>{{$animal->status->name}}</td>
                <td class=" {{$animal->extinctionRisk->acronym}} ">{{$animal->extinctionRisk->name}}</td>
                <td>
                    <a href="{{route('animals.edit', $animal)}}">
                        <button type="submit" class="btn btn-dark">Editar</button>
                    </a>
                    <form action="{{route('animals.destroy', $animal)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-dark" onclick="return confirm('Tem certeza que quer excluir?')">Deletar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</main>

</body>
<style>
    .btn-create {
        transition: .5s ease;

        &:hover {
            animation: pulse .3s ease infinite alternate;

        }
    }

    @keyframes pulse {
        from {
            transform: scale(1.0);
        }
        to {
            transform: scale(1.2);
            font-weight: bold;
            box-shadow: 1px 1px 30px #fff;
        }
    }
</style>
<script src="{{asset('storage/js/animals.js')}}"></script>
</html>
