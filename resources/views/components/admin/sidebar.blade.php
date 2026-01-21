<div class="drawer-side">
    <label for="my-drawer-4" class="drawer-overlay"></label>

    <aside
        class="flex min-h-screen flex-col justify-between
               bg-base-200 w-64
               is-drawer-close:w-14
               is-drawer-open:w-80">

        <!-- ================= MENU ATAS ================= -->
        <div>

            <!-- LOGO -->
            <div class="flex items-center justify-center p-4">
                <img src="{{ asset('assets/images/logo_bengkod.svg') }}"
                     alt="Logo"
                     class="h-10">
            </div>

            <!-- MENU -->
            <ul class="menu w-full gap-1 px-2">

                <!-- Dashboard -->
                <li class="{{ request()->routeIs('admin.dashboard') ? 'bg-gray-200 rounded-lg' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"
                       class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                       data-tip="Dashboard">
                        <span class="is-drawer-close:hidden">Dashboard</span>
                    </a>
                </li>

                <!-- Kategori -->
                <li class="{{ request()->routeIs('admin.categories.*') ? 'bg-gray-200 rounded-lg' : '' }}">
                    <a href="{{ route('admin.categories.index') }}"
                       class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                       data-tip="Kategori">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="none" stroke="currentColor" stroke-width="2"
                                  d="M4 4h6v6H4zm10 0h6v6h-6zM4 14h6v6H4zm10 3a3 3 0 1 0 6 0a3 3 0 1 0-6 0"/>
                        </svg>
                        <span class="is-drawer-close:hidden">Manajemen Kategori</span>
                    </a>
                </li>

                <!-- Event -->
                <li class="{{ request()->routeIs('admin.events.*') ? 'bg-gray-200 rounded-lg' : '' }}">
                    <a href="{{ route('admin.events.index') }}"
                       class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                       data-tip="Event">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="none" stroke="currentColor" stroke-width="2"
                                  d="M15 5v2m0 4v2m0 4v2M5 5h14a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7a2 2 0 0 1 2-2"/>
                        </svg>
                        <span class="is-drawer-close:hidden">Manajemen Event</span>
                    </a>
                </li>

                <!-- Histories -->
                <li class="{{ request()->routeIs('admin.histories.*') ? 'bg-gray-200 rounded-lg' : '' }}">
                    <a href="{{ route('admin.histories.index') }}"
                       class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                       data-tip="History">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                             viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <span class="is-drawer-close:hidden">History Pembelian</span>
                    </a>
                </li>

                <!-- Ticket Types -->
                <li class="{{ request()->routeIs('admin.ticket-types.*') ? 'bg-gray-200 rounded-lg' : '' }}">
                    <a href="{{ route('admin.ticket-types.index') }}"
                       class="is-drawer-close:tooltip is-drawer-close:tooltip-right"
                       data-tip="Tipe Tiket">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                             viewBox="0 0 24 24">
                            <path fill="none" stroke="currentColor" stroke-width="2"
                                  d="M4 8h16v8H4z M4 8l2-4h12l2 4 M4 16v2h16v-2"/>
                        </svg>
                        <span class="is-drawer-close:hidden">Manajemen Tipe Tiket</span>
                    </a>
                </li>

            </ul>
        </div>

        <!-- ================= LOGOUT BAWAH ================= -->
        <div class="p-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="btn btn-outline btn-error w-full
                               is-drawer-close:tooltip is-drawer-close:tooltip-right"
                        data-tip="Logout">

                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24">
                        <path fill="currentColor"
                              d="M10 17v-2h4v-2h-4v-2l-5 3l5 3m9-12H5q-.825 0-1.413.588T3 7v10q0 .825.587 1.413T5 19h14q.825 0 1.413-.587T21 17v-3h-2v3H5V7h14v3h2V7q0-.825-.587-1.413T19 5z"/>
                    </svg>

                    <span class="is-drawer-close:hidden ml-2">Logout</span>
                </button>
            </form>
        </div>

    </aside>
</div>
