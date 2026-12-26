import { useState, useEffect, useCallback } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';
import FilterBar from './components/FilterBar';
import KpiGrid from './components/KpiGrid';
import Next14Nights from './components/Next14Nights';
import RecentBookings from './components/RecentBookings';
import MovementCard from './components/MovementCard';

const { restUrl, nonce, initial, i18n } = window.zamhbDashboard || {};
if (nonce) {
    apiFetch.use(apiFetch.createNonceMiddleware(nonce));
}

export default function App() {
    const [data, setData] = useState(initial || null);
    const [filters, setFilters] = useState(
        (initial && initial.filters) || {
            startDate: '',
            endDate: '',
            roomId: 'all',
        }
    );
    const [busy, setBusy] = useState(!initial);
    const [err, setErr] = useState(null);

    const fetchStats = useCallback(async (nextFilters) => {
        try {
            setBusy(true);
            const params = new URLSearchParams();
            if (nextFilters.startDate) params.set('start_date', nextFilters.startDate);
            if (nextFilters.endDate) params.set('end_date', nextFilters.endDate);
            if (nextFilters.roomId) params.set('room_id', nextFilters.roomId);

            const d = await apiFetch({
                url: `${restUrl}/dashboard/stats?${params.toString()}`,
            });
            setData(d);
            if (d && d.filters) {
                setFilters(d.filters);
            }
            setErr(null);
        } catch (e) {
            setErr((i18n && i18n.error) || 'Could not load data.');
        } finally {
            setBusy(false);
        }
    }, []);

    useEffect(() => {
        if (!initial) {
            fetchStats(filters);
        }
    }, []);

    const handleFilterChange = (nextFilters) => {
        setFilters(nextFilters);
        fetchStats(nextFilters);
    };

    if (busy && !data) {
        return (
            <div className="zamhb-dash-loading">
                <span className="zamhb-spinner" />
                <p>{(i18n && i18n.loading) || 'Loading…'}</p>
            </div>
        );
    }

    if (err && !data) {
        return <div className="zamhb-dash-error">{err}</div>;
    }

    return (
        <div className={`zamhb-dash${busy ? ' is-loading' : ''}`}>
            <FilterBar
                filters={filters}
                rooms={data && data.rooms}
                today={data && data.today}
                busy={busy}
                onChange={handleFilterChange}
            />

            <KpiGrid
                kpis={data && data.kpis}
                currency={data && data.currency}
            />

            <Next14Nights nights={data && data.next14Nights} />

            <div className="zamhb-bottom-grid">
                <div className="zamhb-bottom-left">
                    <RecentBookings
                        bookings={data && data.recentBookings}
                        currency={data && data.currency}
                    />
                </div>
                <div className="zamhb-bottom-right">
                    <MovementCard
                        title="Arrivals today"
                        emptyText="Nobody is checking in today."
                        items={data && data.arrivalsToday}
                    />
                    <MovementCard
                        title="Departures today"
                        emptyText="Nobody is checking out today."
                        items={data && data.departuresToday}
                    />
                </div>
            </div>
        </div>
    );
}
