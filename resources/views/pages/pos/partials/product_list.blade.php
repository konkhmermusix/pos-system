@forelse($products as $product)

<div class="col-md-3 col-sm-6 mb-3">

    <div class="card h-100 shadow-sm product-card"
        style="cursor:pointer;border-radius:14px;overflow:hidden;"
        onclick="addToCart({
         id: {{ $product->id }},
         name: '{{ addslashes($product->name) }}',
         selling_price: {{ $product->selling_price }}
     })">


        <!-- IMAGE -->
        <div class="text-center bg-white"
            style="height:140px;overflow:hidden;">

            @if($product->image)
            <img src="{{ asset('uploads/products/'.$product->image) }}"
                class="img-fluid"
                style="height:140px;object-fit:contain;">
            @else
            <div class="d-flex align-items-center justify-content-center h-100 text-muted">
                <i class="fa fa-image fa-2x"></i>
            </div>
            @endif

            <!-- STOCK BADGE -->
            <span class="badge bg-dark position-absolute m-2 top-0 end-0">
                {{ $product->stock_qty }} ក្នុងស្ដុក
                @if($product->stock_qty <= 5)
                    <span class="badge bg-danger">ជិតអស់ស្ដុក</span>
            @endif
            </span>



        </div>

        <!-- INFO -->
        <div class="card-body text-center p-2">

            <h6 class="mb-1 text-truncate">
                {{ $product->name }}
            </h6>

            <small class="text-muted d-block">
                {{ $product->category->name ?? 'មិនមានប្រភេទ' }}
            </small>

            <h5 class="text-primary mt-2 mb-0">
                ${{ number_format($product->selling_price,2) }} |
                {{ number_format($product->selling_price * 4000) }} ៛
            </h5>

        </div>

    </div>

</div>

@empty

<div class="col-12">
    <div class="alert alert-warning text-center">
        មិនមានផលិតផលក្នុងប្រព័ន្ធទេ<br>
        សូមបន្ថែមផលិតផលមុនពេលលក់
    </div>
</div>

@endforelse