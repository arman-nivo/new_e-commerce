<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Print</title>

    <link rel="stylesheet" href="{{ asset('public/frontEnd/css/bootstrap.min.css') }}">

    <style>
        body {
            background: #f1f2f5;
            margin: 0;
        }

        @page {
            margin: 10mm;
        }

        .no-print {
            margin: 15px 0;
            text-align: center;
        }

        /* PRINT LAYOUT */
        @media print {

            .no-print,
            header,
            footer,
            .navbar-custom,
            .left-side-menu {
                display: none !important;
            }

            .print-page {
                page-break-after: always;
            }

            .invoice-wrapper {
                width: 100%;
                margin-bottom: 15px;
            }

            .invoice-inner {
                border: 1px dashed #999;
                padding: 10px;
                transform: scale(0.95);
                transform-origin: top left;
            }

            p, td {
                font-size: 14px !important;
                margin: 0;
            }
        }

        .invoice-inner {
            background: #fff;
            padding: 0px 25px;
        }

        .summary-table td {
            padding: 2px 4px;
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" class="btn btn-success btn-sm">
        Print
    </button>
</div>

<section>
    <div class="container">
        {{-- GROUP ORDERS: 3 PER PAGE --}}
        @foreach($orders->chunk(3) as $group)
            <div class="print-page">

                @foreach($group as $order)
                    <div class="invoice-wrapper">
                        <div class="invoice-inner">

                            <table width="100%">
                                <tr>
                                    <div style=" display: flex; flex-direction: row; justify-content: space-between;align-items: center;">
                                        <span>
                                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)
                                            ->generate(route('customer.order_track_result', ['invoice_id' => $order->invoice_id])) !!}

                                        </span> 
                                        <h1> Invoice </h1>

                                            <img src="{{ asset($generalsetting->white_logo) }}" 
                                            style="margin-top: 0px !important; width: 80px;" alt="">


                                    </div>
                                </tr>
                                <tr  >
                                    {{-- LEFT --}}
                                    <td width="40%" valign="top">
                                        <p><strong>Payment:</strong>
                                            {{ $order->payment?->payment_method }}
                                        </p>
                                        <p style="margin-top:5px;"><strong>From:</strong> {{ $generalsetting->name }}</p>
                                        <p>{{ $contact->phone }} | {{ $contact->email }}</p>
                                        <p>{{ $contact->address }}</p>
                                    </td>

                                    {{-- RIGHT --}}
                                    <td width="40%" valign="top" align="left">
                                        <p><strong>Invoice:</strong> #{{ $order->invoice_id }}</p>
                                        <p><strong>Date:</strong> {{ $order->created_at->format('d-m-Y') }}</p>
                                        <p><strong>To:</strong> {{ $order->shipping?->name }}</p>
                                        <p>{{ $order->shipping?->phone }}</p>
                                        <p>{{ $order->shipping?->address }},
                                        {{ $order->shipping?->area }}</p>
                                        <p>Shipping Charge : ৳{{ $order->shipping_charge }}</p>

                                       
                                    </td>

                                    {{-- TOTAL --}}
                                    <td width="20%" valign="top">
                                        <table class="table table-bordered summary-table">
                                            <tr>
                                                <td>Sub Total : </td>
                                                <td>৳{{ $order->orderdetails->sum(fn($d) => $d->sale_price * $d->qty) }}</td>
                                            </tr>
                                            <tr>
                                                <td>Shipping Charge : </td>
                                                <td>৳{{ $order->shipping_charge }}</td>
                                            </tr>
                                            <tr>
                                                <td>Discount : </td>
                                                <td>৳{{ $order->discount }}</td>
                                            </tr>
                                            <tr class="bg-success text-white">
                                                <td>Total : </td>
                                                <td>৳{{ $order->amount }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- <div style="text-align:center;border-top:1px solid #ddd;margin-top:5px;">
                                <small>
                                    * Computer generated invoice. No signature required.
                                </small>
                            </div> -->

                        </div>
                    </div>
                @endforeach

            </div>
        @endforeach
    </div>
</section>


</body>
</html>
