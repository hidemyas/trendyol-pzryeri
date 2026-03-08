<?php



$logs = get_option('ty_update_sync_log', '');
?>
<div style="z-index: 999999999999" class="offcanvas offcanvas-bottom" tabindex="-1" id="offcanvasBottomLogs" aria-labelledby="offcanvasBottomLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasBottomLabel"><?php echo __('Aktarılan Ürünler İle İlgili Loglar','ty-pazaryeri');?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body offcanvas-logs ">
        <div class="wrap">
            <div class="log-line info">
                <span class="level">INFO</span>
                <span class="msg"><?= $logs ?></span>
            </div>

        </div>
    </div>
</div>

<style>
    /* Offcanvas logs terminal stilleri */
    .offcanvas-logs {
        --term-bg: #0b1020;
        --term-border: #1f2937;
        --text-color: #e6eef8;
        --muted: #9aa6b2;
        --info: #60a5fa;
        --success: #34d399;
        --warn: #f59e0b;
        --error: #f97373;
        --debug: #c084fc;
        --accent: #7dd3fc;
        --shadow: 0 6px 18px rgba(2,6,23,0.6);
        --radius: 8px;
        --font-family: "SFMono-Regular", Menlo, Monaco, "Roboto Mono", "Courier New", monospace;
    }

    .offcanvas-logs .wrap {
        box-sizing: border-box;
        height: 420px;
        width: 100%;
        background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(0,0,0,0.02)), var(--term-bg);
        border: 1px solid var(--term-border);
        border-radius: var(--radius);
        padding: 14px 16px;
        color: var(--text-color);
        font-family: var(--font-family);
        font-size: 13px;
        line-height: 1.45;
        overflow-y: auto;
        overflow-x: hidden;
        box-shadow: var(--shadow);
        white-space: pre-wrap;
        word-break: break-word;
        tab-size: 4;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .offcanvas-logs .wrap:before{
        content: "log terminal";
        display: inline-block;
        font-size: 11px;
        color: var(--muted);
        margin-bottom: 8px;
        width: 100%;
        opacity: .9;
    }

    .offcanvas-logs .log-line{
        display: block;
        padding: 6px 8px;
        border-radius: 6px;
        margin: 6px 0;
        background: linear-gradient(180deg, rgba(255,255,255,0.01), transparent);
        font-variant-numeric: tabular-nums;
    }

    .offcanvas-logs .log-line .time{
        color: var(--muted);
        font-size: 11px;
        margin-right: 10px;
    }

    .offcanvas-logs .log-line .msg{
        color: var(--text-color);
        white-space: pre-wrap;
    }

    .offcanvas-logs .log-line.info { border-left: 4px solid var(--info); }
    .offcanvas-logs .log-line.success { border-left: 4px solid var(--success); }
    .offcanvas-logs .log-line.warn { border-left: 4px solid var(--warn); }
    .offcanvas-logs .log-line.error { border-left: 4px solid var(--error); }
    .offcanvas-logs .log-line.debug { border-left: 4px solid var(--debug); }

    .offcanvas-logs .log-line .level{
        font-weight: 700;
        margin-right: 8px;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: .06em;
    }

    .offcanvas-logs .log-line:hover{
        transform: translateY(-1px);
        transition: transform .12s ease;
        background: rgba(255,255,255,0.02);
    }

    /* Scrollbar */
    .offcanvas-logs .wrap::-webkit-scrollbar{ width: 10px; }
    .offcanvas-logs .wrap::-webkit-scrollbar-thumb{
        background: linear-gradient(180deg, rgba(255,255,255,0.03), rgba(255,255,255,0.01));
        border-radius: 999px;
        border: 2px solid transparent;
        background-clip: padding-box;
    }
    .offcanvas-logs .wrap::-webkit-scrollbar-track{ background: transparent; }

    /* Küçük ekran */
    @media (max-width:600px){
        .offcanvas-logs .wrap{ height: 320px; font-size:12px; padding:12px; }
    }

</style>
<script>
    const terminal = document.querySelector('.wrap');
    if(terminal){
        // Sayfa yüklendiğinde alta kaydır
        terminal.scrollTop = terminal.scrollHeight;
        // Eğer dinamik olarak log ekliyorsanız, yeni log eklendikten sonra çalıştırın:
        // terminal.scrollTop = terminal.scrollHeight;
    }
</script>
