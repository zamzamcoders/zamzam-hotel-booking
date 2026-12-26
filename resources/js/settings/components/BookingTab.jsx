import { useState } from '@wordpress/element';
import SettingField, { Toggle, CheckboxGroup, SettingsCard, PageBanner } from './SettingField';

const CHECKOUT_METHODS = [
    {
        value: 'native_checkout',
        label: 'Built-in Native Checkout',
        desc: 'Zero-dependency checkout with Pay at Property, Bank Wire, PayPal, and tax.',
    },
    {
        value: 'woocommerce',
        label: 'WooCommerce Checkout',
        desc: 'Route reservations through your WooCommerce cart, coupons, and gateways.',
    },
    {
        value: 'booking_request',
        label: 'Inquiry / Request Form',
        desc: 'Collect reservation requests by email or form without instant payment.',
    },
    {
        value: 'external',
        label: 'External Booking URL',
        desc: 'Send guests to an OTA, channel manager, or external reservation portal.',
    },
    {
        value: 'disable',
        label: 'Catalog Only (Disabled)',
        desc: 'Showcase rooms and rates without accepting online reservations.',
    },
];

const BILLING_FIELDS = [
    { value: 'billing_first_name', label: 'First Name' },
    { value: 'billing_last_name', label: 'Last Name' },
    { value: 'billing_company', label: 'Company' },
    { value: 'billing_email', label: 'Email Address' },
    { value: 'billing_phone', label: 'Phone' },
    { value: 'billing_address_1', label: 'Address Line 1' },
    { value: 'billing_address_2', label: 'Address Line 2' },
    { value: 'billing_city', label: 'City' },
    { value: 'billing_postcode', label: 'Postal / ZIP Code' },
    { value: 'billing_country', label: 'Country' },
    { value: 'billing_state', label: 'State / Region' },
];

const SHIPPING_FIELDS = [
    { value: 'shipping_first_name', label: 'First Name' },
    { value: 'shipping_last_name', label: 'Last Name' },
    { value: 'shipping_company', label: 'Company' },
    { value: 'shipping_address_1', label: 'Address Line 1' },
    { value: 'shipping_address_2', label: 'Address Line 2' },
    { value: 'shipping_city', label: 'City' },
    { value: 'shipping_postcode', label: 'Postal / ZIP Code' },
    { value: 'shipping_country', label: 'Country' },
    { value: 'shipping_state', label: 'State / Region' },
];

export default function BookingTab({ values, set, adminEmail, sortCodeLabel, env, highlighted }) {
    const [gwTab, setGwTab] = useState('cod');

    const v = (k, def) => (values[k] !== undefined ? values[k] : def);
    const gateways = v('payment-gateways', {});
    const gw = (k, def) => (gateways[k] !== undefined ? gateways[k] : def);
    const setGw = (k, val) => set('payment-gateways', { ...gateways, [k]: val });

    const bookingType = v('booking-type', 'native_checkout');
    const bookingFormType = v('booking-form-type', 'default');

    const bacsAccounts = Array.isArray(gw('bacs-accounts', [])) ? gw('bacs-accounts', []) : [];

    const addAccount = () => {
        setGw('bacs-accounts', [
            ...bacsAccounts,
            {
                account_name: '',
                account_number: '',
                bank_name: '',
                sort_code: '',
                iban: '',
                bic: '',
            },
        ]);
    };

    const updateAccount = (index, field, val) => {
        setGw(
            'bacs-accounts',
            bacsAccounts.map((acc, i) => (i === index ? { ...acc, [field]: val } : acc))
        );
    };

    const removeAccount = (index) => {
        setGw(
            'bacs-accounts',
            bacsAccounts.filter((_, i) => i !== index)
        );
    };

    return (
        <>
            <PageBanner
                title="Checkout & Gateways"
                subtitle="Select your property booking workflow, configure inventory holds, and manage native payment methods."
            />

            <SettingsCard
                title="Reservation Workflow"
                description="Pick how guests confirm stays across your property."
            >
                <div className="zhb-method-grid" data-setting-id="booking-type">
                    {CHECKOUT_METHODS.map((m) => {
                        const active = bookingType === m.value;
                        return (
                            <button
                                key={m.value}
                                type="button"
                                className={`zhb-method-card${active ? ' is-active' : ''}`}
                                onClick={() => set('booking-type', m.value)}
                            >
                                <div className="zhb-method-card__top">
                                    <span className="zhb-method-card__title">{m.label}</span>
                                    <span className="zhb-method-card__dot" aria-hidden="true" />
                                </div>
                                <p className="zhb-method-card__desc">{m.desc}</p>
                            </button>
                        );
                    })}
                </div>

                {bookingType === 'woocommerce' && !env?.hasWooCommerce && (
                    <div className="zhb-alert zhb-alert--warn">
                        WooCommerce is not currently active on this site. Activate WooCommerce before using this workflow.
                    </div>
                )}

                {bookingType === 'surecart' && !env?.hasSureCart && (
                    <div className="zhb-alert zhb-alert--warn">
                        SureCart is not currently active on this site. Activate SureCart before using this workflow.
                    </div>
                )}

                {bookingType === 'booking_request' && (
                    <>
                        <SettingField
                            id="booking-form-type"
                            highlighted={highlighted}
                            label="Inquiry Form Provider"
                            description="Use the built-in request handler or embed a third-party form plugin."
                        >
                            <select
                                className="zhb-select"
                                value={bookingFormType}
                                onChange={(e) => set('booking-form-type', e.target.value)}
                            >
                                <option value="default">Built-in Inquiry Form</option>
                                <option value="cf7">Contact Form 7</option>
                                <option value="fluentform">Fluent Forms</option>
                            </select>
                        </SettingField>

                        {bookingFormType !== 'default' ? (
                            <SettingField
                                id="booking-form-shortcode"
                                highlighted={highlighted}
                                label="Custom Form Shortcode"
                                description="Paste the shortcode generated by Contact Form 7 or Fluent Forms."
                            >
                                <input
                                    className="zhb-input"
                                    placeholder='[contact-form-7 id="123"]'
                                    value={v('booking-form-shortcode', '')}
                                    onChange={(e) => set('booking-form-shortcode', e.target.value)}
                                />
                            </SettingField>
                        ) : (
                            <SettingField
                                id="recipent_email"
                                highlighted={highlighted}
                                label="Reservations Inbox Email"
                                description="Destination address for new booking inquiry notifications."
                            >
                                <input
                                    type="email"
                                    className="zhb-input"
                                    placeholder={adminEmail || 'reservations@yourhotel.com'}
                                    value={v('recipent_email', adminEmail || '')}
                                    onChange={(e) => set('recipent_email', e.target.value)}
                                />
                            </SettingField>
                        )}
                    </>
                )}

                {bookingType === 'external' && (
                    <SettingField
                        id="external-booking-link"
                        highlighted={highlighted}
                        label="External Booking Destination URL"
                        description="Guests clicking Reserve will be redirected to this URL in a new tab."
                    >
                        <input
                            type="url"
                            className="zhb-input"
                            placeholder="https://booking.yourhotel.com"
                            value={v('external-booking-link', '')}
                            onChange={(e) => set('external-booking-link', e.target.value)}
                        />
                    </SettingField>
                )}

                {bookingType === 'woocommerce' && (
                    <>
                        <SettingField
                            id="direct-booking"
                            highlighted={highlighted}
                            label="Skip Cart & Go Straight to Checkout"
                            description="Redirect guests directly to the WooCommerce checkout page after selecting dates."
                        >
                            <Toggle
                                checked={v('direct-booking', true)}
                                onChange={() => set('direct-booking', !v('direct-booking', true))}
                            />
                        </SettingField>

                        <SettingField
                            id="checkout-billing-fields"
                            highlighted={highlighted}
                            label="Visible Billing Fields"
                            description="Keep only the guest details your front desk actually needs during WooCommerce checkout."
                            wide
                        >
                            <CheckboxGroup
                                options={BILLING_FIELDS}
                                value={v('checkout-billing-fields', [
                                    'billing_first_name',
                                    'billing_last_name',
                                    'billing_email',
                                    'billing_phone',
                                    'billing_address_1',
                                ])}
                                onChange={(next) => set('checkout-billing-fields', next)}
                            />
                        </SettingField>

                        <SettingField
                            id="checkout-shipping-fields"
                            highlighted={highlighted}
                            label="Visible Shipping Fields"
                            description="Control optional WooCommerce shipping fields shown at checkout."
                            wide
                        >
                            <CheckboxGroup
                                options={SHIPPING_FIELDS}
                                value={v('checkout-shipping-fields', [
                                    'shipping_first_name',
                                    'shipping_last_name',
                                    'shipping_address_1',
                                ])}
                                onChange={(next) => set('checkout-shipping-fields', next)}
                            />
                        </SettingField>

                        <SettingField
                            id="checkout-additional-fields"
                            highlighted={highlighted}
                            label="Show Order Notes / Special Requests"
                            description="Display the WooCommerce Additional Information box on the checkout form."
                        >
                            <Toggle
                                checked={v('checkout-additional-fields', false)}
                                onChange={() =>
                                    set('checkout-additional-fields', !v('checkout-additional-fields', false))
                                }
                            />
                        </SettingField>
                    </>
                )}
            </SettingsCard>

            <SettingsCard
                title="Temporary Inventory Hold"
                description="Prevent double-bookings by locking selected dates while a guest finishes payment."
            >
                <SettingField
                    id="cart-blocking-switcher"
                    highlighted={highlighted}
                    label="Hold Selected Dates During Checkout"
                    description="Temporarily reserve dates in the calendar once a guest proceeds to cart or checkout."
                >
                    <Toggle
                        checked={v('cart-blocking-switcher', false)}
                        onChange={() => set('cart-blocking-switcher', !v('cart-blocking-switcher', false))}
                    />
                </SettingField>

                {v('cart-blocking-switcher', false) && (
                    <>
                        <SettingField
                            id="cart-blocking-time"
                            highlighted={highlighted}
                            label="Hold Duration (Minutes)"
                            description="Minutes before an abandoned checkout releases the held room dates."
                        >
                            <input
                                type="number"
                                className="zhb-input zhb-input--sm"
                                min="1"
                                value={v('cart-blocking-time', 5)}
                                onChange={(e) => set('cart-blocking-time', +e.target.value)}
                            />
                        </SettingField>

                        <SettingField
                            id="cart-blocking-notice-msg"
                            highlighted={highlighted}
                            label="Countdown Banner Prefix"
                            description="Text displayed before the live hold timer on the cart and checkout screens."
                        >
                            <input
                                className="zhb-input"
                                value={v('cart-blocking-notice-msg', 'Your selected room dates are temporarily held for')}
                                onChange={(e) => set('cart-blocking-notice-msg', e.target.value)}
                            />
                        </SettingField>
                    </>
                )}
            </SettingsCard>

            {bookingType === 'native_checkout' && (
                <SettingsCard
                    title="Native Payment Gateways & Tax"
                    description="Enable payment methods and optional tax calculation for Zamzam Native Checkout."
                >
                    <div className="zhb-seg-tabs" role="tablist">
                        <button
                            type="button"
                            role="tab"
                            className={`zhb-seg-tabs__btn${gwTab === 'cod' ? ' is-active' : ''}`}
                            onClick={() => setGwTab('cod')}
                        >
                            <span className={`zhb-dot-status${gw('gateway-cod-enable', true) ? ' is-on' : ''}`} />
                            Pay at Property
                        </button>
                        <button
                            type="button"
                            role="tab"
                            className={`zhb-seg-tabs__btn${gwTab === 'bacs' ? ' is-active' : ''}`}
                            onClick={() => setGwTab('bacs')}
                        >
                            <span className={`zhb-dot-status${gw('gateway-bacs-enable', false) ? ' is-on' : ''}`} />
                            Bank Wire Transfer
                        </button>
                        <button
                            type="button"
                            role="tab"
                            className={`zhb-seg-tabs__btn${gwTab === 'paypal' ? ' is-active' : ''}`}
                            onClick={() => setGwTab('paypal')}
                        >
                            <span className={`zhb-dot-status${gw('gateway-paypal-enable', true) ? ' is-on' : ''}`} />
                            PayPal Checkout
                        </button>
                        <button
                            type="button"
                            role="tab"
                            className={`zhb-seg-tabs__btn${gwTab === 'tax' ? ' is-active' : ''}`}
                            onClick={() => setGwTab('tax')}
                        >
                            Tax Rate
                        </button>
                    </div>

                    {gwTab === 'cod' && (
                        <>
                            <SettingField
                                id="gateway-cod-enable"
                                highlighted={highlighted}
                                label="Enable Pay at Property"
                                description="Let guests book online and pay cash or card at the reception desk upon check-in."
                            >
                                <Toggle
                                    checked={gw('gateway-cod-enable', true)}
                                    onChange={() => setGw('gateway-cod-enable', !gw('gateway-cod-enable', true))}
                                />
                            </SettingField>
                            {gw('gateway-cod-enable', true) && (
                                <>
                                    <SettingField
                                        label="Method Title"
                                        description="Label displayed in the payment selector on checkout."
                                    >
                                        <input
                                            className="zhb-input"
                                            value={gw('cod-title', 'Pay at Property')}
                                            onChange={(e) => setGw('cod-title', e.target.value)}
                                        />
                                    </SettingField>
                                    <SettingField
                                        label="Guest Instructions"
                                        description="Short note shown below the title when selected."
                                    >
                                        <textarea
                                            className="zhb-textarea"
                                            value={gw(
                                                'cod-description',
                                                'Confirm your reservation now and settle the bill in cash or card upon arrival.'
                                            )}
                                            onChange={(e) => setGw('cod-description', e.target.value)}
                                        />
                                    </SettingField>
                                </>
                            )}
                        </>
                    )}

                    {gwTab === 'bacs' && (
                        <>
                            <SettingField
                                id="gateway-bacs-enable"
                                highlighted={highlighted}
                                label="Enable Bank Wire Transfer"
                                description="Allow guests to reserve rooms and transfer funds directly to your hotel bank account."
                            >
                                <Toggle
                                    checked={gw('gateway-bacs-enable', false)}
                                    onChange={() => setGw('gateway-bacs-enable', !gw('gateway-bacs-enable', false))}
                                />
                            </SettingField>
                            {gw('gateway-bacs-enable', false) && (
                                <>
                                    <SettingField label="Method Title">
                                        <input
                                            className="zhb-input"
                                            value={gw('bacs-title', 'Bank Wire Transfer')}
                                            onChange={(e) => setGw('bacs-title', e.target.value)}
                                        />
                                    </SettingField>
                                    <SettingField label="Checkout Description">
                                        <textarea
                                            className="zhb-textarea"
                                            value={gw('bacs-description', '')}
                                            onChange={(e) => setGw('bacs-description', e.target.value)}
                                        />
                                    </SettingField>
                                    <SettingField
                                        label="Confirmation & Email Instructions"
                                        description="Shown on the booking confirmation page and confirmation emails."
                                    >
                                        <textarea
                                            className="zhb-textarea"
                                            value={gw('bacs-instructions', '')}
                                            onChange={(e) => setGw('bacs-instructions', e.target.value)}
                                        />
                                    </SettingField>

                                    <div className="zhb-repeater-wrap">
                                        <div className="zhb-repeater-item__head" style={{ borderBottom: 'none', marginBottom: 8 }}>
                                            <div>
                                                <strong>Receiving Bank Accounts</strong>
                                                <p className="zhb-row__desc" style={{ marginTop: 2 }}>
                                                    Account details printed on thank-you screens and guest emails.
                                                </p>
                                            </div>
                                            <button
                                                type="button"
                                                className="zhb-btn zhb-btn--outline zhb-btn--sm"
                                                onClick={addAccount}
                                            >
                                                + Add Bank Account
                                            </button>
                                        </div>

                                        {bacsAccounts.length === 0 ? (
                                            <div className="zhb-empty-box">No bank accounts configured yet.</div>
                                        ) : (
                                            <div className="zhb-repeater-list">
                                                {bacsAccounts.map((acc, idx) => (
                                                    <div key={idx} className="zhb-repeater-item">
                                                        <div className="zhb-repeater-item__head">
                                                            <strong>{acc.account_name || `Bank Account #${idx + 1}`}</strong>
                                                            <button
                                                                type="button"
                                                                className="zhb-btn-link zhb-btn-link--danger"
                                                                onClick={() => removeAccount(idx)}
                                                            >
                                                                Remove
                                                            </button>
                                                        </div>
                                                        <div className="zhb-grid-2">
                                                            <label className="zhb-field-col">
                                                                <span>Account Holder Name</span>
                                                                <input
                                                                    className="zhb-input"
                                                                    placeholder="Zamzam Hospitality Ltd."
                                                                    value={acc.account_name || ''}
                                                                    onChange={(e) => updateAccount(idx, 'account_name', e.target.value)}
                                                                />
                                                            </label>
                                                            <label className="zhb-field-col">
                                                                <span>Account Number</span>
                                                                <input
                                                                    className="zhb-input"
                                                                    value={acc.account_number || ''}
                                                                    onChange={(e) => updateAccount(idx, 'account_number', e.target.value)}
                                                                />
                                                            </label>
                                                            <label className="zhb-field-col">
                                                                <span>Bank Name</span>
                                                                <input
                                                                    className="zhb-input"
                                                                    value={acc.bank_name || ''}
                                                                    onChange={(e) => updateAccount(idx, 'bank_name', e.target.value)}
                                                                />
                                                            </label>
                                                            <label className="zhb-field-col">
                                                                <span>{sortCodeLabel || 'Sort code'}</span>
                                                                <input
                                                                    className="zhb-input"
                                                                    value={acc.sort_code || ''}
                                                                    onChange={(e) => updateAccount(idx, 'sort_code', e.target.value)}
                                                                />
                                                            </label>
                                                            <label className="zhb-field-col">
                                                                <span>IBAN</span>
                                                                <input
                                                                    className="zhb-input"
                                                                    value={acc.iban || ''}
                                                                    onChange={(e) => updateAccount(idx, 'iban', e.target.value)}
                                                                />
                                                            </label>
                                                            <label className="zhb-field-col">
                                                                <span>BIC / SWIFT</span>
                                                                <input
                                                                    className="zhb-input"
                                                                    value={acc.bic || ''}
                                                                    onChange={(e) => updateAccount(idx, 'bic', e.target.value)}
                                                                />
                                                            </label>
                                                        </div>
                                                    </div>
                                                ))}
                                            </div>
                                        )}
                                    </div>
                                </>
                            )}
                        </>
                    )}

                    {gwTab === 'paypal' && (
                        <>
                            <SettingField
                                id="gateway-paypal-enable"
                                highlighted={highlighted}
                                label="Enable PayPal Checkout"
                                description="Accept PayPal and credit/debit card payments using PayPal Orders v2."
                            >
                                <Toggle
                                    checked={gw('gateway-paypal-enable', true)}
                                    onChange={() => setGw('gateway-paypal-enable', !gw('gateway-paypal-enable', true))}
                                />
                            </SettingField>
                            {gw('gateway-paypal-enable', true) && (
                                <>
                                    <SettingField
                                        label="API Environment"
                                        description="Use Sandbox while testing; switch to Live before accepting real guest payments."
                                    >
                                        <select
                                            className="zhb-select"
                                            value={gw('paypal-mode', 'sandbox')}
                                            onChange={(e) => setGw('paypal-mode', e.target.value)}
                                        >
                                            <option value="sandbox">Sandbox (Testing)</option>
                                            <option value="live">Live (Production)</option>
                                        </select>
                                    </SettingField>
                                    <SettingField label="PayPal Client ID">
                                        <input
                                            className="zhb-input"
                                            value={gw('paypal-client-id', '')}
                                            onChange={(e) => setGw('paypal-client-id', e.target.value)}
                                        />
                                    </SettingField>
                                    <SettingField label="PayPal Client Secret">
                                        <input
                                            type="password"
                                            className="zhb-input"
                                            value={gw('paypal-client-secret', '')}
                                            onChange={(e) => setGw('paypal-client-secret', e.target.value)}
                                        />
                                    </SettingField>
                                </>
                            )}
                        </>
                    )}

                    {gwTab === 'tax' && (
                        <SettingField
                            id="native-checkout-tax-rate"
                            highlighted={highlighted}
                            label="Property Tax / VAT Rate (%)"
                            description="Percentage added to the reservation subtotal during Native Checkout (0 to disable)."
                        >
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                className="zhb-input zhb-input--sm"
                                value={gw('native-checkout-tax-rate', 0)}
                                onChange={(e) => setGw('native-checkout-tax-rate', parseFloat(e.target.value) || 0)}
                            />
                        </SettingField>
                    )}
                </SettingsCard>
            )}
        </>
    );
}
