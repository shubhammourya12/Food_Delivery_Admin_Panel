<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container-fluid mt-4"></div>

<div class="card">

<div class="card-header bg-warning">

<h4>Edit Category</h4>

</div>

<div class="card-body">

<form method="post"
      action="<?= site_url('categories/update/'.$category->id); ?>">

<div class="mb-3">

<label>Category Name</label>

<input type="text"
       name="category_name"
       value="<?= $category->category_name; ?>"
       class="form-control"
       required>

</div>

<button type="submit"
        class="btn btn-success">
        Update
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