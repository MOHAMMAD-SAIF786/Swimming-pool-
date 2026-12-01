(() => {
    const maxImageBytes = 1_000_000;
    const maxBannerVideoBytes = 4 * 1024 * 1024;
    const dimensions = [1920, 1600, 1280, 1024];
    const qualities = [0.82, 0.72, 0.62, 0.52, 0.42];
    const pendingForms = new WeakSet();
    const resubmittingForms = new WeakSet();

    function canvasBlob(canvas, quality) {
        return new Promise((resolve, reject) => {
            canvas.toBlob((blob) => {
                if (blob) {
                    resolve(blob);
                } else {
                    reject(new Error('The selected image could not be compressed.'));
                }
            }, 'image/webp', quality);
        });
    }

    async function compressImage(file) {
        if (typeof createImageBitmap !== 'function') {
            throw new Error('Image compression is unavailable in this browser.');
        }

        const bitmap = await createImageBitmap(file);

        try {
            for (const maxDimension of dimensions) {
                const scale = Math.min(1, maxDimension / Math.max(bitmap.width, bitmap.height));
                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(bitmap.width * scale));
                canvas.height = Math.max(1, Math.round(bitmap.height * scale));

                const context = canvas.getContext('2d');
                if (!context) {
                    throw new Error('Image compression is unavailable in this browser.');
                }

                context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);

                for (const quality of qualities) {
                    const blob = await canvasBlob(canvas, quality);
                    if (blob.size <= maxImageBytes) {
                        const extension = {
                            'image/webp': 'webp',
                            'image/jpeg': 'jpg',
                            'image/png': 'png',
                        }[blob.type];

                        if (!extension) {
                            throw new Error('The browser returned an unsupported image format.');
                        }

                        return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.' + extension, {
                            type: blob.type,
                            lastModified: file.lastModified,
                        });
                    }
                }
            }
        } finally {
            bitmap.close();
        }

        throw new Error('This image could not be compressed below 1 MB. Please choose a smaller image.');
    }

    function isVideo(file) {
        return file.type.startsWith('video/') || /\.(mp4|webm)$/i.test(file.name);
    }

    function isImage(file) {
        return file.type.startsWith('image/') || /\.(jpe?g|png|webp)$/i.test(file.name);
    }

    document.addEventListener('submit', async (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.querySelector('input[type="file"]')) {
            return;
        }

        if (resubmittingForms.has(form)) {
            resubmittingForms.delete(form);
            return;
        }

        if (pendingForms.has(form)) {
            event.preventDefault();
            return;
        }

        const submitter = event.submitter;
        const fileInputs = Array.from(form.querySelectorAll('input[type="file"]'));
        const files = fileInputs.flatMap((input) => Array.from(input.files || []));

        if (!files.length) {
            return;
        }

        if (files.some((file) => isVideo(file) && file.size > maxBannerVideoBytes)) {
            event.preventDefault();
            window.alert('Videos must be 4 MB or smaller for Vercel uploads.');
            return;
        }

        if (!files.some((file) => isImage(file) && file.size > maxImageBytes)) {
            return;
        }

        event.preventDefault();
        pendingForms.add(form);

        try {
            for (const input of fileInputs) {
                const selectedFiles = Array.from(input.files || []);
                if (!selectedFiles.length) {
                    continue;
                }

                const transfer = new DataTransfer();
                for (const file of selectedFiles) {
                    const prepared = isImage(file) && file.size > maxImageBytes
                        ? await compressImage(file)
                        : file;
                    transfer.items.add(prepared);
                }
                input.files = transfer.files;
            }

            resubmittingForms.add(form);
            if (submitter) {
                form.requestSubmit(submitter);
            } else {
                form.requestSubmit();
            }
        } catch (error) {
            window.alert(error instanceof Error ? error.message : 'Image compression failed.');
        } finally {
            pendingForms.delete(form);
        }
    });
})();
