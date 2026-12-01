<script>
    function prototypeToast() {
        return {
            open: false,
            text: '',
            timer: null,
            show(event) {
                this.text = event.detail?.text ?? 'Prototipe: data belum disimpan.';
                this.open = true;
                clearTimeout(this.timer);
                this.timer = setTimeout(() => {
                    this.open = false;
                }, 3200);
            },
        };
    }
</script>

<div
    x-data="prototypeToast()"
    x-on:prototype-toast.window="show($event)"
    x-show="open"
    x-cloak
    x-transition.opacity
    class="fixed inset-x-4 bottom-4 z-50 mx-auto flex max-w-sm items-start gap-2 border border-line-strong bg-surface px-4 py-3 text-sm text-ink shadow-lg sm:inset-x-auto sm:right-5"
    role="status"
    aria-live="polite"
>
    <span class="mt-1 size-2 shrink-0 bg-accent" aria-hidden="true"></span>
    <p x-text="text"></p>
</div>