@extends('layouts.app')

@section('content')


<div class="">
    <div class="row">
        <!-- ផ្នែកឆ្វេង៖ បង្ហាញផលិតផល -->
        <div class="col-md-7">
            <div class="card shadow-sm border-0 mb-4" style="max-height: 500px; overflow-y: auto;">

                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-bold text-primary">គ្រប់គ្រងការលក់ (Point of Sale)</h5>
                    <input type="text" class="form-control w-50" placeholder="ស្វែងរកផលិតផល...">
                </div>
                <div class="card-body">
                    <div class="row" id="productGrid">
                        @foreach($products as $product)
                        <div class="col-md-4 col-sm-6 mb-4">
                            <div class="card h-100 product-card shadow-sm"
                                onclick="addToCart({{ $product->id }}, '{{ $product->name }}', {{ $product->selling_price }})">
                                <div class="card-body text-center p-2">
                                    <!-- បន្ថែម position-relative ដើម្បីឱ្យអក្សររត់ក្នុង Frame រូបភាព -->
                                    <div class="bg-light rounded-3 mb-3 py-0 position-relative overflow-hidden" style="height: 150px;">
                                        @if($product->image)
                                        <img src="{{ asset('uploads/products/'.$product->image) }}"
                                            class="rounded p-2"
                                            width="150" height="150"
                                            alt="{{ $product->name }}">
                                        @else
                                        <div class="d-flex align-items-center justify-content-center h-100">No Image</div>
                                        @endif

                                        <!-- ផ្នែកអក្សរដែលនៅពីលើរូបភាព (Background ថ្លា) -->
                                        <div class="position-absolute bottom-0 start-0 end-0 p-2"
                                            style="background: rgba(0, 0, 0, 0.5); color: white;">
                                            <h6 class="fw-bold mb-0 small text-truncate">{{ $product->name }}</h6>
                                            <div class="small">
                                                {{ number_format($product->selling_price, 2) }} $ |
                                                {{ number_format($product->selling_price * 4100, 0) }} ៛
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ផ្នែកស្តុកទុកនៅខាងក្រោមរូបភាពដដែល -->
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="badge bg-secondary">ស្តុក៖ {{ $product->stock_qty }}</small>
                                        <button class="btn btn-sm btn-primary py-0">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- ផ្នែកស្តាំ៖ កន្ត្រកទំនិញ -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0 sticky-top" style="height: calc(100vh - 30px); display: flex; flex-direction: column; top: 15px;">

                <!-- Header -->
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">កន្ត្រកទំនិញ</h5>
                </div>

                <div class="card-body d-flex flex-column p-0" style="overflow: hidden;">
                    <form id="posForm" action="{{ route('pos.store') }}" method="POST" class="d-flex flex-column h-100">
                        @csrf
                        <!-- ជ្រើសរើសអតិថិជន -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold">អតិថិជន</label>
                            <select name="customer_id" class="form-select border-0 bg-light">
                                <option value="">អតិថិជនទូទៅ</option>
                                @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- ផ្នែកខាងលើ៖ អតិថិជន និងតារាងទំនិញ (Scrollable) -->
                        <div class="p-3 flex-grow-1" style="overflow-y: auto;">


                            <!-- តារាងទំនិញក្នុងកន្ត្រក -->
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle" id="cartTable">
                                    <thead>
                                        <tr class="text-muted small border-bottom">
                                            <th>មុខទំនិញ</th>
                                            <th width="80">ចំនួន</th>
                                            <th class="text-end">តម្លៃ</th>
                                            <th width="30"></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- JS នឹងបង្ហាញទិន្នន័យនៅទីនេះ -->
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- ផ្នែកខាងក្រោម៖ គណនាប្រាក់ និងប៊ូតុង (Fixed at Bottom) -->
                        <div class="p-3 bg-white border-top">
                            <div class="bg-light p-3 rounded-3 mb-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">សរុបដើម:</span>
                                    <div class="d-flex align-items-center">
                                        <span class="fw-bold">$</span>
                                        <input type="number" name="total" id="total" class="form-control-plaintext text-end fw-bold p-0" style="width: 80px;" readonly value="0.00">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted">បញ្ចុះតម្លៃ:</span>
                                    <div class="d-flex align-items-center border-bottom">
                                        <span class="small">$</span>
                                        <input type="number" name="discount" id="discount" class="form-control form-control-sm text-end border-0 bg-transparent" style="width: 80px;" value="0" step="0.01">
                                    </div>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-bold">សរុបត្រូវបង់:</span>
                                    <h4 class="text-primary fw-bold mb-0" id="totalReilDisplay">0 ៛</h4>
                                </div>
                            </div>

                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="small text-muted">ប្រាក់ទទួល ($)</label>
                                    <input type="number" name="received" id="received" class="form-control border-primary" placeholder="0.00">
                                </div>
                                <div class="col-6">
                                    <label class="small text-muted">ប្រាក់អាប់ ($)</label>
                                    <input type="number" name="change" id="change" class="form-control bg-light" readonly value="0.00">
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex gap-2">
                                    <input type="radio" class="btn-check" name="payment_method" id="cash" value="cash" checked>
                                    <label class="btn btn-outline-secondary w-100 py-2" for="cash">
                                        <i class="fas fa-money-bill-wave me-1"></i> សាច់ប្រាក់
                                    </label>

                                    <input type="radio" class="btn-check" name="payment_method" id="qr" value="qr">
                                    <label class="btn btn-outline-secondary w-100 py-2" for="qr">
                                        <i class="fas fa-qrcode me-1"></i> QR Code
                                    </label>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">

                                <i class="fas fa-check-circle me-2"></i>បញ្ចប់ការលក់

                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let cart = [];

        // 1. បន្ថែមទំនិញ
        window.addToCart = function(id, name, price) {
            let existing = cart.find(item => item.id == id);
            if (existing) {
                existing.qty += 1;
            } else {
                cart.push({
                    id,
                    name,
                    price: parseFloat(price),
                    qty: 1
                });
            }
            renderCart();
        };

        // 2. បង្ហាញកន្ត្រក
        function renderCart() {
            let tbody = document.querySelector('#cartTable tbody');
            tbody.innerHTML = '';
            let totalUSD = 0;

            cart.forEach((item, index) => {
                let subtotal = item.qty * item.price;
                totalUSD += subtotal;

                let row = `
                <tr>
                    <td>
                        <div class="fw-bold small">${item.name}</div>
                        <div class="text-muted small">$${item.price.toFixed(2)}</div>
                    </td>
                    <td>
                        <input type="number" class="form-control form-control-sm" value="${item.qty}" 
                            onchange="updateQty(${index}, this.value)" min="1">
                    </td>
                    <td class="text-end fw-bold">$${subtotal.toFixed(2)}</td>
                    <td class="text-center">
                        <i class="fas fa-times-circle btn-remove" onclick="removeItem(${index})"></i>
                    </td>
                    <input type="hidden" name="items[${index}][product_id]" value="${item.id}">
                    <input type="hidden" name="items[${index}][qty]" value="${item.qty}">
                    <input type="hidden" name="items[${index}][price]" value="${item.price}">
                </tr>
            `;
                tbody.insertAdjacentHTML('beforeend', row);
            });

            document.getElementById('total').value = totalUSD.toFixed(2);
            calculateChange();
        }

        // 3. កែចំនួន
        window.updateQty = function(index, qty) {
            cart[index].qty = Math.max(1, parseInt(qty) || 1);
            renderCart();
        };

        // 4. លុបទំនិញ
        window.removeItem = function(index) {
            cart.splice(index, 1);
            renderCart();
        };

        // 5. គណនាប្រាក់អាប់ និងបង្ហាញលុយរៀល
        function calculateChange() {
            let total = parseFloat(document.getElementById('total').value || 0);
            let discount = parseFloat(document.getElementById('discount').value || 0);
            let received = parseFloat(document.getElementById('received').value || 0);

            let finalTotalUSD = Math.max(0, total - discount);
            let finalTotalReil = finalTotalUSD * 4100;
            let change = received - finalTotalUSD;

            document.getElementById('totalReilDisplay').innerText = Math.round(finalTotalReil).toLocaleString() + ' ៛';
            document.getElementById('change').value = change > 0 ? change.toFixed(2) : "0.00";
        }

        document.getElementById('received').addEventListener('input', calculateChange);
        document.getElementById('discount').addEventListener('input', calculateChange);
    });
</script>

<script>
    let html5Scanner;

    function openScanner() {
        document.getElementById("reader").style.display = "block";

        html5Scanner = new Html5QrcodeScanner("reader", {
            fps: 10,
            qrbox: 250
        });

        html5Scanner.render(onScanSuccess);
    }

    function onScanSuccess(decodedText) {

        // stop scanner after scan
        html5Scanner.clear();

        fetch("/scan-store", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    code: decodedText
                })
            })
            .then(async (res) => {
                let data = await res.json();

                if (!res.ok || !data.status) {
                    throw new Error(data.message || "Product not found");
                }

                return data;
            })
            .then(data => {
                addToCart(
                    data.product.id,
                    data.product.name,
                    data.product.price
                );

                alert("✅ Added: " + data.product.name);
            })
            .catch(err => {
                console.log(err);
                alert("❌ " + err.message);
            });
    }
</script>


<script>
    let cart = [];

    function addToCartFromScan(product) {
        let existing = cart.find(item => item.id === product.id);

        if (existing) {
            existing.qty += 1;
        } else {
            cart.push({
                id: product.id,
                name: product.name,
                price: product.price,
                qty: 1
            });
        }

        renderCart();
    }
</script>

<script>
    function renderCart() {
        let html = "";
        let total = 0;

        cart.forEach(item => {

            let subtotal = item.price * item.qty;
            total += subtotal;

            html += `
            <div class="border-bottom py-2">
                <b>${item.name}</b><br>
                $${item.price} x ${item.qty} = $${subtotal.toFixed(2)}
            </div>
        `;
        });

        if (cart.length === 0) {
            html = `<div class="text-muted">Cart Empty</div>`;
        }

        $("#result").html(`
        <div class="card text-dark p-2">
            ${html}
            <hr>
            <b>Total: $${total.toFixed(2)}</b>
        </div>
    `);
    }
</script>

@endsection