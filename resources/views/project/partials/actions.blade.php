<div class="flex justify-end gap-2">
    <button
        onclick="
            const root = document.querySelector('[x-data]');
            root.__x.$data.open = true;
            root.__x.$data.editId = {{ $row->id }};
            root.__x.$data.name = @js($row->name);
        "
        class="text-indigo-600 hover:underline">
        Edit
    </button>

    <form method="POST" action="{{ route('projects.destroy', $row) }}">
        @csrf @method('DELETE')
        <button class="text-red-600 hover:underline"
                onclick="return confirm('Delete?')">
            Delete
        </button>
    </form>
</div>
