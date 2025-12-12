@foreach ($categories as $category)
  <h5 class="mb-3 mt-4 text-primary fw-bold">{{ $category->name }}</h5>
  <div class="d-flex flex-wrap justify-content-center g-3 item-product" style="overflow-x: auto;">
    @foreach ($category->product as $product)
      <div class="flex-shrink-0" style="width: 200px;">
        <div class="card h-100 shadow-sm border-0" style="border-radius: 10px;">
          <div class="card-body p-3 d-flex flex-column justify-content-between">
            <div class="text-center mb-2">
              <i class="fas fa-coffee fa-2x text-primary mb-2"></i>
              <h6 class="card-title mb-1 fw-bold" style="font-size: 0.95rem;">{{ $product->name }}</h6>
            </div>
            <div class="text-center">
              <div class="text-success fw-bold fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
              <div class="text-muted small">Stock: <strong>{{ $product->stock ?? 0 }}</strong></div>
            </div>
            <div class="d-flex justify-content-center mt-3">
              <input type="hidden" class="id_product" value="{{ $product->id }}" data-price="{{ $product->price }}">
              <button class="btn btn-primary btn-sm px-4 btn-add" title="Tambah ke keranjang" {{ ($product->stock ?? 0) <= 0 ? 'disabled' : '' }}>
                <i class="fas fa-cart-plus me-1"></i>Add
              </button>
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endforeach