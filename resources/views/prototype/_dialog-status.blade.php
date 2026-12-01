<dialog id="board-status" class="dialog">
    <div x-data class="p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-lg">Kelola kolom</h2>
                <p class="mt-1 text-sm text-muted">Status bawaan boleh diganti namanya, tetapi tidak bisa dihapus.</p>
            </div>
            <button type="button" class="btn btn-icon" aria-label="Tutup" onclick="this.closest('dialog').close()">×</button>
        </div>

        <ul class="mt-4 divide-y divide-line border border-line">
            @foreach ($statuses as $status)
                <li class="px-3 py-3">
                    <form
                        @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: nama kolom belum disimpan.' })"
                        class="flex flex-wrap items-center gap-2"
                    >
                        <label for="status-{{ $loop->index }}" class="sr-only">Nama kolom</label>
                        <input
                            id="status-{{ $loop->index }}"
                            type="text"
                            class="field field-compact min-w-0 flex-1"
                            value="{{ $status['name'] }}"
                            maxlength="40"
                            required
                        >

                        @if ($status['role'] !== null)
                            <span class="chip hidden w-16 justify-center sm:inline-flex">{{ $status['role'] }}</span>
                        @else
                            <span class="hidden w-16 sm:block" aria-hidden="true"></span>
                        @endif

                        <button type="submit" class="btn field-compact">Simpan</button>

                        @if ($status['is_system'])
                            <button type="button" class="btn field-compact" disabled title="Status bawaan tidak bisa dihapus">Hapus</button>
                        @elseif ($status['tasks'] > 0)
                            <button
                                type="button"
                                class="btn field-compact text-danger"
                                @click="$dispatch('prototype-toast', { text: 'Tidak bisa dihapus: masih ada {{ $status['tasks'] }} task di kolom ini.' })"
                            >Hapus</button>
                        @else
                            <button
                                type="button"
                                class="btn field-compact text-danger"
                                @click="$dispatch('prototype-toast', { text: 'Prototipe: kolom belum dihapus.' })"
                            >Hapus</button>
                        @endif
                    </form>

                    @if (! $status['is_system'] && $status['tasks'] > 0)
                        <p class="mt-1.5 text-xs text-danger">
                            Masih berisi {{ $status['tasks'] }} task. Pindahkan atau hapus task dulu.
                        </p>
                    @endif
                </li>
            @endforeach
        </ul>

        <form
            @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: kolom belum ditambahkan.' })"
            class="mt-4 border-t border-line pt-4"
        >
            <label for="status-new" class="label">Kolom baru</label>
            <div class="mt-1 flex gap-2">
                <input id="status-new" type="text" class="field" maxlength="40" required placeholder="mis. Menunggu review">
                <button type="submit" class="btn btn-primary shrink-0">Tambah</button>
            </div>
            <p class="mt-1 text-xs text-muted">Maksimal 20 kolom per board.</p>
        </form>

        <div class="mt-4 flex justify-end">
            <button type="button" class="btn" onclick="this.closest('dialog').close()">Tutup</button>
        </div>
    </div>
</dialog>