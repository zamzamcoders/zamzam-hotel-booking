import SettingField, { Toggle, SettingsCard, PageBanner } from './SettingField';

export default function GeneralTab({ values, set, highlighted }) {
    const v = (k, def) => (values[k] !== undefined ? values[k] : def);
    const tog = (k, def = true) => set(k, !v(k, def));

    return (
        <>
            <PageBanner
                title="Property & Display"
                subtitle="Control which informational modules appear on room pages, standard check-in hours, and currency formatting."
            />

            <SettingsCard
                title="Room Page Modules"
                description="Choose which interactive sections are visible to guests when viewing an accommodation."
            >
                <SettingField
                    id="availability-calendar"
                    highlighted={highlighted}
                    label="Live Availability Calendar"
                    description="Embed a monthly availability calendar on each room details page."
                >
                    <Toggle
                        checked={v('availability-calendar', true)}
                        onChange={() => tog('availability-calendar', true)}
                    />
                </SettingField>

                <SettingField
                    id="day-wise-pricing"
                    highlighted={highlighted}
                    label="Nightly Rate Breakdown"
                    description="Display a day-by-day pricing table showing seasonal or weekend rate variations."
                >
                    <Toggle
                        checked={v('day-wise-pricing', true)}
                        onChange={() => tog('day-wise-pricing', true)}
                    />
                </SettingField>

                <SettingField
                    id="accomodation-gallery"
                    highlighted={highlighted}
                    label="Room Photo Gallery"
                    description="Show the image carousel and photo gallery on single room pages."
                >
                    <Toggle
                        checked={v('accomodation-gallery', true)}
                        onChange={() => tog('accomodation-gallery', true)}
                    />
                </SettingField>

                <SettingField
                    id="extra-services-switcher"
                    highlighted={highlighted}
                    label="Optional Add-on Services"
                    description="Allow guests to include paid extras (airport pickup, breakfast, spa) during booking."
                >
                    <Toggle
                        checked={v('extra-services-switcher', true)}
                        onChange={() => tog('extra-services-switcher', true)}
                    />
                </SettingField>
            </SettingsCard>

            <SettingsCard
                title="Check-in & Check-out Schedule"
                description="Inform guests about standard property arrival and departure hours."
            >
                <SettingField
                    id="check-in-out-time"
                    highlighted={highlighted}
                    label="Display Arrival & Departure Times"
                    description="Show the check-in and check-out schedule block on accommodation pages."
                >
                    <Toggle
                        checked={v('check-in-out-time', true)}
                        onChange={() => tog('check-in-out-time', true)}
                    />
                </SettingField>

                {v('check-in-out-time', true) && (
                    <>
                        <SettingField
                            id="check-in-time"
                            highlighted={highlighted}
                            label="Standard Check-in Time"
                            description="Earliest time guests can check into their room."
                        >
                            <input
                                type="time"
                                className="zhb-input zhb-input--md"
                                value={v('check-in-time', '')}
                                onChange={(e) => set('check-in-time', e.target.value)}
                            />
                        </SettingField>

                        <SettingField
                            id="check-out-time"
                            highlighted={highlighted}
                            label="Standard Check-out Time"
                            description="Latest time guests are expected to vacate the room."
                        >
                            <input
                                type="time"
                                className="zhb-input zhb-input--md"
                                value={v('check-out-time', '')}
                                onChange={(e) => set('check-out-time', e.target.value)}
                            />
                        </SettingField>
                    </>
                )}
            </SettingsCard>

            <SettingsCard
                title="Currency & Formatting"
                description="Override the currency symbol or use the symbol configured in WooCommerce / SureCart automatically."
            >
                <SettingField
                    id="currency_symbol"
                    highlighted={highlighted}
                    label="Custom Currency Symbol"
                    description="Enter a symbol (e.g. $, €, £, ৳) or leave blank to auto-detect from your active store."
                >
                    <input
                        className="zhb-input zhb-input--sm"
                        placeholder="Auto ($)"
                        value={v('currency_symbol', '')}
                        onChange={(e) => set('currency_symbol', e.target.value)}
                    />
                </SettingField>

                <SettingField
                    id="currency_position"
                    highlighted={highlighted}
                    label="Symbol Placement"
                    description="Choose whether the currency symbol precedes or follows the nightly price."
                >
                    <select
                        className="zhb-select"
                        value={v('currency_position', 'left')}
                        onChange={(e) => set('currency_position', e.target.value)}
                    >
                        <option value="left">Before price ($120)</option>
                        <option value="right">After price (120$)</option>
                    </select>
                </SettingField>
            </SettingsCard>
        </>
    );
}
