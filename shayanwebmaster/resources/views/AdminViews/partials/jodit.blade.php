@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/jodit/jodit.min.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/vendor/jodit/jodit.min.js') }}"></script>
    <script>
        document.querySelectorAll('textarea[data-editor="jodit"]').forEach(function (el) {
            Jodit.make(el, {
                theme: 'dark',
                direction: 'rtl',
                height: 380,
                toolbarAdaptive: true,
                askBeforePasteHTML: false,
                uploader: { insertImageAsBase64URI: true }
            });
        });
    </script>
@endpush
