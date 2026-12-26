import SettingField, { SettingsCard, PageBanner } from './SettingField';

const THEME_COLOR_FIELDS = [
    ['primary-color', 'Primary Brand Accent', '#ab8965'],
    ['secondary-color', 'Soft Surface Tint', '#fff5ed'],
    ['territory-color', 'Hover / Accent Dark', '#70533a'],
    ['success-color', 'Available / Success', '#1ec734'],
    ['danger-color', 'Alert / Unavailable', '#e41749'],
    ['dark-color', 'Heading Dark', '#181818'],
    ['text-color', 'Body Text', '#212529'],
    ['white-color', 'Contrast White', '#ffffff'],
    ['border-color', 'Card & Input Border', '#ab8965'],
];

const CALENDAR_COLOR_FIELDS = [
    ['booked-bg-color', 'Booked Fill', '#bebcbb'],
    ['booked-color', 'Booked Text', '#181818'],
    ['active-bg-color', 'Selected Date Fill', '#ab8965'],
    ['active-color', 'Selected Date Text', '#ffffff'],
    ['inrange-bg-color', 'Stay Range Fill', '#181818'],
    ['inrange-color', 'Stay Range Text', '#ffffff'],
    ['reserved-bg-color', 'Reserved Hold Fill', '#70533a'],
    ['reserved-color', 'Reserved Hold Text', '#ffffff'],
];

function ColorTiles({ id, fields, groupValue, onChange }) {
    return (
        <div className="zhb-color-grid" data-setting-id={id}>
            {fields.map(([key, label, def]) => {
                const val = groupValue?.[key] || def;
                return (
                    <label key={key} className="zhb-color-tile">
                        <span className="zhb-color-tile__name">{label}</span>
                        <div className="zhb-color-tile__row">
                            <input
                                type="color"
                                className="zhb-color-picker"
                                value={val}
                                onChange={(e) => onChange(key, e.target.value)}
                            />
                            <input
                                type="text"
                                className="zhb-input zhb-input--hex"
                                value={val}
                                onChange={(e) => onChange(key, e.target.value)}
                            />
                        </div>
                    </label>
                );
            })}
        </div>
    );
}

export default function DesignTab({ values, set, highlighted }) {
    const v = (k, def) => (values[k] !== undefined ? values[k] : def);
    const themeColors = v('theme-colors', {});
    const calColors = v('calendar-colors', {});
    const pageSpacing = v('page-spacing', { top: '', bottom: '', unit: 'px' });
    const containerSize = v('page-container-size', { width: '', unit: 'px' });

    const resetColors = (key, fields) => {
        const defs = {};
        fields.forEach(([k, , def]) => {
            defs[k] = def;
        });
        set(key, defs);
    };

    return (
        <>
            <PageBanner
                title="Theme & Colors"
                subtitle="Tailor front-end colors, availability calendar states, and page container dimensions to match your site."
            />

            <SettingsCard
                title="Brand Color Palette"
                description="Applied via CSS variables across room cards, buttons, and checkout components."
                action={
                    <button
                        type="button"
                        className="zhb-btn-link"
                        onClick={() => resetColors('theme-colors', THEME_COLOR_FIELDS)}
                    >
                        Restore Defaults
                    </button>
                }
            >
                <ColorTiles
                    id="theme-colors"
                    fields={THEME_COLOR_FIELDS}
                    groupValue={themeColors}
                    onChange={(k, val) => set('theme-colors', { ...themeColors, [k]: val })}
                />
            </SettingsCard>

            <SettingsCard
                title="Availability Calendar States"
                description="Highlight colors for booked, selected, in-range, and temporarily held dates."
                action={
                    <button
                        type="button"
                        className="zhb-btn-link"
                        onClick={() => resetColors('calendar-colors', CALENDAR_COLOR_FIELDS)}
                    >
                        Restore Defaults
                    </button>
                }
            >
                <ColorTiles
                    id="calendar-colors"
                    fields={CALENDAR_COLOR_FIELDS}
                    groupValue={calColors}
                    onChange={(k, val) => set('calendar-colors', { ...calColors, [k]: val })}
                />
            </SettingsCard>

            <SettingsCard
                title="Container & Vertical Spacing"
                description="Adjust padding and max-width for plugin archive and room detail wrappers."
            >
                <SettingField
                    id="page-spacing"
                    highlighted={highlighted}
                    label="Wrapper Top & Bottom Padding (px)"
                    description="Leave empty to inherit spacing directly from your active WordPress theme."
                >
                    <div className="zhb-inline-pair">
                        <input
                            type="number"
                            min="0"
                            className="zhb-input zhb-input--sm"
                            placeholder="Top"
                            value={pageSpacing.top ?? ''}
                            onChange={(e) =>
                                set('page-spacing', { ...pageSpacing, top: e.target.value, unit: 'px' })
                            }
                        />
                        <input
                            type="number"
                            min="0"
                            className="zhb-input zhb-input--sm"
                            placeholder="Bottom"
                            value={pageSpacing.bottom ?? ''}
                            onChange={(e) =>
                                set('page-spacing', { ...pageSpacing, bottom: e.target.value, unit: 'px' })
                            }
                        />
                    </div>
                </SettingField>

                <SettingField
                    id="page-container-size"
                    highlighted={highlighted}
                    label="Container Max Width (px)"
                    description="Maximum pixel width of `.zamhb-container` blocks (e.g. 1200)."
                >
                    <div className="zhb-inline-pair">
                        <input
                            type="number"
                            min="0"
                            className="zhb-input zhb-input--sm"
                            placeholder="Theme"
                            value={containerSize.width ?? ''}
                            onChange={(e) =>
                                set('page-container-size', {
                                    ...containerSize,
                                    width: e.target.value,
                                    unit: 'px',
                                })
                            }
                        />
                        <span>px</span>
                    </div>
                </SettingField>
            </SettingsCard>
        </>
    );
}
