<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container-fluid mt-4"></div>

<h2>Restaurant List</h2>

<a href="<?= site_url('restaurants/create') ?>"
class="btn btn-primary mb-3">
Add Restaurant
</a>

<table class="table table-bordered">

<thead>

<tr>
<th>ID</th>
<th>Name</th>
<th>Owner</th>
<th>Email</th>
<th>Phone</th>
<th>Status</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php foreach($restaurants as $row): ?>

<tr>

<td><?= $row->id ?></td>
<td><?= $row->restaurant_name ?></td>
<td><?= $row->owner_name ?></td>
<td><?= $row->email ?></td>
<td><?= $row->phone ?></td>
<td><?= $row->status ?></td>

<td>

<a href="<?= site_url('restaurants/edit/'.$row->id) ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="<?= site_url('restaurants/delete/'.$row->id) ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete?')">
Delete
</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<?php $this->load->view('layouts/footer'); ?>