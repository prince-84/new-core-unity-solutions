// CoreUnity Summernote editor (Alpine component).
// Saara JS is external file mein hai — blade ke x-data attribute mein
// sirf summernoteEditor() hai, taake koi quote attribute ko tor na sake.
// Config blade se data-* attributes mein aata hai.
window.summernoteEditor = function (state) {
    return {
        // $wire.$entangle(...) blade se aata hai — Alpine isay
        // Livewire state se sync rakhta hai, bilkul pehle ki tarah.
        state: state,
        _savedRange: null,
        _restoreRange: null,

        init() {
            const config = this.$el.dataset;
            this.initEditor(config);
        },

        initEditor(config) {
            const el = this.$refs.editor;
            const self = this;
            const syncToWire = (raw) => {
                const cleaned = String(raw || '').replace(/&nbsp;|\u00a0/g, ' ');
                self.state = cleaned;
                if (self.$wire && config.statePath) {
                    self.$wire.set(config.statePath, cleaned, false);
                }
            };
            const start = () => {
                if (!window.jQuery || !window.jQuery.fn.summernote) { setTimeout(start, 100); return; }
                const $el = window.jQuery(el);
                if ($el.data('summernote')) return;

                const uploadImages = (files) => {
                    Array.from(files || []).forEach(function (file) {
                        const data = new FormData();
                        data.append('file', file);
                        fetch(config.uploadUrl, {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: { 'X-CSRF-TOKEN': config.csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                            body: data
                        }).then(async r => {
                            const res = await r.json().catch(() => ({}));
                            if (!r.ok || !res.url) {
                                const msg = (res.errors && Object.values(res.errors).flat()[0]) || res.message || ('HTTP ' + r.status);
                                throw new Error(msg);
                            }
                            return res;
                        }).then(res => {
                            if (self._restoreRange) self._restoreRange();
                            $el.summernote('insertImage', res.url, file.name);
                            setTimeout(() => syncToWire($el.summernote('code')), 20);
                        }).catch(err => alert('Image upload fail: ' + err.message));
                    });
                };

                const directPictureButton = function () {
                    const ui = window.jQuery.summernote.ui;
                    return ui.button({
                        contents: '<i class="note-icon-picture"></i>',
                        tooltip: 'Upload Image',
                        click: function () {
                            const input = document.createElement('input');
                            input.type = 'file';
                            input.accept = 'image/*';
                            input.multiple = true;
                            input.onchange = function () {
                                if (input.files && input.files.length) {
                                    uploadImages(input.files);
                                }
                            };
                            input.click();
                        }
                    }).render();
                };

                $el.summernote({
                    height: parseInt(config.height, 10) || 420,
                    placeholder: config.placeholder || '',
                    buttons: {
                        picture: directPictureButton
                    },
                    // data-toolbar="color" (City heading fields): sirf
                    // ek Color button. Baqi sab jagah wohi poori toolbar.
                    toolbar: config.toolbar === 'color'
                        ? [['color', ['color']]]
                        : [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                        ['fontname', ['fontname']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'hr']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                        ],
                    styleTags: ['p', 'blockquote', 'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'],
                    callbacks: {
                        // &nbsp; par line break nahi hota, is liye normal space
                        // bana do taake text auto next line wrap ho. Spaces
                        // pre-wrap ki wajah se phir bhi waisay hi dikhte hain.
                        onInit: function () { $el.summernote('code', (self.state || '').replace(/&nbsp;|\u00a0/g, ' ')); },
                        onChange: function (contents) { syncToWire(contents); },
                        onKeyup: function () { syncToWire($el.summernote('code')); },
                        onPaste: function () { setTimeout(() => syncToWire($el.summernote('code')), 10); },
                        onBlur: function () { syncToWire($el.summernote('code')); },
                        onImageUpload: function (files) {
                            uploadImages(files);
                        }
                    }
                });

                // Cursor wali jagah yaad rakho (table/image wahin lagega).
                const editorRoot = $el.next('.note-editor')[0];
                const editable = editorRoot ? editorRoot.querySelector('.note-editable') : null;
                self._savedRange = null;
                const saveRange = () => {
                    const sel = window.getSelection();
                    if (sel && sel.rangeCount && editable && editable.contains(sel.anchorNode)) {
                        self._savedRange = sel.getRangeAt(0).cloneRange();
                    }
                };
                self._restoreRange = () => {
                    if (!editable) return;
                    editable.focus();
                    if (self._savedRange && editable.contains(self._savedRange.startContainer)) {
                        const sel = window.getSelection();
                        sel.removeAllRanges();
                        sel.addRange(self._savedRange.cloneRange());
                    }
                };
                if (editable) {
                    ['keyup', 'mouseup', 'input', 'focus'].forEach(ev => editable.addEventListener(ev, saveRange));
                    editable.addEventListener('input', () => syncToWire($el.summernote('code')));
                    document.addEventListener('selectionchange', saveRange);
                }
                const parentForm = self.$el.closest('form');
                if (parentForm) {
                    parentForm.addEventListener('submit', () => {
                        if ($el.data('summernote')) {
                            syncToWire($el.summernote('code'));
                        }
                    }, true);
                }
                // Toolbar par mousedown se editor ka focus/selection na khoye
                // (click phir bhi chalega, dropdown khulega).
                if (editorRoot) {
                    const toolbar = editorRoot.querySelector('.note-toolbar');
                    if (toolbar) {
                        toolbar.addEventListener('mousedown', function (e) {
                            saveRange();
                            if (!e.target.closest('input, textarea, select')) e.preventDefault();
                        });
                    }
                }

                // === TABLE: Summernote ka apna insertTable bypass ===
                // Woh apni purani (khoi hui) range par insert karta tha,
                // is liye table top par chala jata tha. Ab grid click ko
                // capture phase mein rok kar table khud saved cursor par
                // lagate hain. Saved range na ho to table END par lagega,
                // top par kabhi nahi.
                // [table-insert-start]
                const insertTableAtCursor = (cols, rows) => {
                    if (!editable) return;
                    cols = Math.max(1, Math.min(10, cols | 0 || 1));
                    rows = Math.max(1, Math.min(10, rows | 0 || 1));
                    const table = document.createElement('table');
                    table.className = 'table table-bordered';
                    const tbody = document.createElement('tbody');
                    for (let r = 0; r < rows; r++) {
                        const tr = document.createElement('tr');
                        for (let c = 0; c < cols; c++) {
                            const td = document.createElement('td');
                            td.appendChild(document.createElement('br'));
                            tr.appendChild(td);
                        }
                        tbody.appendChild(tr);
                    }
                    table.appendChild(tbody);
                    const emptyP = document.createElement('p');
                    emptyP.appendChild(document.createElement('br'));

                    const range = (self._savedRange && editable.contains(self._savedRange.startContainer))
                        ? self._savedRange.cloneRange() : null;

                    if (!range) {
                        editable.appendChild(table);
                        editable.appendChild(emptyP);
                    } else if (range.startContainer === editable) {
                        const ref = editable.childNodes[range.startOffset] || null;
                        editable.insertBefore(table, ref);
                        editable.insertBefore(emptyP, table.nextSibling);
                    } else {
                        if (!range.collapsed) range.deleteContents();
                        // Cursor wala top-level block dhoondo
                        let block = range.startContainer.nodeType === 3
                            ? range.startContainer.parentNode : range.startContainer;
                        while (block && block.parentNode !== editable) block = block.parentNode;
                        const noSplit = !block || /^(TABLE|UL|OL|H1|H2|H3|H4|H5|H6|BLOCKQUOTE|PRE|HR)$/.test(block.tagName)
                            || block.querySelector && range.startContainer.parentNode
                            && range.startContainer.parentNode.closest
                            && range.startContainer.parentNode.closest('table, ul, ol');
                        if (!block) {
                            editable.appendChild(table);
                            editable.appendChild(emptyP);
                        } else if (noSplit) {
                            // Heading/list/table ke andar nahi, us block ke baad
                            editable.insertBefore(table, block.nextSibling);
                            editable.insertBefore(emptyP, table.nextSibling);
                        } else {
                            // Paragraph ko cursor par split karo: pehla hissa
                            // upar, table beech mein, baqi text neeche.
                            const after = document.createRange();
                            after.setStart(range.startContainer, range.startOffset);
                            after.setEnd(block, block.childNodes.length);
                            const rest = after.extractContents();
                            const restP = document.createElement('p');
                            restP.appendChild(rest);
                            if (!restP.textContent.trim() && !restP.querySelector('img, table')) {
                                restP.innerHTML = '<br>';
                            }
                            editable.insertBefore(table, block.nextSibling);
                            editable.insertBefore(restP, table.nextSibling);
                            if (!block.textContent.trim() && !block.querySelector('img, table')) {
                                block.remove();
                            }
                        }
                    }

                    // Cursor pehle cell mein, phir Livewire state sync
                    editable.focus();
                    const firstCell = table.querySelector('td');
                    if (firstCell) {
                        const sel = window.getSelection();
                        const r2 = document.createRange();
                        r2.setStart(firstCell, 0);
                        r2.collapse(true);
                        sel.removeAllRanges();
                        sel.addRange(r2);
                        self._savedRange = r2.cloneRange();
                    }
                    self.state = editable.innerHTML.replace(/&nbsp;|\u00a0/g, ' ');
                    editable.dispatchEvent(new Event('input', { bubbles: true }));
                };
                // [table-insert-end]
                self._insertTableAtCursor = insertTableAtCursor;

                if (editorRoot) {
                    // Capture phase: Summernote ke mouseup handler se PEHLE
                    editorRoot.addEventListener('mouseup', function (e) {
                        const catcher = e.target.closest
                            ? e.target.closest('.note-dimension-picker-mousecatcher') : null;
                        if (!catcher) return;
                        e.preventDefault();
                        e.stopPropagation();
                        e.stopImmediatePropagation();
                        // Size: offset se (Summernote bhi 18px cell se
                        // nikalta hai), warna data-value "cols x rows"
                        let cols = Math.ceil((e.offsetX || 0) / 18);
                        let rows = Math.ceil((e.offsetY || 0) / 18);
                        if (!cols || !rows) {
                            const val = (window.jQuery && window.jQuery(catcher).data('value'))
                                || catcher.getAttribute('data-value') || '1x1';
                            const parts = String(val).split('x');
                            cols = parseInt(parts[0], 10) || 1;
                            rows = parseInt(parts[1], 10) || 1;
                        }
                        // Dropdown band karo
                        const group = catcher.closest('.note-btn-group');
                        if (group) {
                            group.classList.remove('open');
                            group.querySelectorAll('.note-btn.active')
                                .forEach(b => b.classList.remove('active'));
                        }
                        insertTableAtCursor(cols, rows);
                    }, true);
                }
            };
            start();
        }
    };
};
