@extends('layouts.manager_layout')
@section('content')
    <div class="dashboard-body">

        <div class="row gy-4">
            <div class="col-lg-12">
                <!-- Widgets Start -->
                <div class="row gx-3 gy-4 justify-content-between">

                    <div class="col-12 col-sm-6 col-lg flex-grow-1" style="flex: 0 0 19%;">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ $allProducts }}</h4>
                                <span class="text-gray-600">All Products</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-main-600 text-white text-2xl">
                                        <i class="ph-fill ph-book-open"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg flex-grow-1" style="flex: 0 0 19%;">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ $todayIn }}</h4>
                                <span class="text-gray-600">Today In</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-main-600 text-white text-2xl">
                                        <i class="ph-fill ph-book-open"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg flex-grow-1" style="flex: 0 0 19%;">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ $todayOut }}</h4>
                                <span class="text-gray-600">Today Out</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-main-600 text-white text-2xl">
                                        <i class="ph-fill ph-book-open"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg flex-grow-1" style="flex: 0 0 19%;">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ $weeklyIn }}</h4>
                                <span class="text-gray-600">Weekly In</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-warning-600 text-white text-2xl">
                                        <i class="ph-fill ph-users-three"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg flex-grow-1" style="flex: 0 0 19%;">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="mb-2">{{ $weeklyOut }}</h4>
                                <span class="text-gray-600">Weekly Out</span>
                                <div class="flex-between gap-8 mt-16">
                                    <span
                                        class="flex-shrink-0 w-48 h-48 flex-center rounded-circle bg-warning-600 text-white text-2xl">
                                        <i class="ph-fill ph-users-three"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- Widgets End -->

                <div class="d-flex gap-8 mt-20">
                    <button class="btn btn-main" data-bs-toggle="modal" data-bs-target="#inTransactionModal">In
                        Transaction</button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#outTransactionModal">Out
                        Transaction</button>
                </div>


                <!-- In Transaction Modal -->
                <div class="modal fade" id="inTransactionModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form action="{{ route('manager.inout.storeIn') }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Add In Transaction</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <!-- Hidden User -->
                                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                                    <div class="row g-3">
                                        <!-- Product + Quantity in one row -->
                                        <div class="col-md-6 position-relative">
                                            <label class="form-label">Product</label>
                                            <input type="text" class="form-control product-input"
                                                placeholder="Search product..." autocomplete="off" required>
                                            <ul class="dropdown-menu w-100 product-dropdown"
                                                style="max-height: 200px; overflow-y: auto;"></ul>
                                            <input type="hidden" name="product_id" class="product-id">
                                        </div>


                                        <div class="col-md-6">
                                            <label class="form-label">Quantity</label>
                                            <input type="number" name="quantity" class="form-control" value="1"
                                                min="1" required>
                                        </div>
                                    </div>

                                    <div class="row g-3 mt-2">
                                        <!-- Is Return + Note in one row -->
                                        <div class="col-md-6">
                                            <label class="form-label">Note</label>
                                            <input type="text" name="note" class="form-control">
                                        </div>
                                        <div class="col-md-6 d-flex align-items-center">
                                            <input type="checkbox" name="is_return" value="1" class="me-2">
                                            <label class="form-label mb-0">Is Return?</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-main">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <!-- Out Transaction Modal -->
                <div class="modal fade" id="outTransactionModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <form action="{{ route('manager.inout.storeOut') }}" method="POST">
                                @csrf
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Out Transaction</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body row g-3">
                                    <!-- Hidden User -->
                                    <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                                    <div class="col-md-6 position-relative">
                                        <label class="form-label">Product</label>
                                        <input type="text" class="form-control product-input"
                                            placeholder="Search product..." autocomplete="off" required>
                                        <ul class="dropdown-menu w-100 product-dropdown"
                                            style="max-height: 200px; overflow-y: auto;"></ul>
                                        <input type="hidden" name="product_id" class="product-id">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Quantity</label>
                                        <input type="number" name="quantity" class="form-control" value="1"
                                            min="1" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Note</label>
                                        <input type="text" name="note" class="form-control">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-warning">Save</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


                <div class="row g-4 ">

                    {{--  In --}}
                    <div class="col-12 col-md-6">
                        <div class="card overflow-hidden mt-20">
                            <div class="card-body p-0 overflow-x-auto">
                                <div class="card-header">
                                    <h5 class="mb-0">Recent 5 In</h5>
                                </div>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th class="h6 text-gray-300">User</th>
                                            <th class="h6 text-gray-300">Product</th>
                                            <th class="h6 text-gray-300">Note</th>
                                            <th class="h6 text-gray-300">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentInRecords as $inout)
                                            <tr>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->user->name ?? 'N/A' }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->product->code ?? 'N/A' }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->note }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->transaction_date }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No In transactions
                                                    this week</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--  Out --}}
                    <div class="col-12 col-md-6">
                        <div class="card overflow-hidden mt-20">
                            <div class="card-body p-0 overflow-x-auto">
                                <div class="card-header">
                                    <h5 class="mb-0">Recent 5 Out</h5>
                                </div>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th class="h6 text-gray-300">User</th>
                                            <th class="h6 text-gray-300">Product</th>
                                            <th class="h6 text-gray-300">Note</th>
                                            <th class="h6 text-gray-300">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentOutRecords as $inout)
                                            <tr>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->user->name ?? 'N/A' }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->product->code ?? 'N/A' }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->note }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->transaction_date }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No Out transactions
                                                    this week</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    {{--  Return --}}
                    <div class="col-12 col-md-6">
                        <div class="card overflow-hidden mt-20">
                            <div class="card-body p-0 overflow-x-auto">
                                <div class="card-header">
                                    <h5 class="mb-0">Recent 5 Return</h5>
                                </div>
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th class="h6 text-gray-300">User</th>
                                            <th class="h6 text-gray-300">Product</th>
                                            <th class="h6 text-gray-300">Note</th>
                                            <th class="h6 text-gray-300">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($recentReturnRecords as $inout)
                                            <tr>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->user->name ?? 'N/A' }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->product->code ?? 'N/A' }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->note }}</span>
                                                </td>
                                                <td><span
                                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->transaction_date }}</span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">No Return
                                                    transactions this week</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                <script>
                    const products = [
                        @foreach ($products as $product)
                            {
                                id: "{{ $product->id }}",
                                name: "{{ $product->code }} ({{ $product->name }})"
                            },
                        @endforeach
                    ];

                    // Initialize each product input
                    document.querySelectorAll('.product-input').forEach(input => {
                        const dropdown = input.nextElementSibling; // ul.product-dropdown
                        const hiddenId = input.nextElementSibling.nextElementSibling; // input.product-id

                        function populateDropdown(filter = '') {
                            dropdown.innerHTML = '';
                            const filtered = products.filter(p => p.name.toLowerCase().includes(filter.toLowerCase()));
                            filtered.forEach(p => {
                                const li = document.createElement('li');
                                li.classList.add('dropdown-item');
                                li.textContent = p.name;
                                li.dataset.id = p.id;
                                li.style.cursor = 'pointer';
                                li.addEventListener('click', function() {
                                    input.value = this.textContent;
                                    hiddenId.value = this.dataset.id;
                                    dropdown.classList.remove('show');
                                });
                                dropdown.appendChild(li);
                            });
                            if (filtered.length > 0) {
                                dropdown.classList.add('show');
                            } else {
                                dropdown.classList.remove('show');
                            }
                        }
                        input.addEventListener('focus', () => populateDropdown());
                        input.addEventListener('input', () => populateDropdown(input.value));
                        document.addEventListener('click', e => {
                            if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                                dropdown.classList.remove('show');
                            }
                        });
                    });
                </script>

                <!-- Top Course Start -->
                <div class="card mt-24">
                    <div class="card-body">
                        <div class="mb-20 flex-between flex-wrap gap-8">
                            <h4 class="mb-0">Study Statistics</h4>
                            <div class="flex-align gap-16 flex-wrap">
                                <div class="flex-align flex-wrap gap-16">
                                    <div class="flex-align flex-wrap gap-8">
                                        <span class="w-8 h-8 rounded-circle bg-main-600"></span>
                                        <span class="text-13 text-gray-600">Study</span>
                                    </div>
                                    <div class="flex-align flex-wrap gap-8">
                                        <span class="w-8 h-8 rounded-circle bg-main-two-600"></span>
                                        <span class="text-13 text-gray-600">Test</span>
                                    </div>
                                </div>
                                <select class="form-select form-control text-13 px-8 pe-24 py-8 rounded-8 w-auto">
                                    <option value="1">Yearly</option>
                                    <option value="1">Monthly</option>
                                    <option value="1">Weekly</option>
                                    <option value="1">Today</option>
                                </select>
                            </div>
                        </div>

                        <div id="doubleLineChart" class="tooltip-style y-value-left"></div>

                    </div>
                </div>
                <!-- Top Course End -->

            </div>
        </div>
    </div>
@endsection
