<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container-fluid mt-4"></div>

<form method="post"
enctype="multipart/form-data"
action="<?= site_url('foods/store'); ?>">

<input type="text"
name="food_name"
placeholder="Food Name"
class="form-control mb-3">

<select name="category_id"
class="form-control mb-3">

<?php foreach($categories as $row): ?>

<option value="<?= $row->id ?>">
<?= $row->category_name ?>
</option>

<?php endforeach; ?>

</select>

<select name="restaurant_id"
class="form-control mb-3">

<?php foreach($restaurants as $row): ?>

<option value="<?= $row->id ?>">
<?= $row->restaurant_name ?>
</option>

<?php endforeach; ?>

</select>

<input type="number"
name="price"
class="form-control mb-3">

<input type="file"
name="image"
class="form-control mb-3">

<textarea
name="description"
class="form-control mb-3">
</textarea>

<button class="btn btn-success">
Save
</button>

</form>

</div>

<?php $this->load->view('layouts/footer'); ?>