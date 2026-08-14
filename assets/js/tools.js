/**
 * TechnicalTutor Developer Tools Suite
 * 10 100% Pure Client-Side JavaScript Developer Utilities
 */

window.initActiveTool = function (toolId) {
    if (toolId === 'json-formatter') {
        const input = document.getElementById('json-input');
        const output = document.getElementById('json-output');
        const status = document.getElementById('json-status');
        const btnFormat2 = document.getElementById('btn-format-json-2');
        const btnFormat4 = document.getElementById('btn-format-json-4');
        const btnMinify = document.getElementById('btn-minify-json');
        const btnSample = document.getElementById('btn-sample-json');
        const btnClear = document.getElementById('btn-clear-json');
        const btnCopy = document.getElementById('btn-copy-json');

        if (!input || !output) return;

        function formatJson(spaces = 2) {
            const val = input.value.trim();
            if (!val) {
                output.value = '';
                if (status) status.innerHTML = 'Ready';
                return;
            }
            try {
                const parsed = JSON.parse(val);
                output.value = JSON.stringify(parsed, null, spaces);
                if (status) status.innerHTML = '<span style="color: #059669; font-weight: 600;">Valid JSON &check;</span>';
            } catch (e) {
                output.value = '';
                if (status) status.innerHTML = `<span style="color: #BE123C; font-weight: 600;">Invalid JSON: ${e.message}</span>`;
            }
        }

        btnFormat2?.addEventListener('click', () => formatJson(2));
        btnFormat4?.addEventListener('click', () => formatJson(4));
        btnMinify?.addEventListener('click', () => formatJson(0));
        btnClear?.addEventListener('click', () => { input.value = ''; output.value = ''; status.innerHTML = 'Ready'; });
        btnSample?.addEventListener('click', () => {
            input.value = JSON.stringify({
                platform: "TechnicalTutor",
                status: "Production Ready",
                modules: ["HTML5", "CSS3", "JavaScript", "PHP 8", "MySQL"],
                metrics: { guides: 12, rating: 4.95 }
            });
            formatJson(2);
        });
        btnCopy?.addEventListener('click', () => {
            if (output.value) {
                navigator.clipboard.writeText(output.value);
                TechnicalTutor.showToast('Formatted JSON copied to clipboard!', 'success');
            }
        });
        input.addEventListener('input', () => formatJson(2));
    }

    else if (toolId === 'base64-converter') {
        const input = document.getElementById('b64-input');
        const output = document.getElementById('b64-output');
        const btnEncode = document.getElementById('btn-b64-mode-encode');
        const btnDecode = document.getElementById('btn-b64-mode-decode');
        const btnClear = document.getElementById('btn-b64-clear');
        const btnCopy = document.getElementById('btn-b64-copy');
        const inLabel = document.getElementById('b64-input-label');
        const outLabel = document.getElementById('b64-output-label');

        let isEncode = true;

        function process() {
            const val = input.value;
            if (!val) { output.value = ''; return; }
            try {
                if (isEncode) {
                    output.value = btoa(unescape(encodeURIComponent(val)));
                } else {
                    output.value = decodeURIComponent(escape(atob(val.trim())));
                }
            } catch (e) {
                output.value = `Error: Invalid input for ${isEncode ? 'encoding' : 'decoding'}.`;
            }
        }

        btnEncode?.addEventListener('click', () => {
            isEncode = true;
            btnEncode.classList.add('active');
            btnDecode.classList.remove('active');
            inLabel.textContent = 'Input Plain Text';
            outLabel.textContent = 'Base64 Encoded Output';
            process();
        });

        btnDecode?.addEventListener('click', () => {
            isEncode = false;
            btnDecode.classList.add('active');
            btnEncode.classList.remove('active');
            inLabel.textContent = 'Input Base64 String';
            outLabel.textContent = 'Plain Text Decoded Output';
            process();
        });

        btnClear?.addEventListener('click', () => { input.value = ''; output.value = ''; });
        btnCopy?.addEventListener('click', () => {
            if (output.value) {
                navigator.clipboard.writeText(output.value);
                TechnicalTutor.showToast('Copied to clipboard!', 'success');
            }
        });

        input?.addEventListener('input', process);
    }

    else if (toolId === 'color-converter') {
        const picker = document.getElementById('color-picker-input');
        const hex = document.getElementById('color-hex-input');
        const rgb = document.getElementById('color-rgb-input');
        const hsl = document.getElementById('color-hsl-input');
        const preview = document.getElementById('color-preview-display');

        function hexToRgb(h) {
            h = h.replace(/^#/, '');
            if (h.length === 3) h = h.split('').map(c => c + c).join('');
            const n = parseInt(h, 16);
            return { r: (n >> 16) & 255, g: (n >> 8) & 255, b: n & 255 };
        }

        function rgbToHsl(r, g, b) {
            r /= 255; g /= 255; b /= 255;
            const max = Math.max(r, g, b), min = Math.min(r, g, b);
            let h, s, l = (max + min) / 2;
            if (max === min) { h = s = 0; }
            else {
                const d = max - min;
                s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
                switch (max) {
                    case r: h = (g - b) / d + (g < b ? 6 : 0); break;
                    case g: h = (b - r) / d + 2; break;
                    case b: h = (r - g) / d + 4; break;
                }
                h /= 6;
            }
            return { h: Math.round(h * 360), s: Math.round(s * 100), l: Math.round(l * 100) };
        }

        function update(hexVal) {
            if (!/^#[0-9A-Fa-f]{6}$/.test(hexVal)) return;
            const r = hexToRgb(hexVal);
            const h = rgbToHsl(r.r, r.g, r.b);

            picker.value = hexVal;
            hex.value = hexVal.toUpperCase();
            rgb.value = `rgb(${r.r}, ${r.g}, ${r.b})`;
            hsl.value = `hsl(${h.h}, ${h.s}%, ${h.l}%)`;
            preview.style.background = hexVal;
        }

        picker?.addEventListener('input', () => update(picker.value));
        hex?.addEventListener('input', () => {
            let v = hex.value.trim();
            if (!v.startsWith('#')) v = '#' + v;
            update(v);
        });
        update('#4F46E5');
    }

    else if (toolId === 'password-generator') {
        const out = document.getElementById('pwd-output');
        const fill = document.getElementById('pwd-meter-fill');
        const scoreEl = document.getElementById('pwd-entropy-score');
        const labelEl = document.getElementById('pwd-strength-label');
        const slider = document.getElementById('pwd-len-slider');
        const lenVal = document.getElementById('pwd-len-val');
        const btnGen = document.getElementById('btn-generate-pwd');
        const btnCopy = document.getElementById('btn-copy-pwd');

        const chkUpper = document.getElementById('chk-uppercase');
        const chkLower = document.getElementById('chk-lowercase');
        const chkNum = document.getElementById('chk-numbers');
        const chkSym = document.getElementById('chk-symbols');

        function generate() {
            const len = parseInt(slider.value, 10);
            let pool = '';
            if (chkLower?.checked) pool += 'abcdefghijklmnopqrstuvwxyz';
            if (chkUpper?.checked) pool += 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            if (chkNum?.checked) pool += '0123456789';
            if (chkSym?.checked) pool += '!@#$%^&*()_+-=[]{}|;:,.<>?';

            if (!pool) pool = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

            const arr = new Uint32Array(len);
            window.crypto.getRandomValues(arr);
            let res = '';
            for (let i = 0; i < len; i++) {
                res += pool[arr[i] % pool.length];
            }

            out.value = res;

            // Entropy calculation
            const poolSize = pool.length;
            const entropy = Math.round(len * Math.log2(poolSize));
            scoreEl.textContent = `${entropy} bits`;

            if (entropy < 40) {
                fill.style.width = '25%'; fill.style.background = '#BE123C';
                labelEl.textContent = 'Weak'; labelEl.style.color = '#BE123C';
            } else if (entropy < 60) {
                fill.style.width = '55%'; fill.style.background = '#D97706';
                labelEl.textContent = 'Moderate'; labelEl.style.color = '#D97706';
            } else if (entropy < 80) {
                fill.style.width = '80%'; fill.style.background = '#0284C7';
                labelEl.textContent = 'Strong'; labelEl.style.color = '#0284C7';
            } else {
                fill.style.width = '100%'; fill.style.background = '#059669';
                labelEl.textContent = 'Very Strong (Entropy)'; labelEl.style.color = '#059669';
            }
        }

        slider?.addEventListener('input', () => {
            lenVal.textContent = `${slider.value} characters`;
            generate();
        });

        btnGen?.addEventListener('click', generate);
        btnCopy?.addEventListener('click', () => {
            if (out.value) {
                navigator.clipboard.writeText(out.value);
                TechnicalTutor.showToast('Password copied to clipboard!', 'success');
            }
        });

        generate();
    }

    else if (toolId === 'html-entity') {
        const input = document.getElementById('entity-input');
        const output = document.getElementById('entity-output');
        const btnEnc = document.getElementById('btn-entity-mode-encode');
        const btnDec = document.getElementById('btn-entity-mode-decode');
        const btnCopy = document.getElementById('btn-copy-entity');

        let isEnc = true;
        function process() {
            const v = input.value;
            if (!v) { output.value = ''; return; }
            if (isEnc) {
                output.value = v.replace(/[\u00A0-\u9999<>&"']/g, (i) => '&#' + i.charCodeAt(0) + ';');
            } else {
                const doc = new DOMParser().parseFromString(v, 'text/html');
                output.value = doc.documentElement.textContent;
            }
        }

        btnEnc?.addEventListener('click', () => { isEnc = true; btnEnc.classList.add('active'); btnDec.classList.remove('active'); process(); });
        btnDec?.addEventListener('click', () => { isEnc = false; btnDec.classList.add('active'); btnEnc.classList.remove('active'); process(); });
        btnCopy?.addEventListener('click', () => { if (output.value) { navigator.clipboard.writeText(output.value); TechnicalTutor.showToast('Copied to clipboard!', 'success'); } });
        input?.addEventListener('input', process);
    }

    else if (toolId === 'url-encoder') {
        const input = document.getElementById('url-input');
        const output = document.getElementById('url-output');
        const btnEnc = document.getElementById('btn-url-mode-encode');
        const btnDec = document.getElementById('btn-url-mode-decode');
        const btnCopy = document.getElementById('btn-copy-url');

        let isEnc = true;
        function process() {
            const v = input.value;
            if (!v) { output.value = ''; return; }
            try {
                output.value = isEnc ? encodeURIComponent(v) : decodeURIComponent(v);
            } catch (e) {
                output.value = 'URI Processing Error: Invalid syntax';
            }
        }

        btnEnc?.addEventListener('click', () => { isEnc = true; btnEnc.classList.add('active'); btnDec.classList.remove('active'); process(); });
        btnDec?.addEventListener('click', () => { isEnc = false; btnDec.classList.add('active'); btnEnc.classList.remove('active'); process(); });
        btnCopy?.addEventListener('click', () => { if (output.value) { navigator.clipboard.writeText(output.value); TechnicalTutor.showToast('Copied to clipboard!', 'success'); } });
        input?.addEventListener('input', process);
    }

    else if (toolId === 'timestamp-converter') {
        const input = document.getElementById('ts-input');
        const btnNow = document.getElementById('btn-ts-now');
        const localVal = document.getElementById('ts-local-val');
        const utcVal = document.getElementById('ts-utc-val');
        const isoVal = document.getElementById('ts-iso-val');

        function convert(val) {
            const sec = parseInt(val, 10);
            if (isNaN(sec)) {
                localVal.textContent = '-'; utcVal.textContent = '-'; isoVal.textContent = '-';
                return;
            }
            const date = new Date(sec * 1000);
            localVal.textContent = date.toLocaleString();
            utcVal.textContent = date.toUTCString();
            isoVal.textContent = date.toISOString();
        }

        btnNow?.addEventListener('click', () => {
            const now = Math.floor(Date.now() / 1000);
            input.value = now;
            convert(now);
        });

        input?.addEventListener('input', () => convert(input.value));
        btnNow?.click();
    }

    else if (toolId === 'text-counter') {
        const input = document.getElementById('counter-input');
        const chars = document.getElementById('cnt-chars');
        const words = document.getElementById('cnt-words');
        const lines = document.getElementById('cnt-lines');
        const readTime = document.getElementById('cnt-read-time');

        input?.addEventListener('input', () => {
            const text = input.value;
            const charCount = text.length;
            const wordCount = text.trim() ? text.trim().split(/\s+/).length : 0;
            const lineCount = text ? text.split(/\r\n|\r|\n/).length : 0;
            const readMins = Math.ceil(wordCount / 200);

            chars.textContent = charCount;
            words.textContent = wordCount;
            lines.textContent = lineCount;
            readTime.textContent = `${readMins}m`;
        });
    }

    else if (toolId === 'gradient-generator') {
        const col1 = document.getElementById('grad-color-1');
        const col2 = document.getElementById('grad-color-2');
        const angle = document.getElementById('grad-angle-slider');
        const angleVal = document.getElementById('grad-angle-val');
        const preview = document.getElementById('grad-preview');
        const output = document.getElementById('grad-css-output');
        const btnCopy = document.getElementById('btn-copy-grad');

        function update() {
            const deg = angle.value;
            angleVal.textContent = deg;
            const css = `linear-gradient(${deg}deg, ${col1.value}, ${col2.value})`;
            preview.style.background = css;
            output.value = `background: ${css};`;
        }

        col1?.addEventListener('input', update);
        col2?.addEventListener('input', update);
        angle?.addEventListener('input', update);
        btnCopy?.addEventListener('click', () => {
            if (output.value) {
                navigator.clipboard.writeText(output.value);
                TechnicalTutor.showToast('CSS Gradient copied to clipboard!', 'success');
            }
        });
        update();
    }

    else if (toolId === 'box-shadow-generator') {
        const x = document.getElementById('sh-x-slider');
        const y = document.getElementById('sh-y-slider');
        const blur = document.getElementById('sh-blur-slider');
        const spread = document.getElementById('sh-spread-slider');
        const xVal = document.getElementById('sh-x-val');
        const yVal = document.getElementById('sh-y-val');
        const blurVal = document.getElementById('sh-blur-val');
        const spreadVal = document.getElementById('sh-spread-val');
        const preview = document.getElementById('shadow-box-preview');
        const output = document.getElementById('sh-css-output');
        const btnCopy = document.getElementById('btn-copy-shadow');

        function update() {
            xVal.textContent = `${x.value}px`;
            yVal.textContent = `${y.value}px`;
            blurVal.textContent = `${blur.value}px`;
            spreadVal.textContent = `${spread.value}px`;

            const css = `${x.value}px ${y.value}px ${blur.value}px ${spread.value}px rgba(15, 23, 42, 0.15)`;
            preview.style.boxShadow = css;
            output.value = `box-shadow: ${css};`;
        }

        [x, y, blur, spread].forEach(el => el?.addEventListener('input', update));
        btnCopy?.addEventListener('click', () => {
            if (output.value) {
                navigator.clipboard.writeText(output.value);
                TechnicalTutor.showToast('CSS Box Shadow copied to clipboard!', 'success');
            }
        });
        update();
    }
};
