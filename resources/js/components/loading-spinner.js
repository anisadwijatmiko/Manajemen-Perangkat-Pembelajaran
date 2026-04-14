/**
 * Loading Spinner Component
 * Reusable loading spinner untuk semua halaman
 */

const LoadingSpinner = {
    // Tampilkan spinner di container (biasanya untuk tabel)
    showInContainer(containerId, options = {}) {
        const container = typeof containerId === 'string' 
            ? document.getElementById(containerId) 
            : containerId;
            
        if (!container) return null;
        
        // Simpan konten asli
        const originalContent = container.innerHTML;
        container.setAttribute('data-original-content', originalContent);
        
        const defaults = {
            colspan: 6,
            text: 'Memuat data...',
            size: 'md'
        };
        
        const config = { ...defaults, ...options };
        
        // Render spinner HTML
        container.innerHTML = this.renderTableSpinner(config);
        
        return container;
    },
    
    // Sembunyikan spinner dan restore konten asli
    hideInContainer(containerId) {
        const container = typeof containerId === 'string' 
            ? document.getElementById(containerId) 
            : containerId;
            
        if (!container) return;
        
        const originalContent = container.getAttribute('data-original-content');
        if (originalContent) {
            container.innerHTML = originalContent;
            container.removeAttribute('data-original-content');
        }
    },
    
    // Tampilkan fullscreen loading
    showFullscreen(options = {}) {
        // Hapus yang lama jika ada
        this.hideFullscreen();
        
        const defaults = {
            text: 'Sedang memproses data...',
            size: 'lg'
        };
        
        const config = { ...defaults, ...options };
        
        const overlay = document.createElement('div');
        overlay.id = 'fullscreen-loading';
        overlay.className = 'fixed inset-0 bg-black/50 z-[9999] flex items-center justify-center';
        overlay.innerHTML = this.renderFullscreenSpinner(config);
        
        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';
        
        return overlay;
    },
    
    // Sembunyikan fullscreen loading
    hideFullscreen() {
        const overlay = document.getElementById('fullscreen-loading');
        if (overlay) {
            overlay.remove();
            document.body.style.overflow = '';
        }
    },
    
    // Tampilkan spinner di button (saat submit form)
    showOnButton(button, options = {}) {
        const btn = typeof button === 'string' ? document.querySelector(button) : button;
        if (!btn) return null;
        
        const defaults = {
            text: 'Memproses...',
            size: 'sm'
        };
        
        const config = { ...defaults, ...options };
        
        // Simpan teks asli
        btn.setAttribute('data-original-text', btn.innerHTML);
        btn.disabled = true;
        
        // Ubah jadi spinner
        btn.innerHTML = this.renderButtonSpinner(config);
        
        return btn;
    },
    
    // Kembalikan button ke teks asli
    hideOnButton(button) {
        const btn = typeof button === 'string' ? document.querySelector(button) : button;
        if (!btn) return;
        
        const originalText = btn.getAttribute('data-original-text');
        if (originalText) {
            btn.innerHTML = originalText;
            btn.removeAttribute('data-original-text');
        }
        btn.disabled = false;
    },
    
    // Render spinner untuk tabel
    renderTableSpinner(options) {
        const sizeClass = this.getSizeClass(options.size);
        return `
            <tr>
                <td colspan="${options.colspan}" class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center justify-center">
                        <div class="animate-spin rounded-full ${sizeClass} border-t-transparent border-blue-600 mb-3"></div>
                        <p class="text-sm text-gray-500">${options.text}</p>
                    </div>
                </td>
            </tr>
        `;
    },
    
    // Render spinner untuk fullscreen
    renderFullscreenSpinner(options) {
        const sizeClass = this.getSizeClass(options.size);
        return `
            <div class="bg-white rounded-xl p-8 flex flex-col items-center shadow-xl">
                <div class="animate-spin rounded-full ${sizeClass} border-t-transparent border-blue-600 mb-4"></div>
                <p class="text-sm text-gray-600">${options.text}</p>
            </div>
        `;
    },
    
    // Render spinner untuk button
    renderButtonSpinner(options) {
        const sizeClass = this.getSizeClass(options.size);
        return `
            <div class="flex items-center justify-center gap-2">
                <div class="animate-spin rounded-full ${sizeClass} border-t-transparent border-white"></div>
                <span>${options.text}</span>
            </div>
        `;
    },
    
    // Helper: dapatkan class size Tailwind
    getSizeClass(size) {
        const sizes = {
            sm: 'h-4 w-4 border-2',
            md: 'h-10 w-10 border-3',
            lg: 'h-16 w-16 border-4'
        };
        return sizes[size] || sizes.md;
    }
};

// Export untuk penggunaan global
window.LoadingSpinner = LoadingSpinner;

// Juga export sebagai module jika perlu
if (typeof module !== 'undefined' && module.exports) {
    module.exports = LoadingSpinner;
}