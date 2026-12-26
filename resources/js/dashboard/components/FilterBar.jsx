import { useState, useRef, useEffect } from '@wordpress/element';

const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

function formatDisplayDate(iso) {
    if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return iso || '';
    const [y, m, d] = iso.split('-');
    return `${d} ${MONTHS[parseInt(m, 10) - 1] || m} ${y}`;
}

export default function FilterBar({ filters, rooms, today, busy, onChange }) {
    const [open, setOpen] = useState(false);
    const [draftStart, setDraftStart] = useState(filters.startDate);
    const [draftEnd, setDraftEnd] = useState(filters.endDate);
    const popRef = useRef(null);

    useEffect(() => {
        setDraftStart(filters.startDate);
        setDraftEnd(filters.endDate);
    }, [filters.startDate, filters.endDate]);

    useEffect(() => {
        if (!open) return;
        const onDocClick = (e) => {
            if (popRef.current && !popRef.current.contains(e.target)) {
                setOpen(false);
            }
        };
        document.addEventListener('mousedown', onDocClick);
        return () => document.removeEventListener('mousedown', onDocClick);
    }, [open]);

    const applyRange = (e) => {
        e.preventDefault();
        setOpen(false);
        if (draftStart && draftEnd) {
            const end = draftEnd < draftStart ? draftStart : draftEnd;
            onChange({ ...filters, startDate: draftStart, endDate: end });
        }
    };

    const setThisMonth = () => {
        const ref = today && /^\d{4}-\d{2}-\d{2}$/.test(today) ? today : new Date().toISOString().slice(0, 10);
        const [y, m] = ref.split('-').map(Number);
        const lastDay = new Date(y, m, 0).getDate();
        const startDate = `${y}-${String(m).padStart(2, '0')}-01`;
        const endDate = `${y}-${String(m).padStart(2, '0')}-${String(lastDay).padStart(2, '0')}`;
        setOpen(false);
        onChange({ ...filters, startDate, endDate });
    };

    return (
        <div className="zamhb-filter-bar">
            <div className="zamhb-date-wrap" ref={popRef}>
                <button
                    type="button"
                    className="zamhb-control zamhb-date-btn"
                    onClick={() => setOpen((v) => !v)}
                    disabled={busy}
                >
                    <span>{formatDisplayDate(filters.startDate)}</span>
                    <span className="zamhb-date-arrow">→</span>
                    <span>{formatDisplayDate(filters.endDate)}</span>
                    <svg className="zamhb-cal-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" strokeWidth="1.5">
                        <rect x="3" y="4" width="14" height="13" rx="2" />
                        <path d="M3 8h14M7 2v4M13 2v4" strokeLinecap="round" />
                    </svg>
                </button>
                {open && (
                    <form className="zamhb-date-popover" onSubmit={applyRange}>
                        <div className="zamhb-date-popover__row">
                            <label>
                                <span>From</span>
                                <input
                                    type="date"
                                    value={draftStart}
                                    onChange={(e) => setDraftStart(e.target.value)}
                                    required
                                />
                            </label>
                            <label>
                                <span>To</span>
                                <input
                                    type="date"
                                    value={draftEnd}
                                    min={draftStart}
                                    onChange={(e) => setDraftEnd(e.target.value)}
                                    required
                                />
                            </label>
                        </div>
                        <div className="zamhb-date-popover__actions">
                            <button type="button" className="zamhb-btn-sm zamhb-btn-sm--ghost" onClick={() => setOpen(false)}>
                                Cancel
                            </button>
                            <button type="submit" className="zamhb-btn-sm zamhb-btn-sm--primary">
                                Apply
                            </button>
                        </div>
                    </form>
                )}
            </div>

            <div className="zamhb-select-wrap">
                <select
                    className="zamhb-control zamhb-room-select"
                    value={filters.roomId}
                    disabled={busy}
                    onChange={(e) => onChange({ ...filters, roomId: e.target.value })}
                    aria-label="Filter by room"
                >
                    <option value="all">All rooms</option>
                    {(rooms || []).map((r) => (
                        <option key={r.id} value={String(r.id)}>
                            {r.title}
                        </option>
                    ))}
                </select>
                <svg className="zamhb-chevron-icon" viewBox="0 0 20 20" fill="none" stroke="currentColor" strokeWidth="1.6">
                    <path d="M6 8l4 4 4-4" strokeLinecap="round" strokeLinejoin="round" />
                </svg>
            </div>

            <button
                type="button"
                className="zamhb-control zamhb-preset-btn"
                onClick={setThisMonth}
                disabled={busy}
            >
                This month
            </button>
        </div>
    );
}
