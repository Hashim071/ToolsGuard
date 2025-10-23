@extends('layouts.manager_layout')

@section('content')
    <div class="dashboard-body">

        {{-- ✅ Toastr Flash Messages --}}
        @if (session('success'))
            <script>
                toastr.success("{{ session('success') }}");
            </script>
        @endif
        @if (session('error'))
            <script>
                toastr.error("{{ session('error') }}");
            </script>
        @endif

        <!-- ✅ Breadcrumb -->
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('manager.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage In/Out</span></li>
                </ul>
            </div>
        </div>

        <div class="row">
            {{-- IN TRANSACTION --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header fw-bold">Add In Transaction</div>
                    <div class="card-body">
                        <form action="{{ route('manager.inout.storeIn') }}" method="POST">
                            @csrf

                            {{-- Hidden User --}}
                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                            <div class="mb-3 position-relative">
                                <label class="form-label">Product</label>
                                <input type="text" class="form-control product-input" placeholder="Search product..."
                                    autocomplete="off" required>
                                <ul class="dropdown-menu w-100 product-dropdown"
                                    style="max-height: 200px; overflow-y: auto;"></ul>
                                <input type="hidden" name="product_id" class="product-id">
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control" required min="1">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Note</label>
                                <input type="text" name="note" class="form-control">
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="is_return" id="is_return">
                                <label class="form-check-label" for="is_return">
                                    Is Return?
                                </label>
                            </div>

                            <button type="submit" class="btn btn-success mt-10">Save In</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- OUT TRANSACTION --}}
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header fw-bold">Add Out Transaction</div>
                    <div class="card-body">
                        <form action="{{ route('manager.inout.storeOut') }}" method="POST">
                            @csrf

                            {{-- Hidden User --}}
                            <input type="hidden" name="user_id" value="{{ Auth::id() }}">

                            <div class="mb-3 position-relative">
                                <label class="form-label">Product</label>
                                <input type="text" class="form-control product-input" placeholder="Search product..."
                                    autocomplete="off" required>

                                <!-- Custom dropdown -->
                                <ul class="dropdown-menu w-100 product-dropdown"
                                    style="max-height: 200px; overflow-y: auto;"></ul>

                                <!-- Hidden field to store selected product ID -->
                                <input type="hidden" name="product_id" class="product-id">
                            </div>


                            <div class="mb-3">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control" required min="1">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Note</label>
                                <input type="text" name="note" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-danger mt-10">Save Out</button>
                        </form>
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

                // Show all products on focus
                input.addEventListener('focus', () => populateDropdown());

                // Filter as user types
                input.addEventListener('input', () => populateDropdown(input.value));

                // Hide dropdown on clicking outside
                document.addEventListener('click', e => {
                    if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                        dropdown.classList.remove('show');
                    }
                });
            });
        </script>


        <!-- ✅ InOut Table -->
        <div class="card overflow-hidden mt-20">
            <div class="d-flex justify-content-between flex-wrap gap-8 mt-20 mb-20 px-20">
                <!-- ✅ InOut Filter Dropdown -->
                <div class="d-flex align-items-center gap-3 mb-3">
                    <select id="filterType" class="form-select w-auto">
                        <option value="">All</option>
                        <option value="in">In</option>
                        <option value="out">Out</option>
                    </select>

                    <!-- ✅ Search Input -->
                    <input type="text" id="searchInput" class="form-control w-auto"
                        placeholder="Search Product Code / Name">
                </div>

                <a href="{{ route('manager.inout.export') }}"
                    class="btn btn-success text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8">
                    Export
                </a>
            </div>

            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped" id="inOutTable">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">User</th>
                            <th class="h6 text-gray-300">Product Code</th>
                            <th class="h6 text-gray-300">Product Name</th>
                            <th class="h6 text-gray-300">Type</th>
                            <th class="h6 text-gray-300">Return?</th>
                            <th class="h6 text-gray-300">Note</th>
                            <th class="h6 text-gray-300">Date</th>
                            {{-- <th class="h6 text-gray-300">Actions</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inouts as $inout)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $inout->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $inout->user->name ?? 'N/A' }}</span>
                                </td>
                                <td class="product-code"><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->product->code ?? 'N/A' }}</span>
                                </td>
                                <td class="product-name"><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->product->name ?? 'N/A' }}</span>
                                </td>
                                <td class="inout-type"><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($inout->type) }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $inout->is_return ? 'Yes' : 'No' }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $inout->note }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $inout->transaction_date }}</span>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="card-footer flex-between flex-wrap">
                    <span class="text-gray-900">
                        Showing {{ $inouts->firstItem() }} to {{ $inouts->lastItem() }} of {{ $inouts->total() }} entries
                    </span>

                    <ul class="pagination flex-align flex-wrap">
                        {{-- Previous Page Link --}}
                        @if ($inouts->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $inouts->previousPageUrl() }}"
                                    class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&laquo;</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($inouts->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $inouts->currentPage())
                                <li class="page-item active">
                                    <span
                                        class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item">
                                    <a href="{{ $url }}"
                                        class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach

                        {{-- Next Page Link --}}
                        @if ($inouts->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $inouts->nextPageUrl() }}"
                                    class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&raquo;</a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&raquo;</span>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>


        </div>

        <!-- ✅ JavaScript Filter + Search -->
        <script>
            const filterDropdown = document.getElementById('filterType');
            const searchInput = document.getElementById('searchInput');
            const rows = document.querySelectorAll('#inOutTable tbody tr');

            function filterTable() {
                const filterValue = filterDropdown.value.toLowerCase();
                const searchValue = searchInput.value.toLowerCase();

                rows.forEach(row => {
                    const typeCell = row.querySelector('.inout-type').innerText.toLowerCase();
                    const codeCell = row.querySelector('.product-code').innerText.toLowerCase();
                    const nameCell = row.querySelector('.product-name').innerText.toLowerCase();

                    // ✅ Show row if type matches AND search matches
                    if ((filterValue === '' || typeCell === filterValue) &&
                        (codeCell.includes(searchValue) || nameCell.includes(searchValue))) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }

            filterDropdown.addEventListener('change', filterTable);
            searchInput.addEventListener('input', filterTable);
        </script>



    </div>
@endsection
