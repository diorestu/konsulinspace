import Quill, { Parchment } from 'quill';
import 'quill/dist/quill.snow.css';

const PopupBadgeClass = new Parchment.ClassAttributor('popup-badge', 'ql-badge', {
    scope: Parchment.Scope.INLINE,
    whitelist: ['blue', 'emerald', 'amber', 'rose', 'dark'],
});

Quill.register('formats/popup-badge', PopupBadgeClass, true);

document.addEventListener('DOMContentLoaded', () => {
    const editorEl = document.getElementById('popupDescriptionEditor');
    const hiddenInput = document.getElementById('description');
    const form = document.getElementById('landingPopupForm');

    if (!editorEl || !hiddenInput) return;

    const quill = new Quill(editorEl, {
        theme: 'snow',
        placeholder: 'Tulis pesan promo atau pengumuman untuk pengunjung landing page...',
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }, { size: ['small', false, 'large', 'huge'] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ color: [] }, { background: [] }],
                [{ 'popup-badge': [false, 'blue', 'emerald', 'amber', 'rose', 'dark'] }],
                [{ align: [] }],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['link', 'clean'],
            ],
        },
    });

    const initialValue = (hiddenInput.value || '').trim();
    if (initialValue !== '') {
        if (/<[a-z][\s\S]*>/i.test(initialValue)) {
            quill.clipboard.dangerouslyPasteHTML(initialValue);
        } else {
            quill.setText(initialValue);
        }
    }

    const syncDescription = () => {
        const plainText = quill.getText().replace(/\u00a0/g, ' ').trim();
        hiddenInput.value = plainText === '' ? '' : quill.root.innerHTML;
    };

    quill.on('text-change', syncDescription);

    if (form) {
        form.addEventListener('submit', syncDescription);
    }
});
