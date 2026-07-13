/**
 * Client-side image optimize for admin/frontend upload forms.
 * - Files ≤ 700 KB: kept as-is
 * - Files > 700 KB: resized/compressed toward 400–700 KB
 * - Shows original vs upload size before submit
 */
(function () {
    'use strict';

    var MAX_BYTES = 700 * 1024;
    var MIN_BYTES = 400 * 1024;
    var MAX_DIMENSION = 1920;
    var MAX_INPUT_BYTES = 10 * 1024 * 1024;

    function formatBytes(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function isImageFile(file) {
        if (!file) return false;
        if (file.type && file.type.indexOf('image/') === 0) return true;
        return /\.(jpe?g|png|gif|webp|bmp)$/i.test(file.name || '');
    }

    function isImageInput(input) {
        if (!input || input.tagName !== 'INPUT' || input.type !== 'file') return false;
        if (input.dataset.skipImageOptimize === '1') return false;

        var accept = (input.getAttribute('accept') || '').toLowerCase();
        if (accept) {
            return (
                accept.indexOf('image') !== -1 ||
                accept.indexOf('.jpg') !== -1 ||
                accept.indexOf('.jpeg') !== -1 ||
                accept.indexOf('.png') !== -1 ||
                accept.indexOf('.gif') !== -1 ||
                accept.indexOf('.webp') !== -1
            );
        }

        var name = (input.name || input.id || '').toLowerCase();
        return /image|logo|cover|photo|picture|avatar|donate|hero|featured|gallery|slide/.test(name);
    }

    function loadImage(file) {
        return new Promise(function (resolve, reject) {
            var url = URL.createObjectURL(file);
            var img = new Image();
            img.onload = function () {
                URL.revokeObjectURL(url);
                resolve(img);
            };
            img.onerror = function () {
                URL.revokeObjectURL(url);
                reject(new Error('Could not read image'));
            };
            img.src = url;
        });
    }

    function canvasToBlob(canvas, type, quality) {
        return new Promise(function (resolve) {
            canvas.toBlob(function (blob) {
                resolve(blob);
            }, type, quality);
        });
    }

    function drawScaled(img, maxSide) {
        var w = img.naturalWidth || img.width;
        var h = img.naturalHeight || img.height;
        var scale = Math.min(1, maxSide / Math.max(w, h));
        var cw = Math.max(1, Math.round(w * scale));
        var ch = Math.max(1, Math.round(h * scale));
        var canvas = document.createElement('canvas');
        canvas.width = cw;
        canvas.height = ch;
        var ctx = canvas.getContext('2d');
        ctx.drawImage(img, 0, 0, cw, ch);
        return canvas;
    }

    async function optimizeFile(file) {
        if (!isImageFile(file)) return { file: file, optimized: false, originalSize: file.size };
        if (file.size <= MAX_BYTES) {
            return { file: file, optimized: false, originalSize: file.size };
        }

        var img = await loadImage(file);
        var preferJpeg = file.type !== 'image/png' && file.type !== 'image/webp';
        var dimensions = [MAX_DIMENSION, 1600, 1400, 1200, 1000, 800];
        var qualities = [0.85, 0.8, 0.75, 0.7, 0.65, 0.6, 0.55, 0.5, 0.45];

        var bestUnderMax = null;

        for (var d = 0; d < dimensions.length; d++) {
            var canvas = drawScaled(img, dimensions[d]);
            var mime = preferJpeg ? 'image/jpeg' : (file.type || 'image/jpeg');

            for (var q = 0; q < qualities.length; q++) {
                var blob = await canvasToBlob(canvas, mime, qualities[q]);
                if (!blob) continue;

                if (blob.size <= MAX_BYTES && blob.size >= MIN_BYTES) {
                    var ext = mime === 'image/png' ? 'png' : 'jpg';
                    var base = (file.name || 'image').replace(/\.[^.]+$/, '');
                    return {
                        file: new File([blob], base + '.' + ext, { type: mime, lastModified: Date.now() }),
                        optimized: true,
                        originalSize: file.size,
                    };
                }

                if (blob.size <= MAX_BYTES && (!bestUnderMax || blob.size > bestUnderMax.size)) {
                    bestUnderMax = blob;
                }
            }

            // If PNG still too large, fall back to JPEG
            if (!preferJpeg && !bestUnderMax) {
                for (var jq = 0; jq < qualities.length; jq++) {
                    var jblob = await canvasToBlob(canvas, 'image/jpeg', qualities[jq]);
                    if (!jblob) continue;
                    if (jblob.size <= MAX_BYTES) {
                        if (jblob.size >= MIN_BYTES) {
                            var jbase = (file.name || 'image').replace(/\.[^.]+$/, '');
                            return {
                                file: new File([jblob], jbase + '.jpg', { type: 'image/jpeg', lastModified: Date.now() }),
                                optimized: true,
                                originalSize: file.size,
                            };
                        }
                        if (!bestUnderMax || jblob.size > bestUnderMax.size) {
                            bestUnderMax = jblob;
                            preferJpeg = true;
                        }
                    }
                }
            }

            if (bestUnderMax) break;
        }

        if (bestUnderMax) {
            var outMime = bestUnderMax.type || 'image/jpeg';
            var outExt = outMime.indexOf('png') !== -1 ? 'png' : 'jpg';
            var outBase = (file.name || 'image').replace(/\.[^.]+$/, '');
            return {
                file: new File([bestUnderMax], outBase + '.' + outExt, { type: outMime, lastModified: Date.now() }),
                optimized: true,
                originalSize: file.size,
            };
        }

        return { file: file, optimized: false, originalSize: file.size, warning: 'Could not compress under 700 KB' };
    }

    function ensureMetaEl(input) {
        var el = input.parentElement && input.parentElement.querySelector('.js-image-upload-meta');
        if (!el) {
            el = document.createElement('div');
            el.className = 'js-image-upload-meta small mt-1';
            input.insertAdjacentElement('afterend', el);
        }
        return el;
    }

    function renderMeta(el, lines, isError) {
        el.className = 'js-image-upload-meta small mt-1 ' + (isError ? 'text-danger' : 'text-muted');
        el.innerHTML = lines.join('<br>');
    }

    async function processInput(input) {
        var files = Array.from(input.files || []);
        if (!files.length) {
            var emptyMeta = ensureMetaEl(input);
            emptyMeta.textContent = '';
            return;
        }

        var meta = ensureMetaEl(input);
        renderMeta(meta, ['Preparing image' + (files.length > 1 ? 's' : '') + '…']);

        var dt = new DataTransfer();
        var summaries = [];

        for (var i = 0; i < files.length; i++) {
            var file = files[i];
            if (!isImageFile(file)) {
                dt.items.add(file);
                summaries.push(file.name + ': ' + formatBytes(file.size) + ' (not an image — left as-is)');
                continue;
            }

            if (file.size > MAX_INPUT_BYTES) {
                summaries.push(
                    '<span class="text-danger">' +
                        file.name +
                        ': ' +
                        formatBytes(file.size) +
                        ' exceeds 10 MB limit</span>'
                );
                continue;
            }

            try {
                var result = await optimizeFile(file);
                dt.items.add(result.file);
                if (result.optimized) {
                    summaries.push(
                        '<strong>' +
                            file.name +
                            '</strong>: ' +
                            formatBytes(result.originalSize) +
                            ' → <strong class="text-success">' +
                            formatBytes(result.file.size) +
                            '</strong> (resized for upload)'
                    );
                } else if (result.warning) {
                    summaries.push(
                        '<strong>' +
                            file.name +
                            '</strong>: ' +
                            formatBytes(result.file.size) +
                            ' <span class="text-warning">(' +
                            result.warning +
                            ')</span>'
                    );
                } else {
                    summaries.push(
                        '<strong>' +
                            file.name +
                            '</strong>: <strong class="text-success">' +
                            formatBytes(result.file.size) +
                            '</strong> (ready — no resize needed)'
                    );
                }
            } catch (err) {
                dt.items.add(file);
                summaries.push(
                    '<strong>' +
                        file.name +
                        '</strong>: ' +
                        formatBytes(file.size) +
                        ' <span class="text-warning">(optimize failed — uploading original)</span>'
                );
            }
        }

        input.files = dt.files;
        renderMeta(meta, summaries, false);
    }

    function onChange(e) {
        var input = e.target;
        if (!isImageInput(input)) return;
        processInput(input);
    }

    document.addEventListener('change', onChange, true);
})();
