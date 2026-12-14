@props(['action'])

<form action="{{ $action }}" method="POST" class="d-inline m-0"
    onsubmit="return confirm(@js(app()->getLocale() === 'ar' ? 'هل تريد حذف هذا العنصر؟' : 'Delete this item?'))">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger btn-sm" aria-label="Delete">
        <i class="bi bi-trash-fill"></i>
    </button>
</form>