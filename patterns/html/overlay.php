<?php
// overlay.php
// Inclusão centralizada dos overlays/notifications (loader, success, error).
// Coloca este ficheiro em: patterns/html/overlay.php (ou ajusta o include conforme necessário).
?>
<!-- Overlays / Notifications -->
<div id="appOverlays" aria-live="polite" aria-atomic="true">
    <!-- Loader Overlay -->
    <div id="overlayLoader" class="overlay overlay--hidden" role="status" aria-hidden="true" aria-live="assertive">
        <div class="overlay__backdrop" tabindex="-1"></div>
        <div class="overlay__panel overlay__panel--loader" role="dialog" aria-modal="true" aria-label="A carregar">
            <div class="overlay__loader-icon" aria-hidden="true">
                <!-- simple spinner -->
                <svg class="spinner-svg" viewBox="0 0 50 50" width="56" height="56" aria-hidden="true">
                    <circle class="path" cx="25" cy="25" r="20" fill="none" stroke-width="5"></circle>
                </svg>
            </div>
            <div class="overlay__loader-text" id="overlayLoaderText">A carregar...</div>
        </div>
    </div>

    <!-- Message Overlay (success) -->
    <div id="overlaySuccess" class="overlay overlay--hidden" role="status" aria-hidden="true" aria-live="polite">
        <div class="overlay__backdrop" tabindex="-1"></div>
        <div class="overlay__panel overlay__panel--message overlay__panel--success" role="dialog" aria-modal="true" aria-label="Sucesso">
            <div class="overlay__message-icon" aria-hidden="true">
                <i class="fa-solid fa-circle-check fa-2x"></i>
            </div>
            <div class="overlay__message-body">
                <div id="overlaySuccessTitle" class="overlay__message-title">Sucesso</div>
                <div id="overlaySuccessText" class="overlay__message-text">Operação concluída com sucesso.</div>
            </div>
            <button type="button" class="overlay__close-btn" aria-label="Fechar" data-overlay-close>&times;</button>
        </div>
    </div>

    <!-- Message Overlay (error) -->
    <div id="overlayError" class="overlay overlay--hidden" role="alert" aria-hidden="true" aria-live="assertive">
        <div class="overlay__backdrop" tabindex="-1"></div>
        <div class="overlay__panel overlay__panel--message overlay__panel--error" role="dialog" aria-modal="true" aria-label="Erro">
            <div class="overlay__message-icon" aria-hidden="true">
                <i class="fa-solid fa-circle-exclamation fa-2x"></i>
            </div>
            <div class="overlay__message-body">
                <div id="overlayErrorTitle" class="overlay__message-title">Erro</div>
                <div id="overlayErrorText" class="overlay__message-text">Ocorreu um erro. Tente novamente.</div>
            </div>
            <button type="button" class="overlay__close-btn" aria-label="Fechar" data-overlay-close>&times;</button>
        </div>
    </div>
</div>