<script>
    let {
        show = false,
        title = 'Konfirmasi',
        message = 'Apakah Anda yakin?',
        confirmText = 'Ya, Lanjutkan',
        cancelText = 'Batal',
        variant = 'danger', // 'danger' | 'warning' | 'primary'
        onconfirm = () => {},
        oncancel = () => {},
    } = $props();

    function handleConfirm() {
        onconfirm();
    }

    function handleCancel() {
        oncancel();
    }

    function handleOverlay(e) {
        if (e.target === e.currentTarget) handleCancel();
    }

    function handleKeydown(e) {
        if (e.key === 'Escape') handleCancel();
    }
</script>

<svelte:window onkeydown={show ? handleKeydown : undefined} />

{#if show}
    <!-- svelte-ignore a11y_click_events_have_key_events -->
    <!-- svelte-ignore a11y_no_static_element_interactions -->
    <div class="confirm-overlay" onclick={handleOverlay}>
        <div class="confirm-box" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-msg">
            <div class="confirm-icon-wrap {variant}">
                {#if variant === 'danger'}
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                {:else if variant === 'warning'}
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {:else}
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {/if}
            </div>
            <h3 id="confirm-title" class="confirm-title">{title}</h3>
            <p id="confirm-msg" class="confirm-msg">{message}</p>
            <div class="confirm-actions">
                <button type="button" class="confirm-btn cancel" onclick={handleCancel}>{cancelText}</button>
                <button type="button" class="confirm-btn {variant}" onclick={handleConfirm}>{confirmText}</button>
            </div>
        </div>
    </div>
{/if}

<style>
    .confirm-overlay {
        position: fixed; inset: 0;
        background: rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(4px);
        display: flex; align-items: center; justify-content: center;
        z-index: 200; padding: 1rem;
        animation: fadeIn 0.15s ease;
    }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    @keyframes slideUp { from { opacity: 0; transform: translateY(12px) scale(0.97); } to { opacity: 1; transform: translateY(0) scale(1); } }

    .confirm-box {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1.75rem;
        max-width: 400px;
        width: 100%;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15), 0 0 0 1px rgba(0, 0, 0, 0.05);
        animation: slideUp 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    }

    .confirm-icon-wrap {
        width: 48px; height: 48px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1rem;
    }
    .confirm-icon-wrap svg { width: 24px; height: 24px; }
    .confirm-icon-wrap.danger { background: #fef2f2; color: #dc2626; border: 2px solid #fecaca; }
    .confirm-icon-wrap.warning { background: #fffbeb; color: #d97706; border: 2px solid #fde68a; }
    .confirm-icon-wrap.primary { background: #eff6ff; color: #2563eb; border: 2px solid #bfdbfe; }

    :global(html[data-theme='dark']) .confirm-icon-wrap.danger { background: rgba(220, 38, 38, 0.12); border-color: rgba(220, 38, 38, 0.3); }
    :global(html[data-theme='dark']) .confirm-icon-wrap.warning { background: rgba(217, 119, 6, 0.12); border-color: rgba(217, 119, 6, 0.3); }
    :global(html[data-theme='dark']) .confirm-icon-wrap.primary { background: rgba(37, 99, 235, 0.12); border-color: rgba(37, 99, 235, 0.3); }

    .confirm-title {
        font-size: 1.0625rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0 0 0.5rem;
    }
    .confirm-msg {
        font-size: 0.8125rem;
        color: var(--text-muted);
        line-height: 1.5;
        margin: 0 0 1.5rem;
    }

    .confirm-actions {
        display: flex; gap: 0.625rem; justify-content: center;
    }
    .confirm-btn {
        padding: 0.5rem 1.25rem;
        border-radius: 6px;
        font-size: 0.8125rem;
        font-weight: 600;
        cursor: pointer;
        border: none;
        transition: all 0.15s ease;
        font-family: inherit;
    }
    .confirm-btn.cancel {
        background: var(--card-bg-alt);
        color: var(--text-body);
        border: 1px solid var(--border-color);
    }
    .confirm-btn.cancel:hover {
        background: var(--card-bg);
        border-color: var(--border-strong);
    }
    .confirm-btn.danger { background: #dc2626; color: white; }
    .confirm-btn.danger:hover { background: #b91c1c; }
    .confirm-btn.warning { background: #d97706; color: white; }
    .confirm-btn.warning:hover { background: #b45309; }
    .confirm-btn.primary { background: var(--color-primary); color: white; }
    .confirm-btn.primary:hover { opacity: 0.9; }

    .confirm-btn:focus-visible { outline: 2px solid var(--color-primary); outline-offset: 2px; }
</style>
