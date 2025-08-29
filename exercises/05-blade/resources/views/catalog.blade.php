@extends('app')

@section('content')
    <h1>Catalogue des Produits</h1>
    <p>Bienvenue dans notre catalogue de produits. Découvrez une variété de produits agricoles frais et locaux.</p>

    <div class="container">
        <div class="row">
            @foreach([
                ['title' => 'Tomates', 'price' => 2.5, 'image' => '/images/logos.jpg'],
                ['title' => 'Pommes', 'price' => 3.0, 'image' => '/images/logos.jpg'],
                ['title' => 'Carottes', 'price' => 1.8, 'image' => '/images/logos.jpg'],
                ['title' => 'Salades', 'price' => 1.2, 'image' => '/images/logos.jpg'],
                ['title' => 'Oignons', 'price' => 2.0, 'image' => '/images/logos.jpg'],
                ['title' => 'Courgettes', 'price' => 2.3, 'image' => '/images/logos.jpg'],
            ] as $product)
                <div class="col-md-4 mb-4">
                    <x-product-card
                        :title="$product['title']"
                        :price="$product['price']"
                        :image="$product['image']"
                    />
                </div>
            @endforeach
        </div>
    </div>
@endsection
