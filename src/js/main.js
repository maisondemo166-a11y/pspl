import '../css/style.css';

const headerToggle = document.querySelector('.site-header__toggle');
const headerNavigation = document.querySelector('.site-header__nav');

if (headerToggle && headerNavigation) {
    headerToggle.addEventListener('click', () => {
        const isOpen = headerNavigation.classList.toggle('is-open');
        headerToggle.setAttribute('aria-expanded', String(isOpen));
    });

    headerNavigation.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            headerNavigation.classList.remove('is-open');
            headerToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

document.querySelectorAll('.faq-item button').forEach((button) => {
    button.addEventListener('click', () => {
        const answer = button.nextElementSibling;
        const isOpen = button.getAttribute('aria-expanded') === 'true';
        document.querySelectorAll('.faq-item button').forEach((item) => {
            item.setAttribute('aria-expanded', 'false');
            item.nextElementSibling.hidden = true;
        });
        if (!isOpen) {
            button.setAttribute('aria-expanded', 'true');
            answer.hidden = false;
        }
    });
});

const enquiryTrigger = document.querySelector('.enquiry-trigger');
const enquiryDialog = document.querySelector('.enquiry-dialog');
const enquiryClose = document.querySelector('.enquiry-dialog__close');
const enquiryForm = document.querySelector('.enquiry-form');

if (enquiryTrigger && enquiryDialog && enquiryClose && enquiryForm) {
    enquiryTrigger.addEventListener('click', () => {
        if (enquiryDialog.open) {
            enquiryDialog.close();
        } else {
            enquiryDialog.show();
            enquiryDialog.querySelector('input')?.focus();
        }
    });
    enquiryClose.addEventListener('click', () => enquiryDialog.close());
    enquiryDialog.addEventListener('close', () => enquiryTrigger.focus());

    enquiryForm.addEventListener('submit', (event) => {
        event.preventDefault();
        const formData = new FormData(enquiryForm);
        const body = [
            `Name: ${formData.get('name')}`,
            `Email: ${formData.get('email')}`,
            `Phone: ${formData.get('phone') || 'Not provided'}`,
            '',
            'Message:',
            formData.get('message'),
        ].join('\n');

        window.location.href = `mailto:info@maisontechnology.com?subject=${encodeURIComponent('PSPL property enquiry')}&body=${encodeURIComponent(body)}`;
    });
}

const processSection = document.querySelector('.about-process');

if (processSection) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (reduceMotion || !('IntersectionObserver' in window)) {
        processSection.classList.add('is-visible');
    } else {
        processSection.classList.add('is-scroll-animated');

        const processObserver = new IntersectionObserver(([entry], observer) => {
            if (entry.isIntersecting) {
                processSection.classList.add('is-visible');
                observer.unobserve(processSection);
            }
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -12% 0px',
        });

        processObserver.observe(processSection);
    }
}
