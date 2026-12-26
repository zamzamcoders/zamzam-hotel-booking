const LEGEND = [
    { key: 'open', label: 'Open' },
    { key: 'low-stock', label: 'Low stock' },
    { key: 'fully-booked', label: 'Fully booked' },
    { key: 'blocked', label: 'Blocked' },
    { key: 'stop-sell', label: 'Stop sell' },
    { key: 'no-calendar', label: 'No calendar' },
];

export default function Next14Nights({ nights }) {
    const list = nights || [];

    return (
        <section className="zamhb-panel zamhb-nights-panel">
            <div className="zamhb-panel__head zamhb-panel__head--inline">
                <h2>Next 14 nights</h2>
                <span className="zamhb-panel__sub">
                    Rooms left per night. The checkout night is never counted.
                </span>
            </div>

            <div className="zamhb-nights-grid">
                {list.map((n) => (
                    <div
                        key={n.date}
                        className={`zamhb-night-tile zamhb-night-tile--${n.status}`}
                        title={n.date}
                    >
                        <span className="zamhb-night-tile__dow">{n.dow}</span>
                        <span className="zamhb-night-tile__day">{n.day}</span>
                        <span className="zamhb-night-tile__left">
                            {n.left === null || n.left === undefined ? '–' : n.left}
                        </span>
                    </div>
                ))}
            </div>

            <div className="zamhb-nights-legend">
                {LEGEND.map((item) => (
                    <span key={item.key} className="zamhb-legend-item">
                        <span className={`zamhb-legend-swatch zamhb-legend-swatch--${item.key}`} />
                        <span>{item.label}</span>
                    </span>
                ))}
            </div>
        </section>
    );
}
