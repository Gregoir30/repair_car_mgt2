{{-- actions --buttons --}}

@props([
    'model' => null,
    'routePrefix' => '',
    'showView' => true,
    'showEdit' => true,
    'showDelete' => true,
    'size' => 'sm'
])

@admin
<div {{ $attributes->merge(['class' => 'btn-group']) }}>
    @if($showView && $model && $routePrefix)
        <a href="{{ route($routePrefix . '.show', $model) }}" 
           class="btn btn-{{ $size }} btn-outline-primary" title="Voir">
            <i class="fas fa-eye"></i>
        </a>
    @endif
    
    @if($showEdit && $model && $routePrefix)
        <a href="{{ route($routePrefix . '.edit', $model) }}" 
           class="btn btn-{{ $size }} btn-outline-warning" title="Modifier">
            <i class="fas fa-edit"></i>
        </a>
    @endif
    
    @if($showDelete && $model && $routePrefix)
        <form action="{{ route($routePrefix . '.destroy', $model) }}" 
              method="POST" class="d-inline"
              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-{{ $size }} btn-outline-danger" title="Supprimer">
                <i class="fas fa-trash"></i>
            </button>
        </form>
    @endif
    
    {{-- Actions personnalisées --}}
    {{ $slot }}
</div>
@endadmin
