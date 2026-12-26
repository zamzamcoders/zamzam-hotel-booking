const STATUS_CLASS = {
    completed: 'green',
    processing: 'blue',
    pending: 'amber',
    cancelled: 'red',
    refunded: 'red',
    failed: 'red',
    'on-hold': 'purple',
    'deposit-payment': 'teal',
};

function fmtMoney(sym, pos, val) {
    const v = Number(val || 0).toFixed(2);
    return pos === 'right' ? `${v}${sym}` : `${sym}${v}`;
}

export default function RecentBookings({ bookings, currency }) {
    const list = bookings || [];
    const sym = (currency && currency.symbol) || '$';
    const pos = (currency && currency.position) || 'left';

    return (
        <section className="zamhb-panel zamhb-recent-panel">
            <div className="zamhb-panel__head zamhb-panel__head--inline">
                <h2>Recent bookings</h2>
                <span className="zamhb-panel__sub">Click a row to open the booking.</span>
            </div>

            {list.length === 0 ? (
                <div className="zamhb-empty-state">No bookings yet.</div>
            ) : (
                <div className="zamhb-table-wrap">
                    <table className="zamhb-table">
                        <thead>
                            <tr>
                                <th>Guest</th>
                                <th>Room</th>
                                <th>Dates</th>
                                <th>Guests</th>
                                <th className="zamhb-th-num">Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            {list.map((b) => (
                                <tr
                                    key={b.id}
                                    className="zamhb-clickable-row"
                                    onClick={() => {
                                        if (b.editLink) window.location.href = b.editLink;
                                    }}
                                >
                                    <td>
                                        <span className="zamhb-guest-name">{b.guest}</span>
                                        <span className="zamhb-booking-id">#{b.id}</span>
                                    </td>
                                    <td>{b.room || '—'}</td>
                                    <td className="zamhb-td-date">
                                        {b.checkIn || '—'} → {b.checkOut || '—'}
                                    </td>
                                    <td>{b.guests}</td>
                                    <td className="zamhb-td-num">{fmtMoney(sym, pos, b.total)}</td>
                                    <td>
                                        <span className={`zamhb-badge zamhb-badge--${STATUS_CLASS[b.status] || 'gray'}`}>
                                            {b.status}
                                        </span>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            )}
        </section>
    );
}
