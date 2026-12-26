import { createRoot } from '@wordpress/element';
import App from './App';
import './calendar.css';

const root = document.getElementById('zamhb-calendar-root');
if (root) {
    createRoot(root).render(<App />);
}
