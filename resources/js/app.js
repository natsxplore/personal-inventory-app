import './bootstrap';
import './helper/helper-function-2026';
import Swal from 'sweetalert2';

const BLOCK_UI_STYLE_ID = 'app-blockui-style';

function ensureBlockUiStyles() {
    if (document.getElementById(BLOCK_UI_STYLE_ID)) {
        return;
    }

    const style = document.createElement('style');
    style.id = BLOCK_UI_STYLE_ID;
    style.textContent = `
        .app-blockui-overlay {
            background: rgba(15, 23, 42, 0.35) !important;
            backdrop-filter: blur(2px);
        }

        .app-blockui-modal {
            width: min(88vw, 320px) !important;
            border: 0 !important;
            border-radius: 14px !important;
            background: #ffffff !important;
            color: #0f172a !important;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.22) !important;
            padding: 16px 18px !important;
        }

        .app-blockui-content {
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }

        .app-blockui-spinner {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 3px solid #dbeafe;
            border-top-color: #2563eb;
            animation: app-blockui-spin 0.8s linear infinite;
            flex-shrink: 0;
        }

        .app-blockui-title {
            font-size: 14px;
            font-weight: 600;
            line-height: 1.2;
        }

        .app-blockui-subtitle {
            margin-top: 2px;
            font-size: 12px;
            color: #475569;
        }

        @keyframes app-blockui-spin {
            to {
                transform: rotate(360deg);
            }
        }
    `;

    document.head.appendChild(style);
}

function getDefaultBlockUiMessage(title = 'Please wait', subtitle = 'Processing...') {
    return `
        <div class="app-blockui-content">
            <div class="app-blockui-spinner"></div>
            <div>
                <div class="app-blockui-title">${title}</div>
                <div class="app-blockui-subtitle">${subtitle}</div>
            </div>
        </div>
    `;
}

export function showBlockUI(options = {}) {
    if (!window.$ || !window.$.blockUI) {
        return;
    }

    ensureBlockUiStyles();

    const title = options.title ?? 'Please wait';
    const subtitle = options.subtitle ?? 'Processing...';
    const message = options.message ?? getDefaultBlockUiMessage(title, subtitle);

    window.$.blockUI({
        message,
        css: {
            top: '50%',
            left: '50%',
            transform: 'translate(-50%, -50%)',
            cursor: 'default'
        },
        overlayCSS: {
            cursor: 'wait'
        },
        baseZ: 2000
    });

    window.$('.blockOverlay').addClass('app-blockui-overlay');
    window.$('.blockMsg').addClass('app-blockui-modal');
}

export function hideBlockUI() {
    if (!window.$ || !window.$.unblockUI) {
        return;
    }

    window.$.unblockUI();
}

window.showBlockUI = showBlockUI;
window.hideBlockUI = hideBlockUI;
window.Swal = Swal;