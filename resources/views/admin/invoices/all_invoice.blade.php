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
                    <li><span class="text-main-600 fw-normal text-15">Manage Invoices</span></li>
                </ul>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Create New Invoice</h5>
            </div>
            <div class="card-body">
                {{-- General Error Display Block --}}
                @if ($errors->any())
                    <div class="alert alert-danger mb-4">
                        <strong>Whoops! Please fix the following issues:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('invoices.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Invoice No</label>
                            <input type="text" name="invoice_no"
                                class="form-control @error('invoice_no') is-invalid @enderror"
                                value="{{ old('invoice_no') }}" required>
                            @error('invoice_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="invoice_date"
                                class="form-control @error('invoice_date') is-invalid @enderror"
                                value="{{ old('invoice_date', date('Y-m-d')) }}">
                            @error('invoice_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="bank_name"
                                class="form-control @error('bank_name') is-invalid @enderror" value="{{ old('bank_name') }}"
                                placeholder="e.g. UBL">
                            @error('bank_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Account No</label>
                            <input type="text" name="account_number"
                                class="form-control @error('account_number') is-invalid @enderror"
                                value="{{ old('account_number') }}" placeholder="1234567890">
                            @error('account_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Payment Mode</label>
                            <select name="payment_mode" class="form-control @error('payment_mode') is-invalid @enderror">
                                <option value="Cash" @if (old('payment_mode') == 'Cash') selected @endif>Cash</option>
                                <option value="Card" @if (old('payment_mode') == 'Card') selected @endif>Card</option>
                                <option value="Bank" @if (old('payment_mode') == 'Bank') selected @endif>Bank Transfer
                                </option>
                            </select>
                            @error('payment_mode')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h6 class="mt-4">Billed To</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <input type="text" name="billed_name"
                                class="form-control @error('billed_name') is-invalid @enderror"
                                value="{{ old('billed_name') }}" placeholder="Name" required>
                            @error('billed_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <input type="email" name="billed_email"
                                class="form-control @error('billed_email') is-invalid @enderror"
                                value="{{ old('billed_email') }}" placeholder="Email">
                            @error('billed_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="billed_phone"
                                class="form-control @error('billed_phone') is-invalid @enderror"
                                value="{{ old('billed_phone') }}" placeholder="Phone">
                            @error('billed_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-12">
                            <input type="text" name="billed_address"
                                class="form-control @error('billed_address') is-invalid @enderror"
                                value="{{ old('billed_address') }}" placeholder="Address">
                            @error('billed_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h6 class="mt-4">From</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <input type="text" name="from_name"
                                class="form-control @error('from_name') is-invalid @enderror"
                                value="{{ old('from_name') }}" placeholder="Your Name" required>
                            @error('from_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <input type="email" name="from_email"
                                class="form-control @error('from_email') is-invalid @enderror"
                                value="{{ old('from_email') }}" placeholder="Your Email">
                            @error('from_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="from_address"
                                class="form-control @error('from_address') is-invalid @enderror"
                                value="{{ old('from_address') }}" placeholder="Your Address">
                            @error('from_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <h6 class="mt-4">Invoice Items</h6>
                    <div id="invoice-items">
                        @foreach (old('items', [['item_name' => '', 'quantity' => 1, 'price' => '']]) as $index => $item)
                            <div class="row g-3 mb-3 invoice-item">
                                <div class="col-md-4">
                                    <input type="text" name="items[{{ $index }}][item_name]"
                                        class="form-control @error('items.' . $index . '.item_name') is-invalid @enderror"
                                        value="{{ $item['item_name'] ?? '' }}" placeholder="Item Name" required>
                                    @error('items.' . $index . '.item_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="items[{{ $index }}][quantity]"
                                        class="form-control @error('items.' . $index . '.quantity') is-invalid @enderror"
                                        value="{{ $item['quantity'] ?? 1 }}" min="1" required>
                                    @error('items.' . $index . '.quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-2">
                                    <input type="number" name="items[{{ $index }}][price]"
                                        class="form-control @error('items.' . $index . '.price') is-invalid @enderror"
                                        value="{{ $item['price'] ?? '' }}" step="0.01" placeholder="Price" required>
                                    @error('items.' . $index . '.price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-2 d-flex align-items-center">
                                    <button type="button" class="btn btn-danger remove-item">X</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-secondary mb-3" id="add-item">+ Add Item</button>

                    <div class="row g-3 mt-3">
                        <div class="col-md-3">
                            <label class="form-label">Discount</label>
                            <input type="number" name="discount"
                                class="form-control @error('discount') is-invalid @enderror" step="0.01"
                                value="{{ old('discount', 0) }}">
                            @error('discount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tax</label>
                            <input type="number" name="tax" class="form-control @error('tax') is-invalid @enderror"
                                step="0.01" value="{{ old('tax', 0) }}">
                            @error('tax')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Paid Status</label>
                            <select name="is_paid" class="form-control @error('is_paid') is-invalid @enderror">
                                <option value="0" @if (old('is_paid') == '0') selected @endif>Unpaid</option>
                                <option value="1" @if (old('is_paid') == '1') selected @endif>Paid</option>
                            </select>
                            @error('is_paid')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-main">Save Invoice</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card overflow-hidden mt-20">
            <div class="card-body p-0 overflow-x-auto">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="h6 text-gray-300">Invoice No</th>
                            <th class="h6 text-gray-300">Date</th>
                            <th class="h6 text-gray-300">Billed To</th>
                            <th class="h6 text-gray-300">Grand Total</th>
                            <th class="h6 text-gray-300">Status</th>
                            <th class="h6 text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoices as $invoice)
                            <tr>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $invoice->invoice_no }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $invoice->invoice_date }}</span></td>
                                <td><span class="h6 mb-0 fw-medium text-gray-300">{{ $invoice->billed_name }}</span></td>
                                <td><span
                                        class="h6 mb-0 fw-medium text-gray-300"><strong>${{ number_format($invoice->grand_total, 2) }}</strong></span>
                                </td>
                                <td>
                                    @if ($invoice->is_paid)
                                        <span class="badge bg-success">Paid</span>
                                    @else
                                        <span class="badge bg-danger">Unpaid</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('invoices.download', $invoice->id) }}"
                                        class="bg-info-50 text-info-600 py-2 px-14 rounded-pill hover-bg-info-600 hover-text-white">
                                        Download
                                    </a>

                                    <button type="button"
                                        class="bg-main-50 text-main-600 py-2 px-14 rounded-pill hover-bg-main-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#editInvoiceModal{{ $invoice->id }}">
                                        Edit
                                    </button>

                                    <button type="button"
                                        class="bg-danger-50 text-danger-600 py-2 px-14 rounded-pill hover-bg-danger-600 hover-text-white"
                                        data-bs-toggle="modal" data-bs-target="#deleteInvoiceModal{{ $invoice->id }}">
                                        Delete
                                    </button>
                                </td>
                            </tr>

                            <div class="modal fade" id="editInvoiceModal{{ $invoice->id }}" tabindex="-1"
                                aria-labelledby="editInvoiceModalLabel{{ $invoice->id }}" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="editInvoiceModalLabel{{ $invoice->id }}">Edit
                                                Invoice #{{ $invoice->invoice_no }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('invoices.update', $invoice->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-3">
                                                        <label class="form-label">Invoice No</label>
                                                        <input type="text" class="form-control"
                                                            value="{{ $invoice->invoice_no }}" readonly>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Date</label>
                                                        <input type="date" name="invoice_date" class="form-control"
                                                            value="{{ $invoice->invoice_date }}">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Bank Name</label>
                                                        <input type="text" name="bank_name" class="form-control"
                                                            value="{{ $invoice->bank_name }}" placeholder="e.g. UBL">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Account No</label>
                                                        <input type="text" name="account_number" class="form-control"
                                                            value="{{ $invoice->account_number }}"
                                                            placeholder="1234567890">
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Payment Mode</label>
                                                        <select name="payment_mode" class="form-control">
                                                            <option value="Cash"
                                                                @if ($invoice->payment_mode == 'Cash') selected @endif>Cash
                                                            </option>
                                                            <option value="Card"
                                                                @if ($invoice->payment_mode == 'Card') selected @endif>Card
                                                            </option>
                                                            <option value="Bank"
                                                                @if ($invoice->payment_mode == 'Bank') selected @endif>Bank
                                                                Transfer</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <h6 class="mt-3">Billed To</h6>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-4"><input type="text" name="billed_name"
                                                            class="form-control" value="{{ $invoice->billed_name }}"
                                                            placeholder="Name" required></div>
                                                    <div class="col-md-4"><input type="email" name="billed_email"
                                                            class="form-control" value="{{ $invoice->billed_email }}"
                                                            placeholder="Email"></div>
                                                    <div class="col-md-4"><input type="text" name="billed_phone"
                                                            class="form-control" value="{{ $invoice->billed_phone }}"
                                                            placeholder="Phone"></div>
                                                    <div class="col-md-12"><input type="text" name="billed_address"
                                                            class="form-control" value="{{ $invoice->billed_address }}"
                                                            placeholder="Address"></div>
                                                </div>

                                                <h6 class="mt-3">From</h6>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-4"><input type="text" name="from_name"
                                                            class="form-control" value="{{ $invoice->from_name }}"
                                                            placeholder="Your Name" required></div>
                                                    <div class="col-md-4"><input type="email" name="from_email"
                                                            class="form-control" value="{{ $invoice->from_email }}"
                                                            placeholder="Your Email"></div>
                                                    <div class="col-md-4"><input type="text" name="from_address"
                                                            class="form-control" value="{{ $invoice->from_address }}"
                                                            placeholder="Your Address"></div>
                                                </div>

                                                <h6 class="mt-3">Invoice Items</h6>
                                                <div class="invoice-items-container">
                                                    @foreach ($invoice->items as $index => $item)
                                                        <div class="row g-3 mb-3 invoice-item">
                                                            <div class="col-md-4"><input type="text"
                                                                    name="items[{{ $index }}][item_name]"
                                                                    class="form-control" value="{{ $item->item_name }}"
                                                                    placeholder="Item Name" required></div>
                                                            <div class="col-md-2"><input type="number"
                                                                    name="items[{{ $index }}][quantity]"
                                                                    class="form-control" value="{{ $item->quantity }}"
                                                                    min="1" required></div>
                                                            <div class="col-md-2"><input type="number"
                                                                    name="items[{{ $index }}][price]"
                                                                    class="form-control" value="{{ $item->price }}"
                                                                    step="0.01" placeholder="Price" required></div>
                                                            <div class="col-md-2 d-flex align-items-center"><button
                                                                    type="button"
                                                                    class="btn btn-danger remove-item">X</button></div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-secondary mb-3 add-item-btn">+ Add
                                                    Item</button>

                                                <div class="row g-3 mt-3">
                                                    <div class="col-md-3"><label class="form-label">Discount</label><input
                                                            type="number" name="discount" class="form-control"
                                                            value="{{ $invoice->discount }}" step="0.01"></div>
                                                    <div class="col-md-3"><label class="form-label">Tax</label><input
                                                            type="number" name="tax" class="form-control"
                                                            value="{{ $invoice->tax }}" step="0.01"></div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Paid Status</label>
                                                        <select name="is_paid" class="form-control">
                                                            <option value="0"
                                                                @if (!$invoice->is_paid) selected @endif>Unpaid
                                                            </option>
                                                            <option value="1"
                                                                @if ($invoice->is_paid) selected @endif>Paid
                                                            </option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="modal-footer mt-4">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Close</button>
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="modal fade" id="deleteInvoiceModal{{ $invoice->id }}" tabindex="-1"
                                aria-labelledby="deleteInvoiceModalLabel{{ $invoice->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="deleteInvoiceModalLabel{{ $invoice->id }}">
                                                Confirm Deletion</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Are you sure you want to delete Invoice
                                                <strong>#{{ $invoice->invoice_no }}</strong>?</p>
                                            <p class="text-danger">This action cannot be undone.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No invoices found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="card-footer">
                    {{ $invoices->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- ✅ Scripts for Dynamic Items (Add/Remove) --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- SCRIPT FOR CREATE FORM ---
            let createItemIndex = {{ count(old('items', [['']])) }}; // Start index based on old input
            document.getElementById('add-item').addEventListener('click', function() {
                const container = document.getElementById('invoice-items');
                const newRow = document.createElement('div');
                newRow.classList.add('row', 'g-3', 'mb-3', 'invoice-item');
                newRow.innerHTML = `
                    <div class="col-md-4"><input type="text" name="items[${createItemIndex}][item_name]" class="form-control" placeholder="Item Name" required></div>
                    <div class="col-md-2"><input type="number" name="items[${createItemIndex}][quantity]" class="form-control" value="1" min="1" required></div>
                    <div class="col-md-2"><input type="number" name="items[${createItemIndex}][price]" class="form-control" step="0.01" placeholder="Price" required></div>
                    <div class="col-md-2 d-flex align-items-center"><button type="button" class="btn btn-danger remove-item">X</button></div>
                `;
                container.appendChild(newRow);
                createItemIndex++;
            });

            // --- GENERIC SCRIPT FOR ALL FORMS (CREATE + EDIT MODALS) ---
            document.body.addEventListener('click', function(e) {
                // For removing items
                if (e.target.classList.contains('remove-item')) {
                    const container = e.target.closest('.invoice-items-container, #invoice-items');
                    if (container.querySelectorAll('.invoice-item').length > 1) {
                        e.target.closest('.invoice-item').remove();
                    } else {
                        alert('You must have at least one invoice item.');
                    }
                }
                // For adding items in EDIT modals
                if (e.target.classList.contains('add-item-btn')) {
                    const container = e.target.previousElementSibling;
                    const lastItem = container.querySelector('.invoice-item:last-child');
                    const newIndex = lastItem ? parseInt(lastItem.querySelector('input[name*="[quantity]"]')
                        .name.match(/\[(\d+)\]/)[1]) + 1 : 0;
                    const newItem = document.createElement('div');
                    newItem.classList.add('row', 'g-3', 'mb-3', 'invoice-item');
                    newItem.innerHTML = `
                        <div class="col-md-4"><input type="text" name="items[${newIndex}][item_name]" class="form-control" placeholder="Item Name" required></div>
                        <div class="col-md-2"><input type="number" name="items[${newIndex}][quantity]" class="form-control" value="1" min="1" required></div>
                        <div class="col-md-2"><input type="number" name="items[${newIndex}][price]" class="form-control" step="0.01" placeholder="Price" required></div>
                        <div class="col-md-2 d-flex align-items-center"><button type="button" class="btn btn-danger remove-item">X</button></div>
                     `;
                    container.appendChild(newItem);
                }
            });
        });
    </script>
@endsection
