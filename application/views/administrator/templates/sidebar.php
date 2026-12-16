<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="#" class="brand-link">
    <img src="<?= base_url('assets/'); ?>dist/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">ISB Atma Luhur</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel -->
    <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="<?= base_url('assets/'); ?>dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block"><?= $this->session->userdata('full_name'); ?></a>
      </div>
    </div>

    <!-- SidebarSearch Form -->
    <div class="form-inline">
      <div class="input-group" data-widget="sidebar-search">
        <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
        <div class="input-group-append">
          <button class="btn btn-sidebar">
            <i class="fas fa-search fa-fw"></i>
          </button>
        </div>
      </div>
    </div>

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <?php $seg2 = $this->uri->segment(2); ?>
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

        <!-- Menu Master -->
        <li class="nav-item <?= in_array($seg2, ['kategori', 'produk', 'ekspedisi']) ? 'menu-open' : '' ?>">
          <a href="#" class="nav-link <?= in_array($seg2, ['kategori', 'produk', 'ekspedisi']) ? 'active' : '' ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              Master
              <i class="right fas fa-angle-left"></i>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="<?= base_url('admin/kategori'); ?>" class="nav-link <?= ($seg2 == 'kategori') ? 'active' : '' ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>Kategori</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('admin/produk'); ?>" class="nav-link <?= ($seg2 == 'produk') ? 'active' : '' ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>Produk</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="<?= base_url('admin/ekspedisi'); ?>" class="nav-link <?= ($seg2 == 'ekspedisi') ? 'active' : '' ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>Ekspedisi</p>
              </a>
            </li>
          </ul>
        </li>

        <!-- Menu Pesanan -->
        <li class="nav-item">
          <a href="<?= base_url('admin/pesanan'); ?>" class="nav-link <?= ($seg2 == 'pesanan') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-shopping-cart"></i>
            <p>Pesanan</p>
          </a>
        </li>

        <!-- Menu Laporan -->
        <li class="nav-item">
          <a href="<?= base_url('admin/laporan'); ?>" class="nav-link <?= ($seg2 == 'laporan') ? 'active' : '' ?>">
            <i class="nav-icon fas fa-file-alt"></i>
            <p>Laporan</p>
          </a>
        </li>

        <!-- Menu Logout -->
        <li class="nav-item">
          <a href="<?= base_url('admin/logout'); ?>" class="nav-link text-danger">
            <i class="nav-icon fas fa-sign-out-alt"></i>
            <p>Logout</p>
          </a>
        </li>

      </ul>
    </nav>
  </div>
</aside>