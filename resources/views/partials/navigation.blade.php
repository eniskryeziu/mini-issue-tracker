<nav class="bg-[var(--color-card)] border-b border-gray-200">
  <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
    <a href="{{ route('projects.index') }}" class="text-[var(--color-primary)] font-bold text-2xl hover:underline">
      Issue Tracker
    </a>
    <div class="flex items-center space-x-6">
      @auth
        <a href="{{ route('projects.index') }}" class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">Projects</a>
        <a href="{{ route('tags.index') }}" class="nav-link {{ request()->routeIs('tags.*') ? 'active' : '' }}">Tags</a>
        <form method="POST" action="{{ route('logout') }}" class="inline">
          @csrf
          <button type="submit" class="text-[var(--color-danger)] font-medium hover:underline">Logout</button>
        </form>
      @else
        <a href="{{ route('login') }}" class="text-[var(--color-primary)] font-medium hover:underline">Login</a>
        <a href="{{ route('register') }}" class="text-[var(--color-secondary)] font-medium hover:underline">Register</a>
      @endauth
    </div>
  </div>
</nav>