<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ url('/') }}" class="app-brand-link">
            <span class="app-brand-logo demo me-1">
                <img src="{{ $logo }}" alt="Logo {{ $appname }}" style="width: 30px; height: auto; max-height: 30px; object-fit: contain;">
            </span>
            <span class="app-brand-text demo menu-text fw-semibold ms-2">{{ $appname }}</span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="menu-toggle-icon d-xl-inline-block align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">

        <!-- Dashboard Analisis -->
        <li class="menu-item {{ $menu == '' || $menu == 'home' || $menu == 'dashboard' ? 'active' : '' }}">
            <a href="{{ url('home') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-pie-chart-2-line"></i>
                <div data-i18n="Dashboard">Dashboard Analisis</div>
            </a>
        </li>

        <!-- Laporan Akreditasi / P3KM -->
        <li class="menu-item {{ $menu == 'laporan' ? 'active' : '' }}">
            <a href="{{ url('laporan') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-file-chart-line"></i>
                <div data-i18n="Laporan">Laporan Penelitian</div>
            </a>
        </li>

        <!-- Header: Proses Bisnis ETL -->
        <li class="menu-header mt-7">
            <span class="menu-header-text">Integrasi Data (ETL)</span>
        </li>

        <li class="menu-item {{ $menu == 'etl-upload' ? 'active' : '' }}">
            <a href="{{ url('etl-upload') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-upload-cloud-2-line"></i>
                <div data-i18n="Upload Data">Import Data Sumber</div>
            </a>
        </li>

        <li class="menu-item {{ $menu == 'etl-proses' ? 'active' : '' }}">
            <a href="{{ url('etl-proses') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-refresh-line"></i>
                <div data-i18n="Proses ETL">Transformasi &amp; Load</div>
            </a>
        </li>

        <li class="menu-item {{ $menu == 'etl-log' ? 'active' : '' }}">
            <a href="{{ url('etl-log') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-history-line"></i>
                <div data-i18n="Riwayat ETL">Riwayat Log ETL</div>
            </a>
        </li>

        <!-- Header: Data Mart (Star Schema) -->
        <li class="menu-header mt-7">
            <span class="menu-header-text">Data Mart (Star Schema)</span>
        </li>

        <!-- Tabel Fakta -->
        <li class="menu-item {{ $menu == 'fakta-penelitian' ? 'active' : '' }}">
            <a href="{{ url('fakta-penelitian') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-database-2-line"></i>
                <div data-i18n="Fakta Penelitian">Fakta Penelitian</div>
            </a>
        </li>

        <!-- Master Dimensi Dropdown -->
        <li class="menu-item {{ in_array($menu, ['program-studi', 'dosen', 'mahasiswa', 'jenis-penelitian', 'sumber-data', 'dimensi-waktu']) ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base ri ri-node-tree"></i>
                <div data-i18n="Data Dimensi">Master</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ $menu == 'program-studi' ? 'active' : '' }}">
                    <a href="{{ url('program-studi') }}" class="menu-link">
                        <div>Program Studi</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'dosen' ? 'active' : '' }}">
                    <a href="{{ url('dosen') }}" class="menu-link">
                        <div>Dosen</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'mahasiswa' ? 'active' : '' }}">
                    <a href="{{ url('mahasiswa') }}" class="menu-link">
                        <div>Mahasiswa</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'jenis-penelitian' ? 'active' : '' }}">
                    <a href="{{ url('jenis-penelitian') }}" class="menu-link">
                        <div>Jenis Penelitian</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'sumber-data' ? 'active' : '' }}">
                    <a href="{{ url('sumber-data') }}" class="menu-link">
                        <div>Sumber Data</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'dimensi-waktu' ? 'active' : '' }}">
                    <a href="{{ url('dimensi-waktu') }}" class="menu-link">
                        <div>Waktu</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Header: Evaluasi & Sistem -->
        <li class="menu-header mt-7">
            <span class="menu-header-text">Evaluasi &amp; Pengaturan</span>
        </li>

        <li class="menu-item {{ $menu == 'kualitas-data' ? 'active' : '' }}">
            <a href="{{ url('kualitas-data') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-shield-check-line"></i>
                <div data-i18n="Kualitas Data">Uji Kualitas Data</div>
            </a>
        </li>

        <li class="menu-item {{ $menu == 'akses' ? 'active' : '' }}">
            <a href="{{ url('akses') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-user-settings-line"></i>
                <div data-i18n="Akses">Hak Akses Pengguna</div>
            </a>
        </li>

        <li class="menu-item {{ Str::startsWith($menu, 'setting') ? 'active' : '' }}">
            <a href="{{ url('setting-account') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-settings-4-line"></i>
                <div data-i18n="Setting">Pengaturan</div>
            </a>
        </li>

    </ul>
</aside>
