@push('scripts')
    <script src="{{ asset('assets/vendor/ckeditor5/ckeditor.js') }}"></script>
    <script>
        document.querySelectorAll('textarea[data-editor="ckeditor"]').forEach(function (el) {
            ClassicEditor.create(el, {
                language: { ui: 'fa', content: 'fa' },
                ckfinder: { uploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}" }
            }).then(function (editor) {
                // textarea اصلی required نیست؛ محتوا هنگام ارسال از ادیتور کپی می‌شود
                el.form && el.form.addEventListener('submit', function () { el.value = editor.getData(); });
            }).catch(function (error) { console.error(error); });
        });
    </script>
@endpush
