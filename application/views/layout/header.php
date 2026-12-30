<?php $menu = $this->uri->segment(1); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($title) ?> | MAX FASHION</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/dataTables.bootstrap5.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cropper.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/select2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/summernote-bs5.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <!-- Navbar atas: nama user dan tombol keluar -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-3">
                    <i class="bi bi-person-circle"></i>
                    <?= html_escape($this->session->userdata('user_name')) ?>
                </li>
                <li class="nav-item">
                    <a href="<?= site_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar kiri: menu Kategori dan Produk -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= site_url('kategori') ?>" class="brand-link">
                <span class="brand-text fw-light">MAX FASHION</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview">
                    <li class="nav-item">
                        <a href="<?= site_url('kategori') ?>" class="nav-link <?= $menu === 'kategori' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-tags"></i>
                            <p>Kategori</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('produk') ?>" class="nav-link <?= $menu === 'produk' ? 'active' : '' ?>">
                            <i class="nav-icon bi bi-bag"></i>
                            <p>Produk</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Isi halaman -->
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0"><?= html_escape($title) ?></h3>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid"></div>