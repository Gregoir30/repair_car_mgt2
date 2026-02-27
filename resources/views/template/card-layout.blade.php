{{-- card-layout.blade.php --}}
@extends('template.layout')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-sm">
                {{-- Card Header --}}
                @hasSection('card-header')
                    <div class="card-header @yield('header-class', 'bg-auto')">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">@yield('card-title')</h4>
                            @yield('card-header')
                        </div>
                    </div>
                @else
                    @hasSection('card-title')
                    <div class="card-header @yield('header-class', 'bg-auto')">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="mb-0">@yield('card-title')</h4>
                            
                            {{-- Actions Admin --}}
                            @admin
                                @hasSection('admin-actions')
                                    <div class="btn-group">
                                        @yield('admin-actions')
                                    </div>
                                @endif
                            @endadmin
                        </div>
                    </div>
                    @endif
                @endif
                
                {{-- Card Body --}}
                <div class="card-body @yield('body-class')">
                    @yield('card-content')
                </div>
                
                {{-- Card Footer (for actions/buttons) --}}
                @hasSection('card-footer')
                    <div class="card-footer @yield('footer-class', 'bg-auto')">
                        {{-- Actions Admin dans le footer --}}
                        @admin
                            @yield('card-footer')
                        @else
                            @yield('card-footer-guest', '')
                        @endadmin
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection