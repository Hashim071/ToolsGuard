<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice - {{ $invoice->invoice_no }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .invoice-box {
            width: 100%;
            max-width: 700px;
            /* A4 portrait ke liye safe */
            margin: auto;
            padding: 20px;
            background: #fff;
            box-sizing: border-box;
        }

        .header {
            background: #000;
            color: #fff;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            /* Ensure relative positioning for absolute positioning */
        }

        .logo-wrapper {
            position: absolute;
            right: 20px;
            top: 20px;
        }


        .invoice-title {
            margin: 0;
            font-size: 28px;
            letter-spacing: 2px;
        }

        .invoice-no {
            margin: 5px 0 0;
            font-size: 14px;
            font-weight: normal;
        }


        .logo {
            height: 50px;
            object-fit: contain;
        }

        /* Info Section */
        .info {
            padding: 20px;
        }

        .info-table {
            width: 100%;
        }

        .info-table td {
            padding: 5px 0;
            font-size: 14px;
        }

        /* Items Table */
        .items {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            table-layout: fixed;
            /* ✅ Equal column widths */
        }

        .items th,
        .items td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 12px;
            /* ✅ Small font so it fits */
            word-wrap: break-word;
            /* ✅ Prevent text overflow */
            text-align: center;
        }

        .items th {
            background: #000;
            color: #fff;
        }

        /* ✅ Black header row */

        /* Totals Table */
        .totals {
            width: 100%;
            max-width: 300px;
            float: right;
            margin-top: 20px;
            border-collapse: collapse;
            font-size: 12px;
        }

        .totals td {
            padding: 6px 10px;
            font-size: 14px;
        }

        .totals tr td:first-child {
            text-align: left;
        }

        .totals tr td:last-child {
            text-align: right;
        }

        .grand-total {
            font-weight: bold;
            background: #000;
            color: #fff;
        }

        /* Footer */
        .footer {
            margin-top: 60px;
            font-size: 14px;
        }

        .footer p {
            margin: 3px 0;
        }

        .stamp {
            text-align: right;
            margin-top: 50px;
        }

        .thankyou {
            margin-top: 40px;
            background: #000;
            color: #fff;
            text-align: center;
            padding: 12px;
            font-weight: bold;
        }

        /* ✅ Thank You */
    </style>
</head>

<body onload="window.print()">

    <div class="invoice-box">

        <div class="header">
            <div>
                <h2 class="mb-0">INVOICE</h2>
                <h6 class="mb-0">Invoice No: {{ $invoice->invoice_no }}</h6>
            </div>

            <div class="logo-wrapper">
                <img src="{{ public_path('assets/images/logo/Tools-guard-white.png') }}" alt="Logo"
                    style="height:50px;">
            </div>
        </div>


        <!-- Invoice Info -->
        <div class="info">
            <table class="info-table">
                <tr>
                    {{-- <td><strong>INVOICE NO:</strong> {{ $invoice->invoice_no }}</td> --}}
                    <td style="text-align:right;"><strong>Bill to:</strong> {{ $invoice->billed_name }}</td>
                </tr>
                <tr>
                    <td><strong>Account:</strong> {{ $invoice->account_number }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td><strong>Bank:</strong> {{ $invoice->bank_name }}</td>
                    <td></td>
                </tr>
                <tr>
                    <td><strong>Mode:</strong> {{ $invoice->payment_mode }}</td>
                    <td style="text-align:right;"><strong>Date:</strong> {{ $invoice->invoice_date }}</td>
                </tr>
            </table>
        </div>

        <!-- Items -->
        <table class="items">
            <thead>
                <tr>
                    <th style="width:50%;">Description</th>
                    <th style="width:15%;">Qty</th>
                    <th style="width:15%;">Price</th>
                    <th style="width:20%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr>
                        <td style="text-align:left;">{{ $item->item_name }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>${{ number_format($item->price, 2) }}</td>
                        <td>${{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Totals -->
        <table class="totals">
            <tr>
                <td>Sub Total</td>
                <td>${{ number_format($invoice->sub_total, 2) }}</td>
            </tr>
            <tr>
                <td>Discount</td>
                <td>${{ number_format($invoice->discount, 2) }}</td>
            </tr>
            <tr>
                <td>Tax</td>
                <td>${{ number_format($invoice->tax, 2) }}</td>
            </tr>
            <tr class="grand-total">
                <td>Grand Total</td>
                <td>${{ number_format($invoice->grand_total, 2) }}</td>
            </tr>
        </table>
        <div style="clear:both;"></div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Information:</strong></p>
            <p>Website : www.toolsgard.pk</p>
            <p>Contact : 0319-5229597</p>
            <p>Email : toolsgard@gmail.com</p>
            <div class="stamp">
                <p>________________________</p>
                <p>Stamp</p>
            </div>
        </div>

        <!-- Thank you -->
        <div class="thankyou">THANK YOU</div>
    </div>
</body>

</html>
