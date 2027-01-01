const MODEL_ID = 'onnx-community/BiRefNet_512x512-ONNX';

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
            .then(async ({ AutoModel, AutoProcessor, env }) => {
                env.allowLocalModels = false;

                const [model, processor] = await Promise.all([
                    AutoModel.from_pretrained(MODEL_ID, {
                        dtype: 'fp32',
                        progress_callback: onProgress,
                    }),
                    AutoProcessor.from_pretrained(MODEL_ID, {
                        progress_callback: onProgress,
                    }),
                ]);

                return { model, processor };
            })
            .catch((error) => {
                removerPromise = undefined;
                throw error;
            });
    }

    return removerPromise;
}

async function removeBackground(file, input) {
    const { model, processor } = await getRemover((progress) => {
        if (progress?.status === 'progress' && Number.isFinite(progress.progress)) {
            setStatus(input, `Menyiapkan model penghapus latar: ${Math.round(progress.progress)}%`);
        } else if (progress?.status === 'done') {
            setStatus(input, 'Model siap. Memproses foto…');
        }
    });

    const imageUrl = URL.createObjectURL(file);

    try {
        const { RawImage } = await import('@huggingface/transformers');
        const image = await RawImage.fromURL(imageUrl);
        const { pixel_values } = await processor(image);
        const { output_image } = await model({ input_image: pixel_values });

        if (!output_image?.[0]) {
            throw new Error('Model tidak menghasilkan mask latar.');
        }

        const mask = await RawImage.fromTensor(
            output_image[0].sigmoid().mul(255).to('uint8'),
        ).resize(image.width, image.height);
        image.putAlpha(mask);
        const scale = Math.min(1, 1200 / Math.max(image.width, image.height));
        const output = scale < 1
            ? await image.resize(Math.round(image.width * scale), Math.round(image.height * scale))
            : image;
        const blob = await output.toBlob();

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
    let processedFile = file;
    let backgroundRemoved = false;

    try {
        processedFile = await removeBackground(file, input);
        backgroundRemoved = true;
    } catch (error) {
        console.error('Background removal failed:', error);
    }

    try {
        const croppedFile = await cropToPortrait(processedFile);
        setStatus(
            input,
            backgroundRemoved
                ? 'Latar foto dihapus dan foto otomatis dipotong ke rasio 3:4.'
                : 'Foto otomatis dipotong ke rasio 3:4. Latar asli dipertahankan karena penghapusan latar gagal.',
            !backgroundRemoved,
        );

        return { file: croppedFile, backgroundRemoved, cropped: true };
    } catch (error) {
        console.error('Photo crop failed:', error);
        setStatus(input, 'Foto tidak dapat dipotong otomatis. Foto asli tetap dipilih.', true);

        return { file: processedFile, backgroundRemoved, cropped: false };
    }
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
                : Promise.resolve({ file, backgroundRemoved: false, cropped: false })
        )));
        const transfer = new DataTransfer();

        processed.forEach(({ file }) => transfer.items.add(file));
        input.files = transfer.files;
        const allBackgroundsRemoved = processed.every(({ backgroundRemoved }) => backgroundRemoved);
        const allPhotosCropped = processed.every(({ cropped }) => cropped);
        setStatus(
            input,
            !allPhotosCropped
                ? 'Crop otomatis 3:4 gagal. Periksa foto dan coba unggah ulang.'
                : allBackgroundsRemoved
                    ? 'Latar berhasil dihapus. Foto siap diunggah dengan rasio 3:4.'
                    : 'Foto siap diunggah dengan rasio 3:4. Latar asli dipertahankan jika proses penghapus latar gagal.',
            !allPhotosCropped || !allBackgroundsRemoved,
        );
    } catch (error) {
        console.error('Background removal failed:', error);
        setStatus(input, 'Foto asli tetap dipilih. Coba unggah ulang untuk menghapus latar dan crop 3:4.', true);
    } finally {
        processingInputs.delete(input);
        dispatchUploadChange(input);
    }
}, true);
