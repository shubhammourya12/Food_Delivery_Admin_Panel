<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Orders List</h2>
    </div>

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Food</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php foreach($orders as $row): ?>
                        <tr>
                            <td><?= $row->id ?></td>
                            <td><?= $row->customer_name ?></td>
                            <td><?= $row->food_name ?></td>
                            <td><?= $row->quantity ?></td>
                            <td>₹<?= $row->total_amount ?></td>
                            <td>
                                <?php if($row->status == 'pending'): ?>
                                    <span class="badge bg-warning text-dark">Pending</span>
                                <?php elseif($row->status == 'delivered'): ?>
                                    <span class="badge bg-success">Delivered</span>
                                <?php elseif($row->status == 'cancelled'): ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php else: ?>
                                    <span class="badge bg-info"><?= $row->status ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= site_url('orders/view/'.$row->id) ?>"
                                   class="btn btn-info btn-sm">
                                    <i class="fa fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php $this->load->view('layouts/footer'); ?>