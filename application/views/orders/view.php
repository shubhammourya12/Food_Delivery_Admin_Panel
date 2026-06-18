<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Order Details</h2>
        <a href="<?= site_url('orders') ?>" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back to Orders
        </a>
    </div>

    <div class="card shadow">

        <div class="card-header bg-dark text-white">
            <i class="fa fa-receipt"></i> Order #<?= $order->id ?>
        </div>

        <div class="card-body">

            <table class="table table-borderless">
                <tr>
                    <td><b>Customer</b></td>
                    <td><?= $order->customer_name ?></td>
                </tr>
                <tr>
                    <td><b>Food</b></td>
                    <td><?= $order->food_name ?></td>
                </tr>
                <tr>
                    <td><b>Quantity</b></td>
                    <td><?= $order->quantity ?></td>
                </tr>
                <tr>
                    <td><b>Total Amount</b></td>
                    <td>₹<?= $order->total_amount ?></td>
                </tr>
                <tr>
                    <td><b>Status</b></td>
                    <td>
                        <?php if($order->status == 'pending'): ?>
                            <span class="badge bg-warning text-dark">Pending</span>
                        <?php elseif($order->status == 'delivered'): ?>
                            <span class="badge bg-success">Delivered</span>
                        <?php elseif($order->status == 'cancelled'): ?>
                            <span class="badge bg-danger">Cancelled</span>
                        <?php else: ?>
                            <span class="badge bg-info"><?= $order->status ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

        </div>

    </div>

</div>

<?php $this->load->view('layouts/footer'); ?>