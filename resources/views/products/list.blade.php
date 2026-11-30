@extends('default')

@section('contenu')
    <h1>Liste des produits</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <tr>
            <th>id</th>
            <th>titre</th>
            <th>prix</th>
            <th>actions</th>
        </tr>
        @foreach ($prods as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td>{{ $p->titre }}</td>
                <td>{{ $p->prix }} dh</td>
                <td>
                    <a href="/product/{{ $p->id }}">detail</a>
                    <a href="{{ route('products.edit',["id"=>$p->id]) }}">modifier</a>

                    <form method="POST" action="/products/delete/{{ $p->id }}">
                        @csrf
                        @method("delete")
                        <button type="submit">supprimer</button>
                    </form>

                </td>

            </tr>
        @endforeach
    </table>
@endsection
