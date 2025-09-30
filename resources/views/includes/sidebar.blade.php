<!-- Sidebar wrapper start -->
<nav class="sidebar-wrapper">

    <!-- Sidebar brand starts -->
    <div class="brand"
         style="    display: flex;
    align-items: center;
    justify-content: center;"
    >
        <a href="{{ config('app.url') }}" class="logo">
            <b
                style="color: #fff;
    font-size: 25px;"
            >RS-POS</b>
        </a>
    </div>
    <!-- Sidebar brand ends -->

    <!-- Sidebar menu starts -->
    <div class="sidebar-menu">
        <div class="sidebarMenuScroll">
            <ul>
                @if(auth()->user()->role_id == 1)
                    <li class="{{ request()->segment(2) == 'home' ? 'active-page-link' : '' }}">
                        <a href="{{ route('home').'?start='.\Carbon\Carbon::parse(\Carbon\Carbon::now())->format('Y-m-01') }}">
                            <i class="bi bi-house"></i>
                            <span class="menu-text">Analitika</span>
                        </a>
                    </li>
                @endif
                    <li class="sidebar-dropdown {{ request()->segment(2) == 'customer-origins' || request()->segment(2) == 'customers' ? 'active' : '' }}" >
                        <a href="#">
                            <i class="bi bi-people-fill"></i>
                            <span class="menu-text">Müştəri bazası</span>
                        </a>
                        <div class="sidebar-submenu" style="display: {{ request()->segment(2) == 'customer-origins' || request()->segment(2) == 'customers' ? 'block' : 'none' }}">
                            <ul>
                                <li class="{{ request()->segment(2) == 'customer-origins' ? 'active-page-link' : '' }}">
                                    <a href="{{ route('customer-origins.index') }}">Mənbələr</a>
                                </li>
                                <li class="{{ request()->segment(2) == 'customers' ? 'active-page-link' : '' }}">
                                    <a href="{{ route('customers.index') }}">Müştərilər</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    <li class="{{ request()->segment(2) == 'categories' ? 'active-page-link' : '' }}">
                        <a href="{{ route('categories.index') }}">
                            <i class="bi bi-diagram-3"></i>
                            <span class="menu-text">Kateqoriyalar</span>
                        </a>
                    </li>
                <li class="{{ request()->segment(2) == 'stocks' ? 'active-page-link' : '' }}">
                    <a href="{{ route('stocks.index') }}">
                        <i class="fa fa-product-hunt"></i>
                        <span class="menu-text">Stok</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'invoices' ? 'active-page-link' : '' }}">
                    <a href="{{ route('invoices.index') }}">
                        <i class="bi bi-stickies"></i>
                        <span class="menu-text">Fakturalar</span>
                    </a>
                </li>
                <li class="{{ request()->segment(2) == 'sale' ? 'active-page-link' : '' }}">
                    <a href="{{ route('sale.index',['receipt_no'=>time()]) }}">
                        <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                        <span class="menu-text">Satış</span>
                    </a>
                </li>

                <li class="{{ request()->segment(2) == 'receipts' ? 'active-page-link' : '' }}">
                    <a href="{{ route('receipts') }}">
                        <i class="fa-solid fa-receipt"></i>
                        <span class="menu-text">Qəbzlər</span>
                    </a>
                </li>

                <li class="{{ request()->segment(2) == 'workers' ? 'active-page-link' : '' }}">
                    <a href="{{ route('workers.index') }}">
                        <i class="fa-solid fa-users"></i>
                        <span class="menu-text">İşçilər</span>
                    </a>
                </li>

                <li class="sidebar-dropdown {{ request()->segment(2) == 'expenses-types' || request()->segment(2) == 'expenses' ? 'active' : '' }}">
                    <a href="#">
                        <i class="bi bi-calendar4"></i>
                        <span class="menu-text">Xərclər</span>
                    </a>
                    <div class="sidebar-submenu" style="display: {{ request()->segment(2) == 'expenses-types' || request()->segment(2) == 'expenses' ? 'block' : 'none' }}">
                        <ul>
                            <li class="{{ request()->segment(2) == 'expenses-types' ? 'active-page-link' : '' }}">
                                <a href="{{ route('expenses-types.index') }}">Növləri</a>
                            </li>
                            <li class="{{ request()->segment(2) == 'expenses' ? 'active-page-link' : '' }}">
                                <a href="{{ route('expenses.index') }}">Qeydiyyatı</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-dropdown {{ request()->segment(2) == 'kassa-emeliyatlari' || request()->segment(2) == 'kassa-hesabatlar' ? 'active' : '' }}">
                    <a href="#">
                        <i class="bi bi-calculator"></i>
                        <span class="menu-text">Kassa</span>
                    </a>
                    <div class="sidebar-submenu" style="display: {{ request()->segment(2) == 'kassa-emeliyatlari' || request()->segment(2) == 'kassa-hesabatlar' ? 'block' : 'none' }}">
                        <ul>
                            <li class="{{ request()->segment(2) == 'kassa-emeliyatlari' ? 'active-page-link' : '' }}">
                                <a href="{{ route('kassa-emeliyatlari.index') }}">Əməliyyatları</a>
                            </li>
                            <li class="{{ request()->segment(2) == 'kassa-hesabatlar' ? 'active-page-link' : '' }}">
                                <a href="{{ route('kassa-hesabatlar.index') }}">Hesabatları</a>
                            </li>
                        </ul>
                    </div>
                </li>

                @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                <li class="sidebar-dropdown {{ request()->segment(2) == 'xaricden-gelen-mehsullar' ? 'active' : '' }}">
                    <a href="#">
                        <i class="bi bi-collection"></i>
                        <span class="menu-text">Xaricidən alınanlar</span>
                    </a>
                    <div class="sidebar-submenu" style="display: {{ request()->segment(2) == 'xaricden-gelen-mehsullar' ? 'block' : 'none' }}">
                        <ul>
                            <li class="{{ request()->segment(3) == 'mehsulu-adina-qebul-edenler' ? 'active-page-link' : '' }}">
                                <a href="{{ route('mehsulu-adina-qebul-edenler.index') }}">Adına gələnlər</a>
                            </li>
                            <li class="{{ request()->segment(3) == 'catdirilma-statuslari' ? 'active-page-link' : '' }}">
                                <a href="{{ route('catdirilma-statuslari.index') }}">Çatdırılma statusları</a>
                            </li>
                            <li class="{{ request()->segment(3) == 'alislar' ? 'active-page-link' : '' }}">
                                <a href="{{ route('alislar.index') }}">Alışlar</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="sidebar-dropdown {{ request()->segment(2) == 'xaricden-gelen-mehsullar' ? 'active' : '' }}">
                    <a href="#">
                        <i class="bi bi-card-checklist"></i>
                        <span class="menu-text">Xidmətlər</span>
                    </a>
                    <div class="sidebar-submenu" style="display: {{ in_array(request()->segment(2),['problems','statuses','tickets']) ? 'block' : 'none' }}">
                        <ul>
                            <li class="{{ request()->segment(2) == 'problems' ? 'active-page-link' : '' }}">
                                <a href="{{ route('problems.index') }}">
                                    <i class="bi bi-card-list"></i>
                                    <span class="menu-text">Problemin növləri</span>
                                </a>
                            </li>
                            <li class="{{ request()->segment(2) == 'statuses' ? 'active-page-link' : '' }}">
                                <a href="{{ route('statuses.index') }}">
                                    <i class="bi bi-bullseye"></i>
                                    <span class="menu-text">Statuslar</span>
                                </a>
                            </li>
                            <li class="{{ request()->segment(2) == 'tickets' ? 'active-page-link' : '' }}">
                                <a href="{{ route('tickets.index') }}">
                                    <i class="bi bi-ticket-detailed-fill"></i>
                                    <span class="menu-text">Ticketlər</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                @endif

                @if(auth()->user()->role_id == 1)
                        <li class="{{ request()->segment(2) == 'backup' ? 'active-page-link' : '' }}">
                            <a href="{{ route('backup') }}">
                                <i class="fa-solid fa-database"></i>
                                <span class="menu-text">Ehtiyat nüsxələr</span>
                            </a>
                        </li>
                @endif

            </ul>
        </div>
    </div>
    <!-- Sidebar menu ends -->
</nav>
<!-- Sidebar wrapper end -->
