<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/sidebar'); ?>

<div class="main-content">
    <div class="container-fluid mt-4"></div>

  <form method="post"
      action="<?= site_url('foods/update/'.$food->id) ?>">

<select name="category_id" class="form-control mb-3">
<?php foreach($categories as $cat): ?>
<option value="<?= $cat->id ?>"
<?= ($food->category_id == $cat->id) ? 'selected' : '' ?>>
<?= $cat->category_name ?>
</option>
<?php endforeach; ?>
</select>

<select name="restaurant_id" class="form-control mb-3">
<?php foreach($restaurants as $res): ?>
<option value="<?= $res->id ?>"
<?= ($food->restaurant_id == $res->id) ? 'selected' : '' ?>>
<?= $res->restaurant_name ?>
</option>
<?php endforeach; ?>
</select>

<input type="text"
       name="food_name"
       value="<?= $food->food_name ?>"
       class="form-control mb-3">

<input type="number"
       name="price"
       value="<?= $food->price ?>"
       class="form-control mb-3">

<textarea name="description"
          class="form-control mb-3"><?= $food->description ?></textarea>

<button class="btn btn-success">
    Update
</button>

</form>