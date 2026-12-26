import SettingField, { SettingsCard, PageBanner } from './SettingField';

export default function PagesTab({ values, set, pages, highlighted }) {
    const val = (k, def = '') =>
        values[k] !== undefined && values[k] !== null ? String(values[k]) : def;

    const PageSelect = ({ name, label, description }) => (
        <SettingField id={name} highlighted={highlighted} label={label} description={description}>
            <select
                className="zhb-select"
                value={val(name)}
                onChange={(e) => set(name, e.target.value)}
            >
                {(pages || []).map((p) => (
                    <option key={p.value} value={p.value}>
                        {p.label}
                    </option>
                ))}
            </select>
        </SettingField>
    );

    return (
        <>
            <PageBanner
                title="Pages & Layouts"
                subtitle="Map WordPress pages to key hotel workflows and pick template styles for archives and room details."
            />

            <SettingsCard
                title="Core Page Assignments"
                description="Select published WordPress pages that host your hotel booking shortcodes."
            >
                <PageSelect
                    name="archive-page"
                    label="Room Directory / Archive Page"
                    description="Main page showcasing all published rooms and suites."
                />
                <PageSelect
                    name="search-result-page"
                    label="Availability Search Results Page"
                    description="Destination page where matching rooms appear after a date search."
                />
                <PageSelect
                    name="account-page"
                    label="Guest Account Portal"
                    description="Page containing [zamhb_account] where guests view or cancel reservations."
                />
                <PageSelect
                    name="terms-and-conditions-page"
                    label="Terms & Policies Page"
                    description="Linked from the checkout consent checkbox before payment."
                />
            </SettingsCard>

            <SettingsCard
                title="Template & Form Presets"
                description="Choose visual layout variants for room listings, single room views, and the booking widget."
            >
                <SettingField
                    id="archive-page-template-style"
                    highlighted={highlighted}
                    label="Directory Listing Layout"
                    description="Visual card layout used on the rooms archive and search results."
                >
                    <select
                        className="zhb-select"
                        value={val('archive-page-template-style', 'style-one') || 'style-one'}
                        onChange={(e) => set('archive-page-template-style', e.target.value)}
                    >
                        <option value="style-one">Classic Grid (Style One)</option>
                        <option value="style-two">Modern Overlay (Style Two)</option>
                    </select>
                </SettingField>

                <SettingField
                    id="single-page-template-style"
                    highlighted={highlighted}
                    label="Single Room Page Layout"
                    description="Page structure applied when viewing an individual room or suite."
                >
                    <select
                        className="zhb-select"
                        value={val('single-page-template-style', 'style-one') || 'style-one'}
                        onChange={(e) => set('single-page-template-style', e.target.value)}
                    >
                        <option value="style-one">Sidebar Booking Layout (Style One)</option>
                        <option value="style-two">Editorial Split Layout (Style Two)</option>
                    </select>
                </SettingField>

                <SettingField
                    id="booking-form-style"
                    highlighted={highlighted}
                    label="Reservation Widget Style"
                    description="Appearance preset for the single-room reservation box."
                >
                    <select
                        className="zhb-select"
                        value={val('booking-form-style', 'style-two') || 'style-two'}
                        onChange={(e) => set('booking-form-style', e.target.value)}
                    >
                        <option value="default">Minimal Default</option>
                        <option value="style-one">Compact Card (Style One)</option>
                        <option value="style-two">Elevated Panel (Style Two)</option>
                    </select>
                </SettingField>
            </SettingsCard>
        </>
    );
}
