@extends('layouts.app')

@section('content')

    <div class="container mt-3">
        <h1>Orders</h1>

        @if($books->count() > 0)
            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">Titre</th>
                        <th scope="col">Pages</th>
                        <th scope="col">Quantité</th>
                    </tr>
                </thead>
                <tbody>
                        @foreach ($books as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->pages }}</td>
                                <td>{{ $book->quantity }}</td>
                            </tr>
                        @endforeach
                </tbody>
            </table>
            {{ $books->links() }}
            @else
                <p>Aucun livre à commander.</p>
            @endif
    </div>
@endsection