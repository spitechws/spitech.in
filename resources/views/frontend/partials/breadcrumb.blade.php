@php
    $breadcrumbs = \App\Helpers\Breadcrumb::generate($breadcrumbPage ?? 'default', $breadcrumbData ?? []);
@endphp

<!--==============================
    Breadcrumb
============================== -->
<div class="breadcumb-wrapper" data-bg-src="assets/img/bg/breadcumb-bg.png">
    <div class="container z-index-common">
        <div class="breadcumb-content">
            <div class="breadcumb-menu-wrap justify-content-center d-flex">
                <div class="breadcumb-menu">
                    @foreach($breadcrumbs as $index => $item)
                        @if($item['route'] !== null)
                            <span><a href="{{ route($item['route']) }}">{{ $item['label'] }}</a></span>
                        @else
                            <span>{{ $item['label'] }}</span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
