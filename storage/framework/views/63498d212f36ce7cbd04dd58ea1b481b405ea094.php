
<?php $__env->startSection('title', 'Order Invoice'); ?>
<?php $__env->startSection('content'); ?>
    <style>
        .customer-invoice {
            margin: 25px 0;
        }

        .invoice_btn {
            margin-bottom: 15px;
        }

        p {
            margin: 0;
        }

        td {
            font-size: 16px;
        }

        @page {
            margin: 0px;
        }

        @media print {
            .invoice-innter {
                margin-left: -120px !important;
            }

            .invoice_btn {
                margin-bottom: 0 !important;
            }

            td {
                font-size: 18px;
            }

            p {
                margin: 0;
            }

            header,
            footer,
            .no-print,
            .left-side-menu,
            .navbar-custom {
                display: none !important;
            }
        }

        

    .table>:not(caption)>*>* {
    padding: 0px 0px;
    background-color: var(--ct-table-bg);
    border-bottom-width: 1px;
    -webkit-box-shadow: inset 0 0 0 9999px var(--ct-table-accent-bg);
    box-shadow: inset 0 0 0 9999px var(--ct-table-accent-bg);
}

p{
    font-size: 11px !important;
}

@media print {

    .print-page {
        display: flex;
        flex-wrap: wrap;
        width: 100%;
        page-break-after: always;
    }

    .invoice-copy {
        width: 100%;
        box-sizing: border-box;
        padding: 10px;
    }

    .invoice-innter {
        width: 100% !important;
        transform: scale(0.95);
        transform-origin: top left;
        border: 1px dashed #999;
        padding: 10px;
    }

    body {
        margin: 0;
    }
}

    
    </style>


    <section class="customer-invoice ">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <a href="<?php echo e(route('admin.orders', ['slug' => 'all'])); ?>" class="no-print"><strong><i
                                class="fe-arrow-left"></i> Back To Order</strong></a>
                </div>
                <div class="col-sm-6">
                    <button onclick="printFunction()"class="no-print btn btn-xs btn-success waves-effect waves-light"><i
                            class="fa fa-print"></i></button>
                </div>
                <div class="col-sm-12 mt-3">
                    <div class="print-page">
                    
                                <div class="invoice-innter"
                                    style="width:760px;margin: 0 auto;background: #fff;overflow: hidden;padding: 30px;padding-top: 0;">
                                    
                                    <div class="invoice-copy">
                                            <table style="width:100%">
                                                <tr>
                                                    <td style="width: 52%;float: left;padding-top: 15px;padding-right: 10px;">
                                                        
                                                        <p style="font-size: 12px; color: #222; margin: 2px 0;"><strong>Payment
                                                                Method:</strong> <span
                                                                style="text-transform: uppercase;"><?php echo e($order->payment ? $order->payment->payment_method : ''); ?></span>
                                                        </p>
                                                        <p
                                                                style="font-size: 15px; color: #222;font-weight:bold; transform: skew(0 deg);  padding-right: 18px">
                                                                Invoice ID : <strong>#<?php echo e($order->invoice_id); ?></strong></p>
                                                        <p
                                                            style="font-size: 15px; color: #222;font-weight:bold; transform: skew(0deg);  padding-right: 32px">
                                                            Invoice Date: <strong><?php echo e($order->created_at->format('d-m-y')); ?></strong></span>
                                                        </p>
                                                        <div class="invoice_form">
                                                            <p style="font-size:16px;line-height:1.8;color:#222"><strong>Invoice From: <?php echo e($generalsetting->name); ?></strong>
                                                            </p>
                                                    
                                                            <p style="font-size:16px;line-height:1.8;color:#222">phone: <?php echo e($contact->phone); ?> , email : <?php echo e($contact->email); ?></p>

                                                            <p style="font-size:16px;line-height:1.8;color:#222"><?php echo e($contact->address); ?></p>
                                                        </div>
                                                    </td>
                                                    <td style="width:40%;float: left;">
                                                        <div class="invoice-bar"
                                                            style=" background: #4DBC60; transform: skew(38deg); width: 100%; margin-left: 6px; padding: 0px 60px; ">
                                                            <!-- <p
                                                                style="font-size: 30px; color: #fff; transform: skew(-38deg); text-transform: uppercase; text-align: right; font-weight: bold;">
                                                                Invoice</p> -->
                                                        </div>
                                                        <!-- <div class="invoice-bar"
                                                            style="background: #fff; transform: skew(36deg); width: 72%; margin-left: 182px; padding: 12px 32px; margin-top: 6px;">
                                                        


                                                        </div> -->
                                                        <div class="invoice_to" style="padding-top: 3px;">
                                                            <p style="font-size:16px;line-height:1.8;color:#222;text-align: right;">
                                                                Invoice To: <?php echo e($order->shipping ? $order->shipping->name : ''); ?></p>
                                                            
                                                            <p style="font-size:16px;line-height:1.8;color:#222;text-align: right;">
                                                                <?php echo e($order->shipping ? $order->shipping->phone : ''); ?>, <?php echo e($order->shipping ? $order->shipping->address : ''); ?> ,  <?php echo e($order->shipping ? $order->shipping->area : ''); ?></p>
                                                            
                                                        </div>

                                                        <div>
                                                        <span>
                                                            <?php echo \SimpleSoftwareIO\QrCode\Facades\QrCode::size(70)
                                                            ->generate(route('customer.order_track_result', ['invoice_id' => $order->invoice_id])); ?>


                                                        </span> 

                                                            <img src="<?php echo e(asset($generalsetting->white_logo)); ?>" 
                                                            style="margin-top: 0px !important; width: 60px;" alt="">


                                                        </div>

                                                        


                                                    </td>
                                                    <td>
                                                    
                                                        
                                                <table class="table" style="width: 180px; margin-bottom: 0px;">
                                                    <tbody style="background:#f1f9f8">
                                                        <tr>
                                                            <td><strong>SubTotal</strong></td>
                                                            <td><strong>৳<?php echo e($order->orderdetails->sum('sale_price')); ?></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Shipping(+)</strong></td>
                                                            <td><strong>৳<?php echo e($order->shipping_charge); ?></strong></td>
                                                        </tr>
                                                        <tr>
                                                            <td><strong>Discount(-)</strong></td>
                                                            <td><strong>৳<?php echo e($order->discount); ?></strong></td>
                                                        </tr>
                                                        <tr style="background:#4DBC60;color:#fff">
                                                            <td><strong>Final Total</strong></td>
                                                            <td><strong>৳<?php echo e($order->amount); ?></strong></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                                    </td>
                                                    
                                                    

                                                </tr>
                                            </table>


                                        </div>
                                        
                                            <!-- <table class="table" style="margin-top: 0px;margin-bottom: 0;">
                                                <thead style="background: #4DBC60; color: #fff;">
                                                    <tr>
                                                        <th>SL</th>
                                                        <th>Product</th>
                                                        <th>Price</th>
                                                        <th>Qty</th>
                                                        <th>Total</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = $order->orderdetails; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td><?php echo e($loop->iteration); ?></td>
                                                            <td><?php echo e($value->product_name); ?> <br>
                                                                <?php if($value->product_size): ?>
                                                                    <small>Size: <?php echo e($value->product_size); ?></small>
                                                                    <?php endif; ?> <?php if($value->product_color): ?>
                                                                        <small>Color: <?php echo e($value->product_color); ?></small>
                                                                    <?php endif; ?>
                                                            </td>
                                                            <td>৳<?php echo e($value->sale_price); ?></td>
                                                            <td><?php echo e($value->qty); ?></td>
                                                            <td>৳<?php echo e($value->sale_price * $value->qty); ?></td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table> -->
                                            <div class="invoice-bottom">
                                                <div class="terms-condition"
                                                    style="overflow: hidden; width: 100%; text-align: center; padding: 0px 0; border-top: 1px solid #ddd;">
                                                    <h5 style="font-style: italic;"><a
                                                            href="<?php echo e(route('page', ['slug' => 'terms-condition'])); ?>">Terms & Conditions</a></h5>
                                                    <p style="text-align: center; font-style: italic; font-size: 15px; margin-top: 10px;">* This
                                                        is a computer generated invoice, does not require any signature.</p>
                                                </div>
                                            </div>
                                        </div>


                                </div>
            </div>
        </div>
    </section>
    <script>
        function printFunction() {
            window.print();
        }
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/hello/Documents/laravel/genzeefashion_new/resources/views/backEnd/order/invoice.blade.php ENDPATH**/ ?>