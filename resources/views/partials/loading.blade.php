<div id="page-loading-overlay" class="page-loading-overlay" aria-hidden="true">
    <div class="page-loading-content" role="status" aria-live="polite">
        <div class="page-loading-bricks" aria-hidden="true">
            <span></span><span></span><span></span>
        </div>
        <strong class="page-loading-brand">Loading...</strong>
        <span class="page-loading-message"></span>
        <div class="page-loading-track" aria-hidden="true"><span></span></div>
    </div>
</div>

<style>
    .page-loading-overlay {
        position: fixed;
        inset: 0;
        z-index: 1000;
        display: grid;
        place-items: center;
        background: rgb(15 15 15 / 88%);
        -webkit-backdrop-filter: blur(8px);
        backdrop-filter: blur(8px);
        opacity: 0;
        visibility: hidden;
        transition: opacity 180ms ease, visibility 180ms ease;
    }

    .page-loading-overlay.is-active {
        opacity: 1;
        visibility: visible;
    }

    .page-loading-content {
        display: flex;
        min-width: 210px;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        padding: 24px 28px;
        border: 1px solid #2A2A2A;
        border-radius: 18px;
        background: #1A1A1A;
        box-shadow: 0 18px 60px rgb(0 0 0 / 35%);
    }

    .page-loading-bricks {
        display: flex;
        height: 38px;
        align-items: end;
        gap: 7px;
        margin-bottom: 2px;
    }

    .page-loading-bricks span {
        position: relative;
        width: 30px;
        height: 16px;
        border-radius: 4px;
        background: #FFD500;
        animation: brick-hop 850ms ease-in-out infinite;
    }

    .page-loading-bricks span::before {
        position: absolute;
        top: -5px;
        left: 6px;
        width: 7px;
        height: 5px;
        border-radius: 3px 3px 0 0;
        background: #FFD500;
        box-shadow: 11px 0 0 #FFD500;
        content: "";
    }

    .page-loading-bricks span:nth-child(2) { animation-delay: 120ms; }
    .page-loading-bricks span:nth-child(3) { animation-delay: 240ms; }

    .page-loading-brand {
        color: #FFD500;
        font-size: 13px;
        letter-spacing: .16em;
    }

    .page-loading-message {
        color: #A1A1AA;
        font-size: 12px;
    }

    .page-loading-track {
        width: 110px;
        height: 3px;
        margin-top: 2px;
        overflow: hidden;
        border-radius: 999px;
        background: #2A2A2A;
    }

    .page-loading-track span {
        display: block;
        width: 35%;
        height: 100%;
        border-radius: inherit;
        background: #FFD500;
        animation: loading-sweep 1.2s ease-in-out infinite;
    }

    @keyframes brick-hop {
        0%, 60%, 100% { transform: translateY(0); }
        30% { transform: translateY(-14px); }
    }

    @keyframes loading-sweep {
        from { transform: translateX(-110%); }
        to { transform: translateX(310%); }
    }

    @media (prefers-reduced-motion: reduce) {
        .page-loading-overlay { transition: none; }
        .page-loading-bricks span, .page-loading-track span { animation: none; }
    }
</style>

<script>
    (() => {
        const overlay = document.getElementById('page-loading-overlay');

        if (!overlay) {
            return;
        }

        const showLoading = () => {
            overlay.classList.add('is-active');
            overlay.setAttribute('aria-hidden', 'false');
        };

        document.addEventListener('click', (event) => {
            const link = event.target.closest('a[href]');

            if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            if (link.target || link.hasAttribute('download')) {
                return;
            }

            const target = new URL(link.href, window.location.href);

            if (target.origin !== window.location.origin || target.href === window.location.href) {
                return;
            }

            if (target.pathname === window.location.pathname && target.search === window.location.search && target.hash) {
                return;
            }

            showLoading();
        });

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (event.defaultPrevented || form.target) {
                return;
            }

            showLoading();
        });

        window.addEventListener('pageshow', () => {
            overlay.classList.remove('is-active');
            overlay.setAttribute('aria-hidden', 'true');
        });
    })();
</script>
