<nav x-data="{ open: false }" class="bg-slate-900 border-b border-slate-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}"
                   class="text-white font-bold text-xl">
                    <span class="text-blue-400">ISP</span> MANAGEMENT
                </a>

                <div class="hidden sm:flex items-center gap-5">
                    <a href="{{ route('dashboard') }}"
                       class="text-slate-200 hover:text-blue-400">
                        Dashboard
                    </a>

                    <a href="{{ route('customers.index') }}"
                       class="text-slate-200 hover:text-blue-400">
                        Customers
                    </a>

                    <a href="{{ route('packages.index') }}"
    class="text-slate-200 hover:text-blue-400">
    Packages
</a>

<a href="{{ route('router-odps.index') }}"
    class="text-slate-200 hover:text-blue-400">
    Router / ODP
    <x-nav-link :href="route('trouble-tickets.index')"
            :active="request()->routeIs('trouble-tickets.*')">
    Trouble Tickets
</x-nav-link>
</a>

                    <a href="{{ route('subscriptions.index') }}"
                       class="text-slate-200 hover:text-blue-400">
                        Subscriptions
                    </a>

                    <a href="{{ route('invoices.index') }}"
                       class="text-slate-200 hover:text-blue-400">
                        Invoices
                    </a>

                    <a href="{{ route('payments.index') }}"
                       class="text-slate-200 hover:text-blue-400">
                        Payments
                    </a>
                    <x-nav-link :href="route('reports.index')"
                      :active="request()->routeIs('reports.*')">
                     Reports
                   </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="text-white hover:text-blue-400">
                            {{ Auth::user()->name }}
                            <span class="ml-1">▼</span>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

        </div>
    </div>

    <div class="sm:hidden px-4 pb-3 space-y-2">
        <a href="{{ route('dashboard') }}" class="block text-white py-1">Dashboard</a>
        <a href="{{ route('customers.index') }}" class="block text-white py-1">Customers</a>
        <a href="{{ route('packages.index') }}" class="block text-white py-1">Packages</a>
        <a href="{{ route('subscriptions.index') }}" class="block text-white py-1">Subscriptions</a>
        <a href="{{ route('invoices.index') }}" class="block text-white py-1">Invoices</a>
        <a href="{{ route('payments.index') }}" class="block text-white py-1">Payments</a>
    </div>
</nav>