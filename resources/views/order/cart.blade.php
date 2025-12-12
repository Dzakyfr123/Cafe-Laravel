<div class="card shadow-sm border-0" style="border-radius: 10px;">
  <div class="card-header bg-primary text-white">
    <h6 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja</h6>
  </div>
  <div class="card-body">
    <form action="{{url('order') }}" id="order-form" method="POST">
      @csrf
      <div class="mb-3">
        <label for="customer_id" class="form-label fw-bold">Pilih Customer</label>
        <select name="customer_id" id="customer_id" class="form-select">
          @foreach ($customers as $c)
          <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle" id='tbl-cart'>
          <thead class="table-light">
            <tr>
              <th>Produk</th>
              <th>Qty</th>
              <th>Harga</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          </tbody>
          <tfoot>
            <tr class="table-warning">
              <td colspan="3" class="text-end fw-bold">Total:</td>
              <td id="total-cell" class="fw-bold text-success">Rp 0</td>
            </tr>
          </tfoot>
        </table>
      </div>

      <input type="hidden" name="order_payload" id="order_payload" value="">
      <div class="d-grid">
        <button type="submit" id="submit-order" class="btn btn-success btn-lg" disabled>
          <i class="fas fa-check me-2"></i>Submit Order
        </button>
      </div>
    </form>
  </div>
</div>