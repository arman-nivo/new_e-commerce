<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Print</title>

    <link rel="stylesheet" href="<?php echo e(asset('public/frontEnd/css/bootstrap.min.css')); ?>">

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
        
        <?php $__currentLoopData = $orders->chunk(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="print-page">

                <?php $__currentLoopData = $group; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="invoice-wrapper">
                        <div class="invoice-inner">

                            <table width="100%">
                                <tr>
                                    <div style=" display: flex; flex-direction: row; justify-content: space-between;align-items: center;">
                                        <span>
                                            <?php echo \SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)
                                            ->generate(route('customer.order_track_result', ['invoice_id' => $order->invoice_id])); ?>


                                        </span> 
                                        <h1> Invoice </h1>

                                            <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" 
                                            style="margin-top: 0px !important; width: 80px;" alt="">


                                    </div>
                                </tr>
                                <tr  >
                                    
                                    <td width="40%" valign="top">
                                        <p><strong>Payment:</strong>
                                            <?php echo e($order->payment?->payment_method); ?>

                                        </p>
                                        <p style="margin-top:5px;"><strong>From:</strong> <?php echo e($generalsetting->name); ?></p>
                                        <p><?php echo e($contact->phone); ?> | <?php echo e($contact->email); ?></p>
                                        <p><?php echo e($contact->address); ?></p>
                                    </td>

                                    
                                    <td width="40%" valign="top" align="left">
                                        <p><strong>Invoice:</strong> #<?php echo e($order->invoice_id); ?></p>
                                        <p><strong>Date:</strong> <?php echo e($order->created_at->format('d-m-Y')); ?></p>
                                        <p><strong>To:</strong> <?php echo e($order->shipping?->name); ?></p>
                                        <p><?php echo e($order->shipping?->phone); ?></p>
                                        <p><?php echo e($order->shipping?->address); ?>,
                                        <?php echo e($order->shipping?->area); ?></p>
                                        <p>Shipping Charge : ৳<?php echo e($order->shipping_charge); ?></p>

                                       
                                    </td>

                                    
                                    <td width="20%" valign="top">
                                        <table class="table table-bordered summary-table">
                                            <tr>
                                                <td>Sub Total : </td>
                                                <td>৳<?php echo e($order->orderdetails->sum(fn($d) => $d->sale_price * $d->qty)); ?></td>
                                            </tr>
                                            <tr>
                                                <td>Shipping Charge : </td>
                                                <td>৳<?php echo e($order->shipping_charge); ?></td>
                                            </tr>
                                            <tr>
                                                <td>Discount : </td>
                                                <td>৳<?php echo e($order->discount); ?></td>
                                            </tr>
                                            <tr class="bg-success text-white">
                                                <td>Total : </td>
                                                <td>৳<?php echo e($order->amount); ?></td>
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
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


</body>
</html>
<?php /**PATH /Users/hello/Documents/laravel/genzeefashion_new/resources/views/backEnd/order/print.blade.php ENDPATH**/ ?>