@props(['wireModel' => 'content', 'label' => 'Content', 'id' => null])

@php
    $editorId = $id ?? 'rich-editor-'.uniqid();
@endphp

<div
    x-data="{
        value: @entangle($wireModel).live,
        initEditor() {
            const input = this.$refs.editor;
            input.editor?.loadHTML(this.value ?? '');
            input.addEventListener('trix-change', () => {
                this.value = input.value;
            });
            this.$watch('value', (v) => {
                if (input.value !== v) {
                    input.editor?.loadHTML(v ?? '');
                }
            });
        }
    }"
    x-init="initEditor()"
    wire:ignore
    class="rich-editor"
>
    <x-input-label :for="$editorId" :value="$label" />
    <input id="{{ $editorId }}" type="hidden" x-ref="editor">
    <trix-editor input="{{ $editorId }}" class="trix-content mt-1 min-h-[280px] rounded-lg border border-slate-200 bg-white"></trix-editor>
    <x-input-error :messages="$errors->get($wireModel)" class="mt-1" />
</div>

@once
    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.13/dist/trix.css">
        <style>
            .trix-content { min-height: 280px; }
            .trix-content pre { background: #1e293b; color: #f8fafc; padding: 1rem; border-radius: 0.5rem; overflow-x: auto; }
            .trix-content blockquote { border-left: 4px solid #cbd5e1; padding-left: 1rem; color: #475569; }
            .prose-docs h1, .prose-docs h2, .prose-docs h3 { font-weight: 600; margin-top: 1.25em; margin-bottom: 0.5em; }
            .prose-docs ul { list-style: disc; padding-left: 1.5rem; }
            .prose-docs ol { list-style: decimal; padding-left: 1.5rem; }
            .prose-docs table { width: 100%; border-collapse: collapse; }
            .prose-docs th, .prose-docs td { border: 1px solid #e2e8f0; padding: 0.5rem 0.75rem; }
        </style>
    @endpush
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/trix@2.1.13/dist/trix.umd.min.js"></script>
    @endpush
@endonce
