<div class="bg-dark text-white p-3" style="min-height:100vh;width:250px;position:fixed;">

    <h3 class="text-center mb-4">
        Food Admin
    </h3>

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="<?= site_url('dashboard') ?>"
               class="nav-link text-white">
               <i class="fa fa-chart-line"></i>
               Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= site_url('categories') ?>"
               class="nav-link text-white">
               Categories
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= site_url('restaurants') ?>"
               class="nav-link text-white">
               Restaurants
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= site_url('foods') ?>"
               class="nav-link text-white">
               Foods
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= site_url('orders') ?>"
               class="nav-link text-white">
               Orders
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="<?= site_url('users') ?>"
               class="nav-link text-white">
               Users
            </a>
        </li>

      <!-- Admin Login -->
    <li class="nav-item">
        <a href="<?= site_url('auth') ?>" class="nav-link text-white">
            <i class="fa fa-user-shield"></i> Admin Login
        </a>
    </li>

        <li class="nav-item">
            <a href="<?= site_url('logout') ?>"
               class="nav-link text-danger">
               Logout
            </a>
        </li>

    </ul>

</div>

<div style="margin-left:270px;padding:20px;"></div>