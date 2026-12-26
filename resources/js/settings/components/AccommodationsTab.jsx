import SettingField, { Toggle, SettingsCard, PageBanner } from './SettingField';

const ORDER_BY_OPTIONS = [
    { value: 'none', label: 'Default Order' },
    { value: 'id', label: 'Post ID' },
    { value: 'date', label: 'Publish Date' },
    { value: 'title', label: 'Room Name (Alphabetical)' },
    { value: 'name', label: 'URL Slug' },
    { value: 'menu_order', label: 'Manual Menu Order' },
    { value: 'random', label: 'Randomized' },
];

export default function AccommodationsTab({ values, set, highlighted }) {
    const val = (k, def) => (values[k] !== undefined ? values[k] : def);

    return (
        <>
            <PageBanner
                title="Catalog & Permalinks"
                subtitle="Configure room URL slugs, archive pagination, grid density, and sorting."
            />

            <SettingsCard
                title="URL & Permalink Structure"
                description="Rewrite rules refresh automatically when you save a new URL slug."
            >
                <SettingField
                    id="accomodation_base_name"
                    highlighted={highlighted}
                    label="Accommodation URL Slug"
                    description="Base path segment for single room URLs (e.g. rooms, suites, villas)."
                >
                    <input
                        className="zhb-input"
                        value={val('accomodation_base_name', 'zamhb_accomodation')}
                        onChange={(e) => set('accomodation_base_name', e.target.value)}
                    />
                </SettingField>
            </SettingsCard>

            <SettingsCard
                title="Directory Grid & Sorting"
                description="Control how many rooms load per page and how they are arranged."
            >
                <SettingField
                    id="accomodation_posts_per_page"
                    highlighted={highlighted}
                    label="Rooms Per Page"
                    description="Number of accommodations displayed before pagination."
                >
                    <input
                        type="number"
                        className="zhb-input zhb-input--sm"
                        min="1"
                        value={val('accomodation_posts_per_page', 6)}
                        onChange={(e) => set('accomodation_posts_per_page', +e.target.value)}
                    />
                </SettingField>

                <SettingField
                    id="accomodation_posts_per_row"
                    highlighted={highlighted}
                    label="Columns Per Row"
                    description="Desktop column count (1–6) for the room directory grid."
                >
                    <input
                        type="number"
                        className="zhb-input zhb-input--sm"
                        min="1"
                        max="6"
                        value={val('accomodation_posts_per_row', 3)}
                        onChange={(e) => set('accomodation_posts_per_row', +e.target.value)}
                    />
                </SettingField>

                <SettingField
                    id="accomodation_posts_order_by"
                    highlighted={highlighted}
                    label="Sort Rooms By"
                    description="Field used to order accommodations in archive listings."
                >
                    <select
                        className="zhb-select"
                        value={val('accomodation_posts_order_by', 'none')}
                        onChange={(e) => set('accomodation_posts_order_by', e.target.value)}
                    >
                        {ORDER_BY_OPTIONS.map((o) => (
                            <option key={o.value} value={o.value}>
                                {o.label}
                            </option>
                        ))}
                    </select>
                </SettingField>

                <SettingField
                    id="accomodation_posts_order"
                    highlighted={highlighted}
                    label="Sort Direction"
                    description="Ascending or descending order for the selected sort field."
                >
                    <select
                        className="zhb-select"
                        value={val('accomodation_posts_order', 'DESC')}
                        onChange={(e) => set('accomodation_posts_order', e.target.value)}
                    >
                        <option value="DESC">Descending (Newest / Z–A)</option>
                        <option value="ASC">Ascending (Oldest / A–Z)</option>
                    </select>
                </SettingField>

                <SettingField
                    id="related-accomodation-switcher-in-single"
                    highlighted={highlighted}
                    label="Show Similar Rooms Section"
                    description="Display a carousel of related accommodations at the bottom of room detail pages."
                >
                    <Toggle
                        checked={val('related-accomodation-switcher-in-single', true)}
                        onChange={() =>
                            set(
                                'related-accomodation-switcher-in-single',
                                !val('related-accomodation-switcher-in-single', true)
                            )
                        }
                    />
                </SettingField>
            </SettingsCard>
        </>
    );
}
