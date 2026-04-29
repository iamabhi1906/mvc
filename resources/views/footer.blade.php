<footer class="mt-16 border-t border-slate-200 bg-slate-50">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-3 lg:px-8">
        <section>
            <h2 class="text-lg font-bold tracking-tight text-slate-900">MVC App</h2>
            <p class="mt-3 text-sm leading-6 text-slate-600">
                A simple Laravel practice project with clean page structure and reusable Blade components.
            </p>
        </section>

        <section>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-900">Quick Links</h3>
            <ul class="mt-3 space-y-2 text-sm text-slate-600">
                <li><a href="{{ url('/') }}" class="transition hover:text-slate-900">Home</a></li>
                <li><a href="{{ url('/about') }}" class="transition hover:text-slate-900">About</a></li>
                <li><a href="{{ url('/services') }}" class="transition hover:text-slate-900">Services</a></li>
                <li><a href="{{ url('/students') }}" class="transition hover:text-slate-900">Students</a></li>
            </ul>
        </section>

        <section>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-900">Contact</h3>
            <ul class="mt-3 space-y-2 text-sm text-slate-600">
                <li>Email: hello@mvcapp.local</li>
                <li>Phone: +91 90000 00000</li>
                <li>Location: India</li>
            </ul>
        </section>
    </div>

    <div class="border-t border-slate-200">
        <p class="mx-auto max-w-7xl px-4 py-4 text-center text-xs text-slate-500 sm:px-6 lg:px-8">
            &copy; {{ now()->year }} MVC App. All rights reserved.
        </p>
    </div>
</footer>