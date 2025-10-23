@extends('layouts.admin_layout')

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

        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Products</span></li>
                </ul>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Product</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Select --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" required min="0"
                                step="1">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Retail Price</label>
                            <input type="number" name="retail_price" class="form-control" min="0" step="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Actual Price</label>
                            <input type="number" name="actual_price" class="form-control" min="0" step="1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Action</label>
                            <select name="action" class="form-control">
                                <option value="available">Available</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                            {{-- ✅ ADD THIS LINE --}}
                            <small class="form-text text-muted">Allowed formats: JPG, JPEG, PNG, WEBP. Max size:
                                2MB.</small>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-main mt-2 w-100">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card overflow-hidden mt-20">

            <form action="{{ route('products.bulkDestroy') }}" method="POST" id="bulkDeleteForm">
                @csrf
                @method('DELETE')

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-8 mt-20 mb-20 px-20">
                    <input type="text" id="productSearchInput" class="form-control" style="max-width: 300px;"
                        placeholder="Search by Code or Name...">
                    <div class="d-flex gap-8">
                        <button type="button" id="bulkDeleteBtn" class="btn btn-warning text-sm btn-sm px-24 py-12"
                            style="display: none;">
                            Delete Selected
                        </button>
                        <button type="button"
                            class="btn btn-info text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                            data-bs-toggle="modal" data-bs-target="#importProductModal">
                            Import
                        </button>
                        <a href="{{ route('products.export') }}"
                            class="btn btn-success text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8">
                            Export
                        </a>
                    </div>
                </div>

                <div class="card-body p-0 overflow-x-auto">
                    <table class="table table-striped" id="productsTable">
                        <thead>
                            <tr>
                                <th class="h6 text-gray-300" style="width: 20px;"><input type="checkbox" id="selectAll">
                                </th>
                                <th class="h6 text-gray-300">ID</th>
                                <th class="h6 text-gray-300">Code</th>
                                <th class="h6 text-gray-300">Product Name</th>
                                <th class="h6 text-gray-300">Category</th>
                                <th class="h6 text-gray-300">Retail Price</th>
                                <th class="h6 text-gray-300">Actual Price</th>
                                <th class="h6 text-gray-300">Quantity</th>
                                <th class="h6 text-gray-300">Status</th>
                                <th class="h6 text-gray-300">Action</th>
                                <th class="h6 text-gray-300">Image</th>
                                <th class="h6 text-gray-300">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td><input type="checkbox" name="product_ids[]" class="product-checkbox"
                                            value="{{ $product->id }}"></td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->id }}</span></td>
                                    <td class="product-code"><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $product->code }}</span></td>
                                    <td class="product-name"><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $product->name }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ $product->category->name ?? 'N/A' }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->retail_price }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->actual_price }}</span>
                                    </td>
                                    <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->quantity }}</span></td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($product->status) }}</span>
                                    </td>
                                    <td><span
                                            class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst(str_replace('_', ' ', $product->action)) }}</span>
                                    </td>
                                    <td>
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image"
                                                class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button"
                                            class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editProductModal{{ $product->id }}">Edit</button>
                                        <button type="button"
                                            class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                            data-bs-toggle="modal"
                                            data-bs-target="#deleteProductModal{{ $product->id }}">Delete</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer flex-between flex-wrap" style="gap: 16px;">

                    {{-- ✅ START: New "Rows per page" Dropdown --}}
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <label for="perPageSelect" class="form-label text-gray-900 mb-0">Rows per page:</label>
                        <select id="perPageSelect" class="form-select form-select-sm" style="width: auto;">
                            {{-- Add your desired options --}}
                            <option value="10" {{ $products->perPage() == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ $products->perPage() == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $products->perPage() == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $products->perPage() == 100 ? 'selected' : '' }}>100</option>
                            <option value="200" {{ $products->perPage() == 200 ? 'selected' : '' }}>200</option>
                            <option value="300" {{ $products->perPage() == 300 ? 'selected' : '' }}>300</option>
                            <option value="500" {{ $products->perPage() == 500 ? 'selected' : '' }}>500</option>
                            <option value="750" {{ $products->perPage() == 750 ? 'selected' : '' }}>750</option>
                        </select>
                    </div>
                    {{-- ✅ END: New Dropdown --}}

                    <span class="text-gray-900">Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of
                        {{ $products->total() }} entries</span>

                    {{-- This is your existing pagination links (unchanged) --}}
                    <ul class="pagination flex-align flex-wrap">
                        @if ($products->onFirstPage())
                            <li class="page-item disabled"><span
                                    class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&laquo;</span></li>
                        @else
                            <li class="page-item"><a href="{{ $products->previousPageUrl() }}"
                                    class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&laquo;</a></li>
                        @endif
                        @foreach ($products->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $products->currentPage())
                                <li class="page-item active"><span
                                        class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">{{ $page }}</span>
                                </li>
                            @else
                                <li class="page-item"><a href="{{ $url }}"
                                        class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">{{ $page }}</a>
                                </li>
                            @endif
                        @endforeach
                        @if ($products->hasMorePages())
                            <li class="page-item"><a href="{{ $products->nextPageUrl() }}"
                                    class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&raquo;</a></li>
                        @else
                            <li class="page-item disabled"><span
                                    class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&raquo;</span></li>
                        @endif
                    </ul>
                </div>
            </form>
        </div>

        @foreach ($products as $product)
            <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="{{ route('products.update', $product->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Product</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $product->name }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Code</label>
                                    <input type="text" name="code" class="form-control"
                                        value="{{ $product->code }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Category</label>
                                    <select name="category_id" class="form-control">
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                                                {{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Retail Price</label>
                                    <input type="number" name="retail_price" class="form-control"
                                        value="{{ $product->retail_price }}" step="0.01">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Actual Price</label>
                                    <input type="number" name="actual_price" class="form-control"
                                        value="{{ $product->actual_price }}" step="0.01">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Quantity</label>
                                    <input type="number" name="quantity" class="form-control"
                                        value="{{ $product->quantity }}">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-control">
                                        <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active
                                        </option>
                                        <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>
                                            Inactive</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Action</label>
                                    <select name="action" class="form-control">
                                        <option value="available" {{ $product->action == 'available' ? 'selected' : '' }}>
                                            Available</option>
                                        <option value="out_of_stock"
                                            {{ $product->action == 'out_of_stock' ? 'selected' : '' }}>Out of Stock
                                        </option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Image</label>
                                    <input type="file" name="image" class="form-control" accept="image/*">
                                    @if ($product->image)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image"
                                                class="rounded border"
                                                style="width: 100px; height: 100px; object-fit: cover;">
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-main">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="deleteProductModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header">
                                <h5 class="modal-title">Delete Product</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Are you sure you want to delete <strong>{{ $product->code }}</strong>?</p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="modal fade" id="importProductModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('products.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Import Products</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="file" name="import_file" class="form-control" required>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary w-100">Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Bulk Deletion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete the selected products? This action cannot be undone.</p>
                        <p>You are about to delete <strong id="bulkDeleteCount">0</strong> product(s).</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-danger" id="confirmBulkDeleteBtn">Yes, Delete</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // --- Search Functionality ---
                const searchInput = document.getElementById('productSearchInput');
                const tableRows = document.querySelectorAll('#productsTable tbody tr');

                searchInput.addEventListener('input', function() {
                    const searchValue = this.value.toLowerCase();
                    tableRows.forEach(row => {
                        const code = row.querySelector('.product-code')?.innerText.toLowerCase() ?? '';
                        const name = row.querySelector('.product-name')?.innerText.toLowerCase() ?? '';
                        if (code.includes(searchValue) || name.includes(searchValue)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });

                // --- Bulk Delete Functionality ---
                const selectAll = document.getElementById('selectAll');
                const checkboxes = document.querySelectorAll('.product-checkbox');
                const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
                const bulkDeleteForm = document.getElementById('bulkDeleteForm');

                const bulkDeleteModalEl = document.getElementById('bulkDeleteModal');
                const bulkDeleteModal = new bootstrap.Modal(bulkDeleteModalEl);
                const confirmBulkDeleteBtn = document.getElementById('confirmBulkDeleteBtn');
                const bulkDeleteCount = document.getElementById('bulkDeleteCount');

                function toggleBulkDeleteButton() {
                    const anyChecked = Array.from(checkboxes).some(c => c.checked);
                    bulkDeleteBtn.style.display = anyChecked ? 'inline-flex' : 'none';
                }

                if (selectAll) {
                    selectAll.addEventListener('change', function() {
                        checkboxes.forEach(checkbox => {
                            checkbox.checked = this.checked;
                        });
                        toggleBulkDeleteButton();
                    });
                }

                checkboxes.forEach(checkbox => {
                    checkbox.addEventListener('change', function() {
                        if (!this.checked) {
                            selectAll.checked = false;
                        } else if (Array.from(checkboxes).every(c => c.checked)) {
                            selectAll.checked = true;
                        }
                        toggleBulkDeleteButton();
                    });
                });

                if (bulkDeleteBtn) {
                    bulkDeleteBtn.addEventListener('click', function(e) {
                        e.preventDefault();

                        const checkedCount = document.querySelectorAll('.product-checkbox:checked').length;
                        if (checkedCount === 0) {
                            toastr.error('Please select at least one product to delete.');
                            return;
                        }
                        bulkDeleteCount.innerText = checkedCount;
                        bulkDeleteModal.show();
                    });
                }

                if (confirmBulkDeleteBtn) {
                    confirmBulkDeleteBtn.addEventListener('click', function() {
                        bulkDeleteForm.submit();
                    });
                }
            });
        </script>

        <script>
            // ✅ START: Add this new code for the dropdown
            const perPageSelect = document.getElementById('perPageSelect');
            if (perPageSelect) {
                perPageSelect.addEventListener('change', function() {
                    const perPage = this.value;
                    const currentUrl = new URL(window.location.href);

                    // Set 'per_page' param
                    currentUrl.searchParams.set('per_page', perPage);

                    // Reset to page 1 when changing number of rows
                    currentUrl.searchParams.set('page', '1');

                    window.location.href = currentUrl.toString();
                });
            }
            // ✅ END: New code
        </script>
    </div>
@endsection
