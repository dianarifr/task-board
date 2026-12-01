@php
    $subtask = $subtask ?? null;
    $attachments = $subtask['attachments'] ?? [];
@endphp

<dialog id="{{ $dialogId }}" class="dialog">
    <form
        x-data
        @submit.prevent="$dispatch('prototype-toast', { text: 'Prototipe: sub task belum disimpan.' }); $el.closest('dialog').close()"
        class="p-5"
    >
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-lg">{{ $title }}</h2>
                <p class="mt-1 text-sm text-muted">Sub task bisa punya keterangan, URL, deadline, dan lampiran.</p>
            </div>
            <button type="button" class="btn btn-icon" aria-label="Tutup" onclick="this.closest('dialog').close()">×</button>
        </div>

        <div class="mt-4 space-y-3">
            <div>
                <label for="{{ $dialogId }}-title" class="label">Judul</label>
                <input
                    id="{{ $dialogId }}-title"
                    type="text"
                    class="field mt-1"
                    maxlength="120"
                    required
                    value="{{ $subtask['title'] ?? '' }}"
                    placeholder="mis. Cek tampilan di HP"
                >
            </div>

            <div>
                <label for="{{ $dialogId }}-description" class="label">Keterangan</label>
                <textarea
                    id="{{ $dialogId }}-description"
                    rows="3"
                    maxlength="20000"
                    class="field mt-1 py-2"
                    placeholder="Detail singkat pekerjaan ini."
                >{{ $subtask['description'] ?? '' }}</textarea>
            </div>

            <div class="grid gap-3 sm:grid-cols-2">
                <div>
                    <label for="{{ $dialogId }}-url" class="label">URL</label>
                    <input
                        id="{{ $dialogId }}-url"
                        type="url"
                        class="field mt-1"
                        maxlength="500"
                        value="{{ $subtask['url'] ?? '' }}"
                        placeholder="https://..."
                    >
                </div>

                <div>
                    <label for="{{ $dialogId }}-due" class="label">Deadline</label>
                    <input
                        id="{{ $dialogId }}-due"
                        type="date"
                        class="field mt-1"
                        value="{{ $subtask['due_date'] ?? '' }}"
                    >
                </div>
            </div>

            <div>
                <label for="{{ $dialogId }}-files" class="label">Lampiran</label>
                <input
                    id="{{ $dialogId }}-files"
                    type="file"
                    multiple
                    class="mt-1 block w-full border border-line bg-surface px-3 py-2 text-sm file:mr-3 file:border-0 file:bg-surface-alt file:px-2 file:py-1 file:text-xs file:text-ink"
                >
                <p class="mt-1 text-xs text-muted">Maks 10 file, 10 MB per file, total 200 MB per akun.</p>

                @if ($attachments !== [])
                    <ul class="mt-2 flex flex-wrap gap-1.5">
                        @foreach ($attachments as $attachment)
                            <li class="chip">Lampiran · {{ $attachment['name'] }} · {{ $attachment['size'] }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="mt-4 flex justify-end gap-2">
            <button type="button" class="btn" onclick="this.closest('dialog').close()">Batal</button>
            <button type="submit" class="btn btn-primary">{{ $submitText }}</button>
        </div>
    </form>
</dialog>