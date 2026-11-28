# Shared summary cards

Use `<x-stat-card>` for application statistics and summary counts. The component
places the value and label on the left and a matching-height icon on the right.
It renders supplied data; controllers retain the existing data and page permissions.

```blade
<x-stat-card :value="$total" label="Total Students" tone="blue" icon-name="users" />
<x-stat-card :value="$pending" label="Pending" tone="amber" icon-name="clock"
             subtext="Awaiting review" />
```

Optional `href` makes the entire card a link. Apply the existing `@access` rules
around links where required. Use `compact="true"` for embedded summaries in
record cards and narrow summary panels. Both sizes use the same layout.

The component accepts the existing `symbol` and `accent` data from older KPI
arrays, translating them to shared SVG icons and color tones. The dashboard's
`<x-dashboard-stat-card>` is a compatibility wrapper around this component.
