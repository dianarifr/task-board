<dialog id="board-tags" class="dialog">
    <div x-data="{ color: 'bata' }" class="p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-lg">Kelola tag</h2>
                <p class="mt-1 text-sm text-muted">Tag milik board ini. Menghapus tag tidak menghapus task.</p>
            </div>
            <button type="button" class="btn btn-icon" aria-label="Tutup" onclick="this.closest('dialog').close()">×</button>
        </div>

        <ul class="mt-4 flex flex-wrap gap-2">
            @foreach ($tags as $tag)
                <li class="flex items-center gap-1 border border-line px-2 py-1">
                    <span class="tag-chip" data-tag="{{ $tag['color'] }}">{{ $tag['name'] }}</span>
                    <button
                        type="button"
                        class="btn btn-icon"
                        aria-label="Hapus tag {{ $tag['name'] }}"
                        @click="$dispatch('prototype-toast', { text: 'Prototipe: tag {{ $tag['name'] }} belum dihapus. Task tidak ikut terhapus.' })"
                    >×</button>
                </li>
            @endforeach
        </ul>

        <form
            @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: tag belum disimpan.' })"
            class="mt-4 border-t border-line pt-4"
        >
            <label for="tag-new" class="label">Nama tag</label>
            <input id="tag-new" type="text" class="field mt-1" maxlength="24" required placeholder="mis. prioritas">

            <p class="label mt-3">Warna</p>
            <div class="mt-1 flex flex-wrap gap-1.5">
                @foreach (['bata', 'tarum', 'lumut', 'kunyit', 'nila', 'jambu', 'tebu', 'arang'] as $colorOption)
                    <label class="cursor-pointer">
                        <input type="radio" name="tag-color" value="{{ $colorOption }}" x-model="color" class="sr-only">
                        <span
                            class="tag-chip"
                            data-tag="{{ $colorOption }}"
                            :class="color === '{{ $colorOption }}' ? 'ring-2 ring-focus ring-offset-1 ring-offset-surface' : ''"
                        >{{ $colorOption }}</span>
                    </label>
                @endforeach
            </div>

            <p class="mt-2 text-xs text-muted">Nama unik per board, maksimal 20 tag.</p>

            <div class="mt-4 flex justify-end gap-2">
                <button type="button" class="btn" onclick="this.closest('dialog').close()">Tutup</button>
                <button type="submit" class="btn btn-primary">Tambah tag</button>
            </div>
        </form>
    </div>
</dialog>