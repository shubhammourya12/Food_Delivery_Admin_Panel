<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Foods List</h2>
        <a href="<?= site_url('foods/create') ?>" class="btn btn-primary">
            <i class="fa fa-plus"></i> Add Food
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Food</th>
                            <th>Category</th>
                            <th>Restaurant</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($foods as $food): ?>
                        <tr>
                            <td><?= $food->id ?></td>
                            <td>
                                <img src="<?= base_url('uploads/'.$food->image) ?>"
                                     width="60" class="rounded">
                            </td>
                            <td><?= $food->food_name ?></td>
                            <td><?= $food->category_name ?></td>
                            <td><?= $food->restaurant_name ?></td>
                            <td>₹<?= $food->price ?></td>
                            <td>
                                <a href="<?= site_url('foods/edit/'.$food->id) ?>"
                                   class="btn btn-warning btn-sm">
                                   <i class="fa fa-edit"></i> Edit
                                </a>
                                <a href="<?= site_url('foods/delete/'.$food->id) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this food?')">
                                   <i class="fa fa-trash"></i> Delete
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