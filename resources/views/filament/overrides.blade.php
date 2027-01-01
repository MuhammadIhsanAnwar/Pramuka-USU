<style>
/* Filament override styles loaded after Filament's CSS */
html.fi {
  --fi-color-primary: #3E271A !important;
}
html.fi .fi .btn-primary,
html.fi .btn-primary,
html.fi .fi-body .btn-primary {
  background-color: #3E271A !important;
  color: #fff !important;
  border-color: transparent !important;
}
html.fi .btn-secondary,
html.fi .fi-body .btn-secondary {
  color: #3E271A !important;
  border-color: rgba(62,39,26,0.2) !important;
}
html.fi .fi-logo .brand-text,
html.fi .fi .fi-logo .brand-text,
html.fi .fi-body .fi-logo .brand-text {
  color: #3E271A !important;
}
/* Ensure panel cards use cream backgrounds where appropriate */
html.fi .surface-card,
html.fi .fi-body .surface-card {
  background-color: #fff !important;
  border-color: rgba(62,39,26,0.08) !important;
}
/* Match global homepage background */
html.fi, html.fi body, html.fi .fi-body {
  background-color: #f8f4ea !important; /* same as homepage bg in resources/css/app.css */
}
/* Force livewire progress bar color */
html.fi .livewire-progress { background-color: #3E271A !important; }
html.fi .fi-ta-header-cell-sort-btn,
html.fi .fi-ta-header-cell-sort-btn:hover,
html.fi .fi-ta-header-cell-sort-btn:focus,
html.fi .fi-ta-header-cell-sort-btn:focus-visible,
html.fi th.fi-ta-header-cell button,
html.fi th.fi-ta-header-cell button:hover,
html.fi th.fi-ta-header-cell button:focus,
html.fi th.fi-ta-header-cell button *,
html.fi .fi-ta-header-cell-sort-btn * {
  background-color: transparent !important;
  background-image: none !important;
  border-color: transparent !important;
  box-shadow: none !important;
  color: #000000 !important;
}
html.fi .fi-ta-header-cell-sort-btn .fi-icon,
html.fi th.fi-ta-header-cell button .fi-icon,
html.fi th.fi-ta-header-cell button .fi-ta-header-cell-sort-icon {
  color: #000000 !important;
  fill: #000000 !important;
}
</style>
<style>
/* Shared calendar styling for date and date-time fields in every panel. */
html.fi .flatpickr-calendar {
  width: 304px !important;
  padding: 12px !important;
  overflow: hidden !important;
  border: 1px solid rgba(62, 39, 26, .12) !important;
  border-radius: 18px !important;
  background: #fffdf9 !important;
  box-shadow: 0 18px 46px rgba(45, 29, 20, .18) !important;
  font-family: inherit !important;
}
html.fi .flatpickr-calendar::before,
html.fi .flatpickr-calendar::after {
  display: none !important;
}
html.fi .flatpickr-calendar .flatpickr-months {
  align-items: center !important;
  margin-bottom: 8px !important;
}
html.fi .flatpickr-calendar .flatpickr-months .flatpickr-month {
  height: 42px !important;
  color: #3e271a !important;
  fill: #3e271a !important;
}
html.fi .flatpickr-calendar .flatpickr-current-month {
  padding-top: 8px !important;
  color: #3e271a !important;
  font-size: 15px !important;
  font-weight: 700 !important;
}
html.fi .flatpickr-calendar .flatpickr-current-month .flatpickr-monthDropdown-months,
html.fi .flatpickr-calendar .flatpickr-current-month input.cur-year {
  color: #3e271a !important;
  font-weight: 700 !important;
}
html.fi .flatpickr-calendar .flatpickr-current-month .flatpickr-monthDropdown-months {
  border-radius: 7px !important;
  background: transparent !important;
}
html.fi .flatpickr-calendar .flatpickr-prev-month,
html.fi .flatpickr-calendar .flatpickr-next-month {
  top: 17px !important;
  display: grid !important;
  width: 30px !important;
  height: 30px !important;
  place-items: center !important;
  border-radius: 9px !important;
  color: #3e271a !important;
  fill: #3e271a !important;
  transition: background-color .15s ease, color .15s ease !important;
}
html.fi .flatpickr-calendar .flatpickr-prev-month:hover,
html.fi .flatpickr-calendar .flatpickr-next-month:hover {
  background: #f3e9df !important;
}
html.fi .flatpickr-calendar .flatpickr-weekdays {
  height: 34px !important;
  border-bottom: 1px solid rgba(62, 39, 26, .08) !important;
}
html.fi .flatpickr-calendar span.flatpickr-weekday {
  color: #88776c !important;
  font-size: 11px !important;
  font-weight: 700 !important;
  text-transform: uppercase !important;
}
html.fi .flatpickr-calendar .flatpickr-day {
  max-width: 36px !important;
  height: 36px !important;
  margin: 2px !important;
  border: 1px solid transparent !important;
  border-radius: 11px !important;
  color: #3e271a !important;
  font-size: 13px !important;
  line-height: 34px !important;
  transition: background-color .15s ease, border-color .15s ease, color .15s ease !important;
}
html.fi .flatpickr-calendar .flatpickr-day:hover,
html.fi .flatpickr-calendar .flatpickr-day:focus {
  border-color: transparent !important;
  background: #f3e9df !important;
  color: #3e271a !important;
}
html.fi .flatpickr-calendar .flatpickr-day.today {
  border-color: rgba(62, 39, 26, .45) !important;
  background: #fffaf4 !important;
  font-weight: 700 !important;
}
html.fi .flatpickr-calendar .flatpickr-day.selected,
html.fi .flatpickr-calendar .flatpickr-day.startRange,
html.fi .flatpickr-calendar .flatpickr-day.endRange,
html.fi .flatpickr-calendar .flatpickr-day.selected:hover {
  border-color: #3e271a !important;
  background: #3e271a !important;
  color: #fff !important;
  box-shadow: 0 4px 10px rgba(62, 39, 26, .2) !important;
}
html.fi .flatpickr-calendar .flatpickr-day.prevMonthDay,
html.fi .flatpickr-calendar .flatpickr-day.nextMonthDay {
  color: #b5a69b !important;
}
html.fi .flatpickr-calendar .flatpickr-day.disabled,
html.fi .flatpickr-calendar .flatpickr-day.disabled:hover {
  color: #c9c0ba !important;
  background: transparent !important;
}
@media (max-width: 360px) {
  html.fi .flatpickr-calendar {
    width: min(304px, calc(100vw - 24px)) !important;
  }
}
</style>

<style>
.heregistration-progress {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  color: #334155;
}

.heregistration-progress__intro,
.heregistration-progress__identity,
.heregistration-progress__card-heading,
.heregistration-progress__card-footer {
  display: flex;
  align-items: center;
}

.heregistration-progress__intro {
  justify-content: space-between;
  gap: 1rem;
  padding: 0.25rem 0 0.25rem 0.15rem;
}

.heregistration-progress__title {
  margin: 0;
  color: #3e271a;
  font-size: 1.05rem;
  font-weight: 700;
  line-height: 1.4;
}

.heregistration-progress__subtitle {
  margin: 0.25rem 0 0;
  color: #64748b;
  font-size: 0.8rem;
  line-height: 1.45;
}

.heregistration-progress__target-count {
  flex: 0 0 auto;
  border: 1px solid #e7dcd3;
  border-radius: 999px;
  background: #fbf6f4;
  color: #5d4037;
  padding: 0.45rem 0.75rem;
  font-size: 0.75rem;
  font-weight: 700;
}

.heregistration-progress__summary {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0.75rem;
}

.heregistration-progress__metric {
  display: flex;
  min-width: 0;
  flex-direction: column;
  gap: 0.25rem;
  border: 1px solid #e2e8f0;
  border-radius: 0.85rem;
  background: #f8fafc;
  padding: 0.8rem 1rem;
}

.heregistration-progress__metric--complete {
  border-color: #bbf7d0;
  background: #f0fdf4;
}

.heregistration-progress__metric--pending {
  border-color: #fde68a;
  background: #fffbeb;
}

.heregistration-progress__metric-label {
  color: #64748b;
  font-size: 0.72rem;
  font-weight: 600;
  line-height: 1.35;
}

.heregistration-progress__metric-value {
  color: #334155;
  font-size: 1.35rem;
  line-height: 1.2;
}

.heregistration-progress__metric--complete .heregistration-progress__metric-value {
  color: #15803d;
}

.heregistration-progress__metric--pending .heregistration-progress__metric-value {
  color: #a16207;
}

.heregistration-progress__table-wrap {
  max-height: min(58vh, 38rem);
  overflow: auto;
  border: 1px solid #e2e8f0;
  border-radius: 0.9rem;
  background: #fff;
}

.heregistration-progress__table {
  width: 100%;
  min-width: 48rem;
  border-collapse: separate;
  border-spacing: 0;
  table-layout: fixed;
  text-align: left;
  font-size: 0.8rem;
}

.heregistration-progress__table th {
  position: sticky;
  z-index: 1;
  top: 0;
  border-bottom: 1px solid #e2e8f0;
  background: #f8fafc;
  color: #64748b;
  padding: 0.8rem 0.9rem;
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.045em;
  text-transform: uppercase;
}

.heregistration-progress__table th:nth-child(1) { width: 25%; }
.heregistration-progress__table th:nth-child(2) { width: 32%; }
.heregistration-progress__table th:nth-child(3) { width: 25%; }
.heregistration-progress__table th:nth-child(4) { width: 18%; }

.heregistration-progress__table td {
  border-bottom: 1px solid #f1f5f9;
  padding: 0.7rem 0.9rem;
  vertical-align: middle;
}

.heregistration-progress__table tbody tr:last-child td { border-bottom: 0; }
.heregistration-progress__table tbody tr:hover { background: #faf8f6; }
.heregistration-progress__name { color: #1e293b; font-weight: 600; overflow-wrap: anywhere; }
.heregistration-progress__email { color: #64748b; overflow-wrap: anywhere; }

.heregistration-progress__badge,
.heregistration-progress__account {
  display: inline-flex;
  align-items: center;
  gap: 0.4rem;
  border-radius: 999px;
  padding: 0.35rem 0.6rem;
  font-size: 0.7rem;
  font-weight: 700;
  line-height: 1.25;
  white-space: nowrap;
}

.heregistration-progress__badge--complete,
.heregistration-progress__account--active {
  background: #dcfce7;
  color: #166534;
}

.heregistration-progress__badge--pending {
  background: #fef3c7;
  color: #92400e;
}

.heregistration-progress__account--inactive {
  background: #f1f5f9;
  color: #475569;
}

.heregistration-progress__badge-dot {
  width: 0.4rem;
  height: 0.4rem;
  flex: 0 0 auto;
  border-radius: 50%;
  background: currentColor;
}

.heregistration-progress__cards { display: none; }

.heregistration-progress__empty {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.35rem;
  border: 1px dashed #cbd5e1;
  border-radius: 1rem;
  background: #f8fafc;
  padding: 2rem 1rem;
  text-align: center;
}

.heregistration-progress__empty strong { color: #334155; font-size: 0.9rem; }
.heregistration-progress__empty span { color: #64748b; font-size: 0.78rem; }

@media (max-width: 767px) {
  .heregistration-progress { gap: 0.8rem; }
  .heregistration-progress__intro { align-items: flex-start; }
  .heregistration-progress__title { font-size: 0.95rem; }
  .heregistration-progress__subtitle { font-size: 0.75rem; }
  .heregistration-progress__target-count { padding: 0.35rem 0.55rem; font-size: 0.68rem; }
  .heregistration-progress__summary { gap: 0.45rem; }
  .heregistration-progress__metric { padding: 0.65rem 0.6rem; }
  .heregistration-progress__metric-label { font-size: 0.63rem; }
  .heregistration-progress__metric-value { font-size: 1.15rem; }
  .heregistration-progress__table-wrap { display: none; }
  .heregistration-progress__cards { display: grid; max-height: 52vh; gap: 0.65rem; overflow-y: auto; padding: 0.1rem 0.15rem 0.35rem; }
  .heregistration-progress__card { border: 1px solid #e2e8f0; border-radius: 0.9rem; background: #fff; padding: 0.8rem; }
  .heregistration-progress__card-heading { justify-content: space-between; gap: 0.5rem; }
  .heregistration-progress__identity { min-width: 0; gap: 0.65rem; }
  .heregistration-progress__avatar { display: grid; width: 2.25rem; height: 2.25rem; flex: 0 0 auto; place-items: center; border-radius: 0.7rem; background: #f5ede8; color: #5d4037; font-size: 0.9rem; font-weight: 700; }
  .heregistration-progress__person { min-width: 0; }
  .heregistration-progress__person h4 { margin: 0; color: #1e293b; font-size: 0.78rem; font-weight: 700; line-height: 1.35; overflow-wrap: anywhere; }
  .heregistration-progress__person p { margin: 0.2rem 0 0; color: #64748b; font-size: 0.68rem; line-height: 1.35; overflow-wrap: anywhere; }
  .heregistration-progress__card-footer { align-items: stretch; flex-direction: column; gap: 0.5rem; margin-top: 0.7rem; border-top: 1px solid #f1f5f9; padding-top: 0.6rem; color: #64748b; font-size: 0.68rem; }
  .heregistration-progress__card-status-row { display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; }
  .heregistration-progress__badge { padding: 0.3rem 0.45rem; font-size: 0.62rem; }
}
</style>

@once
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    />
@endonce
<style>
/* Sidebar: dark brown background, white text/icons */
.fi-main-sidebar,
.fi-sidebar {
  background-color: #3E271A !important;
}
.fi-main-sidebar .fi-sidebar-header,
.fi-sidebar .fi-sidebar-header {
  background-color: transparent !important;
  padding-bottom: 0.75rem;
}
.fi-sidebar .fi-sidebar-nav,
.fi-main-sidebar .fi-sidebar-nav {
  color: #ffffff !important;
  padding: 0.5rem 0.75rem 1rem;
}
.fi-sidebar .fi-sidebar-item {
  margin: 0.2rem 0;
}
.fi-sidebar .fi-sidebar-item-btn,
.fi-sidebar .fi-sidebar-item-label,
.fi-sidebar a,
.fi-sidebar .fi-sidebar-group-label {
  color: #ffffff !important;
}
.fi-sidebar .fi-sidebar-item-btn {
  border-radius: 999px !important;
  padding: 0.7rem 0.9rem !important;
  transition: all 0.2s ease;
}
.fi-sidebar .fi-sidebar-item-btn:hover,
.fi-sidebar .fi-sidebar-item-btn:focus {
  background-color: rgba(255,255,255,0.12) !important;
}
.fi-sidebar .fi-sidebar-item-icon svg,
.fi-sidebar .fi-sidebar-item-icon,
.fi-sidebar .fi-icon {
  color: #ffffff !important;
  fill: #ffffff !important;
  stroke: #ffffff !important;
}
.fi-sidebar .fi-sidebar-group-label {
  margin: 0.6rem 0.4rem 0.25rem;
  font-size: 0.75rem;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  opacity: 0.8;
}
.fi-sidebar .fi-sidebar-footer {
  color: #ffffff !important;
}

/* Make active/open menu items look like clear selected cards */
.fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn,
.fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn,
.fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
.fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn {
  background-color: #f8f4ea !important;
  color: #3E271A !important;
  box-shadow: inset 0 0 0 1px rgba(62,39,26,0.08);
}
.fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-label,
.fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-label,
.fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
.fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-sidebar-item-label {
  color: #3E271A !important;
}
.fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-icon svg,
.fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-icon svg,
.fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon svg,
.fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-sidebar-item-icon svg {
  fill: #3E271A !important;
  stroke: #3E271A !important;
}

/* On small screens ensure the logo/brand text in the sidebar is white */
@media (max-width: 767px) {
  .fi-sidebar .fi-sidebar-header-logo-ctn .fi-logo {
    color: #ffffff !important;
  }
  .fi-sidebar .fi-sidebar-header-logo-ctn .fi-logo div,
  .fi-sidebar .fi-sidebar-header-logo-ctn .fi-logo span {
    color: #ffffff !important;
  }
  .fi-sidebar .fi-sidebar-header-logo-ctn .fi-logo [style] {
    color: #ffffff !important;
  }
}

@media (max-width: 767px) {
  .fi-topbar {
    align-items: center;
  }

  .fi-topbar-open-sidebar-btn,
  .fi-topbar-close-sidebar-btn {
    order: -1 !important;
    margin-inline-end: 0.75rem !important;
  }

  .fi-topbar-start {
    order: 0 !important;
  }
}

/* Topbar user avatar portrait ratio */
html.fi .fi-topbar .fi-user-menu-trigger {
  align-items: center;
  display: inline-flex;
  gap: 0.5rem;
  padding: 0.25rem 0.4rem;
}

html.fi .fi-topbar .fi-user-menu-trigger-avatar-wrapper {
  width: 2.25rem;
  height: 3rem;
  min-width: 2.25rem;
  border-radius: 0.75rem;
  overflow: hidden;
}

html.fi .fi-topbar .fi-user-menu-trigger-avatar-wrapper .fi-avatar {
  width: 100% !important;
  height: 100% !important;
  border-radius: 0 !important;
  object-fit: cover !important;
}

html.fi .fi-topbar .fi-user-menu-trigger-avatar-wrapper .fi-avatar img {
  object-fit: cover !important;
}

html.fi .fi-topbar .fi-user-menu-trigger-name {
  color: #3E271A;
  font-size: 0.875rem;
  font-weight: 600;
  white-space: normal;
  max-width: 12rem;
  overflow: visible;
  text-overflow: unset;
  word-break: break-word;
  line-height: 1.15;
}

html.fi .fi-topbar .fi-user-menu-trigger {
  min-width: 10rem;
  padding: 0.25rem 0.75rem;
}

html.fi .fi-topbar-end .filament-panel-topbar-actions {
  display: inline-flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  gap: 0.25rem !important;
  margin-inline-end: 0.5rem !important;
  position: relative !important;
  visibility: visible !important;
  opacity: 1 !important;
}

html.fi .fi-topbar-end {
  display: flex !important;
  align-items: center !important;
  gap: 0.25rem !important;
}

html.fi .fi-topbar-end .filament-panel-topbar-actions > button,
html.fi .fi-topbar-end .filament-panel-topbar-actions [data-notification-toggle] {
  display: inline-flex !important;
  visibility: visible !important;
}

/* Remove the brown close-button circle from confirmation and action modals. */
html.fi .fi-modal-close-btn,
html.fi .fi-modal-close-btn:hover,
html.fi .fi-modal-close-btn:focus {
  border: 0 !important;
  border-radius: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
  color: #75665c !important;
}

html.fi .fi-modal-close-btn:hover,
html.fi .fi-modal-close-btn:focus-visible {
  background: #f5ede8 !important;
  color: #3e271a !important;
}

html.fi .fi-dropdown-panel {
  min-width: 14rem !important;
  width: auto !important;
  background-color: #ffffff !important;
  border: 1px solid rgba(93, 64, 55, 0.1) !important;
  border-radius: 1rem !important;
  box-shadow: 0 24px 60px rgba(15, 23, 42, 0.08) !important;
  padding: 0 !important;
  overflow: hidden !important;
}

/* Let Select option menus escape filter popovers and keep their own scroll. */
html.fi .fi-dropdown-panel:has(.fi-select-input) {
  overflow: visible !important;
}

html.fi .fi-select-input .fi-dropdown-panel.fi-scrollable {
  max-height: min(15rem, 42vh) !important;
  overflow-x: hidden !important;
  overflow-y: auto !important;
  overscroll-behavior: contain;
  scrollbar-width: thin;
  scrollbar-color: rgba(62, 39, 26, .32) transparent;
}

html.fi .fi-dropdown-list {
  padding: 0 !important;
}

html.fi .fi-dropdown-list-item {
  padding: 0.75rem 1rem !important;
  color: #334155 !important;
  border-top: 1px solid transparent !important;
  background-color: transparent !important;
  display: flex !important;
  align-items: center !important;
  justify-content: flex-start !important;
  gap: 0.75rem !important;
  min-width: 0 !important;
  width: 100% !important;
}

html.fi .fi-dropdown-list-item:hover,
html.fi .fi-dropdown-list-item:focus-visible {
  background-color: #F5F5DC !important;
}

html.fi .fi-dropdown-panel .fi-dropdown-list-item-logout:hover,
html.fi .fi-dropdown-panel .fi-dropdown-list-item-logout:focus-visible,
html.fi .fi-dropdown-panel .fi-dropdown-list-item-logout button:hover,
html.fi .fi-dropdown-panel .fi-dropdown-list-item-logout button:focus-visible,
html.fi .fi-dropdown-panel .fi-dropdown-list-item-logout:hover .fi-dropdown-list-item-label,
html.fi .fi-dropdown-panel .fi-dropdown-list-item-logout:focus-visible .fi-dropdown-list-item-label {
  background-color: #fee2e2 !important;
  color: #b91c1c !important;
  background-image: none !important;
}
html.fi .fi-dropdown-panel .fi-dropdown-list-item-logout button {
  background-color: transparent !important;
}

html.fi .fi-dropdown-list-item-label {
  color: #334155 !important;
  display: block !important;
  width: 100% !important;
  white-space: normal !important;
  word-break: break-word !important;
}

html.fi .fi-dropdown-list-item svg {
  flex-shrink: 0 !important;
}

html.fi .fi-dropdown-header {
  padding: 1rem 1rem !important;
  border-bottom: 1px solid rgba(93, 64, 55, 0.1) !important;
  color: #334155 !important;
  background-color: #ffffff !important;
  white-space: normal !important;
}

html.fi .fi-dropdown-header p {
  white-space: normal !important;
  word-break: break-word !important;
}

html.fi .fi-dropdown-header .text-left {
  display: flex !important;
  flex-direction: column !important;
  gap: 0.125rem !important;
}

html.fi .fi-topbar .fi-user-menu-trigger {
  background-color: #ffffff;
  border: 1px solid rgba(93, 64, 55, 0.1);
  border-radius: 9999px;
  padding: 0.25rem 0.5rem;
}
</style>
<style>
/* Stronger overrides for active/open sidebar buttons — target labels, icons, SVG & paths */
html.fi .fi-main-sidebar .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn,
html.fi .fi-main-sidebar .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn,
html.fi .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn,
html.fi .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn {
  color: #3E271A !important;
}

html.fi .fi-main-sidebar .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn .fi-sidebar-item-label,
html.fi .fi-main-sidebar .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn .fi-sidebar-item-label,
html.fi .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn .fi-sidebar-item-label,
html.fi .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn .fi-sidebar-item-label {
  color: #3E271A !important;
}

html.fi .fi-main-sidebar .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn .fi-sidebar-item-icon,
html.fi .fi-main-sidebar .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn .fi-sidebar-item-icon,
html.fi .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn .fi-sidebar-item-icon,
html.fi .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn .fi-sidebar-item-icon,
html.fi .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn .fi-icon,
html.fi .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn .fi-icon {
  color: #3E271A !important;
  fill: #3E271A !important;
  stroke: #3E271A !important;
}

html.fi .fi-main-sidebar .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn .fi-sidebar-item-icon svg,
html.fi .fi-main-sidebar .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn .fi-sidebar-item-icon svg,
html.fi .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn .fi-sidebar-item-icon svg,
html.fi .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn .fi-sidebar-item-icon svg,
html.fi .fi-sidebar .fi-sidebar-item-active .fi-sidebar-item-btn .fi-icon svg,
html.fi .fi-sidebar .fi-sidebar-item-open .fi-sidebar-item-btn .fi-icon svg {
  fill: #3E271A !important;
  stroke: #3E271A !important;
}

html.fi .fi-sidebar .fi-sidebar-item-btn .fi-sidebar-item-icon svg path,
html.fi .fi-sidebar .fi-sidebar-item-btn .fi-sidebar-item-icon svg circle,
html.fi .fi-sidebar .fi-sidebar-item-btn .fi-sidebar-item-icon svg rect,
html.fi .fi-sidebar .fi-sidebar-item-btn .fi-icon svg path,
html.fi .fi-sidebar .fi-sidebar-item-btn .fi-icon svg circle,
html.fi .fi-sidebar .fi-sidebar-item-btn .fi-icon svg rect {
  fill: #3E271A !important;
  stroke: #3E271A !important;
}

/* Filament renders the icon as the SVG root and marks active links with fi-active. */
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon,
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-icon,
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon svg,
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-icon svg,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-sidebar-item-icon,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-icon,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-sidebar-item-icon svg,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-icon svg {
  color: #3E271A !important;
  fill: #3E271A !important;
  stroke: #3E271A !important;
}

html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon path,
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon circle,
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon rect,
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-icon path,
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-icon circle,
html.fi .fi-sidebar .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-icon rect,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-sidebar-item-icon path,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-sidebar-item-icon circle,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-sidebar-item-icon rect,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-icon path,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-icon circle,
html.fi .fi-sidebar .fi-sidebar-item.fi-sidebar-item-has-active-child-items > .fi-sidebar-item-btn .fi-icon rect {
  fill: #3E271A !important;
  stroke: #3E271A !important;
}

/* Aggressive page-content overrides for user menu pages */
html.fi .fi-page-main {
  padding: 0 !important;
}

html.fi .fi-page-content {
  padding: 0 !important;
}

html.fi .fi-page-content > div,
html.fi .fi-page-content > form,
html.fi .fi-page-content > section,
html.fi .fi-user-page-shell > div,
html.fi .fi-user-page-shell > form,
html.fi .fi-user-page-shell > section {
  padding: 1rem !important;
  background: #ffffff !important;
  border-radius: 24px !important;
  box-shadow: 0 8px 24px rgba(62, 39, 26, 0.08) !important;
  border: 1px solid rgba(62, 39, 26, 0.12) !important;
}

html.fi .fi-user-page-shell {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 0.25rem 0 0;
}

html.fi .fi-page-content h1,
html.fi .fi-page-content h2,
html.fi .fi-page-content h3,
html.fi .fi-page-content h4 {
  color: #3E271A !important;
}

html.fi .fi-page-content p,
html.fi .fi-page-content label,
html.fi .fi-page-content button,
html.fi .fi-page-content .fi-btn,
html.fi .fi-page-content .btn {
  color: #5b4b3d !important;
}

html.fi .fi-page-content button,
html.fi .fi-page-content .fi-btn,
html.fi .fi-page-content .btn {
  border-radius: 999px !important;
}

/* Form controls and button styling */
html.fi .fi-page-content input,
html.fi .fi-page-content textarea,
html.fi .fi-page-content select,
html.fi .fi-page-content .fi-input,
html.fi .fi-page-content .fi-textarea,
html.fi .fi-page-content .fi-select {
  border: 1px solid rgba(62, 39, 26, 0.2) !important;
  border-radius: 14px !important;
  padding: 0.7rem 0.9rem !important;
  background-color: #fff !important;
  color: #3E271A !important;
  box-shadow: inset 0 1px 2px rgba(0,0,0,0.03) !important;
}

html.fi .fi-page-content input:focus,
html.fi .fi-page-content textarea:focus,
html.fi .fi-page-content select:focus {
  border-color: #3E271A !important;
  box-shadow: 0 0 0 3px rgba(62,39,26,0.12) !important;
  outline: none !important;
}

html.fi .fi-page-content button,
html.fi .fi-page-content .fi-btn,
html.fi .fi-page-content .btn,
html.fi .fi-page-content .fi-action-group button {
  background-color: #3E271A !important;
  color: #ffffff !important;
  border: 1px solid #3E271A !important;
  padding: 0.7rem 1rem !important;
  font-weight: 600 !important;
  box-shadow: 0 4px 10px rgba(62,39,26,0.12) !important;
}

html.fi .fi-page-content button:hover,
html.fi .fi-page-content .fi-btn:hover,
html.fi .fi-page-content .btn:hover {
  background-color: #2b1b10 !important;
  border-color: #2b1b10 !important;
}
html.fi .fi-page-content .fi-input-wrp-actions .fi-icon-btn {
  align-items: center !important;
  justify-content: center !important;
  width: 2rem !important;
  min-width: 2rem !important;
  height: 2rem !important;
  padding: 0 !important;
  color: #ffffff !important;
}
html.fi .fi-page-content .fi-input-wrp-actions .fi-icon-btn svg,
html.fi .fi-page-content .fi-input-wrp-actions .fi-icon-btn .fi-icon {
  display: block !important;
  width: 1.125rem !important;
  height: 1.125rem !important;
  color: #ffffff !important;
  fill: none !important;
  stroke: currentColor !important;
}

html.fi .fi-page-content .fi-checkbox,
html.fi .fi-page-content .fi-radio {
  accent-color: #3E271A !important;
}

html.fi .fi-page-content .presensi-target-toggle .fi-fo-toggle-buttons-btn-ctn > label {
  align-items: center !important;
  background: #fff !important;
  border: 1px solid #cbbcaf !important;
  box-shadow: none !important;
  color: #3E271A !important;
  display: inline-flex !important;
  gap: 0.45rem !important;
}

html.fi .fi-page-content .presensi-target-toggle .fi-fo-toggle-buttons-btn-ctn > input:checked + label {
  background: #3E271A !important;
  border-color: #3E271A !important;
  box-shadow: 0 0 0 2px #c9a227 !important;
  color: #fff !important;
}

html.fi .fi-page-content .presensi-target-toggle .fi-fo-toggle-buttons-btn-ctn > input:checked + label::after {
  content: '✓';
  font-size: 0.9rem;
  font-weight: 800;
}

html.fi .fi-page-content .presensi-target-toggle .fi-fo-toggle-buttons-btn-ctn > input:focus-visible + label {
  outline: 2px solid #c9a227 !important;
  outline-offset: 3px !important;
}

html.fi .fi-page-content .fi-fo-rich-editor-panel p,
html.fi .fi-page-content .fi-fo-rich-editor-panel span,
html.fi .fi-page-content [x-ref="fileInput"] ~ *,
html.fi .fi-page-content .fi-fo-file-upload p,
html.fi .fi-page-content .fi-fo-file-upload span {
  color: #ffffff !important;
}
html.fi .fi-page-content .fi-fo-file-upload .filepond--file-action-button.filepond--action-remove-item {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 2rem !important;
  height: 2rem !important;
  min-width: 2rem !important;
  padding: 0 !important;
  border: 1px solid rgba(255, 255, 255, 0.35) !important;
  border-radius: 9999px !important;
  background: #3E271A !important;
  color: #ffffff !important;
  font-size: 0 !important;
  line-height: 1 !important;
}
html.fi .fi-page-content .fi-fo-file-upload .filepond--file-action-button.filepond--action-remove-item svg {
  display: none !important;
}
html.fi .fi-page-content .fi-fo-file-upload .filepond--file-action-button.filepond--action-remove-item::before {
  content: '×';
  display: block;
  color: #ffffff;
  font-size: 1.5rem;
  font-weight: 400;
  line-height: 1;
}

html.fi .fi-page-content .fi-tabs:not(.fi-vertical) {
  display: flex !important;
  flex-direction: row !important;
  flex-wrap: nowrap !important;
  align-items: center !important;
  justify-content: flex-start !important;
  width: 100% !important;
  max-width: 100% !important;
  gap: 0.5rem !important;
  overflow-x: auto !important;
}

html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item {
  display: inline-flex !important;
  flex: 0 0 auto !important;
  width: auto !important;
  min-width: max-content;
  padding: 0.65rem 1rem !important;
  border: 1px solid rgba(62, 39, 26, 0.18) !important;
  border-radius: 9999px !important;
  background-color: #FAF3EB !important;
  color: #3E271A !important;
  box-shadow: none !important;
}

html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item:hover {
  border-color: rgba(62, 39, 26, 0.35) !important;
  background-color: #efe4d4 !important;
}

html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item.fi-active {
  border-color: #3E271A !important;
  background-color: #3E271A !important;
  color: #ffffff !important;
}

html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item-label {
  color: #3E271A !important;
}

html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item.fi-active .fi-tabs-item-label {
  color: #ffffff !important;
}

html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item svg,
html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item svg path,
html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item svg circle {
  color: #3E271A !important;
  fill: #3E271A !important;
  stroke: #3E271A !important;
}

html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item.fi-active svg,
html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item.fi-active svg path,
html.fi .fi-page-content .fi-tabs:not(.fi-vertical) .fi-tabs-item.fi-active svg circle {
  color: #ffffff !important;
  fill: #ffffff !important;
  stroke: #ffffff !important;
}

html.fi .fi-resource-users .fi-header-actions-ctn {
  flex: 1 1 30rem !important;
  min-width: 0 !important;
  gap: 0.5rem !important;
}

html.fi .fi-resource-users .fi-header-actions-ctn > .fi-ac {
  flex: 1 1 auto !important;
  min-width: 0 !important;
  justify-content: flex-end !important;
  gap: 0.5rem !important;
}

html.fi .fi-resource-users .fi-header-actions-ctn .fi-btn {
  max-width: 100%;
  white-space: normal !important;
}

@media (max-width: 767px) {
  html.fi .fi-resource-users .fi-header-actions-ctn {
    flex-basis: 100% !important;
    justify-content: flex-start !important;
  }

  html.fi .fi-resource-users .fi-header-actions-ctn > .fi-ac {
    justify-content: flex-start !important;
  }
}

html.fi .fi-page-content .fi-ta-ctn,
html.fi .fi-page-content .fi-ta-content-ctn {
  min-width: 0 !important;
  max-width: 100% !important;
}

html.fi .fi-page-content .fi-ta-content-ctn {
  overflow-x: auto !important;
  overscroll-behavior-x: contain;
  -webkit-overflow-scrolling: touch;
  scrollbar-width: thin;
}

html.fi .fi-page-content .fi-ta-content-ctn::-webkit-scrollbar {
  height: 0.65rem;
}
</style>
<style>
/* Strong overrides for checkbox inputs rendered by Filament forms
   Targets inputs with class .fi-checkbox-input (e.g. Samakan dengan Domisili) */
input.fi-checkbox-input {
  background-color: #FAF3EB !important; /* cream */
  background-image: none !important;
  border: 1px solid rgba(62,39,26,0.08) !important;
  box-shadow: none !important;
  width: calc(var(--spacing) * 4) !important;
  height: calc(var(--spacing) * 4) !important;
  appearance: none !important;
  border-radius: .5rem !important;
}

/* Checked / active */
input.fi-checkbox-input:checked,
input.fi-checkbox-input:indeterminate {
  background-color: #3E271A !important; /* brown */
  background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg viewBox='0 0 16 16' fill='%23fff' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 0 1 0 1.414l-5 5a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L6.5 9.086l4.293-4.293a1 1 0 0 1 1.414 0z'/%3E%3C/svg%3E") !important;
  background-repeat: no-repeat !important;
  background-position: center !important;
  border-color: transparent !important;
}

/* Ensure disabled state remains visible */
input.fi-checkbox-input:disabled {
  background-color: #F3EDE6 !important;
  opacity: 0.95 !important;
}
</style>
<style>
/* Specific target for the Samakan dengan Domisili checkbox input */
input.samakan-domisili-checkbox {
  background-color: #FAF3EB !important;
  border-radius: .5rem !important;
  border: 1px solid rgba(62,39,26,0.08) !important;
}

input.samakan-domisili-checkbox:checked {
  background-color: #3E271A !important;
  background-image: url("data:image/svg+xml;charset=utf-8,%3Csvg viewBox='0 0 16 16' fill='%23fff' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M12.207 4.793a1 1 0 0 1 0 1.414l-5 5a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L6.5 9.086l4.293-4.293a1 1 0 0 1 1.414 0z'/%3E%3C/svg%3E") !important;
  background-repeat: no-repeat !important;
  background-position: center !important;
}
</style>
