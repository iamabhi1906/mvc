<header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8"
        aria-label="Main navigation">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-slate-900">
            MVC App
        </a>

        <ul class="hidden items-center gap-7 text-sm font-medium text-slate-700 md:flex">
            <li>
                <a href="{{ url('/') }}" class="transition hover:text-slate-900">Home</a>
            </li>
            <li>
                <a href="{{ url('/about') }}" class="transition hover:text-slate-900">About</a>
            </li>
            <li>
                <a href="{{ url('/services') }}" class="transition hover:text-slate-900">Services</a>
            </li>
            <li>
                <a href="{{ url('/course') }}" class="transition hover:text-slate-900">Course</a>
            </li>
            <li>
                <a href="{{ url('/students') }}" class="transition hover:text-slate-900">Students</a>
            </li>
        </ul>

        <a href="{{ url('/dashboard') }}"
            class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
            Dashboard
        </a>
    </nav>

    <div class="border-t border-slate-200 px-4 py-3 md:hidden">
        <ul class="grid gap-2 text-sm font-medium text-slate-700">
            <li><a href="{{ url('/') }}" class="block rounded-md px-2 py-1.5 transition hover:bg-slate-100">Home</a>
            </li>
            <li><a href="{{ url('/about') }}"
                    class="block rounded-md px-2 py-1.5 transition hover:bg-slate-100">About</a></li>
            <li><a href="{{ url('/services') }}"
                    class="block rounded-md px-2 py-1.5 transition hover:bg-slate-100">Services</a></li>
            <li><a href="{{ url('/course') }}"
                    class="block rounded-md px-2 py-1.5 transition hover:bg-slate-100">Course</a></li>
            <li><a href="{{ url('/students') }}"
                    class="block rounded-md px-2 py-1.5 transition hover:bg-slate-100">Students</a></li>
        </ul>
    </div>
</header>