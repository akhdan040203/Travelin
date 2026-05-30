import './bootstrap';
import AOS from 'aos';

AOS.init({
    duration: 750,
    easing: 'ease-out-cubic',
    once: true,
    offset: 80,
});

// Re-init after Livewire DOM updates (DestinationsList component)
document.addEventListener('livewire:updated', () => {
    // Small delay to let Livewire finish patching the DOM
    setTimeout(() => AOS.refresh(), 50);
});
