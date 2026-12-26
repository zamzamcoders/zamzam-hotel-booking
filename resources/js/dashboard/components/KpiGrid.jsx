function formatMoney(amount, currency) {
    const sym = (currency && currency.symbol) || '$';
    const pos = (currency && currency.position) || 'left';
    const num = Number(amount || 0);
    const formatted = Number.isInteger(num)
        ? num.toLocaleString()
        : num.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    return pos === 'right' ? `${formatted}${sym}` : `${sym}${formatted}`;
}

export default function KpiGrid({ kpis, currency }) {
    const d = kpis || {};
    const taken = d.bookingsTaken || { value: 0, deltaPct: null };
    const arriving = d.arrivingToday || { value: 0, guests: 0, unsettled: 0 };
    const departing = d.departingToday || { value: 0, collect: 0 };
    const inHouse = d.inHouse || { value: 0 };
    const awaiting = d.awaitingConfirmation || { value: 0, expiringHolds: 0 };
    const ahead = d.confirmedAhead || { value: 0 };
    const revenue = d.roomRevenue || { value: 0, adr: 0, revpar: 0 };
    const occ = d.occupancy || { value: 0, bookedNights: 0, totalRoomNights: 0, hasCalendar: false };

    const takenSub = taken.deltaPct === null
        ? 'no earlier period to compare'
        : `${taken.deltaPct >= 0 ? '+' : ''}${taken.deltaPct}% vs earlier period`;

    const arrivingSub = arriving.unsettled > 0
        ? `${formatMoney(arriving.unsettled, currency)} unsettled`
        : 'all settled';

    const departingSub = departing.collect > 0
        ? `${formatMoney(departing.collect, currency)} left to collect`
        : 'nothing left to collect';

    const awaitingSub = awaiting.expiringHolds > 0
        ? `${awaiting.expiringHolds} hold running out`
        : 'no hold is running out';

    const revSub = `ADR ${formatMoney(revenue.adr, currency)} · RevPAR ${formatMoney(revenue.revpar, currency)}`;

    const occSub = !occ.hasCalendar
        ? 'no calendar rows for this range'
        : `${occ.bookedNights} of ${occ.totalRoomNights} room-nights`;

    return (
        <section className="zamhb-kpi-grid">
            <div className="zamhb-kpi-card">
                <div className="zamhb-kpi-card__label">BOOKINGS TAKEN</div>
                <div className="zamhb-kpi-card__value">{taken.value}</div>
                <div className="zamhb-kpi-card__sub">{takenSub}</div>
            </div>

            <div className="zamhb-kpi-card">
                <div className="zamhb-kpi-card__label">ARRIVING TODAY</div>
                <div className="zamhb-kpi-card__value">
                    {arriving.value}
                    <span className="zamhb-kpi-card__inline">guests: {arriving.guests}</span>
                </div>
                <div className="zamhb-kpi-card__sub">{arrivingSub}</div>
            </div>

            <div className="zamhb-kpi-card">
                <div className="zamhb-kpi-card__label">DEPARTING TODAY</div>
                <div className="zamhb-kpi-card__value">{departing.value}</div>
                <div className="zamhb-kpi-card__sub">{departingSub}</div>
            </div>

            <div className="zamhb-kpi-card">
                <div className="zamhb-kpi-card__label">IN HOUSE</div>
                <div className="zamhb-kpi-card__value">{inHouse.value}</div>
                <div className="zamhb-kpi-card__sub">staying tonight</div>
            </div>

            <div className="zamhb-kpi-card">
                <div className="zamhb-kpi-card__label">AWAITING CONFIRMATION</div>
                <div className="zamhb-kpi-card__value">{awaiting.value}</div>
                <div className="zamhb-kpi-card__sub">{awaitingSub}</div>
            </div>

            <div className="zamhb-kpi-card">
                <div className="zamhb-kpi-card__label">CONFIRMED AHEAD</div>
                <div className="zamhb-kpi-card__value">{ahead.value}</div>
                <div className="zamhb-kpi-card__sub">arriving in the next 30 days</div>
            </div>

            <div className="zamhb-kpi-card">
                <div className="zamhb-kpi-card__label">ROOM REVENUE</div>
                <div className="zamhb-kpi-card__value">{formatMoney(revenue.value, currency)}</div>
                <div className="zamhb-kpi-card__sub">{revSub}</div>
            </div>

            <div className="zamhb-kpi-card zamhb-kpi-card--warm">
                <div className="zamhb-kpi-card__label">OCCUPANCY</div>
                <div className="zamhb-kpi-card__value">
                    {occ.value}
                    <span className="zamhb-kpi-card__unit">%</span>
                </div>
                <div className="zamhb-kpi-card__sub">{occSub}</div>
            </div>
        </section>
    );
}
