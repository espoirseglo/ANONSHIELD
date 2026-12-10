(() => {
    'use strict';

    const menuToggle = document.querySelector('.menu-toggle');
    const primaryNav = document.querySelector('.primary-nav');
    if (menuToggle && primaryNav) {
        menuToggle.addEventListener('click', () => {
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!expanded));
            primaryNav.classList.toggle('is-open', !expanded);
        });
    }

    const otherCheckbox = document.querySelector('input[name="categories[]"][value="other"]');
    const otherField = document.querySelector('[data-other-field]');
    const otherInput = document.querySelector('[data-other-input]');
    const reportForm = document.querySelector('.form-card');
    const reportError = (text) => {
        let alert = reportForm?.querySelector('[data-client-error]');
        if (!alert && reportForm) {
            alert = document.createElement('div');
            alert.className = 'alert alert-error';
            alert.setAttribute('role', 'alert');
            alert.dataset.clientError = 'true';
            reportForm.prepend(alert);
        }
        if (alert) alert.textContent = text;
    };
    const updateOtherField = () => {
        if (!otherCheckbox || !otherField || !otherInput) return;
        const visible = otherCheckbox.checked;
        otherField.hidden = !visible;
        otherInput.required = visible;
        if (!visible) otherInput.value = '';
    };
    if (otherCheckbox) {
        otherCheckbox.addEventListener('change', updateOtherField);
        updateOtherField();
    }
    if (reportForm) {
        reportForm.addEventListener('submit', (event) => {
            const selected = reportForm.querySelectorAll('input[name="categories[]"]:checked');
            if (!selected.length) {
                event.preventDefault();
                reportError('Sélectionnez au moins un motif.');
                return;
            }
            if (otherCheckbox?.checked && !otherInput.value.trim()) {
                event.preventDefault();
                reportError('Précisez le motif sélectionné « Autre ».');
                otherInput.focus();
                return;
            }
            const description = reportForm.querySelector('#description');
            if (!description?.value.trim()) {
                event.preventDefault();
                reportError('La description des faits est obligatoire.');
                description?.focus();
                return;
            }
            const file = reportForm.querySelector('#proof')?.files?.[0];
            if (file && file.size > 10 * 1024 * 1024) {
                event.preventDefault();
                reportError('La preuve doit faire au maximum 10 Mo.');
            }
        });
    }

    try {
        localStorage.removeItem('anonshield.trackingCodes');
    } catch {
        // Storage can be disabled by browser privacy settings.
    }

    const copyButton = document.querySelector('[data-copy-code]');
    if (copyButton) {
        copyButton.addEventListener('click', async () => {
            const code = document.querySelector('#tracking-code')?.textContent?.trim() || '';
            const feedback = document.querySelector('.copy-feedback');
            try {
                await navigator.clipboard.writeText(code);
                if (feedback) feedback.textContent = 'Code copié.';
            } catch {
                if (feedback) feedback.textContent = 'La copie automatique est indisponible. Sélectionnez le code pour le copier.';
            }
        });
    }

    const chat = document.querySelector('[data-chat]');
    if (chat) {
        const messagesElement = chat.querySelector('[data-chat-messages]');
        const form = chat.querySelector('[data-chat-form]');
        const feedback = chat.querySelector('[data-chat-feedback]');
        const chatUrl = chat.dataset.chatUrl;
        const trackingCode = chat.dataset.trackingCode;
        const csrfToken = chat.dataset.csrfToken;
        let previousData = '';
        let requestPending = false;

        const displayTime = (value) => String(value || '');
        const renderMessages = (messages) => {
            const normalized = JSON.stringify(messages);
            if (normalized === previousData || !messagesElement) return;
            const wasNearBottom = messagesElement.scrollHeight - messagesElement.scrollTop - messagesElement.clientHeight < 80;
            previousData = normalized;
            messagesElement.replaceChildren();
            if (!messages.length) {
                const empty = document.createElement('p');
                empty.className = 'chat-empty';
                empty.textContent = 'Aucun échange pour le moment. Vous pouvez ajouter une précision ci-dessous.';
                messagesElement.append(empty);
                return;
            }
            messages.forEach((message) => {
                const article = document.createElement('article');
                article.className = `chat-message ${message.sender === 'reporter' ? 'message-reporter' : 'message-admin'}`;
                const sender = document.createElement('span');
                sender.className = 'message-sender';
                sender.textContent = message.sender === 'reporter' ? 'Vous' : 'Équipe AnonShield';
                const body = document.createElement('p');
                body.textContent = String(message.body || '');
                const time = document.createElement('time');
                time.textContent = displayTime(message.created_at);
                article.append(sender, body, time);
                messagesElement.append(article);
            });
            if (wasNearBottom) messagesElement.scrollTop = messagesElement.scrollHeight;
        };
        const request = async (action, body = '') => {
            const response = await fetch(chatUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
                body: JSON.stringify({ action, tracking_code: trackingCode, body })
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.error || 'La messagerie est temporairement indisponible.');
            return result;
        };
        const refresh = async () => {
            if (requestPending || document.hidden) return;
            requestPending = true;
            try {
                const result = await request('list');
                renderMessages(Array.isArray(result.messages) ? result.messages : []);
            } catch (error) {
                if (feedback) feedback.textContent = error.message;
            } finally {
                requestPending = false;
            }
        };
        form?.addEventListener('submit', async (event) => {
            event.preventDefault();
            const textarea = form.querySelector('textarea[name="body"]');
            const body = textarea?.value.trim() || '';
            if (!body) {
                if (feedback) feedback.textContent = 'Saisissez un message avant de l’envoyer.';
                return;
            }
            if (requestPending) return;
            requestPending = true;
            const button = form.querySelector('button[type="submit"]');
            if (button) button.disabled = true;
            try {
                await request('send', body);
                if (textarea) textarea.value = '';
                if (feedback) feedback.textContent = 'Message envoyé.';
                previousData = '';
                const result = await request('list');
                renderMessages(Array.isArray(result.messages) ? result.messages : []);
            } catch (error) {
                if (feedback) feedback.textContent = error.message;
            } finally {
                requestPending = false;
                if (button) button.disabled = false;
            }
        });
        refresh();
        const interval = window.setInterval(refresh, Number(chat.dataset.chatInterval) || 7000);
        window.addEventListener('pagehide', () => window.clearInterval(interval), { once: true });
    }
})();
