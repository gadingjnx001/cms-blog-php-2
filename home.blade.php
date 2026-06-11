@extends('layouts.visitor')

@section('content')

<div class="row">

    <div class="col-md-8">

        @foreach($artikel as $item)

        <div class="card shadow-sm">

            <div class="card-body">

                <h3>{{ $item->judul }}</h3>

                <small>
                    Kategori :
                    {{ $item->kategori->nama_kategori }}

                    |
                    Penulis :
                    {{ $item->penulis->nama }}
                </small>

                <hr>

                <p>
                    {{ Str::limit(strip_tags($item->isi), 200) }}
                </p>

                <a href="{{ route('artikel.detail',$item->id) }}"
                   class="btn btn-primary">
                    Kelanjutannya
                </a>

            </div>

        </div>

        @endforeach

    </div>

    <div class="col-md-4">

        <div class="sidebar shadow-sm">

            <h4>Kategori</h4>

            <ul class="list-group">

                @foreach($kategori as $k)

                <li class="list-group-item">

                    <a href="{{ route('kategori',$k->id) }}">
                        {{ $k->nama_kategori }}
                    </a>

                </li>

                @endforeach

            </ul>

        </div>

    </div>

</div>

@endsection