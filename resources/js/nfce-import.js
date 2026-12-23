const scanFeedbackDelay = 10000;
const scanIntervalMs = 120;
const maxLiveFrameDimension = 1080;
const maxPhotoDimension = 1600;

const zxingReaderOptions = {
    formats: ['QRCode'],
    tryHarder: true,
    tryRotate: true,
    tryInvert: true,
    tryDownscale: true,
    maxNumberOfSymbols: 1,
};

let zxingReaderPromise = null;

async function loadZxingReader() {
    if (!zxingReaderPromise) {
        zxingReaderPromise = Promise.all([
            import('zxing-wasm/reader'),
            import('zxing-wasm/reader/zxing_reader.wasm?url'),
        ]).then(([reader, wasmModule]) => {
            const wasmUrl = wasmModule.default;

            reader.prepareZXingModule({
                overrides: {
                    locateFile: (path) => (path.endsWith('.wasm') ? wasmUrl : path),
                },
            });

            return reader;
        }).catch((error) => {
            zxingReaderPromise = null;
            throw error;
        });
    }

    return zxingReaderPromise;
}

function drawScaledToCanvas(source, sourceWidth, sourceHeight, maxDimension, existingCanvas = null) {
    const longestSide = Math.max(sourceWidth, sourceHeight);
    const scale = longestSide > maxDimension ? maxDimension / longestSide : 1;
    const width = Math.max(1, Math.round(sourceWidth * scale));
    const height = Math.max(1, Math.round(sourceHeight * scale));

    const canvas = existingCanvas ?? document.createElement('canvas');
    if (canvas.width !== width) {
        canvas.width = width;
    }
    if (canvas.height !== height) {
        canvas.height = height;
    }

    const context = canvas.getContext('2d', { willReadFrequently: true });
    context.drawImage(source, 0, 0, width, height);

    return {
        canvas,
        imageData: context.getImageData(0, 0, width, height),
    };
}

function waitForVideoDimensions(video) {
    if (video.videoWidth > 0 && video.videoHeight > 0) {
        return Promise.resolve();
    }

    return new Promise((resolve) => {
        const onReady = () => {
            if (video.videoWidth > 0 && video.videoHeight > 0) {
                video.removeEventListener('loadedmetadata', onReady);
                video.removeEventListener('playing', onReady);
                resolve();
            }
        };

        video.addEventListener('loadedmetadata', onReady);
        video.addEventListener('playing', onReady);
    });
}

export default (initialUrl = '') => ({
    loading: false,
    url: initialUrl,
    pasteError: '',
    scanError: '',
    scanMode: false,
    scanStarting: false,
    scanHandled: false,
    photoScanning: false,
    scanSession: 0,
    scanLoopTimer: null,
    scanFeedbackTimer: null,
    previewRafId: null,
    mediaStream: null,
    videoTrack: null,
    videoEl: null,
    scanCanvas: null,
    torchSupported: false,
    torchOn: false,

    async pasteUrl() {
        this.pasteError = '';

        if (!window.isSecureContext) {
            this.pasteError = 'A colagem automática exige HTTPS. Abra a aplicação pelo endereço seguro ou cole a URL manualmente.';
            return;
        }

        if (!navigator.clipboard?.readText) {
            this.pasteError = 'Seu navegador não permite ler a área de transferência automaticamente.';
            return;
        }

        try {
            this.url = (await navigator.clipboard.readText()).trim();
        } catch (error) {
            this.pasteError = error?.name === 'NotAllowedError'
                ? 'O navegador bloqueou o acesso à área de transferência. Permita o acesso para este site ou cole a URL manualmente.'
                : 'Não foi possível acessar a área de transferência. Cole a URL manualmente.';
        }
    },

    openPhotoPicker() {
        this.$refs.photoInput?.click();
    },

    async scanPhoto(event) {
        const file = event?.target?.files?.[0];
        if (event?.target) {
            event.target.value = '';
        }

        if (!file) {
            return;
        }

        this.photoScanning = true;
        this.scanError = '';
        this.pasteError = '';

        if (this.scanMode || this.scanStarting) {
            await this.stopScanner();
        }

        try {
            const { readBarcodes } = await loadZxingReader();
            let results = await readBarcodes(file, zxingReaderOptions);

            if (!results.length || !results[0]?.text) {
                if (typeof createImageBitmap === 'function') {
                    const bitmap = await createImageBitmap(file);
                    try {
                        const { imageData } = drawScaledToCanvas(
                            bitmap,
                            bitmap.width,
                            bitmap.height,
                            maxPhotoDimension,
                        );
                        results = await readBarcodes(imageData, zxingReaderOptions);
                    } finally {
                        bitmap.close?.();
                    }
                }
            }

            const decodedText = results[0]?.text;

            if (!decodedText) {
                this.scanError = 'Não foi possível reconhecer um QR Code nesta foto. Tente aproximar mais e evitar reflexos.';
                return;
            }

            const scannedUrl = this.validNfceUrl(decodedText);

            if (!scannedUrl) {
                this.scanError = 'O QR Code foi reconhecido, mas não contém uma URL válida de NFC-e. Tente outro código.';
                return;
            }

            this.scanError = '';
            this.url = scannedUrl;

            await this.$nextTick();
            document.getElementById('url')?.focus();
        } catch {
            this.scanError = 'Não foi possível processar a foto selecionada. Tente novamente ou informe a URL manualmente.';
        } finally {
            this.photoScanning = false;
        }
    },

    async startScanner() {
        if (this.scanStarting || this.scanMode) {
            return;
        }

        this.scanError = '';
        this.pasteError = '';

        if (!window.isSecureContext) {
            this.scanError = 'A câmera exige uma conexão HTTPS. Abra a aplicação pelo endereço seguro e tente novamente.';
            return;
        }

        if (!navigator.mediaDevices?.getUserMedia) {
            this.scanError = 'A câmera não está disponível neste dispositivo ou navegador. Informe a URL manualmente.';
            return;
        }

        const session = ++this.scanSession;

        this.scanMode = true;
        this.scanStarting = true;
        this.scanHandled = false;

        await this.$nextTick();

        let stream = null;

        try {
            const readerPromise = loadZxingReader();

            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: { ideal: 'environment' },
                        width: { ideal: 1280 },
                        height: { ideal: 720 },
                    },
                    audio: false,
                });
            } catch (constraintError) {
                if (constraintError?.name !== 'OverconstrainedError' && constraintError?.name !== 'ConstraintNotSatisfiedError') {
                    throw constraintError;
                }

                stream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'environment' },
                    audio: false,
                });
            }

            if (!this.isCurrentScan(session)) {
                this.stopMediaStream(stream);
                return;
            }

            const video = document.createElement('video');
            video.muted = true;
            video.defaultMuted = true;
            video.playsInline = true;
            video.autoplay = true;
            video.setAttribute('playsinline', '');
            video.setAttribute('webkit-playsinline', '');
            video.style.cssText = 'position:fixed;top:0;left:0;width:1px;height:1px;opacity:0.001;pointer-events:none;z-index:-1;';
            document.body.appendChild(video);

            this.videoEl = video;
            this.mediaStream = stream;
            this.videoTrack = stream.getVideoTracks?.()[0] ?? null;

            video.srcObject = stream;
            await video.play();
            await waitForVideoDimensions(video);
            video.play().catch(() => {});

            const { readBarcodes } = await readerPromise;

            if (!this.isCurrentScan(session)) {
                return;
            }

            await this.configureCameraFocusAndTorch(this.videoTrack);

            this.scanStarting = false;
            this.startPreviewLoop(session);
            this.scheduleScanFeedback(session);
            this.scheduleNextScanFrame(session, readBarcodes);
        } catch (error) {
            if (stream && stream !== this.mediaStream) {
                this.stopMediaStream(stream);
            }

            if (this.isCurrentScan(session)) {
                this.scanError = this.cameraErrorMessage(error);
                await this.stopScanner();
            }
        } finally {
            if (this.scanSession === session) {
                this.scanStarting = false;
            }
        }
    },

    startPreviewLoop(session) {
        this.stopPreviewLoop();

        const draw = () => {
            if (!this.isCurrentScan(session)) {
                return;
            }

            const video = this.videoEl;
            const canvas = this.$refs.preview;

            if (
                video
                && canvas
                && video.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA
                && video.videoWidth > 0
                && video.videoHeight > 0
            ) {
                const size = Math.min(720, Math.max(320, Math.round((canvas.clientWidth || 360) * Math.min(window.devicePixelRatio || 1, 2))));

                if (canvas.width !== size || canvas.height !== size) {
                    canvas.width = size;
                    canvas.height = size;
                }

                const side = Math.min(video.videoWidth, video.videoHeight);
                const sx = (video.videoWidth - side) / 2;
                const sy = (video.videoHeight - side) / 2;
                const context = canvas.getContext('2d');
                context?.drawImage(video, sx, sy, side, side, 0, 0, size, size);
            }

            this.previewRafId = window.requestAnimationFrame(draw);
        };

        this.previewRafId = window.requestAnimationFrame(draw);
    },

    stopPreviewLoop() {
        if (this.previewRafId !== null) {
            window.cancelAnimationFrame(this.previewRafId);
            this.previewRafId = null;
        }
    },

    scheduleNextScanFrame(session, readBarcodes) {
        this.clearScanLoop();

        if (!this.isCurrentScan(session) || this.scanHandled) {
            return;
        }

        this.scanLoopTimer = window.setTimeout(async () => {
            if (!this.isCurrentScan(session) || this.scanHandled) {
                return;
            }

            const video = this.videoEl;

            if (video && video.readyState >= HTMLMediaElement.HAVE_CURRENT_DATA && video.videoWidth > 0 && video.videoHeight > 0) {
                try {
                    const { canvas, imageData } = drawScaledToCanvas(
                        video,
                        video.videoWidth,
                        video.videoHeight,
                        maxLiveFrameDimension,
                        this.scanCanvas,
                    );
                    this.scanCanvas = canvas;

                    const results = await readBarcodes(imageData, zxingReaderOptions);

                    if (!this.isCurrentScan(session) || this.scanHandled) {
                        return;
                    }

                    const decodedText = results[0]?.text;
                    if (decodedText) {
                        await this.handleScanSuccess(decodedText, session);
                    }
                } catch {
                    // Ignore transient frame decode errors and keep scanning.
                }
            }

            this.scheduleNextScanFrame(session, readBarcodes);
        }, scanIntervalMs);
    },

    async handleScanSuccess(decodedText, session) {
        if (!this.isCurrentScan(session) || this.scanHandled) {
            return;
        }

        this.clearScanFeedback();

        const scannedUrl = this.validNfceUrl(decodedText);

        if (!scannedUrl) {
            this.scanError = 'O QR Code foi reconhecido, mas não contém uma URL válida de NFC-e. Tente outro código.';
            return;
        }

        this.scanHandled = true;
        this.scanError = '';
        this.url = scannedUrl;

        await this.stopScanner();
        await this.$nextTick();

        document.getElementById('url')?.focus();
    },

    validNfceUrl(decodedText) {
        const value = String(decodedText ?? '').trim();

        try {
            const parsedUrl = new URL(value);
            const accessKey = parsedUrl.searchParams.get('p')?.split('|')[0]?.trim();
            const hasAllowedPort = parsedUrl.port === '' || parsedUrl.port === '443';

            if (
                parsedUrl.protocol !== 'https:'
                || parsedUrl.username !== ''
                || parsedUrl.password !== ''
                || !hasAllowedPort
                || !/^\d{44}$/.test(accessKey ?? '')
            ) {
                return null;
            }

            return value;
        } catch {
            return null;
        }
    },

    scheduleScanFeedback(session) {
        this.clearScanFeedback();
        this.scanFeedbackTimer = window.setTimeout(() => {
            if (this.isCurrentScan(session) && !this.scanHandled) {
                this.scanError = 'Nenhum QR Code foi reconhecido. Centralize o código, evite reflexos ou use a opção de foto.';
            }
        }, scanFeedbackDelay);
    },

    clearScanFeedback() {
        if (this.scanFeedbackTimer !== null) {
            window.clearTimeout(this.scanFeedbackTimer);
            this.scanFeedbackTimer = null;
        }
    },

    clearScanLoop() {
        if (this.scanLoopTimer !== null) {
            window.clearTimeout(this.scanLoopTimer);
            this.scanLoopTimer = null;
        }
    },

    isCurrentScan(session) {
        return this.scanMode && this.scanSession === session;
    },

    async configureCameraFocusAndTorch(track) {
        this.torchSupported = false;
        this.torchOn = false;

        if (!track) {
            return;
        }

        try {
            const capabilities = track.getCapabilities?.() ?? null;

            if (track.applyConstraints) {
                const focusModes = capabilities?.focusMode;
                if (Array.isArray(focusModes) && focusModes.includes('continuous')) {
                    await track.applyConstraints({
                        advanced: [{ focusMode: 'continuous' }],
                    });
                }
            }

            if (capabilities?.torch) {
                this.torchSupported = true;
            }
        } catch {}
    },

    async toggleTorch() {
        if (!this.videoTrack || !this.torchSupported) {
            return;
        }

        const nextState = !this.torchOn;

        try {
            await this.videoTrack.applyConstraints({
                advanced: [{ torch: nextState }],
            });
            this.torchOn = nextState;
        } catch {}
    },

    stopMediaStream(stream) {
        if (!stream) {
            return;
        }

        try {
            stream.getTracks().forEach((track) => track.stop());
        } catch {}
    },

    async stopScanner() {
        this.scanMode = false;
        this.scanStarting = false;
        this.torchSupported = false;
        this.torchOn = false;
        this.scanSession++;
        this.stopPreviewLoop();
        this.clearScanLoop();
        this.clearScanFeedback();

        const stream = this.mediaStream;
        this.mediaStream = null;
        this.videoTrack = null;

        this.stopMediaStream(stream);

        if (this.videoEl) {
            this.videoEl.srcObject = null;
            this.videoEl.remove();
            this.videoEl = null;
        }

        const canvas = this.$refs.preview;
        if (canvas) {
            canvas.getContext('2d')?.clearRect(0, 0, canvas.width, canvas.height);
        }
    },

    cameraErrorMessage(error) {
        const name = String(error?.name ?? '');
        const message = String(error?.message ?? error ?? '').toLowerCase();

        if (name === 'NotAllowedError' || name === 'PermissionDeniedError' || message.includes('permission')) {
            return 'O acesso à câmera foi negado. Permita o acesso nas configurações do navegador e tente novamente.';
        }

        if (name === 'NotFoundError' || name === 'DevicesNotFoundError' || message.includes('not found')) {
            return 'Nenhuma câmera foi encontrada neste dispositivo. Informe a URL manualmente.';
        }

        if (
            name === 'NotReadableError'
            || name === 'TrackStartError'
            || name === 'AbortError'
            || message.includes('could not start video source')
        ) {
            return 'Não foi possível usar a câmera. Verifique se ela já está aberta em outro aplicativo e tente novamente.';
        }

        if (name === 'OverconstrainedError' || name === 'ConstraintNotSatisfiedError') {
            return 'A câmera disponível não é compatível com a leitura. Informe a URL manualmente.';
        }

        return 'Não foi possível iniciar a câmera. Verifique as permissões do navegador ou informe a URL manualmente.';
    },

    destroy() {
        this.stopScanner();
    },
});
