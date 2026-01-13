<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Projects') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

    <div
        x-data="{
            editId: null,
            name: '',
            status: 'active',
            errors: {},
            async submit() {
                this.errors = {};

                const url = this.editId
                    ? `/projects/${this.editId}`
                    : '{{ route('projects.store') }}';

                const method = this.editId ? 'PUT' : 'POST';

                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        name: this.name,
                        status: this.status,
                    }),
                });

                if (res.status === 422) {
                    const data = await res.json();
                    this.errors = data.errors;
                    return;
                }

                // success
                this.name = '';
                this.status = 'active';
                this.editId = null;

                $dispatch('close-modal', 'project-modal');
                window.dispatchEvent(new Event('reload-datatable'));
            }
    }"
    @edit-row.window="
        editId = $event.detail.id;
        name = $event.detail.name;
        status = $event.detail.status;
        errors = {};
        $dispatch('open-modal', 'project-modal');
    "
>
    <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold">Projects</h2>

        <button
            @click="
                editId = null;
                name = '';
                status = 'active';
                $dispatch('open-modal', 'project-modal');
            "
            class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700"
        >
            + New Project
        </button>
    </div>

    <x-alpine-datatable
        endpoint="{{ route('projects.data') }}"
        :columns="[
            ['label' => 'ID', 'key' => 'id'],
            ['label' => 'Name', 'key' => 'name'],
            ['label' => 'Status', 'key' => 'status'],
        ]"
    />

    <x-modal name="project-modal" focusable>
    <form @submit.prevent="submit()">
        <div class="p-6 space-y-3">
            <h2 class="text-lg font-medium"
                x-text="editId ? 'Edit Project' : 'New Project'"></h2>

            <div>
                <input
                    x-model="name"
                    class="w-full border rounded px-3 py-2"
                    placeholder="Project name"
                />
                <p class="text-sm text-red-600 mt-1" x-text="errors.name?.[0]"></p>
            </div>

            <div>
                <select
                    x-model="status"
                    class="w-full border rounded px-3 py-2"
                >
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="archived">Archived</option>
                </select>
                <p class="text-sm text-red-600 mt-1" x-text="errors.status?.[0]"></p>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button"
                        @click="$dispatch('close-modal', 'project-modal')"
                        class="px-3 py-2 border rounded">
                    Cancel
                </button>
                <button
                    type="submit"
                    class="px-4 py-2 bg-indigo-600 text-white rounded"
                >
                    Save
                </button>
            </div>
        </div>
    </form>
</x-modal>

</div>


            
        
        </div>
    </div>
</x-app-layout>

