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
                    <li><span class="text-main-600 fw-normal text-15">Manage Products</span></li>
                </ul>
            </div>
        </div>

        <!-- ✅ Add Product Form -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Product</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('manager.products.store') }}" method="POST">
                    @csrf

                    <!-- Row 1: Code | Name | Category | Quantity -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Code</label>
                            <input type="text" name="code" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-control" required>
                                <option value="">-- Select --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Quantity</label>
                            <input type="number" name="quantity" class="form-control" required>
                        </div>
                    </div>

                    <!-- Row 2: Retail Price | Actual Price | Status -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Retail Price</label>
                            <input type="number" name="retail_price" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Actual Price</label>
                            <input type="number" name="actual_price" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 3: Action | Submit Button -->
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Action</label>
                            <select name="action" class="form-control">
                                <option value="available">Available</option>
                                <option value="out_of_stock">Out of Stock</option>
                            </select>
                        </div>
                        <div class="col-md-8 d-flex align-items-end">
                            <button type="submit" class="btn btn-main mt-2 w-100">Save</button>
                        </div>
                    </div>
                </form>
            </div>

        </div>


        <!-- ✅ Products Table -->
        <div class="card overflow-hidden mt-20">

            <div class="d-flex justify-content-end flex-wrap gap-8 mt-20 mb-20 px-20">
                <button type="button" class="btn btn-danger text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#importProductModal">
                    Import
                </button>

                <a href="{{ route('manager.products.export') }}"
                    class="btn btn-success text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8">
                    Export
                </a>
            </div>
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Code</th>
                            <th class="h6 text-gray-300">Product Name</th>
                            <th class="h6 text-gray-300">Category</th>
                            <th class="h6 text-gray-300">Retail Price</th>
                            <th class="h6 text-gray-300">Actual Price</th>
                            <th class="h6 text-gray-300">Quantity</th>
                            <th class="h6 text-gray-300">Status</th>
                            <th class="h6 text-gray-300">Action</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->code }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->name }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ $product->category->name ?? 'N/A' }}</span>
                                </td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->retail_price }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->actual_price }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $product->quantity }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst($product->status) }}</span>
                                </td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300">{{ ucfirst(str_replace('_', ' ', $product->action)) }}</span>
                                </td>
                                <td>
                                    <!-- Edit -->
                                    <button type="button"
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editProductModal{{ $product->id }}">
                                        Edit
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- ✅ Pagination Footer --}}
                <div class="card-footer flex-between flex-wrap">
                    <span class="text-gray-900">
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }}
                        entries
                    </span>

                    <ul class="pagination flex-align flex-wrap">
                        {{-- Previous Page Link --}}
                        @if ($products->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $products->previousPageUrl() }}"
                                    class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&laquo;</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($products->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $products->currentPage())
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
                        @if ($products->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $products->nextPageUrl() }}"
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

        <!-- ✅ Edit & Delete Modals -->
        @foreach ($products as $product)
            <!-- Edit Modal -->
            <div class="modal fade" id="editProductModal{{ $product->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form action="{{ route('manager.products.update', $product->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Product</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body row g-3">
                                <div class="col-md-3">
                                    <label class="form-label">Code</label>
                                    <input type="text" name="code" class="form-control"
                                        value="{{ $product->code }}" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" name="name" class="form-control"
                                        value="{{ $product->name }}" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label">Category</label>
                                    <select name="category_id" class="form-control">
                                        @foreach ($categories as $cat)
                                            <option value="{{ $cat->id }}"
                                                {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                                                {{ $cat->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Retail Price</label>
                                    <input type="number" name="retail_price" class="form-control"
                                        value="{{ $product->retail_price }}" step="0.01">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Actual Price</label>
                                    <input type="number" name="actual_price" class="form-control"
                                        value="{{ $product->actual_price }}" step="0.01">
                                </div>
                                <div class="col-md-2">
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
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-main">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach

        <!-- Import Modal -->
        <div class="modal fade" id="importProductModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('manager.products.import') }}" method="POST" enctype="multipart/form-data">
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

    </div>
@endsection
