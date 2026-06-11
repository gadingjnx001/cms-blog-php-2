@extends('layouts.visitor')

@section('content')

<div class="row">

    <div class="col-md-8">

        <div class="card shadow">

            <div class="card-body">

                <h2>{{ $artikel->judul }}</h2>

                <small>
                    {{ $artikel->kategori->nama_kategori }}
                    |
                    {{ $artikel->penulis->nama }}
                </small>

                <hr>

                {!! nl2br(e($artikel->isi)) !!}

                <br><br>

                <a href="{{ route('home') }}"
                   class="btn btn-secondary">
                    Kembali ke Beranda
                </a>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="sidebar shadow">

            <h4>Artikel Terkait</h4>

            <ul class="list-group">

                @foreach($terkait as $item)

                <li class="list-group-item">

                    <a href="{{ route('artikel.detail',$item->id) }}">
                        {{ $item->judul }}
                    </a>

                </li>

                @endforeach

            </ul>

        </div>

    </div>

</div>

@endsection