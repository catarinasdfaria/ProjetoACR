{{-- Destaque aleatório (exigido no enunciado): $featured vem do controller com Product::inRandomOrder()->first() --}}
@if ($featured)
    <div class="card mt-5">
        <div class="row g-0 align-items-center">
            <div class="col-4 col-md-2">
                <img src="{{ $featured->image_src }}" class="img-fluid rounded-start" alt="{{ $featured->name }}">
            </div>
            <div class="col-8 col-md-10">
                <div class="card-body">
                    <small class="text-muted">Destaque</small>
                    <h2 class="h6 mb-1">{{ $featured->name }}</h2>
                    <p class="mb-2">{{ $featured->formatted_price }}</p>
                    <a href="{{ route('products.show', $featured) }}" class="btn btn-sm btn-outline-primary">Ver detalhes</a>
                </div>
            </div>
        </div>
    </div>
@endif
