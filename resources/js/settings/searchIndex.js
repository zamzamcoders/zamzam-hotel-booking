export const SETTINGS_SEARCH_INDEX = [
    // Property & Display
    { id: 'availability-calendar', tab: 'general', tabLabel: 'Property & Display', label: 'Live Availability Calendar', keywords: 'calendar monthly room' },
    { id: 'day-wise-pricing', tab: 'general', tabLabel: 'Property & Display', label: 'Nightly Rate Breakdown', keywords: 'day wise pricing seasonal table' },
    { id: 'accomodation-gallery', tab: 'general', tabLabel: 'Property & Display', label: 'Room Photo Gallery', keywords: 'images slider gallery' },
    { id: 'extra-services-switcher', tab: 'general', tabLabel: 'Property & Display', label: 'Optional Add-on Services', keywords: 'extra services upsell' },
    { id: 'check-in-out-time', tab: 'general', tabLabel: 'Property & Display', label: 'Display Arrival & Departure Times', keywords: 'check in check out schedule' },
    { id: 'check-in-time', tab: 'general', tabLabel: 'Property & Display', label: 'Standard Check-in Time', keywords: 'arrival hour' },
    { id: 'check-out-time', tab: 'general', tabLabel: 'Property & Display', label: 'Standard Check-out Time', keywords: 'departure hour' },
    { id: 'currency_symbol', tab: 'general', tabLabel: 'Property & Display', label: 'Custom Currency Symbol', keywords: 'money dollar euro taka' },
    { id: 'currency_position', tab: 'general', tabLabel: 'Property & Display', label: 'Symbol Placement', keywords: 'currency left right' },

    // Search & Guest Limits
    { id: 'search-form-archive', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Show Search Bar on Directory Page', keywords: 'archive search form' },
    { id: 'search-form-fields', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Visible Search Filters', keywords: 'adults children rooms fields' },
    { id: 'search-form-calendar-icon', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Show Calendar Icon in Date Inputs', keywords: 'search icon' },
    { id: 'min-adult-capacity', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Adult Count Range (Search)', keywords: 'min max adult capacity' },
    { id: 'min-children-capacity', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Children Count Range (Search)', keywords: 'min max children capacity' },
    { id: 'booking-form', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Display Reservation Form', keywords: 'booking form toggle' },
    { id: 'booking-btn-switcher', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Show Reserve / Submit Button', keywords: 'booking button visibility' },
    { id: 'booking-auto-approval', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Auto-Confirm New Bookings', keywords: 'auto approve status' },
    { id: 'booking-form-fields', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Reservation Form Fields', keywords: 'extra beds rooms adults children' },
    { id: 'booking-min-adult-capacity', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Minimum Adults per Booking', keywords: 'adult min booking' },
    { id: 'booking-min-children-capacity', tab: 'search', tabLabel: 'Search & Guest Limits', label: 'Minimum Children per Booking', keywords: 'children min booking' },

    // Checkout & Gateways
    { id: 'booking-type', tab: 'booking', tabLabel: 'Checkout & Gateways', label: 'Reservation Workflow / Checkout Method', keywords: 'native woocommerce surecart external request' },
    { id: 'cart-blocking-switcher', tab: 'booking', tabLabel: 'Checkout & Gateways', label: 'Hold Selected Dates During Checkout', keywords: 'cart blocking lock timer' },
    { id: 'cart-blocking-time', tab: 'booking', tabLabel: 'Checkout & Gateways', label: 'Hold Duration (Minutes)', keywords: 'blocking time countdown' },
    { id: 'gateway-cod-enable', tab: 'booking', tabLabel: 'Checkout & Gateways', label: 'Pay at Property (Cash on Delivery)', keywords: 'cod cash arrival gateway' },
    { id: 'gateway-bacs-enable', tab: 'booking', tabLabel: 'Checkout & Gateways', label: 'Bank Wire Transfer (BACS)', keywords: 'bank account iban swift' },
    { id: 'gateway-paypal-enable', tab: 'booking', tabLabel: 'Checkout & Gateways', label: 'PayPal Checkout', keywords: 'paypal client id secret sandbox live' },
    { id: 'native-checkout-tax-rate', tab: 'booking', tabLabel: 'Checkout & Gateways', label: 'Property Tax / VAT Rate (%)', keywords: 'tax vat native checkout' },

    // Stay Rules & Blackout Dates
    { id: 'min_nights_rules', tab: 'booking-rules', tabLabel: 'Stay Rules & Blackout', label: 'Minimum Stay Policies', keywords: 'min nights rule' },
    { id: 'max_nights_rules', tab: 'booking-rules', tabLabel: 'Stay Rules & Blackout', label: 'Maximum Stay Policies', keywords: 'max nights cap' },
    { id: 'check_in_day_rules', tab: 'booking-rules', tabLabel: 'Stay Rules & Blackout', label: 'Allowed Check-in Weekdays', keywords: 'monday friday arrival days' },
    { id: 'holidays', tab: 'booking-rules', tabLabel: 'Stay Rules & Blackout', label: 'Blackout Dates & Holidays', keywords: 'holidays closed maintenance' },
    { id: 'calendar_start_date_buffer', tab: 'booking-rules', tabLabel: 'Stay Rules & Blackout', label: 'Advance Booking Lead Time (Days)', keywords: 'buffer days notice' },

    // Pages & Layouts
    { id: 'archive-page', tab: 'pages', tabLabel: 'Pages & Layouts', label: 'Room Directory / Archive Page', keywords: 'archive page' },
    { id: 'search-result-page', tab: 'pages', tabLabel: 'Pages & Layouts', label: 'Availability Search Results Page', keywords: 'search result page' },
    { id: 'account-page', tab: 'pages', tabLabel: 'Pages & Layouts', label: 'Guest Account Portal', keywords: 'account page customer' },
    { id: 'terms-and-conditions-page', tab: 'pages', tabLabel: 'Pages & Layouts', label: 'Terms & Policies Page', keywords: 'terms conditions' },
    { id: 'archive-page-template-style', tab: 'pages', tabLabel: 'Pages & Layouts', label: 'Directory Listing Layout', keywords: 'style one two archive' },
    { id: 'single-page-template-style', tab: 'pages', tabLabel: 'Pages & Layouts', label: 'Single Room Page Layout', keywords: 'details style' },
    { id: 'booking-form-style', tab: 'pages', tabLabel: 'Pages & Layouts', label: 'Reservation Widget Style', keywords: 'booking form design' },

    // Catalog & Permalinks
    { id: 'accomodation_base_name', tab: 'accommodations', tabLabel: 'Catalog & Permalinks', label: 'Accommodation URL Slug', keywords: 'permalink base slug' },
    { id: 'accomodation_posts_per_page', tab: 'accommodations', tabLabel: 'Catalog & Permalinks', label: 'Rooms Per Page', keywords: 'pagination limit' },
    { id: 'accomodation_posts_per_row', tab: 'accommodations', tabLabel: 'Catalog & Permalinks', label: 'Columns Per Row', keywords: 'grid columns' },
    { id: 'accomodation_posts_order_by', tab: 'accommodations', tabLabel: 'Catalog & Permalinks', label: 'Sort Rooms By', keywords: 'order by' },
    { id: 'related-accomodation-switcher-in-single', tab: 'accommodations', tabLabel: 'Catalog & Permalinks', label: 'Show Similar Rooms Section', keywords: 'related rooms' },

    // Theme & Colors
    { id: 'theme-colors', tab: 'design', tabLabel: 'Theme & Colors', label: 'Brand Color Palette', keywords: 'primary secondary border theme color' },
    { id: 'calendar-colors', tab: 'design', tabLabel: 'Theme & Colors', label: 'Availability Calendar States', keywords: 'booked reserved active color' },
    { id: 'page-spacing', tab: 'design', tabLabel: 'Theme & Colors', label: 'Wrapper Top & Bottom Padding', keywords: 'spacing margin padding' },
    { id: 'page-container-size', tab: 'design', tabLabel: 'Theme & Colors', label: 'Container Max Width', keywords: 'container width px' },

    // Labels & Usage
    { id: 'string_reserve', tab: 'strings', tabLabel: 'Labels & Localization', label: 'UI Strings & Translation Labels', keywords: 'translate text wording strings' },
    { id: 'shortcodes', tab: 'usage', tabLabel: 'Shortcodes & Setup', label: 'Shortcode Reference', keywords: 'shortcode zamhb' },
];
