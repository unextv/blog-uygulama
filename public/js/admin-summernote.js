
$(document).ready(function () {
    console.log('Admin script yüklendi');
    if ($('.summernote-editor').length > 0) {
        console.log('Summernote editörler bulundu:', $('.summernote-editor').length);
        $('.note-editor').remove();
        $('.summernote-editor').removeClass('note-editor');
        $('.summernote-editor').show();
        setTimeout(function () {
            console.log('Summernote başlatılıyor...');

            $('.summernote-editor').each(function (index) {
                const $editor = $(this);
                const editorId = $editor.attr('id') || 'editor_' + index;

                console.log('Editor başlatılıyor:', editorId);

                $editor.summernote({
                    height: 400,
                    lang: 'tr-TR',
                    placeholder: 'İçeriğinizi buraya yazın...',
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'clear']],
                        ['fontsize', ['fontsize']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'hr']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ],
                    fontSizes: ['8', '9', '10', '11', '12', '14', '16', '18', '20', '24', '36', '48'],
                    callbacks: {
                        onInit: function () {
                            console.log('Summernote başlatıldı:', editorId);
                        },
                        onImageUpload: function (files) {
                            if (files && files.length > 0) {
                                uploadSummernoteImage(files[0], this);
                            }
                        }
                    }
                });
            });
        }, 1000);
    }
    function uploadSummernoteImage(file, editor) {
        const data = new FormData();
        data.append('file', file);

        const token = $('meta[name="csrf-token"]').attr('content');

        $.ajax({
            url: '/admin/upload-image',
            cache: false,
            contentType: false,
            processData: false,
            data: data,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': token
            },
            success: function (response) {
                if (response.success) {
                    $(editor).summernote('insertImage', response.url);
                } else {
                    alert('Resim yükleme başarısız: ' + response.message);
                }
            },
            error: function () {
                alert('Resim yükleme sırasında bir hata oluştu');
            }
        });
    }
});
