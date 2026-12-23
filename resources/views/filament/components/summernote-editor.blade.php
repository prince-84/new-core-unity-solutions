<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    @once
        <link rel="stylesheet" href="{{ asset('vendor/summernote/summernote-lite.min.css') }}">
        <script src="{{ asset('vendor/summernote/jquery.min.js') }}"></script>
        <script src="{{ asset('vendor/summernote/summernote-lite.min.js') }}"></script>
        <script src="{{ asset('js/summernote-editor.js') }}?v=fix7"></script>
        <style>
            .note-editor { border: 1px solid #d1d5db; border-radius: 0.75rem; background: #fff; color: #111827; }
            .note-editor .note-toolbar { background: #f9fafb; border-bottom: 1px solid #e5e7eb; border-radius: 0.75rem 0.75rem 0 0; }
            .note-editor { max-width: 100%; box-sizing: border-box; overflow: hidden; }
            .note-editor .note-editing-area, .note-editor .note-editable { max-width: 100%; box-sizing: border-box; }
            /* Text hamesha editor ke andar wrap hoga: neeche horizontal scroll nahi,
               line poori ho to auto next line. pre-wrap se Enter wali line aur
               diye gaye spaces bhi waisay hi rehte hain. */
            .note-editor .note-editable { background: #fff; color: #374151; font-family: 'Poppins', sans-serif !important; font-size: 14px !important; font-weight: 400 !important; line-height: 1.65 !important; overflow-x: hidden !important; overflow-y: auto; white-space: normal !important; overflow-wrap: break-word; word-break: break-word; }
            .note-editor .note-editable * { max-width: 100% !important; box-sizing: border-box; font-family: 'Poppins', sans-serif !important; white-space: normal !important; overflow-wrap: break-word; word-break: break-word; }
            .note-editor .note-editable p, .note-editor .note-editable li { font-size: 14px !important; font-weight: 400 !important; color: #374151 !important; line-height: 1.65 !important; }
            .note-editor .note-editable strong, .note-editor .note-editable b { font-weight: 600 !important; color: #111827 !important; }
            .note-editor .note-editable table { table-layout: fixed; }
            .note-editor .note-editable pre { overflow-x: auto !important; white-space: pre !important; }
            .note-editor .note-editable h1 { font-size: 24px !important; font-weight: 700 !important; color: #111827 !important; }
            .note-editor .note-editable h2 { font-size: 20px !important; font-weight: 700 !important; color: #111827 !important; }
            .note-editor .note-editable h3 { font-size: 18px !important; font-weight: 700 !important; color: #111827 !important; }
            .note-editor .note-editable h4 { font-size: 16px !important; font-weight: 700 !important; color: #111827 !important; }
            .note-editor .note-editable ul { list-style-type: disc !important; padding-left: 1.5rem !important; margin: 0.5rem 0 !important; }
            .note-editor .note-editable ol { list-style-type: decimal !important; padding-left: 1.5rem !important; margin: 0.5rem 0 !important; }
            .note-editor .note-editable ul ul { list-style-type: circle !important; }
            .note-editor .note-editable ul ul ul { list-style-type: square !important; }
            .note-editor .note-editable li { display: list-item !important; margin: 0.25rem 0 !important; }
            .note-editor .note-editable table { border-collapse: collapse; width: 100%; } .note-editor .note-editable td, .note-editor .note-editable th { border: 1px solid #d1d5db; padding: 6px 10px; }
            .note-editor .note-editable blockquote { border-left: 4px solid #C02330; padding-left: 14px; color: #4b5563; }
            .note-editor .note-editable img { max-width: 100%; height: auto; }
            .note-modal, .note-popover { z-index: 99999 !important; }
        </style>
    @endonce

    {{-- Saara JS public/js/summernote-editor.js mein hai. x-data mein sirf
         function call hai, config data-* mein — koi quote attribute nahi torega. --}}
    <div
        wire:ignore
        x-data="summernoteEditor($wire.$entangle($el.dataset.statePath))"
        data-state-path="{{ $getStatePath() }}"
        data-height="{{ $getEditorHeight() }}"
        data-placeholder="{{ $getPlaceholder() ?? '' }}"
        data-toolbar="{{ $field->isColorOnly() ? 'color' : 'full' }}"
        data-upload-url="{{ route('summernote.upload') }}"
        data-csrf="{{ csrf_token() }}"
    >
        <textarea x-ref="editor" id="{{ $getId() }}"></textarea>
    </div>
</x-dynamic-component>
