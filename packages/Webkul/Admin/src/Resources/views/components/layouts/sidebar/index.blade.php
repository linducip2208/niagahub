<aside class="app-sidebar fixed top-14 z-[1000] h-full w-[270px] bg-white shadow-[0px_8px_10px_0px_rgba(0,_0,_0,_0.2)] transition-all duration-300 group-[.sidebar-collapsed]/container:w-[70px] dark:bg-gray-900 max-lg:hidden">
    <div class="sidebar-brand flex h-[62px] items-center overflow-hidden border-b px-4">
        <a href="{{ route('admin.dashboard.index') }}" class="flex min-w-max items-center gap-2">
            <img src="{{ request()->cookie('dark_mode') ? bagisto_asset('images/dark-logo.svg') : bagisto_asset('images/logo.svg') }}" class="h-8 w-auto" alt="{{ config('app.name') }}">
            <span class="brand-text text-sm font-semibold text-gray-800 dark:text-white group-[.sidebar-collapsed]/container:hidden">{{ config('app.name') }}</span>
        </a>
    </div>

    <div class="sidebar-wrapper journal-scroll h-[calc(100vh-162px)] overflow-auto">
        <nav class="mt-2" aria-label="Navigasi admin">
            <ul class="nav sidebar-menu flex flex-col gap-1" data-lte-toggle="treeview" role="menu" data-accordion="false">
                @foreach (menu()->getItems('admin') as $menuItem)
                    <li class="nav-item px-4 group/item {{ $menuItem->isActive() ? 'menu-open' : '' }}" onmouseenter="adjustSubMenuPosition(event)">
                        @if ($menuItem->haveChildren())
                            <a href="#" data-admin-menu-toggle class="nav-link flex items-center gap-2.5 rounded-lg p-1.5 {{ $menuItem->isActive() ? 'bg-blue-600 text-white' : 'hover:bg-gray-100 dark:hover:bg-gray-950' }}">
                                <span class="nav-icon {{ $menuItem->getIcon() }} text-2xl {{ $menuItem->isActive() ? 'text-white' : '' }}"></span>
                                <p class="font-semibold whitespace-nowrap text-gray-600 dark:text-gray-300 group-[.sidebar-collapsed]/container:hidden {{ $menuItem->isActive() ? 'text-white' : '' }}">{{ $menuItem->getName() }} <span class="nav-arrow float-right text-lg">›</span></p>
                            </a>
                            <ul class="nav nav-treeview {{ $menuItem->isActive() ? '!block bg-gray-100 dark:bg-gray-950' : '' }} hidden rounded-b-lg">
                                @foreach ($menuItem->getChildren() as $subMenuItem)
                                    <li class="nav-item">
                                        <a href="{{ $subMenuItem->getUrl() }}" class="nav-link flex items-center gap-2 text-sm text-{{ $subMenuItem->isActive() ? 'blue' : 'gray' }}-600 whitespace-nowrap py-2 pl-10 hover:text-blue-600 dark:text-gray-300 dark:hover:bg-gray-950 {{ $subMenuItem->isActive() ? 'active' : '' }}">
                                            <span class="nav-icon icon-arrow-right text-sm"></span>
                                            <p>{{ $subMenuItem->getName() }}</p>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <a href="{{ $menuItem->getUrl() }}" class="nav-link flex items-center gap-2.5 rounded-lg p-1.5 {{ $menuItem->isActive() ? 'bg-blue-600 text-white' : 'hover:bg-gray-100 dark:hover:bg-gray-950' }}">
                                <span class="nav-icon {{ $menuItem->getIcon() }} text-2xl {{ $menuItem->isActive() ? 'text-white' : '' }}"></span>
                                <p class="font-semibold whitespace-nowrap text-gray-600 dark:text-gray-300 group-[.sidebar-collapsed]/container:hidden {{ $menuItem->isActive() ? 'text-white' : '' }}">{{ $menuItem->getName() }}</p>
                            </a>
                        @endif
                    </li>
                @endforeach

                @php($isHelpActive = request()->routeIs('admin.help.index'))
                <li class="mx-4 my-1 border-t border-gray-200 dark:border-gray-800"></li>
                <li class="nav-item px-4">
                    <a href="{{ route('admin.help.index') }}" class="nav-link flex items-center gap-2.5 rounded-lg p-1.5 {{ $isHelpActive ? 'bg-blue-600 text-white' : 'hover:bg-gray-100 dark:hover:bg-gray-950' }}">
                        <svg class="nav-icon h-6 w-6 shrink-0 {{ $isHelpActive ? 'text-white' : 'text-gray-600 dark:text-gray-300' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M9.4 9.3a2.6 2.6 0 0 1 5.05.85c0 1.7-2.45 2.05-2.45 3.6"></path><path d="M12 17.2h.01"></path></svg>
                        <p class="font-semibold whitespace-nowrap text-gray-600 dark:text-gray-300 group-[.sidebar-collapsed]/container:hidden {{ $isHelpActive ? 'text-white' : '' }}">@lang('admin::app.components.layouts.sidebar.help')</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <v-sidebar-collapse></v-sidebar-collapse>
</aside>

@pushOnce('scripts')
    <script type="text/x-template" id="v-sidebar-collapse-template">
        <div class="fixed bottom-0 w-full max-w-[270px] cursor-pointer border-t border-gray-200 bg-white px-4 transition-all duration-300 hover:bg-gray-100 dark:border-gray-800 dark:bg-gray-900 dark:hover:bg-gray-950" :class="{'max-w-[70px]': isCollapsed}" @click="toggle">
            <div class="flex items-center gap-2.5 p-1.5"><span class="icon-collapse text-2xl transition-all" :class="[isCollapsed ? 'ltr:rotate-[180deg] rtl:rotate-[0]' : 'ltr:rotate-[0] rtl:rotate-[180deg]']"></span></div>
        </div>
    </script>

    <script type="module">
        app.component('v-sidebar-collapse', {
            template: '#v-sidebar-collapse-template',
            data() {
                return { isCollapsed: {{ request()->cookie('sidebar_collapsed') ?? 0 }} };
            },
            methods: {
                toggle() {
                    this.isCollapsed = parseInt(this.isCollapsedCookie()) ? 0 : 1;
                    const expiryDate = new Date();
                    expiryDate.setMonth(expiryDate.getMonth() + 1);
                    document.cookie = 'sidebar_collapsed=' + this.isCollapsed + '; path=/; expires=' + expiryDate.toGMTString();
                    document.getElementById('app').classList.toggle('sidebar-collapsed');
                    document.getElementById('app').classList.toggle('sidebar-not-collapsed');
                },
                isCollapsedCookie() {
                    const cookie = document.cookie.split(';').find(item => item.trim().startsWith('sidebar_collapsed='));
                    return cookie ? cookie.trim().split('=')[1] : 0;
                },
            },
        });
    </script>

    <script>
        document.addEventListener('click', (event) => {
            const toggle = event.target.closest('[data-admin-menu-toggle]');

            if (! toggle) {
                return;
            }

            event.preventDefault();

            const item = toggle.closest('.nav-item');
            const submenu = item?.querySelector(':scope > .nav-treeview');

            if (! item || ! submenu) {
                return;
            }

            item.classList.toggle('menu-open');
            submenu.classList.toggle('hidden');
            submenu.classList.toggle('!block');
        });

        const adjustSubMenuPosition = (event) => {
            const menuContainer = event.currentTarget;
            const subMenuContainer = menuContainer.querySelector('.nav-treeview');

            if (subMenuContainer) {
                const menuTopOffset = menuContainer.getBoundingClientRect().top;
                const subMenuHeight = subMenuContainer.offsetHeight;
                const availableHeight = window.innerHeight - menuTopOffset;
                const subMenuTopOffset = subMenuHeight > availableHeight ? menuTopOffset - (subMenuHeight - availableHeight) : menuTopOffset;
                subMenuContainer.style.top = `${subMenuTopOffset}px`;
            }
        };
    </script>
@endPushOnce
