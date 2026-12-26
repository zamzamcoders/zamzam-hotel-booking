export function Toggle({ checked, onChange }) {
    return (
        <label className="zhb-switch">
            <input type="checkbox" checked={!!checked} onChange={onChange} />
            <span className="zhb-switch__track">
                <span className="zhb-switch__thumb" />
            </span>
        </label>
    );
}

export function CheckboxGroup({ options, value = [], onChange, align = 'right' }) {
    const selected = Array.isArray(value) ? value : [];
    const toggle = (key) => {
        if (selected.includes(key)) {
            onChange(selected.filter((item) => item !== key));
        } else {
            onChange([...selected, key]);
        }
    };
    return (
        <div className={`zhb-chips ${align === 'left' ? 'zhb-chips--left' : ''}`}>
            {options.map((opt) => {
                const isSelected = selected.includes(opt.value);
                return (
                    <label
                        key={opt.value}
                        className={`zhb-chip${isSelected ? ' is-selected' : ''}`}
                    >
                        <input
                            type="checkbox"
                            checked={isSelected}
                            onChange={() => toggle(opt.value)}
                        />
                        <span>{opt.label}</span>
                    </label>
                );
            })}
        </div>
    );
}

export function SettingsCard({ title, description, action, padded = false, children }) {
    return (
        <section className="zhb-card">
            {(title || action) && (
                <header className="zhb-card__head">
                    <div>
                        {title && <h3 className="zhb-card__title">{title}</h3>}
                        {description && <p className="zhb-card__desc">{description}</p>}
                    </div>
                    {action && <div>{action}</div>}
                </header>
            )}
            <div className={`zhb-card__body${padded ? ' zhb-card__body--padded' : ''}`}>
                {children}
            </div>
        </section>
    );
}

export function PageBanner({ title, subtitle, action }) {
    return (
        <div className="zhb-page-banner">
            <div>
                <h2>{title}</h2>
                {subtitle && <p>{subtitle}</p>}
            </div>
            {action && <div>{action}</div>}
        </div>
    );
}

export default function SettingField({ id, highlighted, label, description, wide = false, children }) {
    return (
        <div
            data-setting-id={id || undefined}
            className={`zhb-row${highlighted && id && highlighted === id ? ' is-highlighted' : ''}`}
        >
            <div className="zhb-row__info">
                <label className="zhb-row__label">{label}</label>
                {description && <p className="zhb-row__desc">{description}</p>}
            </div>
            <div className={`zhb-row__control${wide ? ' zhb-row__control--wide' : ''}`}>
                {children}
            </div>
        </div>
    );
}
