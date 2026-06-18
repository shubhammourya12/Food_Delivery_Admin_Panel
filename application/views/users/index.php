<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">

    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-title">
                Users Management
            </h2>

        <a href="<?= site_url('users/create') ?>"
           class="btn btn-primary ">
            <i class="fa fa-plus"></i> Add User
        </a>

    </div>

    <div class="card shadow">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">

                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th width="200">Action</th>
                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach($users as $user): ?>

                        <tr>

                            <td><?= $user->id ?></td>
                            <td><?= $user->name ?></td>
                            <td><?= $user->email ?></td>
                            <td><?= $user->phone ?></td>
                            <td><?= $user->role ?></td>

                            <td>
                                <span class="badge bg-success">
                                    <?= $user->status ?>
                                </span>
                            </td>

                            <td>

                                <a href="<?= site_url('users/edit/'.$user->id) ?>"
                                   class="btn btn-warning btn-sm">
                                   Edit
                                </a>

                                <a href="<?= site_url('users/delete/'.$user->id) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this user?')">
                                   Delete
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