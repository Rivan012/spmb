<script>
    import { onMount, onDestroy } from 'svelte';

    let { targetDate = '', title = 'Pengumuman Dibuka Dalam:', onExpire = null } = $props();

    let days = $state(0);
    let hours = $state(0);
    let minutes = $state(0);
    let seconds = $state(0);
    let isExpired = $state(false);
    let interval = null;

    function updateCountdown() {
        if (!targetDate) return;
        const target = new Date(targetDate).getTime();
        const now = new Date().getTime();
        const diff = target - now;

        if (diff <= 0) {
            days = 0;
            hours = 0;
            minutes = 0;
            seconds = 0;
            if (!isExpired) {
                isExpired = true;
                if (onExpire && typeof onExpire === 'function') onExpire();
            }
            if (interval) clearInterval(interval);
            return;
        }

        isExpired = false;
        days = Math.floor(diff / (1000 * 60 * 60 * 24));
        hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
        seconds = Math.floor((diff % (1000 * 60)) / 1000);
    }

    onMount(() => {
        updateCountdown();
        interval = setInterval(updateCountdown, 1000);
    });

    onDestroy(() => {
        if (interval) clearInterval(interval);
    });
</script>

{#if !isExpired}
    <div class="countdown-card">
        <div class="countdown-title">
            <span class="pulse-dot"></span>
            {title}
        </div>

        <div class="timer-grid">
            <div class="timer-box">
                <span class="num">{String(days).padStart(2, '0')}</span>
                <span class="lbl">HARI</span>
            </div>
            <div class="colon">:</div>
            <div class="timer-box">
                <span class="num">{String(hours).padStart(2, '0')}</span>
                <span class="lbl">JAM</span>
            </div>
            <div class="colon">:</div>
            <div class="timer-box">
                <span class="num">{String(minutes).padStart(2, '0')}</span>
                <span class="lbl">MENIT</span>
            </div>
            <div class="colon">:</div>
            <div class="timer-box highlight">
                <span class="num">{String(seconds).padStart(2, '0')}</span>
                <span class="lbl">DETIK</span>
            </div>
        </div>

        <div class="target-date-text">
            Jadwal: {targetDate ? new Date(targetDate).toLocaleString('id-ID', { dateStyle: 'full', timeStyle: 'short' }) : ''}
        </div>
    </div>
{:else}
    <div class="countdown-expired">
        🎉 Pengumuman Telah Dibuka! Silakan Periksa Hasil Seleksi Anda.
    </div>
{/if}

<style>
    .countdown-card {
        background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);
        color: white;
        border-radius: 12px;
        padding: 1.25rem;
        text-align: center;
        box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.3);
        margin: 1rem 0;
    }

    .countdown-title {
        font-size: 0.875rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #c7d2fe;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .pulse-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
        70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
        100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }

    .timer-grid {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .timer-box {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(4px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 8px;
        padding: 0.625rem 0.875rem;
        min-width: 64px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .timer-box.highlight {
        background: rgba(245, 158, 11, 0.2);
        border-color: #f59e0b;
    }

    .num {
        font-size: 1.5rem;
        font-weight: 800;
        font-family: monospace;
        line-height: 1;
        color: #ffffff;
    }

    .lbl {
        font-size: 0.625rem;
        font-weight: 700;
        color: #a5b4fc;
        margin-top: 0.375rem;
        letter-spacing: 0.5px;
    }

    .colon {
        font-size: 1.5rem;
        font-weight: 800;
        color: #818cf8;
    }

    .target-date-text {
        font-size: 0.75rem;
        color: #a5b4fc;
        margin-top: 0.875rem;
    }

    .countdown-expired {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        padding: 1rem;
        border-radius: 8px;
        font-weight: 700;
        text-align: center;
        font-size: 0.875rem;
        margin: 1rem 0;
    }
</style>
