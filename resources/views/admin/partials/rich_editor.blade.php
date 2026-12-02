<script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('textarea.editor').forEach((textarea) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'bb-quill-editor';
        textarea.classList.add('d-none');
        textarea.insertAdjacentElement('afterend', wrapper);

        const quill = new Quill(wrapper, {
            theme: 'snow',
            placeholder: textarea.getAttribute('placeholder') || 'Write content here...',
            modules: {
                toolbar: [
                    [{ header: [2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['blockquote', 'link'],
                    ['clean']
                ]
            }
        });

        if (textarea.value) {
            quill.clipboard.dangerouslyPasteHTML(textarea.value);
        }

        const sync = () => {
            let html = typeof quill.getSemanticHTML === 'function'
                ? quill.getSemanticHTML()
                : quill.root.innerHTML;

            if (html === '<p><br></p>' || html === '<p></p>') {
                html = '';
            }
            textarea.value = html;
        };

        quill.on('text-change', sync);
        textarea.closest('form')?.addEventListener('submit', sync);
    });
});
</script>
