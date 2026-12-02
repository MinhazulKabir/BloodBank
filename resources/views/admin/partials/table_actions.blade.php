@php
    $canView = $usePolicy ? Auth::user()->can('view', $row) : Auth::user()->can('admin');
    $canEdit = $usePolicy ? Auth::user()->can('update', $row) : Auth::user()->can('admin');
    $canDelete = ($canDeleteOverride ?? true) && ($usePolicy ? Auth::user()->can('delete', $row) : Auth::user()->can('admin'));
@endphp

<div class="d-flex flex-wrap gap-1">
    @if($canView)
        <a href="{{ route($routeKey . '.show', $row->id) }}" class="btn btn-sm btn-outline-primary" title="View">
            <i class="fa-regular fa-eye"></i>
        </a>
    @endif
    @if($canEdit)
        <a href="{{ route($routeKey . '.edit', $row->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
            <i class="fa-regular fa-pen-to-square"></i>
        </a>
    @endif
    @if($canDelete)
        <form action="{{ route($routeKey . '.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                <i class="fa-regular fa-trash-can"></i>
            </button>
        </form>
    @endif
</div>
