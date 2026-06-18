<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">

    <div class="container-fluid">

        <h2>Category List</h2>

        <a href="<?= site_url('categories/create'); ?>"
           class="btn btn-primary mb-3">
           Add Category
        </a>

        <table class="table table-bordered table-striped">
        
<thead>

<tr>
<th>ID</th>
<th>Category Name</th>
<th width="200">Action</th>
</tr>

</thead>

<tbody>

<?php foreach($categories as $row): ?>

<tr>

<td><?= $row->id; ?></td>

<td><?= $row->category_name; ?></td>

<td>

<a href="<?= site_url('categories/edit/'.$row->id); ?>"
   class="btn btn-warning btn-sm">
   Edit
</a>

<a href="<?= site_url('categories/delete/'.$row->id); ?>"
   class="btn btn-danger btn-sm"
   onclick="return confirm('Delete Category?')">
   Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php $this->load->view('layouts/footer'); ?>