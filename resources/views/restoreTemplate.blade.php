<div class="bb-actions-cell">
    @can($gateKey . 'delete', $row)
        <form action="{{ route($routeKey . '.restore', $row->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('{{ trans('quickadmin.qa_are_you_sure') }}');">
            @csrf
            <button type="submit" class="btn btn-xs btn-success">@lang('quickadmin.qa_restore')</button>
        </form>
        <form action="{{ route($routeKey . '.perma_del', $row->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('{{ trans('quickadmin.qa_are_you_sure') }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-xs btn-danger">@lang('quickadmin.qa_permadel')</button>
        </form>
    @endcan
</div>
