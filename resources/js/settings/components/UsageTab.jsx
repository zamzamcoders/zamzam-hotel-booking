import { useState } from '@wordpress/element';
import { SettingsCard, PageBanner } from './SettingField';

const SHORTCODES = [
    {
        category: 'Directory & Search',
        title: 'Accommodation Grid',
        code: '[zamhb_accomodation_grid]',
        note: 'Renders the filterable room directory grid.',
    },
    {
        category: 'Directory & Search',
        title: 'Availability Search Form',
        code: '[zamhb_search_form]',
        note: 'Displays check-in, check-out, and guest search inputs.',
    },
    {
        category: 'Directory & Search',
        title: 'Search Results Grid',
        code: '[zamhb_accomodation_search_result]',
        note: 'Place on your designated Search Results Page.',
    },
    {
        category: 'Room Details',
        title: 'Reservation Form (Current Room)',
        code: '[zamhb_booking_form]',
        note: 'Automatically binds to the current single room.',
    },
    {
        category: 'Room Details',
        title: 'Reservation Form (By Room ID)',
        code: '[zamhb_booking_form accomodation_id="123"]',
        note: 'Embed a booking widget for a specific room anywhere.',
    },
    {
        category: 'Room Details',
        title: 'Availability Calendar (Current Room)',
        code: '[zamhb_availability_calendar]',
        note: 'Displays booked and open dates on a room page.',
    },
    {
        category: 'Room Details',
        title: 'Availability Calendar (By Room ID)',
        code: '[zamhb_availability_calendar accomodation_id="123"]',
        note: 'Display availability for a chosen room ID.',
    },
    {
        category: 'Room Details',
        title: 'Day-wise Rate Table',
        code: '[zamhb_daywise_pricing_table]',
        note: 'Shows nightly and seasonal prices for the active room.',
    },
    {
        category: 'Room Details',
        title: 'Check-in / Check-out Hours',
        code: '[zamhb_check_in_out_times]',
        note: 'Outputs configured arrival and departure hours on single room pages.',
    },
    {
        category: 'Room Details',
        title: 'Related Rooms Slider',
        code: '[zamhb_related_accomodations]',
        note: 'Shows similar accommodations on single room pages.',
    },
    {
        category: 'Guest Checkout & Portal',
        title: 'Native Checkout',
        code: '[zamhb_native_checkout]',
        note: 'Place on your Native Checkout page to process bookings.',
    },
    {
        category: 'Guest Checkout & Portal',
        title: 'Guest Account Portal',
        code: '[zamhb_account]',
        note: 'Lets guests review bookings and manage cancellations.',
    },
];

export default function UsageTab() {
    const [copied, setCopied] = useState('');

    const copy = (code) => {
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(code);
        }
        setCopied(code);
        setTimeout(() => setCopied(''), 1800);
    };

    return (
        <>
            <PageBanner
                title="Shortcodes & Setup"
                subtitle="Ready-to-use shortcodes for WordPress pages, Gutenberg blocks, and page builders."
            />

            <SettingsCard
                title="Shortcode Reference"
                description="Click Copy on any card to copy the shortcode to your clipboard."
            >
                <div className="zhb-shortcode-grid">
                    {SHORTCODES.map((item) => (
                        <div key={item.code} className="zhb-shortcode-box">
                            <div>
                                <div className="zhb-shortcode-box__head">
                                    <strong>{item.title}</strong>
                                    <span className="zhb-search-popover__badge">{item.category}</span>
                                </div>
                                <p>{item.note}</p>
                            </div>
                            <div className="zhb-shortcode-box__code">
                                <code>{item.code}</code>
                                <button
                                    type="button"
                                    className="zhb-btn zhb-btn--outline zhb-btn--sm"
                                    onClick={() => copy(item.code)}
                                >
                                    {copied === item.code ? '✓ Copied' : 'Copy'}
                                </button>
                            </div>
                        </div>
                    ))}
                </div>
            </SettingsCard>
        </>
    );
}
