import SettingField, { CheckboxGroup, SettingsCard, PageBanner } from './SettingField';

const WEEKDAYS = [
    { value: 'all', label: 'Any Weekday' },
    { value: 'monday', label: 'Monday' },
    { value: 'tuesday', label: 'Tuesday' },
    { value: 'wednesday', label: 'Wednesday' },
    { value: 'thursday', label: 'Thursday' },
    { value: 'friday', label: 'Friday' },
    { value: 'saturday', label: 'Saturday' },
    { value: 'sunday', label: 'Sunday' },
];

function RoomTargetPicker({ accommodations, selected = [], onChange, includeAll = true }) {
    const opts = includeAll
        ? [{ value: 'all', label: 'All Rooms' }, ...(accommodations || [])]
        : accommodations || [];

    const handleChange = (next) => {
        if (includeAll) {
            const hadAll = selected.includes('all');
            const hasAll = next.includes('all');
            if (!hadAll && hasAll) {
                onChange(['all']);
                return;
            }
            if (hadAll && next.length > 1) {
                onChange(next.filter((x) => x !== 'all'));
                return;
            }
        }
        onChange(next);
    };

    if (opts.length === 0) {
        return <span className="zhb-sub-label">No published rooms available yet.</span>;
    }

    return <CheckboxGroup options={opts} value={selected} onChange={handleChange} align="left" />;
}

export default function BookingRulesTab({ values, set, accommodations, highlighted }) {
    const v = (k, def) => (values[k] !== undefined ? values[k] : def);
    const minRules = Array.isArray(v('min_nights_rules', [])) ? v('min_nights_rules', []) : [];
    const maxRules = Array.isArray(v('max_nights_rules', [])) ? v('max_nights_rules', []) : [];
    const dayRules = Array.isArray(v('check_in_day_rules', [])) ? v('check_in_day_rules', []) : [];
    const holidays = Array.isArray(v('holidays', [])) ? v('holidays', []) : [];

    const updateList = (key, list, idx, patch) => {
        set(
            key,
            list.map((row, i) => (i === idx ? { ...row, ...patch } : row))
        );
    };

    const removeFromList = (key, list, idx) => {
        set(
            key,
            list.filter((_, i) => i !== idx)
        );
    };

    const handleDayChange = (idx, prevDays, nextDays) => {
        const hadAll = prevDays.includes('all');
        const hasAll = nextDays.includes('all');
        let cleaned = nextDays;
        if (!hadAll && hasAll) {
            cleaned = ['all'];
        } else if (hadAll && nextDays.length > 1) {
            cleaned = nextDays.filter((d) => d !== 'all');
        }
        updateList('check_in_day_rules', dayRules, idx, { check_in_day: cleaned });
    };

    return (
        <>
            <PageBanner
                title="Stay Rules & Blackout Dates"
                subtitle="Enforce length-of-stay limits, arrival weekdays, blackout closures, and advance booking notice."
            />

            <SettingsCard
                title="Minimum Stay Policies"
                description="Room-specific rules override property-wide defaults; the strictest rule applies when rules overlap."
                action={
                    <button
                        type="button"
                        className="zhb-btn zhb-btn--outline zhb-btn--sm"
                        onClick={() =>
                            set('min_nights_rules', [
                                ...minRules,
                                { min_nights: 2, accomodations: ['all'] },
                            ])
                        }
                    >
                        + Add Minimum Rule
                    </button>
                }
                padded
            >
                <div data-setting-id="min_nights_rules">
                    {minRules.length === 0 ? (
                        <div className="zhb-empty-box">
                            No minimum stay restrictions configured (guests may book 1+ nights).
                        </div>
                    ) : (
                        <div className="zhb-repeater-list">
                            {minRules.map((rule, idx) => (
                                <div key={idx} className="zhb-repeater-item">
                                    <div className="zhb-repeater-item__head">
                                        <strong>Minimum Stay Policy #{idx + 1}</strong>
                                        <button
                                            type="button"
                                            className="zhb-btn-link zhb-btn-link--danger"
                                            onClick={() => removeFromList('min_nights_rules', minRules, idx)}
                                        >
                                            Remove
                                        </button>
                                    </div>
                                    <div className="zhb-grid-2">
                                        <label className="zhb-field-col">
                                            <span>Required Minimum Nights</span>
                                            <input
                                                type="number"
                                                min="1"
                                                className="zhb-input zhb-input--sm"
                                                value={rule.min_nights || 1}
                                                onChange={(e) =>
                                                    updateList('min_nights_rules', minRules, idx, {
                                                        min_nights: Math.max(1, +e.target.value || 1),
                                                    })
                                                }
                                            />
                                        </label>
                                        <div className="zhb-field-col">
                                            <span>Applies To</span>
                                            <RoomTargetPicker
                                                accommodations={accommodations}
                                                selected={rule.accomodations || ['all']}
                                                onChange={(next) =>
                                                    updateList('min_nights_rules', minRules, idx, {
                                                        accomodations: next,
                                                    })
                                                }
                                            />
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </SettingsCard>

            <SettingsCard
                title="Maximum Stay Policies"
                description="Cap the longest single reservation allowed for specific rooms or the entire property."
                action={
                    <button
                        type="button"
                        className="zhb-btn zhb-btn--outline zhb-btn--sm"
                        onClick={() =>
                            set('max_nights_rules', [
                                ...maxRules,
                                { max_nights: 14, accomodations: ['all'] },
                            ])
                        }
                    >
                        + Add Maximum Rule
                    </button>
                }
                padded
            >
                <div data-setting-id="max_nights_rules">
                    {maxRules.length === 0 ? (
                        <div className="zhb-empty-box">No maximum stay cap set.</div>
                    ) : (
                        <div className="zhb-repeater-list">
                            {maxRules.map((rule, idx) => (
                                <div key={idx} className="zhb-repeater-item">
                                    <div className="zhb-repeater-item__head">
                                        <strong>Maximum Stay Policy #{idx + 1}</strong>
                                        <button
                                            type="button"
                                            className="zhb-btn-link zhb-btn-link--danger"
                                            onClick={() => removeFromList('max_nights_rules', maxRules, idx)}
                                        >
                                            Remove
                                        </button>
                                    </div>
                                    <div className="zhb-grid-2">
                                        <label className="zhb-field-col">
                                            <span>Maximum Nights Allowed</span>
                                            <input
                                                type="number"
                                                min="1"
                                                className="zhb-input zhb-input--sm"
                                                value={rule.max_nights || 1}
                                                onChange={(e) =>
                                                    updateList('max_nights_rules', maxRules, idx, {
                                                        max_nights: Math.max(1, +e.target.value || 1),
                                                    })
                                                }
                                            />
                                        </label>
                                        <div className="zhb-field-col">
                                            <span>Applies To</span>
                                            <RoomTargetPicker
                                                accommodations={accommodations}
                                                selected={rule.accomodations || ['all']}
                                                onChange={(next) =>
                                                    updateList('max_nights_rules', maxRules, idx, {
                                                        accomodations: next,
                                                    })
                                                }
                                            />
                                        </div>
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>
            </SettingsCard>

            <SettingsCard
                title="Allowed Check-in Weekdays"
                description="Restrict which days of the week a reservation can begin."
                action={
                    <button
                        type="button"
                        className="zhb-btn zhb-btn--outline zhb-btn--sm"
                        onClick={() =>
                            set('check_in_day_rules', [
                                ...dayRules,
                                { check_in_day: ['all'], accomodations: ['all'] },
                            ])
                        }
                    >
                        + Add Arrival Rule
                    </button>
                }
            >
                <div className="zhb-repeater-wrap" data-setting-id="check_in_day_rules">
                    {dayRules.length === 0 ? (
                        <div className="zhb-empty-box">Guests may currently check in on any weekday.</div>
                    ) : (
                        <div className="zhb-repeater-list">
                            {dayRules.map((rule, idx) => (
                                <div key={idx} className="zhb-repeater-item">
                                    <div className="zhb-repeater-item__head">
                                        <strong>Arrival Rule #{idx + 1}</strong>
                                        <button
                                            type="button"
                                            className="zhb-btn-link zhb-btn-link--danger"
                                            onClick={() => removeFromList('check_in_day_rules', dayRules, idx)}
                                        >
                                            Remove
                                        </button>
                                    </div>
                                    <div className="zhb-field-col" style={{ marginBottom: 12 }}>
                                        <span>Permitted Arrival Days</span>
                                        <CheckboxGroup
                                            options={WEEKDAYS}
                                            value={rule.check_in_day || ['all']}
                                            onChange={(next) =>
                                                handleDayChange(idx, rule.check_in_day || ['all'], next)
                                            }
                                            align="left"
                                        />
                                    </div>
                                    <div className="zhb-field-col">
                                        <span>Applies To</span>
                                        <RoomTargetPicker
                                            accommodations={accommodations}
                                            selected={rule.accomodations || ['all']}
                                            onChange={(next) =>
                                                updateList('check_in_day_rules', dayRules, idx, {
                                                    accomodations: next,
                                                })
                                            }
                                        />
                                    </div>
                                </div>
                            ))}
                        </div>
                    )}
                </div>

                <SettingField
                    id="string_check_in_day_error_msg"
                    highlighted={highlighted}
                    label="Disallowed Arrival Notice"
                    description="Message displayed when a guest selects a restricted arrival weekday; allowed days are appended automatically."
                >
                    <input
                        className="zhb-input"
                        value={v('string_check_in_day_error_msg', 'Check-in is only permitted on:')}
                        onChange={(e) => set('string_check_in_day_error_msg', e.target.value)}
                    />
                </SettingField>
            </SettingsCard>

            <SettingsCard
                title="Blackout Dates & Advance Notice"
                description="Block holidays, renovation windows, or require advance booking lead time."
                action={
                    <button
                        type="button"
                        className="zhb-btn zhb-btn--outline zhb-btn--sm"
                        onClick={() =>
                            set('holidays', [
                                ...holidays,
                                {
                                    'holiday-date': { from: '', to: '' },
                                    'holiday-title': '',
                                    'accomodation-ids': [],
                                },
                            ])
                        }
                    >
                        + Add Blackout Range
                    </button>
                }
            >
                <div className="zhb-repeater-wrap" data-setting-id="holidays">
                    {holidays.length === 0 ? (
                        <div className="zhb-empty-box">No blackout dates configured.</div>
                    ) : (
                        <div className="zhb-repeater-list">
                            {holidays.map((item, idx) => {
                                const range = item['holiday-date'] || { from: '', to: '' };
                                return (
                                    <div key={idx} className="zhb-repeater-item">
                                        <div className="zhb-repeater-item__head">
                                            <strong>{item['holiday-title'] || `Blackout Window #${idx + 1}`}</strong>
                                            <button
                                                type="button"
                                                className="zhb-btn-link zhb-btn-link--danger"
                                                onClick={() => removeFromList('holidays', holidays, idx)}
                                            >
                                                Remove
                                            </button>
                                        </div>
                                        <div className="zhb-grid-3">
                                            <label className="zhb-field-col">
                                                <span>Start Date</span>
                                                <input
                                                    type="date"
                                                    className="zhb-input"
                                                    value={range.from || ''}
                                                    onChange={(e) =>
                                                        updateList('holidays', holidays, idx, {
                                                            'holiday-date': {
                                                                from: e.target.value,
                                                                to: range.to || e.target.value,
                                                            },
                                                        })
                                                    }
                                                />
                                            </label>
                                            <label className="zhb-field-col">
                                                <span>End Date</span>
                                                <input
                                                    type="date"
                                                    className="zhb-input"
                                                    value={range.to || ''}
                                                    onChange={(e) =>
                                                        updateList('holidays', holidays, idx, {
                                                            'holiday-date': {
                                                                from: range.from || e.target.value,
                                                                to: e.target.value,
                                                            },
                                                        })
                                                    }
                                                />
                                            </label>
                                            <label className="zhb-field-col">
                                                <span>Internal Label / Reason</span>
                                                <input
                                                    className="zhb-input"
                                                    placeholder="e.g. Seasonal Maintenance"
                                                    value={item['holiday-title'] || ''}
                                                    onChange={(e) =>
                                                        updateList('holidays', holidays, idx, {
                                                            'holiday-title': e.target.value,
                                                        })
                                                    }
                                                />
                                            </label>
                                        </div>
                                        <div className="zhb-field-col" style={{ marginTop: 12 }}>
                                            <span>Limit to Specific Rooms (leave unchecked for all rooms)</span>
                                            <RoomTargetPicker
                                                includeAll={false}
                                                accommodations={accommodations}
                                                selected={item['accomodation-ids'] || []}
                                                onChange={(next) =>
                                                    updateList('holidays', holidays, idx, {
                                                        'accomodation-ids': next,
                                                    })
                                                }
                                            />
                                        </div>
                                    </div>
                                );
                            })}
                        </div>
                    )}
                </div>

                <SettingField
                    id="calendar_start_date_buffer"
                    highlighted={highlighted}
                    label="Advance Booking Lead Time (Days)"
                    description="Minimum days from today before a check-in date becomes selectable (0 allows same-day bookings)."
                >
                    <input
                        type="number"
                        min="0"
                        className="zhb-input zhb-input--sm"
                        value={v('calendar_start_date_buffer', 0)}
                        onChange={(e) =>
                            set('calendar_start_date_buffer', Math.max(0, +e.target.value || 0))
                        }
                    />
                </SettingField>
            </SettingsCard>
        </>
    );
}
