<!--  BEGIN SIDEBAR  -->
<div class="sidebar-wrapper sidebar-theme">

    <nav id="sidebar">
        <div class="profile-info">
            <figure class="user-cover-image" style="background: #fafafa"></figure>
            <div class="user-info">
                <img src="<?= e(asset('assets/user-profile/' . $admin->avatar)) ?>" alt="avatar" class="bg-white">
                <h6 class=""><?= e($admin->nama_admin) ?></h6>
                <p class="">Admin <?= e(config('app.name')) ?></p>
            </div>
        </div>
        <div class="shadow-bottom"></div>
        <ul class="list-unstyled menu-categories" id="accordionExample">
            <li class="menu <?= e(($menu['menu'] == 'dashboard') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'dashboard') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <span data-feather="airplay"></span>
                        <span>Dashboard</span>
                    </div>
                </a>
            </li>
            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>MASTER DATA</span></div>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'master') ? 'active' : '') ?>">
                <a href="#components" data-toggle="collapse" aria-expanded="<?= e(($menu['expanded'] == 'master') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                        <span>User</span>
                    </div>
                    <div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevron-right">
                            <polyline points="9 18 15 12 9 6"></polyline>
                        </svg>
                    </div>
                </a>
                <ul class="collapse submenu list-unstyled <?= e(($menu['collapse'] == 'master') ? 'show' : '') ?>" id="components" data-parent="#accordionExample">
                    <li class="<?= e(($menu['sub'] == 'siswa') ? 'active' : '') ?>">
                        <a href="<?= e(url("/admin/siswa")) ?>"> Siswa </a>
                    </li>
                    <li class="<?= e(($menu['sub'] == 'guru') ? 'active' : '') ?>">
                        <a href="<?= e(url("/admin/guru")) ?>"> Guru </a>
                    </li>
                </ul>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'kelas') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin/kelas")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'kelas') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                            <polyline points="9 22 9 12 15 12 15 22"></polyline>
                        </svg>
                        <span>Kelas</span>
                    </div>
                </a>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'mapel') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin/mapel")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'mapel') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                        <span>Mapel</span>
                    </div>
                </a>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'relasi') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin/relasi")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'relasi') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <line x1="6" y1="3" x2="6" y2="15"></line>
                            <circle cx="18" cy="6" r="3"></circle>
                            <circle cx="6" cy="18" r="3"></circle>
                            <path d="M18 9a9 9 0 0 1-9 9"></path>
                        </svg>
                        <span>Relasi</span>
                    </div>
                </a>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'materi') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin/materi")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'materi') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                        </svg>
                        <span>Materi</span>
                    </div>
                </a>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'tugas') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin/tugas")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'tugas') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                        </svg>
                        <span>Tugas</span>
                    </div>
                </a>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'bank_soal') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin/bank_soal")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'bank_soal') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
                            <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
                            <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
                        </svg>
                        <span>Bank Soal</span>
                    </div>
                </a>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'ujian') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin/ujian")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'ujian') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                            <polyline points="14 2 14 8 20 8"></polyline>
                            <line x1="16" y1="13" x2="8" y2="13"></line>
                            <line x1="16" y1="17" x2="8" y2="17"></line>
                            <polyline points="10 9 9 9 8 9"></polyline>
                        </svg>
                        <span>Ujian</span>
                    </div>
                </a>
            </li>
            <li class="menu menu-heading">
                <div class="heading"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-minus">
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg><span>USER MENU</span></div>
            </li>
            <li class="menu <?= e(($menu['menu'] == 'profile') ? 'active' : '') ?>">
                <a href="<?= e(url("/admin/profile")) ?>" aria-expanded="<?= e(($menu['expanded'] == 'profile') ? 'true' : 'false') ?>" class="dropdown-toggle">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                        <span>Profile</span>
                    </div>
                </a>
            </li>
            <li class="menu">
                <a href="<?= e(url("/logout")) ?>" aria-expanded="false" class="dropdown-toggle logout">
                    <div class="">
                        <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" class="css-i6dzq1">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Logout</span>
                    </div>
                </a>
            </li>
        </ul>

    </nav>

</div>
<!--  END SIDEBAR  -->