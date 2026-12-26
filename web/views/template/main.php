<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>CBT project | <?= e($title) ?></title>
    <link rel="icon" type="image/x-icon" href="<?= e(url('/assets/img')) ?>/cbt.png" />
    <link href="<?= e(url('/assets/cbt')) ?>/assets/css/loader.css" rel="stylesheet" type="text/css" />
    <script src="<?= e(url('/assets/cbt')) ?>/assets/js/loader.js"></script>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="<?= e(url('/assets/cbt')) ?>/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="<?= e(url('/assets/cbt')) ?>/assets/css/plugins.css" rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM STYLES -->
    
    <link href="<?= e(url('/assets/cbt')) ?>/plugins/sweetalerts/sweetalert.css" rel="stylesheet" type="text/css" />
    <link href="<?= e(url('/assets/cbt')) ?>/assets/css/components/custom-sweetalert.css" rel="stylesheet"
        type="text/css" />
    <link href="<?= e(url('/assets/cbt')) ?>/assets/css/scrollspyNav.css" rel="stylesheet" type="text/css" />
    <script src="<?= e(url('/assets/cbt')) ?>/assets/js/libs/jquery-3.1.1.min.js"></script>
    <?= $plugin ?>
    <!-- END PAGE LEVEL PLUGINS/CUSTOM STYLES -->

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="<?= e(url('/assets/cbt')) ?>/plugins/sweetalerts/sweetalert2.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/plugins/sweetalerts/custom-sweetalert.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/bootstrap/js/popper.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/bootstrap/js/bootstrap.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/assets/js/app.js"></script>
    <script src="<?= e(url('/assets/cbt')) ?>/plugins/font-icons/feather/feather.min.js"></script>
    <script>
        $(document).ready(function() {
            App.init();
        });
    </script>
    <script src="<?= e(url('/assets/cbt')) ?>/assets/js/custom.js"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->

    <!-- BEGIN PAGE LEVEL PLUGINS/CUSTOM SCRIPTS -->
    <script src="<?= e(url('/assets/cbt')) ?>/assets/js/scrollspyNav.js"></script>
    <!-- UI/UX PRO MAX THEME -->
    <link href="<?= e(url('/assets/cbt')) ?>/assets/css/cbt-pro-max.css?v=5" rel="stylesheet" type="text/css" />

</head>

<body class="sidebar-noneoverflow">
    <!-- BEGIN LOADER -->
    <div id="load_screen">
        <div class="loader">
            <div class="loader-content">
                <div class="spinner-grow align-self-center"></div>
            </div>
        </div>
    </div>
    <!--  END LOADER -->
    <!--  BEGIN NAVBAR  -->
    <div class="header-container fixed-top">
        <header class="header navbar navbar-expand-sm">
            <ul class="navbar-nav theme-brand flex-row  text-center">
                <!-- <li class="nav-item theme-logo">
                    <a href="">
                        <img src="<?= e(url('/assets/img')) ?>/cbt.png" class="navbar-logo" alt="logo">
                    </a>
                </li> -->
                <li class="nav-item theme-text">
                    <a href="" class="nav-link"><?= e(env('APP_NAV_TITLE') ?: config('app.name')) ?></a>
                </li>
                <li class="nav-item toggle-sidebar">
                    <a href="javascript:void(0);" class="sidebarCollapse" data-placement="bottom">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="feather feather-list">
                            <line x1="8" y1="6" x2="21" y2="6"></line>
                            <line x1="8" y1="12" x2="21" y2="12"></line>
                            <line x1="8" y1="18" x2="21" y2="18"></line>
                            <line x1="3" y1="6" x2="3" y2="6"></line>
                            <line x1="3" y1="12" x2="3" y2="12"></line>
                            <line x1="3" y1="18" x2="3" y2="18"></line>
                        </svg>
                    </a>
                </li>
            </ul>
            <ul class="navbar-item flex-row search-ul">
            </ul>
            <div id="realtime-clock" style="position:absolute; left:50%; transform:translateX(-50%); text-align:center; line-height:1.3; color:#515365; pointer-events:none;">
                <span id="clock-time" style="font-size:18px; font-weight:700; display:block;"></span>
                <span id="clock-date" style="font-size:11px; font-weight:400; opacity:0.75;"></span>
            </div>
            <ul class="navbar-item flex-row navbar-dropdown">

                <?php if (session()->get('role') === 3): ?>
                    <li class="nav-item dropdown notification-dropdown">
                        <a href="javascript:void(0);" class="nav-link dropdown-toggle" id="notificationDropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span data-feather="bell"></span>
                            <?php if ($notif_tugas->count() > 0 || $notif_materi->count() > 0 || $notif_ujian->count() > 0): ?>
                                <span class="badge badge-danger"></span>
                            <?php endif; ?>
                        </a>
                        <div class="dropdown-menu position-absolute animated fadeInUp"
                            aria-labelledby="notificationDropdown">
                            <div class="notification-scroll">
                                <?php if ($notif_tugas->count() > 0 || $notif_materi->count() > 0 || $notif_ujian->count() > 0): ?>

                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($notif_materi as $nm): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <a href="<?= e(url('/siswa/materi/' . $nm->kode)) ?>">
                                            <div class="dropdown-item">
                                                <div class="media server-log">
                                                    <span data-feather="book-open"></span>
                                                    <div class="media-body">
                                                        <div class="data-info">
                                                            <h6 class=""><?= e($nm->materi->nama_materi) ?></h6>
                                                            <p class=""><?= e($nm->materi->mapel->nama_mapel) ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>

                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($notif_tugas as $nt): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <a href="<?= e(url('/siswa/tugas/' . $nt->kode)) ?>">
                                            <div class="dropdown-item">
                                                <div class="media">
                                                    <span data-feather="file-text"></span>
                                                    <div class="media-body">
                                                        <div class="data-info">
                                                            <h6 class=""><?= e($nt->tugas->nama_tugas) ?></h6>
                                                            <p class=""><?= e($nt->tugas->mapel->nama_mapel) ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>

                                    <?php $__loopStack = $__loopStack ?? []; $__loopStack[] = (object)['iteration' => 0, 'index' => -1]; foreach ($notif_ujian as $nu): $loop = $__loopStack[count($__loopStack) - 1]; $loop->iteration++; $loop->index++; ?>
                                        <a href="<?= e(url('/siswa/ujian/' . $nu->kode)) ?>">
                                            <div class="dropdown-item">
                                                <div class="media file-upload">
                                                    <span data-feather="cast"></span>
                                                    <div class="media-body">
                                                        <div class="data-info">
                                                            <h6 class=""><?= e($nu->ujian->nama) ?></h6>
                                                            <p class=""><?= e($nu->ujian->mapel->nama_mapel) ?></p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </a>
                                    <?php endforeach; array_pop($__loopStack); $loop = !empty($__loopStack) ? $__loopStack[count($__loopStack) - 1] : null; ?>
                                <?php else: ?>
                                    <div class="dropdown-item">
                                        <div class="media server-log">
                                            <div class="media-body">
                                                <div class="data-info">
                                                    <h6 class="">WOoHOO</h6>
                                                    <p class="">Belum ada Pemberitahuan</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>
                    </li>
                <?php endif; ?>

                <li class="nav-item dropdown user-profile-dropdown  order-lg-0 order-1">
                    <a href="javascript:void(0);" class="nav-link dropdown-toggle user" id="userProfileDropdown"
                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span data-feather="settings"></span>
                    </a>
                    <div class="dropdown-menu position-absolute animated fadeInUp"
                        aria-labelledby="userProfileDropdown">
                        <div class="user-profile-section">
                            <div class="media mx-auto">
                                <?php if (session()->get('role') === 1): ?>
                                    <img src="<?= e(asset('assets/user-profile/' . $admin->avatar)) ?>"
                                        class="img-fluid mr-2 bg-white" alt="avatar">
                                    <div class="media-body">
                                        <h5><?= e($admin->nama_admin) ?></h5>
                                        <p>ADMIN</p>
                                    </div>
                                    <?php
                                        $link_profile = '/admin/profile';
                                    ?>
                                <?php endif; ?>
                                <?php if (session()->get('role') === 2): ?>
                                    <img src="<?= e(asset('assets/user-profile/' . $guru->avatar)) ?>"
                                        class="img-fluid mr-2 bg-white" alt="avatar">
                                    <div class="media-body">
                                        <h5><?= e($guru->nama_guru) ?></h5>
                                        <p>GURU </p>
                                    </div>
                                    <?php
                                        $link_profile = '/guru/profile';
                                    ?>
                                <?php endif; ?>
                                <?php if (session()->get('role') === 3): ?>
                                    <img src="<?= e(asset('assets/user-profile/' . $siswa->avatar)) ?>"
                                        class="img-fluid mr-2 bg-white" alt="avatar">
                                    <div class="media-body">
                                        <h5><?= e($siswa->nama_siswa) ?></h5>
                                        <p>SISWA </p>
                                    </div>
                                    <?php
                                        $link_profile = '/siswa/profile';
                                    ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="dropdown-item">
                            <a href="<?= e(url("$link_profile")) ?>">
                                <span data-feather="user"></span> <span>My Profile</span>
                            </a>
                        </div>
                        <div class="dropdown-item">
                            <a href="<?= e(url('/logout')) ?>" class="logout">
                                <span data-feather="log-out"></span> <span>Log Out</span>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>
        </header>
    </div>
    <!--  END NAVBAR  -->

    <!--  BEGIN MAIN CONTAINER  -->
    <div class="main-container" id="container">

        <div class="overlay"></div>
        <div class="search-overlay"></div>

        <!-- Content -->
        <?= $this->yieldSection('content') ?>

    </div>
    <!-- END MAIN CONTAINER -->
    <script>
        $(".logout").on("click",function(t){t.preventDefault();var n=$(this).attr("href");swal({title:"yakin logout?",text:"anda harus login ulang untuk masuk ke aplikasi!",type:"warning",showCancelButton:!0,cancelButtonText:"tidak",confirmButtonText:"ya, logout",padding:"2em"}).then(function(t){t.value&&(document.location.href=n)}),$("#swal2-container").css("z-index","9999")}),feather.replace();
    </script>
    <script>
        (function() {
            var days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
            var months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            function updateClock() {
                var now = new Date();
                var h = String(now.getHours()).padStart(2,'0');
                var m = String(now.getMinutes()).padStart(2,'0');
                var s = String(now.getSeconds()).padStart(2,'0');
                document.getElementById('clock-time').textContent = h + ':' + m + ':' + s;
                document.getElementById('clock-date').textContent =
                    days[now.getDay()] + ', ' + now.getDate() + ' ' + months[now.getMonth()] + ' ' + now.getFullYear();
            }
            updateClock();
            setInterval(updateClock, 1000);
        })();
    </script>
    <script src="<?= e(url('/assets/ew/js/cbt-matching-lines.js?v=1')) ?>"></script>
</body>

<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js" async></script>
</html>
