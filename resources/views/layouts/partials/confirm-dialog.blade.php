<style>
    .ks-confirm-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 99999;
        padding: 16px;
    }

    .ks-confirm-overlay.is-open {
        display: flex;
    }

    .ks-confirm-dialog {
        width: min(100%, 460px);
        background: var(--bg-white, #ffffff);
        border-radius: 12px;
        box-shadow: var(--shadow-md, 0 10px 30px rgba(0, 0, 0, 0.18));
        border: 1px solid var(--border-light, #d0d0d0);
        padding: 24px;
    }

    .ks-confirm-title {
        margin: 0 0 8px;
        color: var(--text-primary, #1f2937);
        font-size: 20px;
        line-height: 1.3;
    }

    .ks-confirm-message {
        margin: 0;
        color: var(--text-secondary, #374151);
        font-size: 14px;
        line-height: 1.6;
    }

    .ks-confirm-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .ks-confirm-btn {
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.2s ease;
    }

    .ks-confirm-btn:hover {
        opacity: 0.9;
    }

    .ks-confirm-cancel {
        background: var(--bg-secondary, #f3f4f6);
        color: var(--text-primary, #111827);
    }

    .ks-confirm-ok {
        background: var(--verde-escuro, var(--cta-green, #2ecf4f));
        color: #fff;
    }

    body.ks-confirm-open {
        overflow: hidden;
    }
</style>

<div id="ks-confirm-overlay" class="ks-confirm-overlay" aria-hidden="true">
    <div class="ks-confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="ks-confirm-title" aria-describedby="ks-confirm-message">
        <h3 id="ks-confirm-title" class="ks-confirm-title">Confirmar ação</h3>
        <p id="ks-confirm-message" class="ks-confirm-message">Tem certeza?</p>
        <div class="ks-confirm-actions">
            <button type="button" id="ks-confirm-cancel" class="ks-confirm-btn ks-confirm-cancel">Cancelar</button>
            <button type="button" id="ks-confirm-ok" class="ks-confirm-btn ks-confirm-ok">Confirmar</button>
        </div>
    </div>
</div>

<script>
    (function () {
        if (window.ksConfirm) {
            return;
        }

        const overlay = document.getElementById('ks-confirm-overlay');
        const titleElement = document.getElementById('ks-confirm-title');
        const messageElement = document.getElementById('ks-confirm-message');
        const cancelButton = document.getElementById('ks-confirm-cancel');
        const okButton = document.getElementById('ks-confirm-ok');

        if (!overlay || !titleElement || !messageElement || !cancelButton || !okButton) {
            return;
        }

        let pendingResolve = null;

        function closeDialog(result) {
            overlay.classList.remove('is-open');
            overlay.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('ks-confirm-open');

            if (pendingResolve) {
                pendingResolve(result);
                pendingResolve = null;
            }
        }

        window.ksConfirm = function (message, options) {
            const config = options || {};

            return new Promise(function (resolve) {
                pendingResolve = resolve;
                titleElement.textContent = config.title || 'Confirmar ação';
                messageElement.textContent = message || 'Tem certeza?';
                okButton.textContent = config.confirmText || 'Confirmar';
                cancelButton.textContent = config.cancelText || 'Cancelar';

                overlay.classList.add('is-open');
                overlay.setAttribute('aria-hidden', 'false');
                document.body.classList.add('ks-confirm-open');
                okButton.focus();
            });
        };

        cancelButton.addEventListener('click', function () {
            closeDialog(false);
        });

        okButton.addEventListener('click', function () {
            closeDialog(true);
        });

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeDialog(false);
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && overlay.classList.contains('is-open')) {
                closeDialog(false);
            }
        });

        document.addEventListener('submit', function (event) {
            const form = event.target;

            if (!(form instanceof HTMLFormElement)) {
                return;
            }

            if (!form.dataset.confirm || form.dataset.ksConfirmBypass === 'true') {
                return;
            }

            event.preventDefault();

            window.ksConfirm(form.dataset.confirm, {
                title: form.dataset.confirmTitle || 'Confirmar ação',
                confirmText: form.dataset.confirmOk || 'Confirmar',
                cancelText: form.dataset.confirmCancel || 'Cancelar'
            }).then(function (confirmed) {
                if (!confirmed) {
                    return;
                }

                form.dataset.ksConfirmBypass = 'true';
                HTMLFormElement.prototype.submit.call(form);
            });
        }, true);
    })();
</script>



