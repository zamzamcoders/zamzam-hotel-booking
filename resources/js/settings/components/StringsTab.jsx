import { useState } from '@wordpress/element';
import SettingField, { SettingsCard, PageBanner } from './SettingField';

const STRING_GROUPS = [
    {
        title: 'Search & Room Card Labels',
        description: 'Buttons and capacity labels displayed on room grids, search bars, and calendars.',
        fields: [
            ['string_check_availability', 'Search Submit Button', 'Check Availability'],
            ['string_from', 'Starting Price Prefix', 'From'],
            ['view_details', 'Room Card Link Label', 'View Room'],
            ['string_night', 'Per-Night Unit', 'night'],
            ['string_hour', 'Per-Hour Unit', 'hour'],
            ['string_check_in', 'Arrival Date Label', 'Check-in'],
            ['string_check_out', 'Departure Date Label', 'Check-out'],
            ['string_guest', 'Singular Guest Label', 'Guest'],
            ['string_adult', 'Adults Selector Label', 'Adults'],
            ['string_children', 'Children Selector Label', 'Children'],
            ['string_room', 'Singular Room Label', 'Room'],
            ['string_rooms', 'Plural Rooms Label', 'Rooms'],
            ['available_rooms', 'Remaining Rooms Prefix', 'Rooms Available:'],
            ['string_availability_calendar', 'Calendar Heading', 'Availability Calendar'],
            ['string_time_slots', 'Time Slots Heading', 'Available Time Slots'],
            ['string_apply', 'Date Picker Confirm Button', 'Apply'],
            ['string_cancel', 'Date Picker Dismiss Button', 'Cancel'],
            ['string_related_sub_title', 'Similar Rooms Eyebrow', ''],
            ['string_related__title', 'Similar Rooms Heading', ''],
        ],
    },
    {
        title: 'Reservation & Payment Labels',
        description: 'Pricing breakdown, add-on options, and payment action labels.',
        fields: [
            ['string_reserve', 'Reservation Box Heading', 'Reserve'],
            ['string_book_your_stay', 'Primary Booking Button', 'Book Your Stay'],
            ['string_book_now', 'Alternate Book Button', 'Book Now'],
            ['string_extra_bed', 'Extra Bed Label', 'Extra Bed'],
            ['string_extra_services', 'Add-on Services Heading', 'Optional Add-ons'],
            ['string_total_cost', 'Total Price Label', 'Total Stay Cost'],
            ['string_disocunted_price', 'Discounted Price Label', 'Offer Price'],
            ['string_pay_later_due', 'Balance Due Label', 'Balance Due at Property'],
            ['string_pay_now', 'Pay Now Label', 'Pay Now'],
            ['string_deposit_amount', 'Deposit Amount Label', 'Deposit Amount'],
            ['string_pay_deposit', 'Pay Deposit Button', 'Pay Deposit'],
            ['string_pay_full_amount', 'Pay Full Amount Button', 'Pay Full Amount'],
            ['string_please_wait', 'Loading State Text', 'Processing…'],
        ],
    },
    {
        title: 'Status & Validation Notices',
        description: 'Feedback messages shown after reservation attempts or date conflicts.',
        fields: [
            ['string_booking_success_msg', 'Reservation Added Notice', 'Room added to your reservation summary.'],
            ['string_booking_failed_msg', 'Reservation Error Notice', 'Could not complete reservation. Please check your dates and try again.'],
            ['string_booking_request_success_msg', 'Inquiry Sent Notice', 'Your booking inquiry has been sent. We will confirm shortly.'],
            ['string_booking_request_failed_msg', 'Inquiry Error Notice', 'Unable to send your booking inquiry. Please try again.'],
            ['string_already_booked_msg', 'Unavailable Dates Notice', 'The selected dates are unavailable:'],
            ['string_time_error_msg', 'Time Slot Conflict Notice', 'That time slot is no longer available.'],
        ],
    },
];

export default function StringsTab({ values, set, highlighted }) {
    const [filter, setFilter] = useState('');
    const q = filter.trim().toLowerCase();

    return (
        <>
            <PageBanner
                title="Labels & Localization"
                subtitle="Override front-end wording in your own brand voice. All strings remain compatible with Polylang & WPML."
            />

            <div className="zhb-card">
                <div className="zhb-filter-bar">
                    <input
                        type="search"
                        className="zhb-input"
                        placeholder="Filter labels by name or key…"
                        value={filter}
                        onChange={(e) => setFilter(e.target.value)}
                    />
                </div>
            </div>

            {STRING_GROUPS.map((group) => {
                const visible = group.fields.filter(
                    ([key, label]) =>
                        !q || label.toLowerCase().includes(q) || key.toLowerCase().includes(q)
                );
                if (visible.length === 0) return null;

                return (
                    <SettingsCard
                        key={group.title}
                        title={group.title}
                        description={group.description}
                    >
                        {visible.map(([key, label, placeholder]) => (
                            <SettingField
                                key={key}
                                id={key}
                                highlighted={highlighted}
                                label={label}
                                description={`Option key: ${key}`}
                            >
                                <input
                                    className="zhb-input"
                                    value={values[key] ?? ''}
                                    placeholder={placeholder || 'Default'}
                                    onChange={(e) => set(key, e.target.value)}
                                />
                            </SettingField>
                        ))}
                    </SettingsCard>
                );
            })}
        </>
    );
}
