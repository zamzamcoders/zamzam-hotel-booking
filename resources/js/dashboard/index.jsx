import { createRoot } from '@wordpress/element';
import App from './App';
import './dashboard.css';
const root = document.getElementById('zamhb-dashboard-root');
if(root){ createRoot(root).render(<App/>); }