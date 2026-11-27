@extends('default')

@section('contenu')
    <h1>Modifier produit</h1>

    <form action="/update" method="POST">

        @csrf
        @method('put')
        <input type="hidden" name="id" value="{{ $p->id }}">
        <label for="titre">titre</label>
        <input type="text" id="titre" name="tt" value="{{ $p->titre }}"> <br><br>
        <label for="prix">prix</label>
        <input type="number" id="prix" name="pp" value="{{ $p->price }}"> <br><br>

        <input type="submit" value=" enregistrer ">
    </form>
@endsection
