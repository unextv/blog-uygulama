import './bootstrap';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import { Fancybox } from '@fancyapps/ui';

const initializeSwiper = () => {
    const swiperElements = document.querySelectorAll('.swiper');

    swiperElements.forEach(element => {
        new Swiper(element, {
            modules: [Navigation, Pagination, Autoplay],
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: {
                640: {
                    slidesPerView: 1,
                },
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
            },
        });
    });
};

const initializeFancybox = () => {
    Fancybox.bind("[data-fancybox]", {
    });
};

const initializeLazyLoading = () => {
    const lazyImages = document.querySelectorAll('img[data-src]');

    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    observer.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => imageObserver.observe(img));
    }
};


const debounce = (func, wait) => {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
};


const initializeSummernote = () => {

    $('.summernote-editor').each(function () {
        if ($(this).hasClass('note-editor')) {
            $(this).summernote('destroy');
        }
    });


    $('.summernote-editor').summernote({
        height: 400,
        lang: 'tr-TR',
        fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New', 'Helvetica', 'Inter', 'Roboto'],
        fontSizes: ['8', '9', '10', '11', '12', '14', '16', '18', '20', '24', '36', '48'],
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear']],
            ['fontname', ['fontname']],
            ['fontsize', ['fontsize']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['height', ['height']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'hr']],
            ['view', ['fullscreen', 'codeview']],
            ['help', ['help']]
        ],
        styleTags: [
            'p', 'blockquote', 'pre', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6'
        ],

        disableDragAndDrop: true,
        callbacks: {
            onImageUpload: function (files) {

                uploadSummernoteImage(files[0], this);
            },
            onPaste: function (e) {

                var bufferText = ((e.originalEvent || e).clipboardData || window.clipboardData).getData('Text');
                e.preventDefault();
                document.execCommand('insertText', false, bufferText);
            }
        }
    });
};


const uploadSummernoteImage = (file, editor) => {

    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        alert('Sadece resim dosyaları yüklenebilir (JPG, PNG, GIF, WebP)');
        return;
    }
    if (file.size > 5 * 1024 * 1024) {
        alert('Dosya boyutu 5MB\'dan büyük olamaz');
        return;
    }

    const data = new FormData();
    data.append('file', file);
    const token = document.querySelector('meta[name="csrf-token"]');

    $.ajax({
        url: '/admin/upload-image',
        cache: false,
        contentType: false,
        processData: false,
        data: data,
        type: 'POST',
        headers: {
            'X-CSRF-TOKEN': token ? token.getAttribute('content') : ''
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
};


const destroySummernote = () => {
    $('.summernote-editor').summernote('destroy');
};


document.addEventListener('DOMContentLoaded', () => {
    initializeSwiper();
    initializeFancybox();
    initializeLazyLoading();
});


window.debounce = debounce;
window.initializeSummernote = initializeSummernote;
window.destroySummernote = destroySummernote;
window.uploadSummernoteImage = uploadSummernoteImage;
