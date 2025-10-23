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

        <!-- ✅ Breadcrumb -->
        <div class="breadcrumb-with-buttons mb-24 flex-between flex-wrap gap-8">
            <div class="breadcrumb mb-24">
                <ul class="flex-align gap-4">
                    <li><a href="{{ route('admin.dashboard') }}"
                            class="text-gray-200 fw-normal text-15 hover-text-main-600">Home</a></li>
                    <li><span class="text-gray-500 fw-normal d-flex"><i class="ph ph-caret-right"></i></span></li>
                    <li><span class="text-main-600 fw-normal text-15">Manage Categories</span></li>
                </ul>
            </div>
        </div>

        <!-- ✅ Add Category Form (inline) -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Add New Category</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Category Name</label>
                            <input type="text" class="form-control" name="name" id="name" required>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-main mt-2">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- ✅ Categories Table -->
        <div class="card overflow-hidden mt-20">
            <div class="d-flex justify-content-end flex-wrap gap-8 mt-20 mb-20 px-20">
                <button type="button" class="btn btn-danger text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8"
                    data-bs-toggle="modal" data-bs-target="#importModal">
                    Import
                </button>

                <a href="{{ route('categories.export') }}"
                    class="btn btn-success text-sm btn-sm px-24 py-12 d-flex align-items-center gap-8">
                    Export
                </a>
            </div>

            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">ID</th>
                            <th class="h6 text-gray-300">Name</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $category->id }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $category->name }}</span></td>
                                <td>
                                    <!-- Edit -->
                                    <button type="button"
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                        Edit
                                    </button>
                                    <!-- Delete -->
                                    <button type="button"
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#deleteCategoryModal{{ $category->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{-- ✅ Pagination Footer --}}
                {{-- ✅ Pagination Footer with Dropdown --}}
                <div class="card-footer flex-between flex-wrap" style="gap: 16px;">

                    {{-- START: New "Rows per page" Dropdown --}}
                    <div class="d-flex align-items-center" style="gap: 8px;">
                        <label for="perPageSelect" class="form-label text-gray-900 mb-0">Rows per page:</label>
                        <select id="perPageSelect" class="form-select form-select-sm" style="width: auto;">
                            <option value="10" {{ $categories->perPage() == 10 ? 'selected' : '' }}>10</option>
                            <option value="25" {{ $categories->perPage() == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $categories->perPage() == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $categories->perPage() == 100 ? 'selected' : '' }}>100</option>
                            <option value="200" {{ $categories->perPage() == 200 ? 'selected' : '' }}>200</option>
                            <option value="300" {{ $categories->perPage() == 300 ? 'selected' : '' }}>300</option>
                            <option value="500" {{ $categories->perPage() == 500 ? 'selected' : '' }}>500</option>
                            <option value="750" {{ $categories->perPage() == 750 ? 'selected' : '' }}>750</option>
                        </select>
                    </div>
                    {{-- END: New Dropdown --}}

                    <span class="text-gray-900">
                        Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of
                        {{ $categories->total() }} entries
                    </span>

                    <ul class="pagination flex-align flex-wrap">
                        {{-- Previous Page Link --}}
                        @if ($categories->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&laquo;</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a href="{{ $categories->previousPageUrl() }}"
                                    class="page-link h-44 w-44 flex-center text-15 rounded-8 fw-medium">&laquo;</a>
                            </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @foreach ($categories->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $categories->currentPage())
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
                        @if ($categories->hasMorePages())
                            <li class="page-item">
                                <a href="{{ $categories->nextPageUrl() }}"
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
        @foreach ($categories as $category)
            <!-- Edit Modal -->
            <div class="modal fade" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <form action="{{ route('categories.update', $category->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Category Name</label>
                                    <input type="text" class="form-control" name="name"
                                        value="{{ $category->name }}" required>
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

            <!-- Delete Modal -->
            <div class="modal fade" id="deleteCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header">
                                <h5 class="modal-title">Delete Category</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p>Are you sure you want to delete <strong>{{ $category->name }}</strong>?</p>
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


        <!-- Import Modal -->
        <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('categories.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Import Categories</h5>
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {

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

        });
    </script>
@endsection
