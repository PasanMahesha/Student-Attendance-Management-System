/**
 * Alpine component for the "Scan QR" page.
 *
 * Flow: read a QR code -> POST /scan (marks today's attendance) -> show a popup:
 *   - paid this month: confirmation, then back to the camera
 *   - not paid: "Pay Now" / "Ignore", then back to the camera
 */
export default ({ scanUrl }) => ({
    camera: null,
    state: 'starting', // starting | scanning | busy | result | error
    cameraError: null,
    result: null, // { type: 'paid' | 'unpaid' | 'paid-now' | 'error', ... }

    async init() {
        if (!window.isSecureContext) {
            this.fail('The camera only works on a secure (https://) connection.');
            return;
        }

        const { Html5Qrcode, Html5QrcodeSupportedFormats } = await import('html5-qrcode');
        this.camera = new Html5Qrcode(this.$refs.reader.id, {
            verbose: false,
            formatsToSupport: [Html5QrcodeSupportedFormats.QR_CODE],
            experimentalFeatures: { useBarCodeDetectorIfSupported: true },
        });

        try {
            await this.camera.start(
                { facingMode: 'environment' },
                { fps: 10, qrbox: (w, h) => { const size = Math.floor(Math.min(w, h) * 0.85); return { width: size, height: size }; } },
                (text) => this.onScan(text),
                () => {},
            );
            this.state = 'scanning';
        } catch (error) {
            this.fail('Could not open the camera. Please allow camera access in your browser and reload the page.');
        }
    },

    destroy() {
        this.camera?.stop().catch(() => {});
    },

    fail(message) {
        this.state = 'error';
        this.cameraError = message;
    },

    async onScan(token) {
        if (this.state !== 'scanning') return;

        this.state = 'busy';
        this.camera.pause(true);
        navigator.vibrate?.(80);

        try {
            const data = await this.post(scanUrl, { token });
            this.result = { type: data.paid ? 'paid' : 'unpaid', ...data };
        } catch (error) {
            this.result = { type: 'error', message: error.message };
        }

        this.state = 'result';
    },

    async payNow() {
        this.state = 'busy';

        try {
            const data = await this.post(this.result.student.pay_url, {});
            this.result = { ...this.result, type: 'paid-now', message: data.message };
        } catch (error) {
            this.result = { ...this.result, type: 'error', message: error.message };
        }

        this.state = 'result';
    },

    backToCamera() {
        this.result = null;
        this.state = 'scanning';
        this.camera.resume();
    },

    async post(url, body) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify(body),
        });

        const data = await response.json().catch(() => ({}));

        if (response.status === 419) throw new Error('Your session expired. Please reload the page.');
        if (!response.ok) throw new Error(data.message || 'Something went wrong. Please try again.');

        return data;
    },
});
