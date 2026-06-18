<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container mt-4">

        <div class="row justify-content-center">
            <div class="col-md-8">

                <div class="card shadow">
                    <div class="card-header bg-warning">
                        <h4>Edit User</h4>
                    </div>

                    <div class="card-body">

                        <form method="post"
                              action="<?= site_url('users/update/'.$user->id) ?>">

                            <div class="mb-3">
                                <label>Name</label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="<?= $user->name ?>">
                            </div>

                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="<?= $user->email ?>">
                            </div>

                            <button type="submit"
                                    class="btn btn-success">
                                Update User
                            </button>

                        </form>

                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<?php $this->load->view('layouts/footer'); ?>