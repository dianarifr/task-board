<dialog id="board-new" class="dialog">
    <form
        x-data
        @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: board belum dibuat.' }); $el.closest('dialog').close()"
        class="p-5"
    >
        <h2 class="text-lg">Board baru</h2>
        <p class="mt-1 text-sm text-muted">Board baru otomatis berisi kolom Pending, Progress, dan Selesai.</p>

        <label for="board-new-name" class="label mt-4 block">Nama board</label>
        <input id="board-new-name" type="text" class="field mt-1" maxlength="60" required placeholder="mis. Proyek situs">
        <p class="mt-1 text-xs text-muted">Maksimal 20 board per akun.</p>

        <div class="mt-4 flex justify-end gap-2">
            <button type="button" class="btn" onclick="this.closest('dialog').close()">Batal</button>
            <button type="submit" class="btn btn-primary">Buat board</button>
        </div>
    </form>
</dialog>

<dialog id="board-settings" class="dialog">
    <div class="p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-lg">Kelola board</h2>
                <p class="mt-1 text-sm text-muted">Ubah nama atau hapus board beserta seluruh isinya.</p>
            </div>
            <button type="button" class="btn btn-icon" aria-label="Tutup" onclick="this.closest('dialog').close()">×</button>
        </div>

        <form
            x-data
            @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: nama board belum disimpan.' })"
            class="mt-4 border-t border-line pt-4"
        >
            <label for="board-rename" class="label">Nama board</label>
            <div class="mt-1 flex gap-2">
                <input id="board-rename" type="text" class="field" value="{{ $board['name'] }}" maxlength="60" required>
                <button type="submit" class="btn shrink-0">Simpan</button>
            </div>
        </form>

        <form
            x-data="{ confirm: '' }"
            @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: board belum dihapus.' }); $el.closest('dialog').close()"
            class="mt-5 border-t border-line pt-4"
        >
            <h3 class="text-sm font-medium text-danger">Hapus board</h3>
            <p class="mt-1 text-xs text-muted">
                Ketik <span class="font-mono text-ink">{{ $board['name'] }}</span> untuk konfirmasi. Semua task, sub task, dan lampiran ikut terhapus.
            </p>
            <label for="board-delete-confirm" class="sr-only">Ketik nama board</label>
            <input
                id="board-delete-confirm"
                type="text"
                class="field mt-2"
                x-model="confirm"
                placeholder="{{ $board['name'] }}"
                autocomplete="off"
            >
            <button
                type="submit"
                class="btn mt-2 text-danger"
                :disabled='confirm !== @js($board["name"])'
            >Hapus board</button>
        </form>
    </div>
</dialog>