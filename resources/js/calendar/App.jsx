import { useState, useCallback, useMemo } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

const { restUrl, nonce, initial } = window.zamhbCalendar || {};
if (nonce) {
    apiFetch.use(apiFetch.createNonceMiddleware(nonce));
}

const DOW = ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'];
const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

function formatFullDate(iso) {
    if (!iso || !/^\d{4}-\d{2}-\d{2}$/.test(iso)) return iso || '';
    const [y, m, d] = iso.split('-');
    return `${parseInt(d, 10)} ${MONTHS[parseInt(m, 10) - 1] || m} ${y}`;
}

function shiftMonth(monthStr, delta) {
    const [y, m] = monthStr.split('-').map(Number);
    const dt = new Date(Date.UTC(y, m - 1 + delta, 1));
    return `${dt.getUTCFullYear()}-${String(dt.getUTCMonth() + 1).padStart(2, '0')}`;
}

export default function App() {
    const [data, setData] = useState(initial || null);
    const [month, setMonth] = useState((initial && initial.month) || '');
    const [roomId, setRoomId] = useState((initial && initial.roomId) || 'all');
    const [statusFilter, setStatusFilter] = useState((initial && initial.status) || 'all');
    const [selectedDate, setSelectedDate] = useState((initial && initial.today) || '');
    const [activeTab, setActiveTab] = useState('arrivals');
    const [busy, setBusy] = useState(false);

    const loadMonth = useCallback(async (nextMonth, nextRoomId, nextStatus, nextSelectedDate) => {
        try {
            setBusy(true);
            const params = new URLSearchParams();
            if (nextMonth) params.set('month', nextMonth);
            if (nextRoomId) params.set('room_id', nextRoomId);
            if (nextStatus) params.set('status', nextStatus);

            const res = await apiFetch({
                url: `${restUrl}/calendar/month?${params.toString()}`,
            });
            setData(res);
            setMonth(res.month);
            setRoomId(res.roomId);
            setStatusFilter(res.status || 'all');
            if (nextSelectedDate) {
                setSelectedDate(nextSelectedDate);
            } else if (res.days && res.days.length) {
                const hasToday = res.days.some((d) => d.date === res.today);
                setSelectedDate(hasToday ? res.today : res.days[0].date);
            }
        } finally {
            setBusy(false);
        }
    }, []);

    const days = (data && data.days) || [];
    const firstDow = (data && data.firstDow) || 0;
    const blanks = Array.from({ length: firstDow }, (_, i) => i);

    const selectedDayObj = useMemo(() => {
        return days.find((d) => d.date === selectedDate) || days[0] || null;
    }, [days, selectedDate]);

    const handleToday = () => {
        const todayMonth = (data && data.today) ? data.today.slice(0, 7) : month;
        loadMonth(todayMonth, roomId, statusFilter, data && data.today);
    };

    const handleResetFilters = () => {
        const todayMonth = (data && data.today) ? data.today.slice(0, 7) : month;
        loadMonth(todayMonth, 'all', 'all', data && data.today);
    };

    const hasActiveFilters = roomId !== 'all' || statusFilter !== 'all';

    const tabItems = selectedDayObj
        ? activeTab === 'arrivals'
            ? selectedDayObj.arrivals
            : activeTab === 'departures'
            ? selectedDayObj.departures
            : selectedDayObj.inHouse
        : [];

    const dateStatusText = !selectedDayObj
        ? ''
        : selectedDayObj.status === 'no-calendar'
        ? 'No calendar for this date'
        : `${selectedDayObj.left} of ${selectedDayObj.units} rooms free`;

    return (
        <div className={`zamhb-cal-wrap${busy ? ' is-loading' : ''}`}>
            {/* Top Bar */}
            <div className="zamhb-cal-topbar">
                <div className="zamhb-cal-nav">
                    <button
                        type="button"
                        className="zamhb-cal-btn zamhb-cal-btn--icon"
                        onClick={() => loadMonth(shiftMonth(month, -1), roomId, statusFilter)}
                        disabled={busy}
                        aria-label="Previous month"
                    >
                        ‹
                    </button>
                    <h1 className="zamhb-cal-month-title">{(data && data.monthLabel) || month}</h1>
                    <button
                        type="button"
                        className="zamhb-cal-btn zamhb-cal-btn--icon"
                        onClick={() => loadMonth(shiftMonth(month, 1), roomId, statusFilter)}
                        disabled={busy}
                        aria-label="Next month"
                    >
                        ›
                    </button>
                    <button
                        type="button"
                        className="zamhb-cal-btn"
                        onClick={handleToday}
                        disabled={busy}
                    >
                        Today
                    </button>
                    <input
                        type="month"
                        className="zamhb-cal-month-input"
                        value={month}
                        disabled={busy}
                        onChange={(e) => e.target.value && loadMonth(e.target.value, roomId, statusFilter)}
                        aria-label="Jump to month"
                        title="Jump to month"
                    />
                </div>

                <div className="zamhb-cal-filters">
                    <div className="zamhb-cal-select-wrap">
                        <select
                            className="zamhb-cal-select"
                            value={statusFilter}
                            disabled={busy}
                            onChange={(e) => loadMonth(month, roomId, e.target.value, selectedDate)}
                            aria-label="Filter by status"
                        >
                            <option value="all">All Statuses</option>
                            <option value="completed">Confirmed (Completed)</option>
                            <option value="processing">Processing</option>
                            <option value="pending">Pending</option>
                            <option value="deposit-payment">Deposit Payment</option>
                            <option value="on-hold">On Hold</option>
                            <option value="blocked">Blocked</option>
                        </select>
                        <svg className="zamhb-cal-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor" strokeWidth="1.6">
                            <path d="M6 8l4 4 4-4" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                    </div>

                    <div className="zamhb-cal-select-wrap">
                        <select
                            className="zamhb-cal-select"
                            value={roomId}
                            disabled={busy}
                            onChange={(e) => loadMonth(month, e.target.value, statusFilter, selectedDate)}
                            aria-label="Filter by room"
                        >
                            <option value="all">All rooms</option>
                            {((data && data.rooms) || []).map((r) => (
                                <option key={r.id} value={String(r.id)}>
                                    {r.title}
                                </option>
                            ))}
                        </select>
                        <svg className="zamhb-cal-chevron" viewBox="0 0 20 20" fill="none" stroke="currentColor" strokeWidth="1.6">
                            <path d="M6 8l4 4 4-4" strokeLinecap="round" strokeLinejoin="round" />
                        </svg>
                    </div>

                    {hasActiveFilters && (
                        <button
                            type="button"
                            className="zamhb-cal-btn zamhb-cal-btn--reset"
                            onClick={handleResetFilters}
                            disabled={busy}
                        >
                            Reset
                        </button>
                    )}
                </div>
            </div>

            {/* Info Notice */}
            <div className="zamhb-cal-notice">
                Occupancy is read from the room calendar, so it always matches the Availability grid. Filtering changes what you see, never a booking.
            </div>

            {/* Main 2-Column Layout */}
            <div className="zamhb-cal-main">
                <div className="zamhb-cal-left">
                    <div className="zamhb-cal-dow-row">
                        {DOW.map((d) => (
                            <div key={d} className="zamhb-cal-dow">
                                {d}
                            </div>
                        ))}
                    </div>

                    <div className="zamhb-cal-grid">
                        {blanks.map((b) => (
                            <div key={`blank-${b}`} className="zamhb-cal-blank" />
                        ))}
                        {days.map((d) => {
                            const isSelected = selectedDayObj && selectedDayObj.date === d.date;
                            const isToday = data && data.today === d.date;
                            return (
                                <button
                                    key={d.date}
                                    type="button"
                                    onClick={() => setSelectedDate(d.date)}
                                    className={[
                                        'zamhb-cal-cell',
                                        `zamhb-cal-cell--${d.status}`,
                                        isSelected ? 'is-selected' : '',
                                        isToday ? 'is-today' : '',
                                    ]
                                        .filter(Boolean)
                                        .join(' ')}
                                >
                                    <div className="zamhb-cal-cell__top">
                                        <span className="zamhb-cal-cell__num">{d.day}</span>
                                        {(d.arrivals.length > 0 || d.departures.length > 0) && (
                                            <span className="zamhb-cal-cell__mov">
                                                {d.arrivals.length > 0 && `↓${d.arrivals.length}`}
                                                {d.arrivals.length > 0 && d.departures.length > 0 && ' '}
                                                {d.departures.length > 0 && `↑${d.departures.length}`}
                                            </span>
                                        )}
                                    </div>
                                    <div className="zamhb-cal-cell__body">
                                        {d.status === 'no-calendar' ? (
                                            <span className="zamhb-cal-cell__muted">no calendar</span>
                                        ) : d.status === 'full' ? (
                                            <span className="zamhb-cal-cell__full">Full (0/{d.units})</span>
                                        ) : (
                                            <span className="zamhb-cal-cell__avail">
                                                {d.left}/{d.units} left
                                            </span>
                                        )}
                                    </div>
                                </button>
                            );
                        })}
                    </div>

                    {/* Legend */}
                    <div className="zamhb-cal-legend">
                        <span className="zamhb-cal-legend-item">
                            <span className="zamhb-cal-swatch zamhb-cal-swatch--full" /> Full
                        </span>
                        <span className="zamhb-cal-legend-item">
                            <span className="zamhb-cal-swatch zamhb-cal-swatch--stop-sell" /> Stop sell
                        </span>
                        <span className="zamhb-cal-legend-item">
                            <span className="zamhb-cal-swatch zamhb-cal-swatch--no-calendar" /> No calendar
                        </span>
                        <span className="zamhb-cal-legend-text">↓ arrivals · ↑ departures</span>
                    </div>
                </div>

                {/* Right Day Drawer */}
                <aside className="zamhb-cal-drawer">
                    <div className="zamhb-cal-drawer__head">
                        <span className="zamhb-cal-drawer__date">
                            {selectedDayObj ? formatFullDate(selectedDayObj.date) : ''}
                        </span>
                        <span className="zamhb-cal-drawer__status">{dateStatusText}</span>
                    </div>

                    <div className="zamhb-cal-tabs">
                        <button
                            type="button"
                            className={`zamhb-cal-tab${activeTab === 'arrivals' ? ' is-active' : ''}`}
                            onClick={() => setActiveTab('arrivals')}
                        >
                            Arrivals ({selectedDayObj ? selectedDayObj.arrivals.length : 0})
                        </button>
                        <button
                            type="button"
                            className={`zamhb-cal-tab${activeTab === 'departures' ? ' is-active' : ''}`}
                            onClick={() => setActiveTab('departures')}
                        >
                            Departures ({selectedDayObj ? selectedDayObj.departures.length : 0})
                        </button>
                        <button
                            type="button"
                            className={`zamhb-cal-tab${activeTab === 'inhouse' ? ' is-active' : ''}`}
                            onClick={() => setActiveTab('inhouse')}
                        >
                            In-house ({selectedDayObj ? selectedDayObj.inHouse.length : 0})
                        </button>
                    </div>

                    <div className="zamhb-cal-drawer__body">
                        {tabItems.length === 0 ? (
                            <div className="zamhb-cal-nobody">
                                <svg className="zamhb-cal-inbox" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="1.4">
                                    <path d="M4 13V7a2 2 0 012-2h12a2 2 0 012 2v6M4 13l3.2 4.2A2 2 0 008.8 18h6.4a2 2 0 001.6-.8L20 13M4 13h4.5l1.2 2h4.6l1.2-2H20" strokeLinecap="round" strokeLinejoin="round" />
                                </svg>
                                <span>Nobody</span>
                            </div>
                        ) : (
                            <ul className="zamhb-cal-list">
                                {tabItems.map((b) => (
                                    <li key={b.id}>
                                        <a href={b.editLink} className="zamhb-cal-list-item">
                                            <div>
                                                <div className="zamhb-cal-list-guest">{b.guest}</div>
                                                <div className="zamhb-cal-list-meta">
                                                    {b.room} · {b.guests} {b.guests === 1 ? 'guest' : 'guests'}
                                                </div>
                                            </div>
                                            <span className="zamhb-cal-list-status">{b.status}</span>
                                        </a>
                                    </li>
                                ))}
                            </ul>
                        )}
                    </div>

                    <div className="zamhb-cal-drawer__note">
                        A guest leaving today is under Departures, not In-house — they do not occupy tonight.
                    </div>
                </aside>
            </div>
        </div>
    );
}
