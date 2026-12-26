import { useState, useEffect, useRef } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import { Icons } from './components/Icons';
import TabNav from './components/TabNav';
import GeneralTab from './components/GeneralTab';
import SearchGuestTab from './components/SearchGuestTab';
import BookingTab from './components/BookingTab';
import BookingRulesTab from './components/BookingRulesTab';
import PagesTab from './components/PagesTab';
import AccommodationsTab from './components/AccommodationsTab';
import DesignTab from './components/DesignTab';
import StringsTab from './components/StringsTab';
import UsageTab from './components/UsageTab';
import { SETTINGS_SEARCH_INDEX } from './searchIndex';

const {
    restUrl,
    nonce,
    version,
    current,
    defaults,
    pages,
    accommodations,
    adminEmail,
    sortCodeLabel,
    env,
    i18n,
} = window.zamhbSettings || {};

if (nonce) apiFetch.use(apiFetch.createNonceMiddleware(nonce));

const NAV_GROUPS = [
    {
        heading: 'Property & Booking',
        items: [
            { key: 'general', icon: Icons.sliders, label: 'Property & Display' },
            { key: 'search', icon: Icons.users, label: 'Search & Guest Limits' },
            { key: 'booking', icon: Icons.creditCard, label: 'Checkout & Gateways' },
            { key: 'booking-rules', icon: Icons.calendarCheck, label: 'Stay Rules & Blackout' },
        ],
    },
    {
        heading: 'Storefront & Design',
        items: [
            { key: 'pages', icon: Icons.layout, label: 'Pages & Layouts' },
            { key: 'accommodations', icon: Icons.bed, label: 'Catalog & Permalinks' },
            { key: 'design', icon: Icons.palette, label: 'Theme & Colors' },
        ],
    },
    {
        heading: 'Localization & Tools',
        items: [
            { key: 'strings', icon: Icons.globe, label: 'Labels & Localization' },
            { key: 'usage', icon: Icons.code, label: 'Shortcodes & Setup' },
        ],
    },
];

const VALID_TABS = new Set(NAV_GROUPS.flatMap((g) => g.items.map((i) => i.key)));

function getTabFromHash() {
    const m = window.location.hash.match(/tab=([a-z0-9-]+)/i);
    return m && VALID_TABS.has(m[1]) ? m[1] : 'general';
}

export default function App() {
    const [tab, setTab] = useState(getTabFromHash);
    const [values, setValues] = useState(() => ({ ...(defaults || {}), ...(current || {}) }));
    const [dirty, setDirty] = useState(false);
    const [status, setStatus] = useState(null);
    const [query, setQuery] = useState('');
    const [searchOpen, setSearchOpen] = useState(false);
    const [highlighted, setHighlighted] = useState('');
    const searchRef = useRef(null);

    useEffect(() => {
        const onHashChange = () => setTab(getTabFromHash());
        window.addEventListener('hashchange', onHashChange);
        return () => window.removeEventListener('hashchange', onHashChange);
    }, []);

    useEffect(() => {
        const onDocClick = (e) => {
            if (searchRef.current && !searchRef.current.contains(e.target)) {
                setSearchOpen(false);
            }
        };
        document.addEventListener('mousedown', onDocClick);
        return () => document.removeEventListener('mousedown', onDocClick);
    }, []);

    const selectTab = (nextTab) => {
        setTab(nextTab);
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, '', `#tab=${nextTab}`);
        }
    };

    const jumpToSetting = (item) => {
        selectTab(item.tab);
        setHighlighted(item.id);
        setSearchOpen(false);
        setQuery('');
        setTimeout(() => {
            const el = document.querySelector(`[data-setting-id="${item.id}"]`);
            if (el) {
                el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }, 80);
        setTimeout(() => setHighlighted(''), 2000);
    };

    const set = (k, v) => {
        setValues((prev) => ({ ...prev, [k]: v }));
        setDirty(true);
    };

    const save = async () => {
        setStatus('saving');
        try {
            const res = await apiFetch({ url: restUrl, method: 'POST', data: values });
            if (res && res.settings) {
                setValues(res.settings);
            }
            setDirty(false);
            setStatus('saved');
            setTimeout(() => setStatus(null), 2600);
        } catch (e) {
            setStatus('error');
        }
    };

    const resetAll = () => {
        if (!defaults) return;
        if (!window.confirm('Restore all settings to factory defaults? Click Save Changes to apply.')) {
            return;
        }
        setValues({ ...defaults });
        setDirty(true);
    };

    const trimmed = query.trim().toLowerCase();
    const matches = trimmed
        ? SETTINGS_SEARCH_INDEX.filter(
              (item) =>
                  item.label.toLowerCase().includes(trimmed) ||
                  item.tabLabel.toLowerCase().includes(trimmed) ||
                  item.keywords.toLowerCase().includes(trimmed)
          ).slice(0, 8)
        : [];

    return (
        <div className="zhb-settings">
            <header className="zhb-topbar">
                <div className="zhb-topbar__brand">
                    <span className="zhb-topbar__logo" aria-hidden="true">
                        {Icons.hotel}
                    </span>
                    <div>
                        <div className="zhb-topbar__title-row">
                            <h1 className="zhb-topbar__title">Zamzam Hotel Booking</h1>
                            {version && <span className="zhb-topbar__version">v{version}</span>}
                        </div>
                        <p className="zhb-topbar__subtitle">Settings &amp; Property Configuration</p>
                    </div>
                </div>

                <div className="zhb-topbar__search" ref={searchRef}>
                    <span className="zhb-topbar__search-icon">{Icons.search}</span>
                    <input
                        type="search"
                        className="zhb-topbar__search-input"
                        placeholder="Search settings (e.g. PayPal, tax, slug, nights)…"
                        value={query}
                        onFocus={() => setSearchOpen(true)}
                        onChange={(e) => {
                            setQuery(e.target.value);
                            setSearchOpen(true);
                        }}
                    />
                    {query && (
                        <button
                            type="button"
                            className="zhb-topbar__search-clear"
                            aria-label="Clear search"
                            onClick={() => setQuery('')}
                        >
                            ×
                        </button>
                    )}

                    {searchOpen && trimmed && (
                        <div className="zhb-search-popover">
                            {matches.length === 0 ? (
                                <div className="zhb-search-popover__empty">
                                    No settings matched &ldquo;{query}&rdquo;
                                </div>
                            ) : (
                                matches.map((item) => (
                                    <button
                                        key={`${item.tab}-${item.id}`}
                                        type="button"
                                        className="zhb-search-popover__item"
                                        onClick={() => jumpToSetting(item)}
                                    >
                                        <div>
                                            <strong>{item.label}</strong>
                                            <small>{item.tabLabel}</small>
                                        </div>
                                        <span className="zhb-search-popover__badge">Jump</span>
                                    </button>
                                ))
                            )}
                        </div>
                    )}
                </div>

                <div className="zhb-topbar__actions">
                    {dirty && status !== 'saving' && (
                        <span className="zhb-status-pill zhb-status-pill--dirty">Unsaved</span>
                    )}
                    {status === 'saving' && (
                        <span className="zhb-status-pill zhb-status-pill--saving">
                            {(i18n && i18n.saving) || 'Saving…'}
                        </span>
                    )}
                    {status === 'saved' && (
                        <span className="zhb-status-pill zhb-status-pill--saved">
                            {(i18n && i18n.saved) || '✓ Saved'}
                        </span>
                    )}
                    {status === 'error' && (
                        <span className="zhb-status-pill zhb-status-pill--error">
                            {(i18n && i18n.error) || 'Save failed'}
                        </span>
                    )}

                    <button
                        type="button"
                        className="zhb-btn zhb-btn--outline"
                        onClick={resetAll}
                        disabled={status === 'saving'}
                    >
                        Reset to Default
                    </button>
                    <button
                        type="button"
                        className="zhb-btn zhb-btn--primary"
                        onClick={save}
                        disabled={status === 'saving'}
                    >
                        Save Changes
                    </button>
                </div>
            </header>

            <div className="zhb-container">
                <TabNav groups={NAV_GROUPS} active={tab} onChange={selectTab} />

                <main className="zhb-content">
                    {tab === 'general' && (
                        <GeneralTab values={values} set={set} highlighted={highlighted} />
                    )}
                    {tab === 'search' && (
                        <SearchGuestTab values={values} set={set} highlighted={highlighted} />
                    )}
                    {tab === 'booking' && (
                        <BookingTab
                            values={values}
                            set={set}
                            adminEmail={adminEmail}
                            sortCodeLabel={sortCodeLabel}
                            env={env}
                            highlighted={highlighted}
                        />
                    )}
                    {tab === 'booking-rules' && (
                        <BookingRulesTab
                            values={values}
                            set={set}
                            accommodations={accommodations}
                            highlighted={highlighted}
                        />
                    )}
                    {tab === 'pages' && (
                        <PagesTab
                            values={values}
                            set={set}
                            pages={pages}
                            highlighted={highlighted}
                        />
                    )}
                    {tab === 'accommodations' && (
                        <AccommodationsTab values={values} set={set} highlighted={highlighted} />
                    )}
                    {tab === 'design' && (
                        <DesignTab values={values} set={set} highlighted={highlighted} />
                    )}
                    {tab === 'strings' && (
                        <StringsTab values={values} set={set} highlighted={highlighted} />
                    )}
                    {tab === 'usage' && <UsageTab />}
                </main>
            </div>
        </div>
    );
}
