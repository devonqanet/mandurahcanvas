        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">Copyright &copy; Your Website 2026</div>
                    <div>
                        <a href="#">Privacy Policy</a>
                        &middot;
                        <a href="#">Terms &amp; Conditions</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>

<script src="{{ asset('mandurahassets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/jquery.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/alertify.min.js') }}"></script>
<script src="{{ asset('mandurahassets/js/sweetalert2.min.js') }}"></script>
<script src="{{ asset('adminmandurahassets/js/scripts.js') }}"></script>
<script src="{{ asset('adminmandurahassets/js/Chart.min.js') }}" crossorigin="anonymous"></script>
@if(request()->routeIs('dashboard'))
<script src="{{ asset('adminmandurahassets/assets/demo/chart-area-demo.js') }}"></script>
<script src="{{ asset('adminmandurahassets/assets/demo/chart-bar-demo.js') }}"></script>
@endif
<script src="{{ asset('adminmandurahassets/js/simple-datatables.min.js') }}" crossorigin="anonymous"></script>
<script src="{{ asset('adminmandurahassets/js/datatables-simple-demo.js') }}"></script>

<!-- <script src="{{ asset('adminmandurahassets/js/ckeditor.js') }}"></script>

<script>
    ClassicEditor
        .create(document.querySelector('#content-editor'), {
            toolbar: [
                'heading',
                '|',
                'bold',
                'italic',
                'underline',
                'strikethrough',
                '|',
                'link',
                'bulletedList',
                'numberedList',
                '|',
                'uploadImage',
                'blockQuote',
                'insertTable',
                'mediaEmbed',
                '|',
                'sourceEditing',
                '|',
                'undo',
                'redo'
            ]
        })
        .then(editor => {
            window.editor = editor;
            console.log('CKEditor initialized');
        })
        .catch(error => {
            console.error(error);
        });
</script> -->

<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>

<script>
    CKEDITOR.replace('content-editor', {
        allowedContent: true,
        extraAllowedContent: 'div(*)[*]{*};span(*)[*]{*};p(*)[*]{*};h1 h2 h3 h4 h5 h6; i(*)',
        protectedSource: [],
        entities: false,
        basicEntities: false
    });
</script>