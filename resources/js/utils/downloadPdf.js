import api from '../api';
import toast from 'react-hot-toast';

/**
 * Helper pentru download fisier binar (PDF) prin axios.
 *
 * Probleme rezolvate:
 * - axios converteste raspunsul la JSON by default (corupe binarul)
 * - browser-ul nu deschide URL-ul direct (header-ul Authorization se pierde)
 *
 * Solutie: folosim responseType: 'blob', creem URL.createObjectURL si simulam click
 * pe un anchor cu atribut download.
 */
export async function downloadPdf(url, filename) {
    try {
        const response = await api.get(url, {
            responseType: 'blob',
        });

        // Creem un blob URL temporar
        const blob = new Blob([response.data], { type: 'application/pdf' });
        const blobUrl = window.URL.createObjectURL(blob);

        // Trigger download printr-un anchor invizibil
        const link = document.createElement('a');
        link.href = blobUrl;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        // Cleanup memory
        window.URL.revokeObjectURL(blobUrl);

        return true;
    } catch (err) {
        console.error('Download PDF failed:', err);
        toast.error('Nu s-a putut descarca PDF-ul. Te rog incearca din nou.');
        return false;
    }
}
