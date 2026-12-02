@php
    $canRestore = $usePolicy ? Auth::user()->can('restore', $row) : Auth::user()->can('admin');
    $canForceDelete = $usePolicy ? Auth::user()->can('forceDelete', $row) : Auth::user()->can('admin');
@endphp

<div class="d-flex flex-wrap gap-1">
    @if($canRestore)
        <form action="{{ route($routeKey . '.restore', $row->id) }}" method="POST" onsubmit="return confirm('Restore this item?');">
            @csrf
            <button type="submit" class="btn btn-sm btn-success">
                <i class="fa-solid fa-rotate-left me-1"></i>Restore
            </button>
        </form>
    @endif
    @if($canForceDelete)
        <form action="{{ route($routeKey . '.perma_del', $row->id) }}" method="POST" onsubmit="return confirm('Permanently delete this item? This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger">
                <i class="fa-solid fa-trash me-1"></i>Delete Forever
            </button>
        </form>
    @endif
</div>
