<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>LS Tech Group Cambodia - POS System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Kantumruy Pro', sans-serif;
            background: #f4f6f9;
            overflow: hidden;
        }

        .main-wrapper {
            height: 100vh;
            display: flex;
        }

        .left-panel {
            width: 70%;
            overflow: hidden;
        }

        .right-panel {
            width: 30%;
            height: 100vh;
        }

        .full-card {
            height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .product-body {
            flex-grow: 1;
            overflow-y: auto;
            background-color: #f8f9fa;
        }

        .cart-body {
            flex-grow: 1;
            overflow-y: auto;
            background-color: #fff;
            min-height: 200px;
        }

        .cart-item {
            background: #fff;
            border-radius: 5px;
            margin-bottom: 8px;
            padding: 10px;
            border: 1px solid #eee;
        }

        .card-box {
            border-radius: 0px;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .category-btn.active {
            box-shadow: 0 2px 5px rgba(13, 110, 253, 0.4);
        }
    </style>
</head>

<body>
    <div class="main-wrapper">
        <div class="left-panel">
            <div class="card-box full-card border-end">
                <div class="card-header bg-white border-0 p-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-6">
                            <h4 class="fw-bold text-primary mb-0">LS Tech Group Cambodia</h4>
                        </div>
                        <div class="col-md-6 d-flex gap-2">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0"><i class="fa fa-search text-muted"></i></span>
                                <input type="text" id="searchProduct" class="form-control border-start-0" placeholder="ស្វែងរកឈ្មោះផលិតផល ឬបារកូដ...">
                            </div>

                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white"><i class="fas fa-barcode"></i></span>
                                <input type="text" id="barcodeInput" class="form-control" placeholder="ស្កេនបាកូដនៅទីនេះ...">
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 d-flex gap-2 flex-wrap">
                        <button class="btn btn-primary btn-sm category-btn active" data-id="">ទាំងអស់</button>
                        @foreach($categories as $cat)
                        <button class="btn btn-outline-primary btn-sm category-btn" data-id="{{ $cat->id }}">{{ $cat->name }}</button>
                        @endforeach
                    </div>
                </div>

                <div class="product-body p-3">
                    <div class="row g-3 m-0" id="productGrid">
                        @include('pages.pos.partials.product_list')
                    </div>
                </div>

                <div class="card-footer bg-white border-0 p-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">© {{ date('Y') }} LS Tech Group Cambodia</small>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="location.reload()">ស្ដារឡើងវិញ</button>
                            @if(Auth::user()->role_id == 1)
                            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">ផលិតផល</a>
                            @endif
                            <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-primary">ផ្ទាំងគ្រប់គ្រង</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="right-panel">
            <div class="card-box full-card border-start shadow-sm">
                <div class="card-header bg-primary text-white fw-bold p-3 d-flex align-items-center">
                    <h5 class="mb-0 text-white">កន្ត្រកទំនិញ</h5>
                    <div class="ms-auto">
                        <span id="cartCount" class="badge bg-danger me-2">0</span>
                        <button class="btn btn-danger btn-sm" onclick="clearCart()">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>

                <div class="p-2 border-bottom bg-light d-flex gap-2">
                    <select class="form-select form-select-sm" id="customer_id">
                        <option value="">អតិថិជនទូទៅ</option>
                        @foreach($customers as $cus)
                        <option value="{{ $cus->id }}">{{ $cus->name }}</option>
                        @endforeach
                    </select>

                    <select class="form-select form-select-sm" id="payment_method">
                        <option value="cash">សាច់ប្រាក់</option>
                        <option value="qr">QR Code</option>
                        <option value="card">កាត</option>
                    </select>
                </div>

                <div class="cart-body p-2" id="cartItems">
                    <div class="text-center text-muted mt-5" id="empty-cart-msg">
                        <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                        <p>មិនទាន់មានទំនិញក្នុងកន្ត្រក</p>
                    </div>
                </div>

                <div class="p-3 border-top bg-light">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">សរុប (Subtotal)</span>
                        <div class="text-end">
                            <div class="fw-bold text-dark">$<span id="subTotal">0.00</span></div>
                            <div class="small text-muted"><span id="subTotalReil">0</span> ៛</div>
                        </div>
                    </div>

                    <div class="row g-2 mb-2 align-items-center">
                        <div class="col-6">
                            <span class="small text-muted">បញ្ចុះតម្លៃ (%)</span>
                            <input type="number" class="form-control form-control-sm" id="discountInput" value="0" min="0" max="100" oninput="calculateTotals()">
                        </div>
                        <div class="col-6 text-end">
                            <span class="small text-muted">សរុបចុងក្រោយ</span>
                            <div class="fw-bold text-primary fs-5">$<span id="grandTotal">0.00</span></div>
                            <div class="small fw-bold text-primary"><span id="grandTotalReil">0</span> ៛</div>
                        </div>
                    </div>

                    <hr class="my-2">

                    <div class="row g-2 mb-3">

                        <div class="col-6">
                            <label class="small text-muted">ទទួលប្រាក់ ($)</label>
                            <input type="number"
                                class="form-control form-control-sm"
                                id="receivedAmount"
                                placeholder="0.00"
                                oninput="calculateChange()">
                        </div>

                        <div class="col-6">
                            <label class="small text-muted">ទទួលប្រាក់ (៛)</label>
                            <input type="number"
                                class="form-control form-control-sm"
                                id="receivedAmountReil"
                                placeholder="0"
                                oninput="calculateChange()">
                        </div>

                        <div class="col-12 text-end mt-2">
                            <label class="small text-muted">ប្រាក់អាប់</label>

                            <div class="fw-bold text-danger" id="changeAmountDollar">
                                $0.00
                            </div>

                            <div class="small text-danger" id="changeAmountReil">
                                0 ៛
                            </div>
                        </div>

                    </div>

                    <button class="btn btn-success w-100 py-2 fw-bold shadow-sm" onclick="checkout()">
                        <i class="fas fa-print me-2"></i>ទូទាត់ និងបោះពុម្ភ
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const EXCHANGE_RATE = 4000;
        let cart = [];

        function loadProducts() {
            let search = $('#searchProduct').val();
            let category = $('.category-btn.active').data('id');

            $.ajax({
                url: "{{ route('pos.index') }}",
                type: "GET",
                data: {
                    search: search,
                    category_id: category
                },
                success: function(res) {
                    $('#productGrid').html(res);
                }
            });
        }

        $('#searchProduct').on('input', loadProducts);

        $(document).on('click', '.category-btn', function() {
            $('.category-btn').removeClass('btn-primary active').addClass('btn-outline-primary');
            $(this).addClass('btn-primary active').removeClass('btn-outline-primary');
            loadProducts();
        });
    </script>

    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).keydown(function(e) {
            if (e.key === "F4") { // ចុច F4
                e.preventDefault();
                $('#barcodeInput').focus();
                console.log("ត្រៀមស្កេន!");
            }
        });

        function scanToCart(barcode) {
            $.ajax({
                url: "{{ route('pos.scan') }}",
                type: "GET",
                data: {
                    barcode: barcode
                },
                success: function(res) {
                    if (res.success === true) {
                        addToCart(res.product);
                        showAlert(res.product.name + ' ត្រូវបានបន្ថែម!', 'success');
                    } else {
                        showAlert(res.message || 'រកមិនឃើញទំនិញទេ!', 'error');
                    }
                    $('#barcodeInput').val('').focus();
                },
                error: function(xhr) {
                    console.error("AJAX Error: ", xhr.responseText);
                    showAlert('មានបញ្ហាក្នុងការភ្ជាប់ទៅម៉ាស៊ីនមេ!', 'error');
                    $('#barcodeInput').val('').focus();
                }
            });
        }

        $('#barcodeInput').on('keypress', function(e) {
            if (e.which === 13) {
                let barcode = $(this).val().trim();
                if (barcode) {
                    scanToCart(barcode);
                }
            }
        });
    </script>

    <script>
        function addToCart(product) {
            let price = parseFloat(product.selling_price) || 0;
            let id = product.id;
            let name = product.name;

            const existingItem = cart.find(item => item.id === id);

            if (existingItem) {
                existingItem.qty += 1;
            } else {
                cart.push({
                    id: id,
                    name: name,
                    price: price,
                    qty: 1
                });
            }
            renderCart();
        }

        function renderCart() {
            const cartContainer = document.getElementById('cartItems');
            const cartCountElement = document.getElementById('cartCount');

            let totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
            if (cartCountElement) {
                cartCountElement.innerText = totalQty;
            }

            if (!cartContainer) return;

            if (cart.length === 0) {
                cartContainer.innerHTML = `
                    <div class="text-center text-muted mt-5" id="empty-cart-msg">
                        <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                        <p>មិនទាន់មានទំនិញក្នុងកន្ត្រក</p>
                    </div>`;
                resetTotals();
                return;
            }

            cartContainer.innerHTML = cart.map((item, index) => {
                let itemTotal = item.price * item.qty;
                return `
                    <div class="cart-item mb-2 p-2 border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-start">
                                <div class="small text-dark fw-bold">${item.name}</div>
                                <div class="small fw-bold text-primary">$${itemTotal.toFixed(2)} | ${Math.round(itemTotal * EXCHANGE_RATE).toLocaleString()} ៛</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary btn-sm px-2 py-0" onclick="updateQty(${index}, -1)">-</button>
                                <span class="fw-bold">${item.qty}</span>
                                <button class="btn btn-outline-secondary btn-sm px-2 py-0" onclick="updateQty(${index}, 1)">+</button>
                                <button class="btn btn-sm text-danger ms-2" onclick="removeItem(${index})"><i class="fas fa-times"></i></button>
                            </div>
                        </div>
                    </div>`;
            }).join('');

            calculateTotals();
        }

        function calculateTotals() {
            let subTotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            let discountPercent = parseFloat(document.getElementById('discountInput').value) || 0;
            if (discountPercent > 100) discountPercent = 100;

            let discountAmount = subTotal * (discountPercent / 100);
            let grandTotal = subTotal - discountAmount;

            document.getElementById('subTotal').innerText = (subTotal || 0).toFixed(2);
            document.getElementById('grandTotal').innerText = (grandTotal || 0).toFixed(2);

            document.getElementById('subTotalReil').innerText = Math.round(subTotal * EXCHANGE_RATE).toLocaleString();
            document.getElementById('grandTotalReil').innerText = Math.round(grandTotal * EXCHANGE_RATE).toLocaleString();

            calculateChange();
        }

        function calculateChange() {

            let grandTotal =
                parseFloat(document.getElementById('grandTotal').innerText) || 0;

            let receivedDollar =
                parseFloat(document.getElementById('receivedAmount').value) || 0;

            let receivedReil =
                parseFloat(document.getElementById('receivedAmountReil').value) || 0;

            // បម្លែងរៀលទៅ Dollar
            let totalReceived =
                receivedDollar + (receivedReil / EXCHANGE_RATE);

            let change = totalReceived - grandTotal;

            if (change < 0) change = 0;

            document.getElementById('changeAmountDollar').innerText =
                '$' + change.toFixed(2);

            document.getElementById('changeAmountReil').innerText =
                Math.round(change * EXCHANGE_RATE).toLocaleString() + ' ៛';
        }

        function updateQty(index, amount) {
            cart[index].qty += amount;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            renderCart();
        }

        function removeItem(index) {
            cart.splice(index, 1);
            renderCart();
        }

        function clearCart() {
            if (cart.length > 0) {
                cart = [];
                renderCart();
            }
        }

        function resetTotals() {
            document.getElementById('subTotal').innerText = "0.00";
            document.getElementById('grandTotal').innerText = "0.00";
            document.getElementById('subTotalReil').innerText = "0";
            document.getElementById('grandTotalReil').innerText = "0";
            document.getElementById('receivedAmount').value = '';
            document.getElementById('changeAmountDollar').innerText = '$0.00';
            document.getElementById('changeAmountReil').innerText = '0 ៛';
            document.getElementById('receivedAmountReil').value = '';
        }

        function checkout() {
            if (cart.length === 0) {
                showAlert('សូមជ្រើសរើសទំនិញយ៉ាងហោចណាស់មួយមុខជាមុនសិន!', 'error');
                return;
            }

            let grandTotal = parseFloat(document.getElementById('grandTotal').innerText) || 0;
            let receivedDollar =
                parseFloat(document.getElementById('receivedAmount').value) || 0;

            let receivedReil =
                parseFloat(document.getElementById('receivedAmountReil').value) || 0;

            let received =
                receivedDollar + (receivedReil / EXCHANGE_RATE);

            if (received < grandTotal && document.getElementById('payment_method').value === 'cash') {
                showAlert('សាច់ប្រាក់ទទួលពីភ្ញៀវ មិនទាន់គ្រប់គ្រាន់នឹងចំនួនសរុបឡើយ!', 'error');
                return;
            }

            let orderData = {
                customer_id: document.getElementById('customer_id').value,
                payment_method: document.getElementById('payment_method').value,
                discount_percent: parseFloat(document.getElementById('discountInput').value) || 0,
                sub_total: parseFloat(document.getElementById('subTotal').innerText) || 0,
                grand_total: grandTotal,
                received_amount: received,
                items: cart
            };

            const checkoutBtn = $('button[onclick="checkout()"]');
            checkoutBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>កំពុងរក្សាទុក...');

            $.ajax({
                url: "{{ route('pos.store') }}",
                type: "POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: JSON.stringify(orderData),
                contentType: "application/json; charset=utf-8",
                dataType: "json",
                success: function(res) {
                    checkoutBtn.prop('disabled', false).html('<i class="fas fa-print me-2"></i>ទូទាត់ និងបោះពុម្ភ');

                    if (res.success) {
                        cart = [];
                        document.getElementById('discountInput').value = '0';
                        renderCart();

                        if (res.receipt_url) {
                            let receiptWindow = window.open(res.receipt_url, '_blank', 'width=400,height=600');
                            receiptWindow.onload = function() {
                                receiptWindow.print();
                            };
                        }
                        showAlert(res.message, 'success');
                    } else {
                        showAlert("បរាជ័យ: " + res.message, 'error');
                    }
                },
                error: function(xhr) {
                    checkoutBtn.prop('disabled', false).html('<i class="fas fa-print me-2"></i>ទូទាត់ និងបោះពុម្ភ');

                    let errorMessage = "មានបញ្ហាក្នុងការទាក់ទងទៅកាន់ Server!";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseText) {
                        errorMessage = "Error " + xhr.status + ": " + xhr.statusText;
                    }
                    showAlert(errorMessage, 'error');
                }
            });
        }
    </script>

    <script>
        $("#menu-toggle").on("click", function() {
            $("#sidebar-wrapper").toggleClass("toggled");
            $("#page-content-wrapper").toggleClass("full");
        });

        function logoutConfirm() {
            Swal.fire({
                title: 'ចាកចេញពីប្រព័ន្ធ?',
                text: "តើអ្នកពិតជាចង់ចាកចេញមែនទេ?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'បាទ/ចាស',
                cancelButtonText: 'បោះបង់'
            }).then((r) => {
                if (r.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>

    <script>
        function showAlert(message, type = 'success') {
            let bgColor = type === 'success' ?
                "linear-gradient(to right, #00b09b, #96c93d)" :
                "linear-gradient(to right, #ff416c, #ff4b2b)";

            Toastify({
                text: message,
                duration: 3000,
                close: true,
                gravity: "bottom",
                position: "center",
                style: {
                    background: bgColor,
                    borderRadius: "10px",
                    boxShadow: "0 3px 6px -1px rgba(0, 0, 0, 0.12)"
                }
            }).showToast();
        }

        // ចាប់យកសារពី Session របស់ Laravel
        @if(Session::has('success'))
        showAlert("{{ Session::get('success') }}", 'success');
        @endif

        @if(Session::has('error'))
        showAlert("{{ Session::get('error') }}", 'error');
        @endif
    </script>
</body>

</html>