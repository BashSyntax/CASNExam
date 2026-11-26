/**
 * CASNEXAM Hardware Fingerprint Generator
 * Menghasilkan Kode Hardware deterministik (HW-XXXX-XXXX-XXXX)
 * berdasarkan karakteristik perangkat (OS/Platform, CPU cores, RAM, Layar, GPU WebGL, Timezone & Canvas).
 * Stabil walaupun pengguna berganti WiFi / IP Address atau menghapus cookies.
 */
window.CasnHardware = (() => {
    function sha256Fallback(ascii) {
        function rightRotate(value, amount) {
            return (value >>> amount) | (value << (32 - amount));
        }
        const mathPow = Math.pow;
        const maxWord = mathPow(2, 32);
        let result = '';
        const words = [];
        const asciiBitLength = ascii.length * 8;

        const hash = [];
        const k = [];
        let primeCounter = 0;
        const isComposite = {};
        for (let candidate = 2; primeCounter < 64; candidate++) {
            if (!isComposite[candidate]) {
                for (let i = 0; i < 313; i += candidate) isComposite[i] = candidate;
                hash[primeCounter] = (mathPow(candidate, 0.5) * maxWord) | 0;
                k[primeCounter++] = (mathPow(candidate, 1 / 3) * maxWord) | 0;
            }
        }

        ascii += '\x80';
        while ((ascii.length % 64) - 56) ascii += '\x00';
        for (let i = 0; i < ascii.length; i++) {
            const j = ascii.charCodeAt(i);
            words[i >> 2] |= j << (((3 - i) % 4) * 8);
        }
        words[words.length] = (asciiBitLength / maxWord) | 0;
        words[words.length] = asciiBitLength;

        for (let j = 0; j < words.length;) {
            const w = words.slice(j, (j += 16));
            const oldHash = hash.slice(0);
            for (let i = 0; i < 64; i++) {
                const w15 = w[i - 15], w2 = w[i - 2];
                const a = hash[0], e = hash[4];
                const temp1 = hash[7]
                    + (rightRotate(e, 6) ^ rightRotate(e, 11) ^ rightRotate(e, 25))
                    + ((e & hash[5]) ^ (~e & hash[6]))
                    + k[i]
                    + (w[i] = i < 16 ? w[i] : (
                        w[i - 16]
                        + (rightRotate(w15, 7) ^ rightRotate(w15, 18) ^ (w15 >>> 3))
                        + w[i - 7]
                        + (rightRotate(w2, 17) ^ rightRotate(w2, 19) ^ (w2 >>> 10))
                    ) | 0);
                const temp2 = (rightRotate(a, 2) ^ rightRotate(a, 13) ^ rightRotate(a, 22))
                    + ((a & hash[1]) ^ (a & hash[2]) ^ (hash[1] & hash[2]));
                hash.unshift((temp1 + temp2) | 0);
                hash[4] = (hash[4] + temp1) | 0;
                hash.pop();
            }
            for (let i = 0; i < 8; i++) hash[i] = (hash[i] + oldHash[i]) | 0;
        }

        for (let i = 0; i < 8; i++) {
            for (let j = 3; j + 1; j--) {
                const b = (hash[i] >> (j * 8)) & 255;
                result += (b < 16 ? '0' : '') + b.toString(16);
            }
        }
        return result;
    }

    async function sha256Hex(text) {
        if (window.crypto && window.crypto.subtle && window.TextEncoder) {
            try {
                const buf = await window.crypto.subtle.digest('SHA-256', new TextEncoder().encode(text));
                return Array.from(new Uint8Array(buf)).map(b => b.toString(16).padStart(2, '0')).join('');
            } catch (_) {
                // fallback below
            }
        }
        return sha256Fallback(unescape(encodeURIComponent(text)));
    }

    function getWebGLInfo() {
        try {
            const canvas = document.createElement('canvas');
            const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
            if (!gl) return { vendor: 'none', renderer: 'none' };
            const ext = gl.getExtension('WEBGL_debug_renderer_info');
            if (ext) {
                return {
                    vendor: String(gl.getParameter(ext.UNMASKED_VENDOR_WEBGL) || 'unknown'),
                    renderer: String(gl.getParameter(ext.UNMASKED_RENDERER_WEBGL) || 'unknown')
                };
            }
            return {
                vendor: String(gl.getParameter(gl.VENDOR) || 'unknown'),
                renderer: String(gl.getParameter(gl.RENDERER) || 'unknown')
            };
        } catch (_) {
            return { vendor: 'err', renderer: 'err' };
        }
    }

    function getCanvasSignature() {
        try {
            const c = document.createElement('canvas');
            c.width = 240;
            c.height = 48;
            const ctx = c.getContext('2d');
            if (!ctx) return 'no-canvas';
            ctx.textBaseline = 'top';
            ctx.font = '14px Arial, sans-serif';
            ctx.fillStyle = '#0f294a';
            ctx.fillRect(0, 0, 240, 48);
            ctx.fillStyle = '#38bdf8';
            ctx.fillText('CASNEXAM-HW-FP-2026', 8, 14);
            ctx.strokeStyle = '#22c55e';
            ctx.beginPath();
            ctx.arc(210, 24, 12, 0, Math.PI * 2);
            ctx.stroke();
            return c.toDataURL().slice(-64);
        } catch (_) {
            return 'canvas-err';
        }
    }

    function detectOS() {
        const ua = navigator.userAgent || '';
        const plat = (navigator.userAgentData && navigator.userAgentData.platform) || navigator.platform || '';
        if (/Mac/i.test(plat) || /Macintosh/i.test(ua)) return 'macOS';
        if (/Win/i.test(plat) || /Windows/i.test(ua)) return 'Windows';
        if (/Android/i.test(ua)) return 'Android';
        if (/iPhone|iPad|iPod/i.test(ua)) return 'iOS';
        if (/Linux/i.test(plat) || /Linux/i.test(ua)) return 'Linux';
        return plat || 'Unknown OS';
    }

    async function collect() {
        const webgl = getWebGLInfo();
        const os = detectOS();
        const cores = navigator.hardwareConcurrency || 0;
        const mem = navigator.deviceMemory || 0;
        const screenStr = `${screen.width}x${screen.height}x${screen.colorDepth}@${Math.round((window.devicePixelRatio || 1) * 100)}`;
        const tz = (Intl && Intl.DateTimeFormat) ? Intl.DateTimeFormat().resolvedOptions().timeZone : 'UTC';
        const touch = navigator.maxTouchPoints || 0;
        const canvasSig = getCanvasSignature();

        const rawFingerprint = [
            'CASNEXAM_V1',
            os,
            navigator.platform || '',
            cores,
            mem,
            screenStr,
            tz,
            touch,
            webgl.vendor,
            webgl.renderer,
            canvasSig
        ].join('|');

        const hex = (await sha256Hex(rawFingerprint)).toUpperCase();
        const code = `HW-${hex.slice(0, 4)}-${hex.slice(4, 8)}-${hex.slice(8, 12)}`;

        const shortGpu = webgl.renderer.replace(/ANGLE\s*\(([^,]+),\s*([^,]+).*\)/i, '$2').slice(0, 48);
        const label = `${os} • ${cores || '?'} Core • ${screen.width}x${screen.height} • ${shortGpu}`;

        return { code, label };
    }

    return { collect };
})();

