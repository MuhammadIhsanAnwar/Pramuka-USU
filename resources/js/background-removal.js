const MODEL_ID = 'onnx-community/modnet-webnn';

let removerPromise;
const processingInputs = new WeakSet();

function getStatusElement(input) {
    const field = input.closest('.fi-fo-field-wrp') ?? input.parentElement;

    if (!field) return null;

    let status = field.querySelector('[data-background-removal-status]');

    if (!status) {
        status = document.createElement('p');
        status.dataset.backgroundRemovalStatus = '';
        status.className = 'mt-2 text-sm text-gray-600 dark:text-gray-300';
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        field.append(status);
    }

    return status;
}

function setStatus(input, message, isError = false) {
    const status = getStatusElement(input);

    if (!status) return;

    status.textContent = message;
    status.classList.toggle('text-danger-600', isError);
    status.classList.toggle('text-gray-600', !isError);
}

async function getRemover(onProgress) {
    if (!removerPromise) {
        removerPromise = import('@huggingface/transformers')
            .then(({ pipeline, env }) => {
                env.allowLocalModels = false;

                return pipeline('background-removal', MODEL_ID, {
                    dtype: 'fp32',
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
        const result = await remover([imageUrl]);
        const image = result[0];

        if (!image) {
            throw new Error('Model tidak menghasilkan gambar.');
        }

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
        || !input.matches('[data-background-removal]')
        || event.backgroundRemovalProcessed
        || processingInputs.has(input)
        || !input.files?.length
    ) {
        return;
    }

    const files = Array.from(input.files);
    const eligibleFiles = files.filter((file) => ['image/jpeg', 'image/png'].includes(file.type));

    if (eligibleFiles.length === 0) return;

    // Stop Livewire's listener until the browser has replaced the selected files.
    event.stopImmediatePropagation();
    event.preventDefault();
    processingInputs.add(input);
    setStatus(input, 'Menghapus latar foto di perangkat ini…');

    try {
        const processed = await Promise.all(files.map((file) => (
            ['image/jpeg', 'image/png'].includes(file.type) ? removeBackground(file, input) : file
        )));
        const transfer = new DataTransfer();

        processed.forEach((file) => transfer.items.add(file));
        input.files = transfer.files;
        setStatus(input, 'Latar berhasil dihapus. Mengunggah foto transparan…');
    } catch (error) {
        console.error('Background removal failed:', error);
        setStatus(input, 'Penghapusan latar gagal. Foto asli tetap diunggah; coba lagi dengan foto JPG atau PNG.', true);
    } finally {
        processingInputs.delete(input);
        dispatchUploadChange(input);
    }
}, true);
