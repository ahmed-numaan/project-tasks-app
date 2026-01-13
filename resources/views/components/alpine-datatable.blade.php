@props([
    'columns' => [],
    'endpoint' => '',
])

<div
    x-data="datatable('{{ $endpoint }}', {{ json_encode($columns) }})"
    x-init="init(); load()"
    class="space-y-4"
>
    <div class="flex items-center justify-between">
        <div class="relative">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                </svg>
            </div>
            <input
                x-model="search"
                @input.debounce.400ms="load()"
                class="block w-72 pl-10 p-2.5 text-sm border rounded-lg bg-gray-50"
                placeholder="Search projects..."
            />
        </div>

        <span class="text-sm text-gray-600">
            Page <span x-text="page"></span> of <span x-text="lastPage"></span>
        </span>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
            <tr>
                <template x-for="col in columns" :key="col.key">
                    <th
                        @click="sortBy(col.key)"
                        class="px-6 py-3 cursor-pointer hover:bg-gray-100"
                    >
                        <div class="flex items-center gap-1">
                            <span x-text="col.label"></span>
                            <span x-show="sort === col.key">
                                <svg x-show="dir === 'asc'" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M5 12l5-5 5 5H5z"/>
                                </svg>
                                <svg x-show="dir === 'desc'" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M5 8l5 5 5-5H5z"/>
                                </svg>
                            </span>
                        </div>
                    </th>
                </template>
                <th class="px-6 py-3 text-right">Actions</th>
            </tr>
            </thead>

            <tbody>
            <template x-for="row in rows" :key="row.id">
                <tr class="bg-white border-b hover:bg-gray-50">
                    <template x-for="col in columns" :key="col.key">
                        <td class="px-6 py-4" x-text="row[col.key]"></td>
                    </template>

                    <td class="px-6 py-4 text-right">
                        <button
                            @click="$dispatch('edit-row', row)"
                            class="font-medium text-blue-600 hover:underline mr-3"
                        >Edit</button>

                        <form :action="`/projects/${row.id}`" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button class="font-medium text-red-600 hover:underline"
                                    onclick="return confirm('Delete?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            </template>
            </tbody>
        </table>
    </div>

    <div class="flex justify-between items-center">
        <button
            @click="prev()"
            :disabled="page <= 1"
            class="px-3 py-2 text-sm text-gray-700 bg-white border rounded-lg disabled:opacity-50"
        >
            Prev
        </button>

        <button
            @click="next()"
            :disabled="page >= lastPage"
            class="px-3 py-2 text-sm text-gray-700 bg-white border rounded-lg disabled:opacity-50"
        >
            Next
        </button>
    </div>
</div>

<script>
function datatable(endpoint, columns) {
    return {
        columns,
        rows: [],
        page: 1,
        lastPage: 1,
        search: '',
        sort: 'id',
        dir: 'asc',

        init() {
            window.addEventListener('reload-datatable', () => {
                this.load();
            });
        },

        async load() {
            const sortIndex = this.columns.findIndex(c => c.key === this.sort);

            const params = new URLSearchParams();

            // paging (DataTables uses start/length)
            const perPage = 10;
            params.set('start', (this.page - 1) * perPage);
            params.set('length', perPage);

            // search
            params.set('search[value]', this.search);

            // order
            params.set('order[0][column]', sortIndex);
            params.set('order[0][dir]', this.dir);

            // columns map for Yajra
            this.columns.forEach((col, i) => {
                params.set(`columns[${i}][data]`, col.key);
                params.set(`columns[${i}][name]`, col.key);
                params.set(`columns[${i}][searchable]`, 'true');
                params.set(`columns[${i}][orderable]`, 'true');
            });

            const res = await fetch(endpoint + '?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });

            const json = await res.json();

            this.rows = json.data;
            this.lastPage = Math.ceil(json.recordsFiltered / perPage);
        },

        sortBy(key) {
            if (this.sort === key) {
                this.dir = this.dir === 'asc' ? 'desc' : 'asc';
            } else {
                this.sort = key;
                this.dir = 'asc';
            }
            this.load();
        },

        next() {
            if (this.page < this.lastPage) {
                this.page++;
                this.load();
            }
        },

        prev() {
            if (this.page > 1) {
                this.page--;
                this.load();
            }
        },
    }
}
</script>
