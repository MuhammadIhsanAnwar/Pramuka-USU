const MODEL_ID = 'Xenova/modnet';
const MAX_BACKGROUND_REMOVAL_DIMENSION = 1200;

let removerPromise;
const processingInputs = new WeakSet();

function getStatusElement(input) {
    const field = input.closest('.fi-fo-field-wrp');

    if (!field) return null;

    let status = field.parentElement?.querySelector('[data-background-removal-status]');

    if (!status) {
        status = document.createElement('p');
        status.dataset.backgroundRemovalStatus = '';
        status.className = 'mt-2 text-sm text-gray-600 dark:text-gray-300';
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        field.insertAdjacentElement('afterend', status);
    }

    return status;
}

function setStatus(input, message, isError = false) {
    const status = getStatusElement(input);

    if (!status) return;

    status.textContent = message;
    status.classList.toggle('text-danger-600', isError);
    status.classList.toggle('text-gray-600', !isError);
    status.style.setProperty('color', isError ? '#b91c1c' : '#475569', 'important');
}

async function getRemover(onProgress) {
    if (!removerPromise) {
        removerPromise = import('@huggingface/transformers')
            .then(async ({ pipeline, env }) => {
                env.allowLocalModels = false;

                return pipeline('background-removal', MODEL_ID, {
                    dtype: 'q8',
                    progress_callback: onProgress,
                });
            })
            .catch((error) => {
                removerPromise = undefined;
                throw error;
            });
    }

    return removerPromise;
}

async function removeBackground(file, input) {
    const remover = await getRemover((progress) => {
        if (progress?.status === 'progress' && Number.isFinite(progress.progress)) {
            setStatus(input, `Menyiapkan model penghapus latar: ${Math.round(progress.progress)}%`);
        } else if (progress?.status === 'done') {
            setStatus(input, 'Model siap. Memproses foto…');
        }
    });

    const imageUrl = URL.createObjectURL(file);

    try {
        const image = await remover(imageUrl);

        if (!image || image.channels !== 4) {
            throw new Error('Model tidak menghasilkan foto dengan latar transparan.');
        }

        const scale = Math.min(1, 1200 / Math.max(image.width, image.height));
        const output = scale < 1
            ? await image.resize(Math.round(image.width * scale), Math.round(image.height * scale))
            : image;
        const blob = await output.toBlob('image/png');

        if (!(blob instanceof Blob) || blob.size === 0) {
            throw new Error('Model tidak menghasilkan gambar PNG.');
        }

        const filename = file.name.replace(/\.[^.]+$/, '') || 'foto-profil';

        return new File([blob], `${filename}.png`, {
            type: 'image/png',
            lastModified: Date.now(),
        });
    } finally {
        URL.revokeObjectURL(imageUrl);
    }
}

async function resizeForBackgroundRemoval(file) {
    const bitmap = await createImageBitmap(file);

    try {
        const scale = Math.min(1, MAX_BACKGROUND_REMOVAL_DIMENSION / Math.max(bitmap.width, bitmap.height));

        if (scale === 1) return file;

        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(bitmap.width * scale));
        canvas.height = Math.max(1, Math.round(bitmap.height * scale));
        const context = canvas.getContext('2d');

        if (!context) {
            throw new Error('Browser tidak mendukung pemrosesan foto.');
        }

        context.imageSmoothingQuality = 'high';
        context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);

        const blob = await new Promise((resolve, reject) => {
            canvas.toBlob((result) => {
                if (result) resolve(result);
                else reject(new Error('Foto tidak dapat disiapkan untuk diproses.'));
            }, 'image/png');
        });
        const filename = file.name.replace(/\.[^.]+$/, '') || 'foto-profil';

        return new File([blob], `${filename}.png`, {
            type: 'image/png',
            lastModified: Date.now(),
        });
    } finally {
        bitmap.close();
    }
}

async function cropToPortrait(file) {
    const bitmap = await createImageBitmap(file);
    const targetRatio = 3 / 4;
    const sourceRatio = bitmap.width / bitmap.height;
    let sourceWidth = bitmap.width;
    let sourceHeight = bitmap.height;
    let sourceX = 0;
    let sourceY = 0;

    if (sourceRatio > targetRatio) {
        sourceWidth = bitmap.height * targetRatio;
        sourceX = (bitmap.width - sourceWidth) / 2;
    } else {
        sourceHeight = bitmap.width / targetRatio;
        sourceY = (bitmap.height - sourceHeight) / 2;
    }

    const canvas = document.createElement('canvas');
    canvas.width = 900;
    canvas.height = 1200;
    const context = canvas.getContext('2d');

    if (!context) {
        bitmap.close();
        throw new Error('Browser tidak mendukung pemotongan foto.');
    }

    context.drawImage(bitmap, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, canvas.width, canvas.height);
    bitmap.close();

    const blob = await new Promise((resolve, reject) => {
        canvas.toBlob((result) => {
            if (result) resolve(result);
            else reject(new Error('Foto hasil crop tidak dapat dibuat.'));
        }, 'image/png');
    });

    const filename = file.name.replace(/\.[^.]+$/, '') || 'foto-profil';

    return new File([blob], `${filename}.png`, {
        type: 'image/png',
        lastModified: Date.now(),
    });
}

async function processProfilePhoto(file, input) {
    setStatus(input, 'Menyiapkan ukuran foto…');
    const resizedFile = await resizeForBackgroundRemoval(file);
    const processedFile = await removeBackground(resizedFile, input);
    const croppedFile = await cropToPortrait(processedFile);
    setStatus(input, 'Latar foto berhasil dihapus dan foto otomatis dipotong ke rasio 3:4.');

    return croppedFile;
}

function dispatchUploadChange(input) {
    const event = new Event('change', { bubbles: true });
    event.backgroundRemovalProcessed = true;
    input.dispatchEvent(event);
}

document.addEventListener('change', async (event) => {
    const input = event.target;

    if (
        !(input instanceof HTMLInputElement)
        || input.type !== 'file'
        || (!input.matches('[data-background-removal]') && !input.closest('[data-background-removal-field]'))
        || event.backgroundRemovalProcessed
        || processingInputs.has(input)
        || !input.files?.length
    ) {
        return;
    }

    const files = Array.from(input.files);
    const eligibleFiles = files.filter((file) => file.type.startsWith('image/'));

    if (eligibleFiles.length === 0) return;

    // Stop Livewire's listener until the browser has replaced the selected files.
    event.stopImmediatePropagation();
    event.preventDefault();
    processingInputs.add(input);
    setStatus(input, 'Menghapus latar foto di perangkat ini…');

    try {
        const processed = await Promise.all(files.map((file) => (
            file.type.startsWith('image/')
                ? processProfilePhoto(file, input)
                : Promise.resolve(file)
        )));
        const transfer = new DataTransfer();

        processed.forEach((file) => transfer.items.add(file));
        input.files = transfer.files;
    } catch (error) {
        console.error('Background removal failed:', error);
        input.files = new DataTransfer().files;
        setStatus(input, 'Penghapusan latar atau crop gagal. Foto tidak diunggah; coba pilih foto lagi.', true);
    } finally {
        processingInputs.delete(input);
        dispatchUploadChange(input);
    }
}, true);
