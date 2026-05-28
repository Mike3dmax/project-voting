document.addEventListener('alpine:init', () => {
    Alpine.data('toast', () => ({
        visible: false,
        type: 'success',
        message: '',
        init() {
            window.addEventListener('toast', (e) => this.show(e.detail.type, e.detail.message));
        },
        show(type, message) {
            this.type = type;
            this.message = message;
            this.visible = true;
            setTimeout(() => this.visible = false, 4000);
        },
        bgClass() {
            return this.type === 'success' ? 'bg-accent-600' : 'bg-red-600';
        }
    }));
});

function showValidationErrors(form, errors) {
    form.querySelectorAll('.input-error-msg').forEach(el => el.remove());
    form.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error', 'border-red-500', 'ring-red-500'));

    Object.entries(errors).forEach(([field, messages]) => {
        const input = form.querySelector(`[name="${field}"]`);
        if (input) {
            input.classList.add('input-error', 'border-red-500', 'ring-red-500');
            const errorEl = document.createElement('p');
            errorEl.className = 'input-error-msg text-sm text-red-600 mt-1';
            errorEl.textContent = messages[0];
            input.parentNode.appendChild(errorEl);
        }
    });
}

function clearValidationErrors(form) {
    form.querySelectorAll('.input-error-msg').forEach(el => el.remove());
    form.querySelectorAll('.input-error').forEach(el => el.classList.remove('input-error', 'border-red-500', 'ring-red-500'));
}

document.addEventListener('submit', async (e) => {
    const form = e.target;
    if (form.tagName !== 'FORM') return;
    if (!form.hasAttribute('data-ajax')) return;

    e.preventDefault();
    clearValidationErrors(form);

    const formData = new FormData(form);
    const method = (form.dataset.method || form.method || 'GET').toUpperCase();
    const action = form.action;
    const isGet = method === 'GET';

    const submitBtn = form.querySelector('[type="submit"]');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.dataset.originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Saving...';
    }

    try {
        let url = action;
        if (isGet) {
            const params = new URLSearchParams(formData);
            url = action + (action.includes('?') ? '&' : '?') + params.toString();
        }

        const response = await fetch(url, {
            method: isGet ? 'GET' : 'POST',
            headers: isGet ? {} : {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: isGet ? undefined : formData,
        });

        const contentType = response.headers.get('content-type') || '';

        if (contentType.includes('application/json')) {
            const data = await response.json();

            if (!response.ok) {
                if (response.status === 422 && data.errors) {
                    showValidationErrors(form, data.errors);
                }
                window.dispatchEvent(new CustomEvent('toast', {
                    detail: { type: 'error', message: data.message || 'An error occurred.' }
                }));
                return;
            }

            window.dispatchEvent(new CustomEvent('toast', {
                detail: { type: 'success', message: data.message || 'Success!' }
            }));

            if (data.redirect) {
                setTimeout(() => window.location.href = data.redirect, 1000);
            } else if (data.reload) {
                setTimeout(() => window.location.reload(), 1000);
            }
        } else if (response.ok && isGet) {
            const html = await response.text();
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const newMain = doc.querySelector('main');
            const currentMain = document.querySelector('main');
            if (newMain && currentMain) {
                currentMain.innerHTML = newMain.innerHTML;
                window.history.pushState({}, '', url);
                doc.body.querySelectorAll('script').forEach(script => {
                    if (script.closest('main')) return;
                    const s = document.createElement('script');
                    Array.from(script.attributes).forEach(a => s.setAttribute(a.name, a.value));
                    s.textContent = script.textContent;
                    document.body.appendChild(s);
                });
                if (window.Alpine) Alpine.initTree(currentMain);
            } else {
                window.location.href = url;
            }
        } else {
            const text = await response.text();
            if (text.includes('<form') || text.toLowerCase().includes('<!doctype')) {
                document.open();
                document.write(text);
                document.close();
            }
        }
    } catch (error) {
        window.dispatchEvent(new CustomEvent('toast', {
            detail: { type: 'error', message: 'Network error. Please try again.' }
        }));
    } finally {
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = submitBtn.dataset.originalText || 'Submit';
        }
    }
});
