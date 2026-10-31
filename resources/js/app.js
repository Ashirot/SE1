//
const menuToggle = document.querySelector('[data-menu-toggle]');
const sidebar = document.querySelector('#app-sidebar');
const menuBackdrop = document.querySelector('[data-menu-backdrop]');

function closeMenu() {
    sidebar?.classList.remove('is-open');
    menuBackdrop?.classList.remove('is-visible');
    menuToggle?.setAttribute('aria-expanded', 'false');
}

menuToggle?.addEventListener('click', () => {
    const isOpen = sidebar?.classList.toggle('is-open') ?? false;
    menuBackdrop?.classList.toggle('is-visible', isOpen);
    menuToggle.setAttribute('aria-expanded', String(isOpen));
});

menuBackdrop?.addEventListener('click', closeMenu);
document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
});

const captureForm = document.querySelector('[data-capture-form]');
const connectionStatus = document.querySelector('[data-connection-status]');
const captureStatus = document.querySelector('[data-capture-status]');

if (captureForm instanceof HTMLFormElement && captureStatus && connectionStatus) {
    const queueKey = 'agriwatch.pending-observations';
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    let isSyncing = false;

    function setStatus(message, isError = false) {
        captureStatus.textContent = message;
        captureStatus.classList.toggle('is-error', isError);
    }

    function getQueue() {
        const saved = localStorage.getItem(queueKey);
        if (!saved) return [];

        try {
            const queue = JSON.parse(saved);
            return Array.isArray(queue) ? queue : [];
        } catch (error) {
            console.error('Unable to read queued price observations.', error);
            setStatus('This device could not read its saved offline drafts. Please clear this browser’s site data before continuing.', true);
            return [];
        }
    }

    function saveQueue(queue) {
        try {
            localStorage.setItem(queueKey, JSON.stringify(queue));
        } catch (error) {
            console.error('Unable to save an offline price observation.', error);
            setStatus('This device could not save the offline draft. Check available browser storage and try again.', true);
            return false;
        }
        return true;
    }

    function updateConnection() {
        const online = navigator.onLine;
        connectionStatus.classList.toggle('is-offline', !online);
        connectionStatus.querySelector('span:last-child').textContent = online
            ? 'Connected · ready to sync'
            : 'Offline · drafts stay on this device';
    }

    async function sendObservation(observation) {
        const response = await fetch(captureForm.action, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken ?? '',
            },
            body: JSON.stringify(observation),
        });

        if (!response.ok) {
            let message = `The server rejected this observation (HTTP ${response.status}).`;

            try {
                const result = await response.json();
                if (result.errors) {
                    message = Object.values(result.errors).flat().join(' ');
                } else if (result.message) {
                    message = result.message;
                }
            } catch (error) {
                console.error('Unable to read the capture response.', error);
            }

            throw new Error(message);
        }

        return response.json();
    }

    async function syncQueue() {
        if (isSyncing || !navigator.onLine) return;

        const queue = getQueue();
        if (queue.length === 0) return;

        isSyncing = true;
        let synced = 0;
        const remaining = [];

        for (const observation of queue) {
            try {
                await sendObservation(observation);
                synced += 1;
            } catch (error) {
                console.error('Unable to sync a queued price observation.', error);
                remaining.push(observation);
            }
        }

        const saved = saveQueue(remaining);
        if (saved && synced > 0) {
            setStatus(`${synced} offline ${synced === 1 ? 'draft has' : 'drafts have'} been synced successfully.`);
        } else if (remaining.length > 0) {
            setStatus('One or more offline drafts could not be synced. They remain saved on this device.', true);
        }
        isSyncing = false;
    }

    captureForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        setStatus('');

        const observation = Object.fromEntries(new FormData(captureForm).entries());
        delete observation._token;

        if (!navigator.onLine) {
            const queue = getQueue();
            if (saveQueue([...queue, observation])) {
                setStatus('Saved on this device. It will sync automatically when your connection returns.');
                captureForm.reset();
            }
            return;
        }

        const submitButton = captureForm.querySelector('button[type="submit"]');
        if (submitButton) submitButton.disabled = true;

        try {
            await sendObservation(observation);
            setStatus('Price observation saved successfully.');
            captureForm.reset();
        } catch (error) {
            if (!navigator.onLine) {
                const queue = getQueue();
                if (saveQueue([...queue, observation])) {
                    setStatus('Connection lost. The observation was saved on this device and will sync when you are back online.');
                    captureForm.reset();
                }
            } else {
                console.error('Unable to submit the price observation.', error);
                setStatus(error instanceof Error ? error.message : 'The observation could not be saved.', true);
            }
        } finally {
            if (submitButton) submitButton.disabled = false;
        }
    });

    window.addEventListener('online', () => {
        updateConnection();
        void syncQueue();
    });
    window.addEventListener('offline', updateConnection);
    updateConnection();
    void syncQueue();
}
