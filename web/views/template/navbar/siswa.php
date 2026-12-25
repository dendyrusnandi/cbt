<!--  BEGIN SIDEBAR  -->
<div class="sidebar-wrapper sidebar-theme">

    <nav id="sidebar">
        <div class="profile-info">
            <figure class="user-cover-image" style="background: #fafafa"></figure>
            <div class="user-info">
                <img src="<?= e(asset('assets/user-profile/' . $siswa->avatar)) ?>" alt="avatar" class="bg-white">
                <h6 class=""><?= e($siswa->nama_siswa) ?></h6>
                <p class="">Siswa <?= e(config('app.name')) ?></p>
            </div>
        </div>
        <div class="shadow-bottom"></div>
        <ul class="list-unstyled menu-categories" id="accordionExample">
            <li class="menu <?= e(($menu['menu'] == 'dashboard') ? 'active' : '') ?>">
                <a href="<?= e(url("/siswa")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'dashboard') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <span data-feather="airplay"></span>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>
            <li class="menu menu-heading">
                <div class="heading">
                    <span data-feather="minus"></span>
                    <span>siswa MENU</span>
                </div>
            </li>
            <!-- <li class="menu <?= e(($menu['menu'] == 'materi') ? 'active' : '') ?>">
                <a href="<?= e(url("/siswa/materi")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'materi') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <span data-feather="book-open"></span>
                        <span>Materi</span>
                    </div>
                </a>
            </li> -->

            <?php if (empty($menu['hide_materi'])): ?>
    <li class="menu <?= e(($menu['menu'] == 'materi') ? 'active' : '') ?>">
        <a href="<?= e(url('/siswa/materi')) ?>" aria-expanded="<?= e(($menu['expanded'] == 'materi') ? 'true' : 'false') ?>" class="dropdown-toggle">
            <div>
                <span data-feather="book-open"></span>
                <span>Materi</span>
            </div>
        </a>
    </li>
<?php endif; ?>


            <li class="menu <?= e(($menu['menu'] == 'tugas') ? 'active' : '') ?>">
                <a href="<?= e(url("/siswa/tugas")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'tugas') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <span data-feather="book"></span>
                        <span>Tugas</span>
                    </div>
                </a>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'ujian') ? 'active' : '') ?>">
                <a href="<?= e(url("/siswa/ujian")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'ujian') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <span data-feather="cast"></span>
                        <span>Ujian</span>
                    </div>
                </a>
            </li>
            <li class="menu menu-heading">
                <div class="heading">
                    <span data-feather="minus"></span>
                    <span>USER MENU</span>
                </div>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'profile') ? 'active' : '') ?>">
                <a href="<?= e(url("/siswa/profile")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'profile') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <span data-feather="user"></span>
                        <span>Profile</span>
                    </div>
                </a>
            </li>
            <li class="menu">
                <a href="<?= e(url("/logout")) ?>" aria-expanded="false" class="dropdown-toggle logout">
                    <div class="">
                        <span data-feather="log-out"></span>
                        <span>Logout</span>
                    </div>
                </a>
            </li>
        </ul>

    </nav>

</div>
<!--  END SIDEBAR  -->