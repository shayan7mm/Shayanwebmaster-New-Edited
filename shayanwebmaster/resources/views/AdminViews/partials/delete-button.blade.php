<form method="POST" action="{{ $action }}" class="inline-form" data-confirm="{{ $confirm ?? 'از حذف این مورد مطمئن هستید؟' }}">
    @csrf
    <button type="submit" class="btn btn-danger btn-sm">
        <i class="fa-solid fa-trash-can"></i> {{ $label ?? 'حذف' }}
    </button>
</form>
