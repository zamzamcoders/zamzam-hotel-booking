import SettingField, { Toggle, CheckboxGroup, SettingsCard, PageBanner } from './SettingField';

const SEARCH_FIELD_OPTIONS = [
    { value: 'adults', label: 'Adults' },
    { value: 'childrens', label: 'Children' },
    { value: 'rooms', label: 'Rooms' },
];

const BOOKING_FIELD_OPTIONS = [
    { value: 'adults', label: 'Adults' },
    { value: 'childrens', label: 'Children' },
    { value: 'rooms', label: 'Rooms' },
    { value: 'extra_beds', label: 'Extra Beds' },
];

export default function SearchGuestTab({ values, set, highlighted }) {
    const v = (k, def) => (values[k] !== undefined ? values[k] : def);
    const tog = (k, def = true) => set(k, !v(k, def));

    return (
        <>
            <PageBanner
                title="Search & Guest Limits"
                subtitle="Configure the availability search bar, reservation form inputs, and occupancy bounds."
            />

            <SettingsCard
                title="Availability Search Bar"
                description="Control how guests filter rooms by dates, adults, children, and room count."
            >
                <SettingField
                    id="search-form-archive"
                    highlighted={highlighted}
                    label="Show Search Bar on Directory Page"
                    description="Display the date & guest filter bar above the room archive grid."
                >
                    <Toggle
                        checked={v('search-form-archive', true)}
                        onChange={() => tog('search-form-archive', true)}
                    />
                </SettingField>

                <SettingField
                    id="search-form-fields"
                    highlighted={highlighted}
                    label="Visible Search Filters"
                    description="Select which guest and unit selectors appear inside the search bar."
                    wide
                >
                    <CheckboxGroup
                        options={SEARCH_FIELD_OPTIONS}
                        value={v('search-form-fields', ['adults', 'childrens'])}
                        onChange={(next) => set('search-form-fields', next)}
                    />
                </SettingField>

                <SettingField
                    id="search-form-calendar-icon"
                    highlighted={highlighted}
                    label="Show Calendar Icon in Date Inputs"
                    description="Render a calendar icon inside the check-in and check-out search inputs."
                >
                    <Toggle
                        checked={v('search-form-calendar-icon', false)}
                        onChange={() => tog('search-form-calendar-icon', false)}
                    />
                </SettingField>

                <SettingField
                    id="min-adult-capacity"
                    highlighted={highlighted}
                    label="Adult Count Range (Search)"
                    description="Minimum and maximum adult selector bounds in the search widget."
                >
                    <div className="zhb-inline-pair">
                        <input
                            type="number"
                            className="zhb-input zhb-input--sm"
                            min="0"
                            aria-label="Minimum adults"
                            value={v('min-adult-capacity', 1)}
                            onChange={(e) => set('min-adult-capacity', +e.target.value)}
                        />
                        <span>to</span>
                        <input
                            type="number"
                            className="zhb-input zhb-input--sm"
                            min="1"
                            aria-label="Maximum adults"
                            value={v('adult-capacity', 10)}
                            onChange={(e) => set('adult-capacity', +e.target.value)}
                        />
                    </div>
                </SettingField>

                <SettingField
                    id="min-children-capacity"
                    highlighted={highlighted}
                    label="Children Count Range (Search)"
                    description="Minimum and maximum children selector bounds in the search widget."
                >
                    <div className="zhb-inline-pair">
                        <input
                            type="number"
                            className="zhb-input zhb-input--sm"
                            min="0"
                            aria-label="Minimum children"
                            value={v('min-children-capacity', 0)}
                            onChange={(e) => set('min-children-capacity', +e.target.value)}
                        />
                        <span>to</span>
                        <input
                            type="number"
                            className="zhb-input zhb-input--sm"
                            min="0"
                            aria-label="Maximum children"
                            value={v('children-capacity', 10)}
                            onChange={(e) => set('children-capacity', +e.target.value)}
                        />
                    </div>
                </SettingField>
            </SettingsCard>

            <SettingsCard
                title="Room Reservation Form"
                description="Fine-tune reservation submission behavior and guest input fields on room pages."
            >
                <SettingField
                    id="booking-form"
                    highlighted={highlighted}
                    label="Display Reservation Form"
                    description="Show the booking widget on single accommodation pages."
                >
                    <Toggle
                        checked={v('booking-form', true)}
                        onChange={() => tog('booking-form', true)}
                    />
                </SettingField>

                <SettingField
                    id="booking-btn-switcher"
                    highlighted={highlighted}
                    label="Show Reserve / Submit Button"
                    description="Toggle the primary booking action button inside the reservation form."
                >
                    <Toggle
                        checked={v('booking-btn-switcher', true)}
                        onChange={() => tog('booking-btn-switcher', true)}
                    />
                </SettingField>

                <SettingField
                    id="booking-auto-approval"
                    highlighted={highlighted}
                    label="Auto-Confirm New Bookings"
                    description="Automatically mark paid or submitted reservations as Confirmed instead of Pending."
                >
                    <Toggle
                        checked={v('booking-auto-approval', true)}
                        onChange={() => tog('booking-auto-approval', true)}
                    />
                </SettingField>

                <SettingField
                    id="booking-form-calendar-icon"
                    highlighted={highlighted}
                    label="Show Calendar Icon in Booking Inputs"
                    description="Display a calendar icon next to the date range picker on room pages."
                >
                    <Toggle
                        checked={v('booking-form-calendar-icon', false)}
                        onChange={() => tog('booking-form-calendar-icon', false)}
                    />
                </SettingField>

                <SettingField
                    id="booking-form-fields"
                    highlighted={highlighted}
                    label="Reservation Form Fields"
                    description="Choose which occupancy and room options guests can adjust while booking."
                    wide
                >
                    <CheckboxGroup
                        options={BOOKING_FIELD_OPTIONS}
                        value={v('booking-form-fields', ['adults', 'childrens', 'rooms', 'extra_beds'])}
                        onChange={(next) => set('booking-form-fields', next)}
                    />
                </SettingField>

                <SettingField
                    id="booking-min-adult-capacity"
                    highlighted={highlighted}
                    label="Minimum Adults per Booking"
                    description="Lowest adult count selectable in the reservation form."
                >
                    <input
                        type="number"
                        className="zhb-input zhb-input--sm"
                        min="0"
                        value={v('booking-min-adult-capacity', 1)}
                        onChange={(e) => set('booking-min-adult-capacity', +e.target.value)}
                    />
                </SettingField>

                <SettingField
                    id="booking-min-children-capacity"
                    highlighted={highlighted}
                    label="Minimum Children per Booking"
                    description="Lowest children count selectable in the reservation form."
                >
                    <input
                        type="number"
                        className="zhb-input zhb-input--sm"
                        min="0"
                        value={v('booking-min-children-capacity', 0)}
                        onChange={(e) => set('booking-min-children-capacity', +e.target.value)}
                    />
                </SettingField>
            </SettingsCard>
        </>
    );
}
