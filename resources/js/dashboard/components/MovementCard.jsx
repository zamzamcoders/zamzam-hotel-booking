const STATUS_CLASS = {
    completed: 'green',
    processing: 'blue',
    pending: 'amber',
    'on-hold': 'purple',
    'deposit-payment': 'teal',
};

export default function MovementCard({ title, emptyText, items }) {
    const list = items || [];

    return (
        <section className="zamhb-panel zamhb-movement-panel">
            <div className="zamhb-panel__head zamhb-panel__head--split">
                <h2>{title}</h2>
                <span className="zamhb-count-pill">{list.length}</span>
            </div>

            {list.length === 0 ? (
                <div className="zamhb-empty-state">{emptyText}</div>
            ) : (
                <ul className="zamhb-movement-list">
                    {list.map((b) => (
                        <li key={b.id}>
                            <a href={b.editLink} className="zamhb-movement-item">
                                <div className="zamhb-movement-item__main">
                                    <span className="zamhb-movement-item__guest">{b.guest}</span>
                                    <span className="zamhb-movement-item__meta">
                                        {b.room || 'Room'} · {b.guests} {b.guests === 1 ? 'guest' : 'guests'}
                                    </span>
                                </div>
                                <span className={`zamhb-badge zamhb-badge--${STATUS_CLASS[b.status] || 'gray'}`}>
                                    {b.status}
                                </span>
                            </a>
                        </li>
                    ))}
                </ul>
            )}
        </section>
    );
}
