import './theme';
import './pratinjau';
import './navigasi';
import './sidebar';
import './dropdown';
import './zoom';
import './grafik';
import './kalender';

if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}