<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container-fluid mt-4"></div>

<h2>Dashboard</h2>

<div class="row">

<div class="col-md-3">
<div class="card p-3 text-center">
<h5>Total Users</h5>
<h2><?= $users ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 text-center">
<h5>Total Foods</h5>
<h2><?= $foods ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 text-center">
<h5>Total Orders</h5>
<h2><?= $orders ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card p-3 text-center">
<h5>Total Revenue</h5>
<h2>₹<?= $revenue ?></h2>
</div>
</div>

</div>

</div>

<?php $this->load->view('layouts/footer'); ?>