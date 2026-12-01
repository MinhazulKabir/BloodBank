<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<script>
    $(function () {
        $('textarea.editor').each(function () {
            var $textarea = $(this);
            var $wrapper = $('<div class="bb-quill-editor"></div>');
            $textarea.hide().after($wrapper);

            var quill = new Quill($wrapper[0], {
                theme: 'snow',
                placeholder: $textarea.attr('placeholder') || 'Write content here...',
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

            if ($textarea.val()) {
                quill.clipboard.dangerouslyPasteHTML($textarea.val());
            }

            var sync = function () {
                var html = quill.getSemanticHTML ? quill.getSemanticHTML() : quill.root.innerHTML;
                if (html === '<p><br></p>' || html === '<p></p>') {
                    html = '';
                }
                $textarea.val(html);
            };

            quill.on('text-change', sync);
            $textarea.closest('form').on('submit', sync);
        });
    });
</script>
