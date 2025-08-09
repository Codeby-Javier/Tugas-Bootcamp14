@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Daftar Produk</h1>

    @if ($products->isEmpty())
        <div class="alert alert-info">
            Tidak ada produk tersedia.
        </div>
    @else
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="product-card">
                        <h5>{{ $product->name }}</h5>
                        <p><strong>Harga:</strong> Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        <p><strong>Kategori:</strong> {{ $product->category?->name ?? 'Kategori tidak ditemukan' }}</p>
                        
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-img" style="width: 200px; height: 150px; object-fit: cover;">
                        @else
                            <img src="https://via.placeholder.com/200x150?text=No+Image" alt="No Image" class="product-img">
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links() }} <!-- Pagination (Bootstrap style) -->
        </div>
    @endif
@endsection