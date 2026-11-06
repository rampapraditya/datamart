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

        <!-- Dashboard: Aktif jika halaman utama (kosong) atau bernilai 'home' -->
        <li class="menu-item {{ $menu == '' || $menu == 'home' ? 'active' : '' }}">
            <a href="{{ url('home') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                <div data-i18n="Dashboards">Dashboard</div>
            </a>
        </li>

        <!-- Setting: Aktif jika segment 1 berawalan 'setting' -->
        <li class="menu-item {{ Str::startsWith($menu, 'setting') ? 'active' : '' }}">
            <a href="{{ url('setting-account') }}" class="menu-link">
                <i class="menu-icon icon-base ri ri-settings-4-line"></i>
                <div data-i18n="Dashboards">Setting</div>
            </a>
        </li>

        <li class="menu-header mt-7">
            <span class="menu-header-text">Perguruan Tinggi</span>
        </li>

        <!-- Master PT Dropdown -->
        <li class="menu-item {{ in_array($menu, ['pt', 'visi', 'misi', 'tujuan', 'jabatan']) ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base ri ri-layout-left-line"></i>
                <div data-i18n="Account Settings">Master PT</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ $menu == 'pt' ? 'active' : '' }}">
                    <a href="{{ url('pt') }}" class="menu-link">
                        <div data-i18n="PT">PT</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'visi' ? 'active' : '' }}">
                    <a href="{{ url('visi') }}" class="menu-link">
                        <div data-i18n="Visi">Visi</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'misi' ? 'active' : '' }}">
                    <a href="{{ url('misi') }}" class="menu-link">
                        <div data-i18n="Misi">Misi</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'tujuan' ? 'active' : '' }}">
                    <a href="{{ url('tujuan') }}" class="menu-link">
                        <div data-i18n="Connections">Tujuan</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'jabatan' ? 'active' : '' }}">
                    <a href="{{ url('jabatan') }}" class="menu-link">
                        <div data-i18n="Connections">Jabatan</div>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Master Standart Dropdown -->
        <li class="menu-item {{ in_array($menu, ['strategi', 'dokumen-terkait', 'referensi', 'istilah']) ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base ri ri-table-alt-line"></i>
                <div data-i18n="Account Settings">Master Standart</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ $menu == 'strategi' ? 'active' : '' }}">
                    <a href="{{ url('strategi') }}" class="menu-link">
                        <div data-i18n="PT">Strategi</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'dokumen-terkait' ? 'active' : '' }}">
                    <a href="{{ url('dokumen-terkait') }}" class="menu-link">
                        <div data-i18n="Visi">Dokumen Terkait</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'referensi' ? 'active' : '' }}">
                    <a href="{{ url('referensi') }}" class="menu-link">
                        <div data-i18n="Misi">Referensi</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'istilah' ? 'active' : '' }}">
                    <a href="{{ url('istilah') }}" class="menu-link">
                        <div data-i18n="Connections">Istilah</div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-header mt-7">
            <span class="menu-header-text">Siklus &amp; Akredikasi</span>
        </li>

        <!-- Aturan & Peraturan Dropdown -->
        <li class="menu-header mt-7"><span class="menu-header-text">Aturan &amp; Peraturan</span></li>
        <li class="menu-item {{ in_array($menu, ['bidang-spm', 'permen', 'standart']) ? 'active open' : '' }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon icon-base ri ri-article-line"></i>
                <div data-i18n="Account Settings">Documentation</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ $menu == 'bidang-spm' ? 'active' : '' }}">
                    <a href="{{ url('bidang-spm') }}" class="menu-link">
                        <div data-i18n="permen">Bidang SPM</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'permen' ? 'active' : '' }}">
                    <a href="{{ url('permen') }}" class="menu-link">
                        <div data-i18n="permen">Peraturan &amp; Kategori</div>
                    </a>
                </li>
                <li class="menu-item {{ $menu == 'standart' ? 'active' : '' }}">
                    <a href="{{ url('standart') }}" class="menu-link">
                        <div data-i18n="permen">Standart</div>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</aside>