<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">
  <ul class="sidebar-nav" id="sidebar-nav">
    @foreach($menuItems ?? [] as $item)
      @if(isset($item['children']))
        {{-- Menu with children --}}
        <li class="nav-item">
          <a class="nav-link collapsed" data-bs-target="#{{ str_replace(' ', '-', strtolower($item['title'])) }}-nav" data-bs-toggle="collapse" href="#">
            <i class="bi {{ $item['icon'] }}"></i><span>{{ $item['title'] }}</span><i class="bi bi-chevron-down ms-auto"></i>
          </a>
          <ul id="{{ str_replace(' ', '-', strtolower($item['title'])) }}-nav" class="nav-content collapse {{ collect($item['children'])->contains(function($child) { return $child['active'] ?? false; }) ? 'show' : '' }}" data-bs-parent="#sidebar-nav">
            @foreach($item['children'] as $child)
              <li>
                <a href="{{ route($child['route']) }}" class="{{ $child['active'] ?? false ? 'active' : '' }}">
                  <i class="bi bi-circle"></i><span>{{ $child['title'] }}</span>
                </a>
              </li>
            @endforeach
          </ul>
        </li>
      @else
        {{-- Single menu item --}}
        <li class="nav-item">
          <a class="nav-link {{ $item['active'] ?? false ? '' : 'collapsed' }}" href="{{ isset($item['external']) && $item['external'] ? $item['url'] : route($item['route']) }}" {{ isset($item['external']) && $item['external'] ? 'target="_blank"' : '' }}>
            <i class="bi {{ $item['icon'] }}"></i>
            <span>{{ $item['title'] }}</span>
          </a>
        </li>
      @endif
    @endforeach
  </ul>
</aside><!-- End Sidebar-->
