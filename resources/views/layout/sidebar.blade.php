<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon">
            <i class="fas fa-folder"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Luaran <br> Akademik </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ $menuDashboard ?? '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>
    <!-- Divider -->
    <hr class="sidebar-divider">


    <!-- Divider -->

    <!-- Heading -->
    <div class="sidebar-heading">
        Menu Admin
    </div>

    <!-- Nav Item - Penetapan Collapse Menu -->
    <li class="nav-item {{ $menuMasterDok ?? '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMasterDokumen"
            aria-expanded="true" aria-controls="collapseMasterDokumen">
            <i class="fas fa-fw fa-folder-open"></i>
            <span>Master Dokumen</span>
        </a>
        <div id="collapseMasterDokumen" class="collapse" aria-labelledby="headingMasterDokumen"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Master Dokumen</h6>
                <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                <a class="collapse-item text-wrap" href="{{ route('master-dokumen') }}"
                    style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                    Master Dokumen Buku Kebijakan
                </a>
                <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                <a class="collapse-item text-wrap" href="{{ route('master-dokumen-buku') }}"
                    style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                    Master Dokumen Buku Kurikulum
                </a>
                <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                <a class="collapse-item text-wrap" href="{{ route('master-dokumen-peninjauan') }}"
                    style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                    Master Dokumen Peninjauan Kurikulum
                </a>
            </div>
        </div>
    </li>
    <li class="nav-item {{ $menuMasterDok ?? '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMasterCPL"
            aria-expanded="true" aria-controls="collapseMasterCPL">
            <i class="fas fa-fw fa-folder-open"></i>
            <span>Master CPL Admin</span>
        </a>
        <div id="collapseMasterCPL" class="collapse" aria-labelledby="headingMasterCPL" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Master CPL Admin</h6>
                <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                <a class="collapse-item text-wrap" href="{{ route('master-cpl') }}"
                    style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                    Master CPL Admin
                </a>
            </div>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenetapan"
            aria-expanded="true" aria-controls="collapsePenetapan">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Penetapan</span>
        </a>
        <div id="collapsePenetapan" class="collapse" aria-labelledby="headingUtilities" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Penetapan</h6>
                <a class="collapse-item text-wrap" href="{{ route('dok-kebijakan') }}"
                    style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                    Validasi Dokumen Kebijakan
                </a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Pelaksanaan Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaksanaan"
            aria-expanded="false" aria-controls="collapsePelaksanaan">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pelaksanaan</span>
        </a>
        <div id="collapsePelaksanaan" class="collapse" aria-labelledby="headingPenetapan"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header">Pelaksanaan</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsePendidikan" aria-expanded="false" aria-controls="collapsePendidikan">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Pendidikan</span>
                </a>
                <div id="collapsePendidikan" class="collapse ml-3" aria-labelledby="headingPendidikan"
                    data-parent="#collapsePenetapan">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item text-wrap" href="{{ route('cpl-bpm') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rekap Pemenuhan Capaian Pembelajaran
                        </a>

                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('RataIpk') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rata-Rata IPK</a>
                        <!-- Garis pemisah -->
                        {{-- <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('validasi_Karyamhs') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Validasi Karya Mahasiswa</a> --}}
                    </div>
                </div>
            </div>
        </div>
    </li>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsevalidasikaryamhs"
            aria-expanded="false" aria-controls="collapsevalidasikaryamhs">
            <i class="fas fa-fw fa-cog"></i>
            <span>Validasi Karya MHS</span>
        </a>
        <div id="collapsevalidasikaryamhs" class="collapse" aria-labelledby="headingvalidasikaryamhs"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header">Validasi karya mahasiswa</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsevalidasikaryamhs1" aria-expanded="false"
                    aria-controls="collapsevalidasikaryamhs1">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Karya mahasiswa</span>
                </a>
                <div id="collapsevalidasikaryamhs1" class="collapse ml-3" aria-labelledby="headingvalidasikaryamhs1"
                    data-parent="#collapsevalidasikaryamhs1">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('valid-prestasimhs') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Prestasi mahasiswa
                        </a>
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route ('valid-serkom') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Sertifikasi kompetensi mahasiswa
                        </a>
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route ('valid-mhsHki') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Mahasiswa yang mendapatkan HKI
                        </a>
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route ('valid-publikasi') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Publikasi mahasiswa
                        </a>
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route ('valid-karyaAdopsi') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Karya mahasiswa yang diadopsi masyarakat
                        </a>
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Karya mahasiswa lainnya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </li>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsevalidasikaryadosen"
            aria-expanded="false" aria-controls="collapsevalidasikaryadosen">
            <i class="fas fa-fw fa-cog"></i>
            <span>Validasi Karya dosen</span>
        </a>
        <div id="collapsevalidasikaryadosen" class="collapse" aria-labelledby="headingvalidasikaryadosen"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header">Validasi karya dosen</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsevalidasikaryadosen1" aria-expanded="false"
                    aria-controls="collapsevalidasikaryadosen1">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Karya dosen</span>
                </a>
                <div id="collapsevalidasikaryadosen1" class="collapse ml-3" aria-labelledby="headingvalidasikaryadosen1"
                    data-parent="#collapsevalidasikaryadosen1">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Karya Dosen yang mendapatkan HKI
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </li>

    <!-- BAGIAN MENUU ADMIN == REKTORAT  -->

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Menu Rektorat
    </div>
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseMasterdok"
            aria-expanded="true" aria-controls="collapseMasterdok">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Master Dokumen</span>
        </a>
        <div id="collapseMasterdok" class="collapse" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Dokumen</h6>
                <a class="collapse-item" href="{{ route('rektorat.master-dokumen.index') }}">Master Dok Kebijakan</a>
            </div>
        </div>
    </li>
    <!-- Nav Item - Penetapan Collapse Menu -->
    <li class="nav-item {{ $menuRek1 ?? '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenetapan1"
            aria-expanded="true" aria-controls="collapsePenetapan1">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Penetapan Rektor</span>
        </a>
        <div id="collapsePenetapan1" class="collapse" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Penetapan</h6>
                <a class="collapse-item" href="{{ route('dok-rek') }}">Dokumen Kebijakan</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Pelaksanaan Collapse Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaksanaan1"
            aria-expanded="false" aria-controls="collapsePelaksanaan1">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pelaksanaan Rektorat</span>
        </a>
        <div id="collapsePelaksanaan1" class="collapse" aria-labelledby="headingPenetapan1"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header">Pelaksanaan</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsePendidikan1" aria-expanded="false" aria-controls="collapsePendidikan1">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Pendidikan</span>
                </a>
                <div id="collapsePendidikan1" class="collapse ml-3" aria-labelledby="headingPendidikan1"
                    data-parent="#collapsePendidikan1">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item text-wrap" href="{{ route('target-rek') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Pemenuhan Capaian Pembelajaran
                        </a>
                        {{-- <a class="collapse-item" href="dokumen-kebijakan.html">Dokumen Kebijakan</a>
                                <a class="collapse-item" href="dokumen-kebijakan.html">Dokumen Kebijakan</a> --}}
                    </div>
                </div>


            </div>
        </div>
    </li>


    <!-- BAGIAN MENUU ADMIN == FAKULTAS  -->

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading Fakultas-->
    <div class="sidebar-heading">
        Menu Fakultas
    </div>
    <!-- Nav Item - Penetapan Collapse Menu Fakultas -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenetapan2"
            aria-expanded="true" aria-controls="collapsePenetapan2">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Penetapan Fakultas</span>
        </a>
        <div id="collapsePenetapan2" class="collapse" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Penetapan Fakultas</h6>
                <a class="collapse-item" href="utilities-color.html">Dokumen Kebijakan</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Pelaksanaan Collapse Menu Fakultas -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaksanaan2"
            aria-expanded="false" aria-controls="collapsePelaksanaan2">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pelaksanaan Fakultas</span>
        </a>
        <div id="collapsePelaksanaan2" class="collapse" aria-labelledby="headingPenetapan2"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header">Pelaksanaan Fakultas</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsePendidikan2" aria-expanded="false" aria-controls="collapsePendidikan2">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Pendidikan</span>
                </a>
                <div id="collapsePendidikan2" class="collapse ml-3" aria-labelledby="headingPendidikan2"
                    data-parent="#collapsePendidikan1">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item text-wrap" href="{{ route('valid-buku-Kurikulum') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">Validasi
                            Buku Kurikulum
                            Prodi</a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('target-fakul') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Pemenuhan Capaian Pembelajaran
                        </a>
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item text-wrap" href="{{ route('valid-peninjauan-Kurikulum') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Validasi Peninjauan Kurikulum</a>
                        <!-- Garis pemisah -->
                        {{-- <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                                <a class="collapse-item" href="dokumen-kebijakan.html">Dokumen Kebijakan</a> --}}
                    </div>
                </div>
            </div>
        </div>
    </li>


    <!-- BAGIAN MENUU ADMIN == PRODI FTI  -->

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading Prodi -->
    <div class="sidebar-heading">
        Menu Prodi FTI
    </div>
    <li class="nav-item {{ $menuMasterDok ?? '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse"
            data-target="#collapseMasterDokumenProdi" aria-expanded="true"
            aria-controls="collapseMasterDokumenProdi">
            <i class="fas fa-fw fa-folder-open"></i>
            <span>Master Dokumen</span>
        </a>
        <div id="collapseMasterDokumenProdi" class="collapse" aria-labelledby="headingMasterDokumenProdi"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Master Dokumen</h6>
                <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                <a class="collapse-item text-wrap" href="{{ route('prodi.master-dokumen-buku') }}"
                    style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                    Master Dokumen Buku Kurikulum
                </a>
                <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                <a class="collapse-item text-wrap" href="{{ route('prodi.master-dokumen-peninjauan') }}"
                    style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                    Master Dokumen Peninjauan Kurikulum
                </a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Penetapan Collapse Menu Prodi -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenetapan3"
            aria-expanded="true" aria-controls="collapsePenetapan3">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Penetapan Prodi</span>
        </a>
        <div id="collapsePenetapan3" class="collapse" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Penetapan Prodi</h6>
                <a class="collapse-item" href="utilities-color.html">Dokumen Kebijakan</a>
            </div>
        </div>
    </li>


    <!-- Nav Item - Pelaksanaan Collapse Menu Prodi -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaksanaan3"
            aria-expanded="false" aria-controls="collapsePelaksanaan3">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pelaksanaan Prodi</span>
        </a>
        <div id="collapsePelaksanaan3" class="collapse" aria-labelledby="headingPenetapan3"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header" style="margin-bottom: 10px; padding: 8px 15px; display: block;">
                    Pelaksanaan Prodi</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsePendidikan3" aria-expanded="false" aria-controls="collapsePendidikan3"
                    style="margin-bottom: 10px; padding: 8px 15px; display: block;">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Pendidikan </span>
                </a>
                <div id="collapsePendidikan3" class="collapse ml-3" aria-labelledby="headingPendidikan3"
                    data-parent="#collapsePendidikan3">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="{{ route('prodi-fti') }}">Profil Lulusan</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="{{ route('plprodi-fti') }}">CPL Prodi</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="{{ route('buku-kurikulumfti') }}">Buku Kurikulum Prodi</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('cp-prodi-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Pemenuhan Capaian Pembelajaran
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="{{ route('peninjauan-fti') }}">Peninjauan Kurikulum</a>


                        <!-- Garis pemisah -->

                        {{-- <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                            {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        {{-- <a class="collapse-item" href="dokumen-kebijakan.html">Prestasi Mahasiswa</a> --}}


                        <!-- Garis pemisah -->
                        {{-- <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('karya-mahasiswa-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Karya Mahasiswa
                        </a> --}}


                        {{-- <!-- Garis pemisah -->
                            <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div> --}}
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        {{-- <a class="collapse-item" href="dokumen-kebijakan.html">Publikasi Mahasiswa</a> --}}


                        <!-- Garis pemisah -->
                        {{-- <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                            <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                                style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                                Karya Mahasiswa Lainnya
                            </a> --}}


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="dokumen-kebijakan.html">SKKM</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Kelulusan Tepat Waktu (Masa Studi)
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Pelacakan dan Perekaman Data Lulusan
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('RataMT-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rata-Rata Masa Tunggu
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('kesesuaian-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Kesesuaian Bidang Kerja dengan bidang prodi
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Jangkauan Operasi Kerja Lulusan
                        </a>
                    </div>
                </div>
                <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapseKaryamahasiswa1" aria-expanded="false"
                    aria-controls="collapseKaryamahasiswa1"
                    style="margin-bottom: 10px; padding: 8px 15px; display: block;">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Karya Mahasiswa</span>
                </a>

                <div id="collapseKaryamahasiswa1" class="collapse ml-3" aria-labelledby="headingKaryamahasiswa1"
                    data-parent="#collapsePelaksanaan3">

                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="{{ route('prestasi-mahasiswa-fti') }}">Prestasi Mahasiswa</a>

                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('Sertifikasi-komp-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Sertifikasi Kompetensi Mahasiswa
                        </a>

                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('mahasiswa-hki-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Mahasiswa yang mendapatkan HKI
                        </a>

                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('publikasi-mahasiswa-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Publikasi Mahasiswa
                        </a>

                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('mahasiswa-diadopsi-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Karya mahasiswa yang diadopsi masyarakat
                        </a>

                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('mahasiswa-lainnya-fti') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Karya mahasiswa lainnya
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </li>


    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaksanaan41"
            aria-expanded="false" aria-controls="collapsePelaksanaan41">
            <i class="fas fa-fw fa-cog"></i>
            <span>Rekap Pendidikan</span>
        </a>
        <div id="collapsePelaksanaan41" class="collapse" aria-labelledby="headingPenetapan41"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header">Rekap Pendidikan Prodi</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsePendidikan41" aria-expanded="false" aria-controls="collapsePendidikan41">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Rekap Pendidikan</span>
                </a>
                <div id="collapsePendidikan41" class="collapse ml-3" aria-labelledby="headingPendidikan41"
                    data-parent="#collapsePendidikan41">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rekap Pemenuhan CPL
                        </a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rekap Rekognisi Dosen
                        </a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rekap Prestasi Mahasiswa
                        </a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rekap Sertifikat Kompetensi Mahasiswa</a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rekap Karya DTPR/Dosen</a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rekap Mahasiswa yang mendapatkan HKI</a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Karya mahasiswa yang diadopsi masyarakat</a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">Publikasi
                            Mahasiswa</a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">Karya
                            Mahasiswa lainnya</a>
                    </div>
                </div>
            </div>
        </div>
    </li>




    <!-- BAGIAN MENUU ADMIN == PRODI FEB  -->

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading Prodi -->
    <div class="sidebar-heading">
        Menu Prodi FEB
    </div>
    <!-- Nav Item - Penetapan Collapse Menu Prodi -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenetapan03"
            aria-expanded="true" aria-controls="collapsePenetapan03">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Penetapan Prodi</span>
        </a>
        <div id="collapsePenetapan03" class="collapse" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Penetapan Prodi</h6>
                <a class="collapse-item" href="utilities-color.html">Dokumen Kebijakan</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Pelaksanaan Collapse Menu Prodi -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaksanaan03"
            aria-expanded="false" aria-controls="collapsePelaksanaan03">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pelaksanaan Prodi</span>
        </a>
        <div id="collapsePelaksanaan03" class="collapse" aria-labelledby="headingPenetapan03"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header">Pelaksanaan Prodi</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsePendidikan03" aria-expanded="false" aria-controls="collapsePendidikan03">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Pendidikan </span>
                </a>
                <div id="collapsePendidikan03" class="collapse ml-3" aria-labelledby="headingPendidikan03"
                    data-parent="#collapsePendidikan03">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="{{ route('prodi-feb') }}">Profil dan CPL Prodi</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="dokumen-kebijakan.html">Buku Kurikulum Prodi</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Pemenuhan Capaian Pembelajaran
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="dokumen-kebijakan.html">Peninjauan Kurikulum</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="dokumen-kebijakan.html">Prestasi Mahasiswa</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Sertifikasi Kompetensi Mahasiswa
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="dokumen-kebijakan.html">Publikasi Mahasiswa</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Karya Mahasiswa Lainnya
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        {{-- <h1 class="collapse-header">Pendidikan</h1> --}}
                        <a class="collapse-item" href="dokumen-kebijakan.html">SKKM</a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Kelulusan Tepat Waktu (Masa Studi)
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Pelacakan dan Perekaman Data Lulusan
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="#"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Rata-Rata Masa Tunggu
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Kesesuaian Bidang Kerja dengan bidang prodi
                        </a>


                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="dokumen-kebijakan.html"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Jangkauan Operasi Kerja Lulusan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </li>


    <!-- BAGIAN MENUU ADMIN == MENU DOSEN  -->

    <!-- Divider Dosen -->
    <hr class="sidebar-divider">

    <!-- Heading Dosen -->
    <div class="sidebar-heading">
        Menu Dosen
    </div>
    <!-- Nav Item - Penetapan Collapse Menu Dosen -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePenetapan4"
            aria-expanded="true" aria-controls="collapsePenetapan4">
            <i class="fas fa-fw fa-wrench"></i>
            <span>Penetapan Dosen</span>
        </a>
        <div id="collapsePenetapan4" class="collapse" aria-labelledby="headingUtilities"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Penetapan Dosen</h6>
                <a class="collapse-item" href="utilities-color.html">Dokumen Kebijakan</a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Pelaksanaan Collapse Menu Dosen -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePelaksanaan4"
            aria-expanded="false" aria-controls="collapsePelaksanaan4">
            <i class="fas fa-fw fa-cog"></i>
            <span>Pelaksanaan Dosen</span>
        </a>
        <div id="collapsePelaksanaan4" class="collapse" aria-labelledby="headingPenetapan4"
            data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h1 class="collapse-header">Pelaksanaan Dosen</h1>

                <!-- Submenu - Pendidikan -->
                <a class="collapse-item collapsed" href="#" data-toggle="collapse"
                    data-target="#collapsePendidikan4" aria-expanded="false" aria-controls="collapsePendidikan4">
                    <i class="fas fa-fw fa-book"></i>
                    <span>Pendidikan Dosen</span>
                </a>
                <div id="collapsePendidikan4" class="collapse ml-3" aria-labelledby="headingPendidikan4"
                    data-parent="#collapsePendidikan4">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item text-wrap" href="{{ route('cpl-dosen') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">
                            Pemenuhan Capaian Pembelajaran
                        </a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item" href="{{ route('dosen.rekognisi.index') }}">Rekognisi Dosen</a>
                        <!-- Garis pemisah -->
                        <div style="border-top: 1px solid #e2e2e2; margin: 0.5rem 0;"></div>
                        <a class="collapse-item" href="{{ route('karya-dosen.index') }}"
                            style="white-space: normal; word-break: break-word; font-size: 0.860rem; width: 160px;">Karya
                            Dosen yang mendapatkan HKI</a>
                    </div>
                </div>
            </div>
        </div>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Data User
    </div>

    <!-- Nav Item - Charts -->
    <li class="nav-item {{ $menuAdminUser ?? '' }}">
        <a class="nav-link" href="{{ route('user') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Data User</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Logout
    </div>

    <!-- Nav Item - Tables -->
    <li class="nav-item">
        <a class="nav-link d-flex align-items-center justify-content-center" href="{{ route('logout') }}">
            <i class="fas fa-sign-out-alt me-2" style="font-size: 1.25rem;"></i>
            <span style="font-size: 1.1rem;">Logout</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
