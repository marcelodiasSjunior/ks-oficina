<style>
    .ks-notify-container {
        position: fixed;
        left: 50%;
        bottom: calc(76px + env(safe-area-inset-bottom));
        transform: translateX(-50%);
        width: min(92vw, 540px);
        z-index: 99998;
        display: grid;
        gap: 10px;
        pointer-events: none;
    }

    .ks-notify-toast {
        pointer-events: auto;
        border-radius: 10px;
        color: #fff;
        padding: 12px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.15);
        opacity: 0;
        transform: translateY(10px);
        transition: opacity 0.25s ease, transform 0.25s ease;
        font-size: 14px;
        line-height: 1.4;
        font-weight: 600;
    }

    .ks-notify-message {
        flex: 1;
        white-space: pre-line;
    }

    .ks-notify-toast.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .ks-notify-toast--success {
        background: #27ae60;
    }

    .ks-notify-toast--error {
        background: #dc2626;
    }

    .ks-notify-toast--info {
        background: var(--brand-navy, #1a3a52);
    }

    .ks-notify-close {
        border: none;
        background: transparent;
        color: #fff;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        padding: 0;
        width: 22px;
        height: 22px;
        opacity: 0.85;
    }

    .ks-notify-close:hover {
        opacity: 1;
    }

    @media (max-width: 768px) {
        .ks-notify-container {
            bottom: calc(70px + env(safe-area-inset-bottom));
            width: min(94vw, 540px);
        }

        .ks-notify-toast {
            font-size: 13px;
            padding: 11px 12px;
        }
    }
</style>

<div id="ks-notify-container" class="ks-notify-container" aria-live="polite" aria-atomic="false"></div>
<div id="ks-flash-data"
    data-success="{{ session('success') ? e(session('success')) : '' }}"
    data-error="{{ session('error') ? e(session('error')) : '' }}"
    hidden></div>
<script type="application/json" id="ks-validation-errors">@json($errors->all())</script>

<script>
    (function () {
        if (window.ksNotify) {
            return;
        }

        const container = document.getElementById('ks-notify-container');
        if (!container) {
            return;
        }

        function removeToast(toast) {
            if (!toast || !toast.parentNode) {
                return;
            }

            toast.classList.remove('is-visible');
            setTimeout(function () {
                if (toast.parentNode) {
                    toast.parentNode.removeChild(toast);
                }
            }, 220);
        }

        window.ksNotify = function (message, type, options) {
            const variant = type || 'success';
            const config = options || {};
            const duration = typeof config.duration === 'number' ? config.duration : 2200;

            const toast = document.createElement('div');
            toast.className = 'ks-notify-toast ks-notify-toast--' + variant;
            toast.setAttribute('role', variant === 'error' ? 'alert' : 'status');

            const text = document.createElement('span');
            text.className = 'ks-notify-message';
            text.textContent = message || '';

            const closeButton = document.createElement('button');
            closeButton.type = 'button';
            closeButton.className = 'ks-notify-close';
            closeButton.setAttribute('aria-label', 'Fechar notificação');
            closeButton.textContent = '×';

            closeButton.addEventListener('click', function () {
                removeToast(toast);
            });

            toast.appendChild(text);
            toast.appendChild(closeButton);
            container.appendChild(toast);

            requestAnimationFrame(function () {
                toast.classList.add('is-visible');
            });

            if (duration > 0) {
                setTimeout(function () {
                    removeToast(toast);
                }, duration);
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            const flashData = document.getElementById('ks-flash-data');
            if (!flashData) {
                return;
            }

            const successMessage = flashData.dataset.success || '';
            const errorMessage = flashData.dataset.error || '';
            const validationNode = document.getElementById('ks-validation-errors');
            let validationErrors = [];

            if (validationNode && validationNode.textContent) {
                try {
                    const parsedErrors = JSON.parse(validationNode.textContent);
                    if (Array.isArray(parsedErrors)) {
                        validationErrors = parsedErrors.filter(function (item) {
                            return typeof item === 'string' && item.trim() !== '';
                        });
                    }
                } catch (error) {
                }
            }

            if (successMessage) {
                window.ksNotify(successMessage, 'success');
            }

            if (errorMessage) {
                window.ksNotify(errorMessage, 'error', { duration: 3200 });
            }

            if (validationErrors.length > 0) {
                const fullErrorList = validationErrors.map(function (item) {
                    return '• ' + item;
                }).join('\n');

                window.ksNotify(fullErrorList, 'error', { duration: 5200 });
            }
        });
    })();
</script>
