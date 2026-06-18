<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container-fluid mt-4"></div>

<div class="card">

<div class="card-header bg-primary text-white">

<h4>Add Category</h4>

</div>

<div class="card-body">

<form method="post"
      action="<?= site_url('categories/store'); ?>">

<div class="mb-3">

<label>Category Name</label>

<input type="text"
       name="category_name"
       class="form-control"
       required>

</div>

<button type="submit"
        class="btn btn-success">
        Save
</button>

<a href="<?= site_url('categories'); ?>"
   class="btn btn-secondary">
   Back
</a>

</form>

</div>

</div>

</div>

<?php $this->load->view('layouts/footer'); ?>