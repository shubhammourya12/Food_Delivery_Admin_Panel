<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container-fluid mt-4"></div>

<div class="card">

<div class="card-header bg-primary text-white">
Add Restaurant
</div>

<div class="card-body">

<form method="post"
action="<?= site_url('restaurants/store') ?>">

<div class="mb-3">
<label>Restaurant Name</label>
<input type="text"
name="restaurant_name"
class="form-control" required>
</div>

<div class="mb-3">
<label>Owner Name</label>
<input type="text"
name="owner_name"
class="form-control" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email"
name="email"
class="form-control">
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text"
name="phone"
class="form-control">
</div>

<div class="mb-3">
<label>Address</label>
<textarea
name="address"
class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Status</label>

<select
name="status"
class="form-control">

<option value="Active">
Active
</option>

<option value="Inactive">
Inactive
</option>

</select>

</div>

<button class="btn btn-success">
Save
</button>

</form>

</div>

</div>

</div>

<?php $this->load->view('layouts/footer'); ?>