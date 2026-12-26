export default function TabNav({ groups, active, onChange }) {
    return (
        <nav className="zhb-nav" aria-label="Settings navigation">
            {groups.map((group) => (
                <div key={group.heading}>
                    <div className="zhb-nav__group-label">{group.heading}</div>
                    {group.items.map((t) => (
                        <button
                            key={t.key}
                            type="button"
                            className={`zhb-nav__item${active === t.key ? ' is-active' : ''}`}
                            onClick={() => onChange(t.key)}
                        >
                            <span className="zhb-nav__icon" aria-hidden="true">
                                {t.icon}
                            </span>
                            <span>{t.label}</span>
                        </button>
                    ))}
                </div>
            ))}
        </nav>
    );
}
