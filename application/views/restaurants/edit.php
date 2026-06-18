<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container-fluid mt-4"></div>

<div class="card">

<div class="card-header bg-warning">
Edit Restaurant
</div>

<div class="card-body">

<form method="post"
action="<?= site_url('restaurants/update/'.$restaurant->id) ?>">

<input type="text"
name="restaurant_name"
value="<?= $restaurant->restaurant_name ?>"
class="form-control mb-3">

<input type="text"
name="owner_name"
value="<?= $restaurant->owner_name ?>"
class="form-control mb-3">

<input type="email"
name="email"
value="<?= $restaurant->email ?>"
class="form-control mb-3">

<input type="text"
name="phone"
value="<?= $restaurant->phone ?>"
class="form-control mb-3">

<textarea
name="address"
class="form-control mb-3"><?= $restaurant->address ?></textarea>

<select
name="status"
class="form-control mb-3">

<option value="Active"
<?= ($restaurant->status=='Active')?'selected':'' ?>>
Active
</option>

<option value="Inactive"
<?= ($restaurant->status=='Inactive')?'selected':'' ?>>
Inactive
</option>

</select>

<button class="btn btn-success">
Update
</button>

</form>

</div>

</div>

</div>

<?php $this->load->view('layouts/footer'); ?>