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
@media (max-width: 480px) {
  html.fi .fi-topbar .fi-logo {
    flex: 0 0 auto !important;
    gap: 0 !important;
  }

  html.fi .fi-topbar .fi-logo-copy {
    display: none !important;
  }

  html.fi .fi-topbar {
    box-sizing: border-box !important;
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: .15rem !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 3.75rem !important;
    height: 3.75rem !important;
    padding: .25rem .4rem !important;
    overflow: visible !important;
  }

  html.fi .fi-topbar-open-sidebar-btn,
  html.fi .fi-topbar-close-sidebar-btn {
    flex: 0 0 1.9rem !important;
    width: 1.9rem !important;
    min-width: 1.9rem !important;
    margin: 0 .15rem 0 0 !important;
  }

  html.fi .fi-topbar-start {
    display: flex !important;
    flex: 1 1 auto !important;
    align-items: center !important;
    min-width: 0 !important;
    width: auto !important;
    margin: 0 !important;
    gap: .15rem !important;
  }

  html.fi .fi-topbar > a[aria-label^="Beranda Dasbor"],
  html.fi .fi-topbar-start > a[aria-label^="Beranda Dasbor"] {
    display: flex !important;
    flex: 0 1 6.1rem !important;
    width: 6.1rem !important;
    min-width: 0 !important;
    max-width: 6.1rem !important;
    margin: 0 !important;
  }

  html.fi .fi-topbar > a[aria-label^="Beranda Dasbor"] img,
  html.fi .fi-topbar-start > a[aria-label^="Beranda Dasbor"] img {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    height: auto !important;
    max-height: 1.45rem !important;
    object-fit: contain !important;
  }

  html.fi .fi-topbar-end {
    display: flex !important;
    flex: 0 0 auto !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: .12rem !important;
    width: auto !important;
    min-width: 0 !important;
    max-width: none !important;
    margin: 0 0 0 auto !important;
    white-space: nowrap !important;
  }

  html.fi .fi-topbar-end .filament-panel-topbar-actions {
    display: inline-flex !important;
    flex: 0 0 auto !important;
    align-items: center !important;
    gap: 0 !important;
    width: auto !important;
    margin: 0 !important;
  }

  html.fi .fi-topbar-end .filament-panel-topbar-actions > button,
  html.fi .fi-topbar-end .filament-panel-topbar-actions [data-notification-toggle],
  html.fi .fi-topbar-end .filament-panel-topbar-actions .panel-search-trigger {
    box-sizing: border-box !important;
    flex: 0 0 1.75rem !important;
    width: 1.75rem !important;
    height: 2.25rem !important;
    min-width: 1.75rem !important;
    padding: 0 !important;
  }

  html.fi .fi-topbar-end .filament-panel-topbar-actions [data-notification-center] {
    flex: 0 0 1.75rem !important;
    width: 1.75rem !important;
    min-width: 1.75rem !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock {
    box-sizing: border-box !important;
    flex: 0 0 5.2rem !important;
    width: 5.2rem !important;
    min-width: 5.2rem !important;
    max-width: 5.2rem !important;
    min-height: 2.65rem !important;
    padding: .2rem .35rem !important;
    gap: 0 !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__icon {
    display: none !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__content {
    min-width: 0 !important;
    width: 100% !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__date {
    display: block !important;
    max-width: 4.4rem !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    font-size: .55rem !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__time {
    font-size: .62rem !important;
    line-height: 1.1 !important;
    white-space: nowrap !important;
  }

  html.fi .fi-topbar-end .fi-user-menu-trigger {
    box-sizing: border-box !important;
    display: inline-flex !important;
    flex: 0 0 2.2rem !important;
    align-items: center !important;
    justify-content: center !important;
    width: 2.2rem !important;
    height: 2.2rem !important;
    min-width: 2.2rem !important;
    max-width: 2.2rem !important;
    padding: 0 !important;
    border-radius: .7rem !important;
  }

  html.fi .fi-topbar-end .fi-user-menu-trigger-avatar-wrapper,
  html.fi .fi-topbar-end .fi-user-menu-trigger-name {
    display: none !important;
  }

  html.fi .fi-topbar-end .fi-user-menu-trigger::before {
    content: '' !important;
    display: block !important;
    flex: 0 0 1.1rem !important;
    width: 1.1rem !important;
    height: .9rem !important;
    background:
      linear-gradient(currentColor, currentColor) left top / 100% 2px no-repeat,
      linear-gradient(currentColor, currentColor) left center / 100% 2px no-repeat,
      linear-gradient(currentColor, currentColor) left bottom / 100% 2px no-repeat !important;
  }
}

@media (max-width: 360px) {
  html.fi .fi-topbar > a[aria-label^="Beranda Dasbor"],
  html.fi .fi-topbar-start > a[aria-label^="Beranda Dasbor"] {
    flex-basis: 5.2rem !important;
    width: 5.2rem !important;
    max-width: 5.2rem !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock {
    flex-basis: 5rem !important;
    width: 5rem !important;
    min-width: 5rem !important;
    max-width: 5rem !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__date {
    max-width: 4.2rem !important;
  }
}
</style>
<style>
html.fi .fi-page-content select.year-select-control {
  appearance: none !important;
  min-width: 8rem !important;
  min-height: 2.75rem !important;
  padding: .65rem 2.6rem .65rem 1rem !important;
  border: 1px solid #dfd2c6 !important;
  border-radius: .9rem !important;
  background-color: #fffdf9 !important;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none'%3E%3Cpath d='m5 7.5 5 5 5-5' stroke='%235d4037' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") !important;
  background-repeat: no-repeat !important;
  background-position: right .85rem center !important;
  background-size: 1rem !important;
  color: #3e271a !important;
  font-size: .92rem !important;
  font-weight: 650 !important;
  line-height: 1.25 !important;
  box-shadow: 0 2px 5px rgb(62 39 26 / 5%) !important;
  cursor: pointer !important;
  transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease !important;
}

html.fi .fi-page-content select.year-select-control:hover {
  border-color: #b89a82 !important;
  background-color: #fff !important;
}

html.fi .fi-page-content select.year-select-control:focus-visible {
  border-color: #9b7658 !important;
  outline: 0 !important;
  box-shadow: 0 0 0 3px rgb(201 162 39 / 20%) !important;
}

html.fi .fi-page-content select.year-select-control option {
  background: #fffdf9 !important;
  color: #3e271a !important;
  font-weight: 500 !important;
}
</style>
<style>
/* Attendance report pages need their own layout rules inside the Filament panel. */
html.fi .fi-page:has(.attendance-activity-detail) .fi-page-header-main-ctn {
  padding-top: 1rem !important;
}

html.fi .attendance-report-page {
  display: flex;
  min-width: 0;
  flex-direction: column;
  gap: 1rem;
  color: #29231f;
}

html.fi .attendance-activity-detail__overview,
html.fi .attendance-activity-detail__attendees,
html.fi .attendance-recap-page > div:last-child,
html.fi .attendance-matrix-page > .space-y-6 > section {
  overflow: hidden;
  border: 1px solid #e7ded4;
  border-radius: 1.25rem;
  background: #fff;
  box-shadow: 0 8px 24px rgba(62, 39, 26, .07);
}

html.fi .attendance-activity-detail__overview {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: .85rem 1rem;
  padding: 1.25rem;
}

html.fi .attendance-activity-detail__field {
  display: flex;
  min-width: 0;
  flex-direction: column;
  gap: .3rem;
  padding: .85rem 1rem;
  border: 1px solid #efe8e1;
  border-radius: .9rem;
  background: #fffdfa;
}

html.fi .attendance-activity-detail__field span {
  color: #89776a;
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: .055em;
  text-transform: uppercase;
}

html.fi .attendance-activity-detail__field strong {
  overflow-wrap: anywhere;
  color: #33251e;
  font-size: .92rem;
  font-weight: 600;
  line-height: 1.5;
}

html.fi .attendance-activity-detail__field--description {
  grid-column: 1 / -1;
}

html.fi .attendance-activity-detail__heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: 1rem 1.25rem;
  border-bottom: 1px solid #eee7df;
}

html.fi .attendance-activity-detail__heading h2 {
  margin: 0;
  color: #33251e !important;
  font-size: 1rem;
  font-weight: 700;
}

html.fi .attendance-activity-detail__heading > span {
  flex: 0 0 auto;
  padding: .35rem .7rem;
  border-radius: 999px;
  background: #f5eee7;
  color: #654b3b;
  font-size: .75rem;
  font-weight: 700;
}

html.fi .attendance-activity-detail__empty {
  padding: 2rem 1rem;
  color: #75685f;
  text-align: center;
}

html.fi .attendance-activity-detail__table-wrap,
html.fi .attendance-recap-table-wrap,
html.fi .attendance-matrix-page .max-w-full.overflow-x-auto {
  max-width: 100%;
  overflow-x: auto;
  overscroll-behavior-x: contain;
  -webkit-overflow-scrolling: touch;
}

html.fi .attendance-activity-detail__table,
html.fi .attendance-recap-table {
  width: 100%;
  min-width: 700px;
  border-collapse: separate;
  border-spacing: 0;
  text-align: left;
}

html.fi .attendance-activity-detail__table thead,
html.fi .attendance-recap-table thead {
  background: #f7f3ee;
}

html.fi .attendance-activity-detail__table th,
html.fi .attendance-recap-table th {
  padding: .85rem 1rem;
  color: #746256;
  font-size: .72rem;
  font-weight: 700;
  letter-spacing: .045em;
  text-transform: uppercase;
  white-space: nowrap;
}

html.fi .attendance-activity-detail__table td,
html.fi .attendance-recap-table td {
  padding: .9rem 1rem;
  border-top: 1px solid #f0ebe6;
  color: #5c5149;
  font-size: .875rem;
  line-height: 1.45;
  vertical-align: middle;
}

html.fi .attendance-activity-detail__table tbody tr:hover,
html.fi .attendance-recap-table tbody tr:hover {
  background: #fffaf3;
}

html.fi .attendance-activity-detail__name,
html.fi .attendance-recap-table__name {
  color: #33251e !important;
  font-weight: 650;
}

html.fi .attendance-activity-detail__nowrap,
html.fi .attendance-recap-table__nowrap {
  white-space: nowrap;
}

html.fi .attendance-recap-year {
  display: flex;
  align-items: center;
  gap: .75rem;
  padding: 1rem 1.1rem;
  border: 1px solid #e7ded4;
  border-radius: 1.1rem;
  background: #fff;
}

html.fi .attendance-recap-year label {
  color: #6b594d !important;
  font-size: .85rem;
  font-weight: 650;
}

html.fi .attendance-recap-year select {
  min-width: 7rem;
  margin: 0 !important;
  padding: .55rem .8rem !important;
  border: 1px solid #e1d7ce !important;
  border-radius: .75rem !important;
  background: #fffdfa !important;
  box-shadow: none !important;
}

html.fi .attendance-recap-table {
  min-width: 760px;
}

html.fi .attendance-recap-table th:nth-child(1) { min-width: 15rem; }
html.fi .attendance-recap-table th:nth-child(2) { min-width: 7rem; }
html.fi .attendance-recap-table th:nth-child(3) { min-width: 11rem; }
html.fi .attendance-recap-table th:nth-child(n + 4) { text-align: center; }
html.fi .attendance-recap-table td:nth-child(n + 4) { text-align: center; }
html.fi .attendance-recap-table__present { color: #16804a !important; font-weight: 700; }
html.fi .attendance-recap-table__absent { color: #c2413b !important; font-weight: 700; }
html.fi .attendance-recap-table__detail a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: .4rem .8rem;
  border: 1px solid #e5d7c9;
  border-radius: 999px;
  color: #684b36 !important;
  font-size: .8rem;
  font-weight: 700;
  text-decoration: none;
}
html.fi .attendance-recap-table__detail a:hover { background: #f7eee5; }

html.fi .attendance-matrix-controls {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: .7rem;
  padding: .9rem 1rem;
  border: 1px solid #e7ded4;
  border-radius: 1rem;
  background: #fff;
}

html.fi .attendance-matrix-controls label,
html.fi .attendance-matrix-controls p {
  margin: 0;
  color: #6b594d !important;
  font-size: .82rem;
}

html.fi .attendance-matrix-controls select {
  min-width: 7rem;
  margin: 0 !important;
  padding: .55rem .8rem !important;
  border: 1px solid #e1d7ce !important;
  border-radius: .75rem !important;
  background: #fffdfa !important;
  box-shadow: none !important;
}

html.fi .attendance-matrix-page .space-y-6 {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

html.fi .attendance-matrix-month-toolbar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: .75rem;
  padding: .85rem 1rem;
  border-bottom: 1px solid #eee7df;
  background: #fffdfa;
}

html.fi .attendance-matrix-month-toolbar > span {
  color: #766458;
  font-size: .78rem;
  font-weight: 600;
}

html.fi .attendance-matrix-page .space-y-6 > section a {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 2rem;
  padding: .4rem .75rem;
  border: 1px solid #e4d9cf;
  border-radius: .65rem;
  background: #fff;
  color: #5d4037 !important;
  font-size: .75rem;
  font-weight: 650;
  text-decoration: none;
}

html.fi .attendance-matrix-table {
  width: max-content;
  min-width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  text-align: left;
  font-size: .78rem;
}

html.fi .attendance-matrix-table thead { background: #f7f3ee; }
html.fi .attendance-matrix-table th,
html.fi .attendance-matrix-table td {
  padding: .65rem .7rem;
  border-bottom: 1px solid #f0ebe6;
  color: #5c5149;
  line-height: 1.45;
  vertical-align: middle;
}
html.fi .attendance-matrix-table th {
  color: #6b594d;
  font-size: .7rem;
  font-weight: 700;
}
html.fi .attendance-matrix-table thead tr:first-child th {
  height: 2.8rem;
  vertical-align: middle;
}
html.fi .attendance-matrix-table__month {
  background: #e9ded1;
  color: #4d3527 !important;
  font-size: .78rem !important;
  letter-spacing: .04em;
  text-align: center;
}
html.fi .attendance-matrix-table thead tr:nth-child(2) th {
  background: #fbf8f4;
  color: #78685d;
  text-align: center;
}
html.fi .attendance-matrix-table tbody tr:hover { background: #fffaf3; }
html.fi .attendance-matrix-table__name {
  position: sticky;
  left: 0;
  z-index: 2;
  width: 10rem;
  min-width: 10rem;
  max-width: 10rem;
  background: #fff;
  color: #33251e !important;
  font-weight: 650;
  white-space: normal;
  overflow-wrap: anywhere;
}
html.fi .attendance-matrix-table thead .attendance-matrix-table__name {
  z-index: 3;
  background: #f7f3ee;
}
html.fi .attendance-matrix-table__satuan { min-width: 11rem; max-width: 16rem; }
html.fi .attendance-matrix-table__jabatan { min-width: 9rem; max-width: 13rem; }
html.fi .attendance-matrix-table__nta { min-width: 11rem; white-space: nowrap; }
html.fi .attendance-matrix-table__activity,
html.fi .attendance-matrix-table__count {
  min-width: 3.25rem;
  text-align: center;
  white-space: nowrap;
}
html.fi .attendance-matrix-table__activity { max-width: 4.5rem; }
html.fi .attendance-matrix-table__percentage {
  min-width: 7.5rem;
  text-align: center;
  white-space: nowrap;
}
html.fi .attendance-matrix-table__status {
  min-width: 8.5rem;
  text-align: center;
  white-space: nowrap;
  font-weight: 600;
}

@media (max-width: 900px) {
  html.fi .attendance-matrix-table__name {
    position: static;
    width: 8rem;
    min-width: 8rem;
    max-width: 8rem;
  }
}

@media (max-width: 700px) {
  html.fi .attendance-activity-detail__overview { grid-template-columns: 1fr; padding: .85rem; }
  html.fi .attendance-activity-detail__field--description { grid-column: auto; }
  html.fi .attendance-recap-year { align-items: flex-start; flex-direction: column; }
  html.fi .attendance-matrix-controls { align-items: flex-start; flex-direction: column; }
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
html.fi .flatpickr-calendar .flatpickr-time {
  height: 44px !important;
  max-height: 44px !important;
  color: #3e271a !important;
  line-height: 44px !important;
}
html.fi .flatpickr-calendar .flatpickr-time .numInputWrapper {
  height: 34px !important;
  min-width: 2.4rem !important;
}
html.fi .flatpickr-calendar .flatpickr-time input,
html.fi .flatpickr-calendar .flatpickr-time input.flatpickr-hour,
html.fi .flatpickr-calendar .flatpickr-time input.flatpickr-minute,
html.fi .flatpickr-calendar .flatpickr-time input.flatpickr-second {
  height: 34px !important;
  color: #3e271a !important;
  -webkit-text-fill-color: #3e271a !important;
  font-size: 14px !important;
  font-weight: 600 !important;
  opacity: 1 !important;
  visibility: visible !important;
}
@media (max-width: 360px) {
  html.fi .flatpickr-calendar {
    width: min(304px, calc(100vw - 24px)) !important;
  }
}

html.fi .fi-user-menu-header-identity {
  display: flex !important;
  min-width: 0 !important;
  align-items: center !important;
  gap: .8rem !important;
}
html.fi .fi-user-menu-header-avatar {
  display: block !important;
  width: 2.6rem !important;
  height: 3.5rem !important;
  flex: 0 0 2.6rem !important;
  overflow: hidden !important;
  border-radius: .7rem !important;
  background: #f5f0e9 !important;
}
html.fi .fi-user-menu-header-avatar .fi-avatar,
html.fi .fi-user-menu-header-avatar .fi-avatar img {
  width: 100% !important;
  height: 100% !important;
  border-radius: inherit !important;
  object-fit: cover !important;
}
html.fi .fi-user-menu-header-copy {
  min-width: 0 !important;
  flex: 1 1 auto !important;
  overflow-wrap: anywhere !important;
}
html.fi .fi-user-menu-header-copy p {
  width: 100% !important;
  max-width: 100% !important;
  overflow-wrap: anywhere !important;
  word-break: break-word !important;
}

@media (max-width: 480px) {
  html.fi .fi-topbar .fi-user-menu-trigger {
    display: inline-flex !important;
    width: 2.5rem !important;
    height: 2.5rem !important;
    min-width: 2.5rem !important;
    max-width: 2.5rem !important;
    flex: 0 0 2.5rem !important;
    align-items: center !important;
    justify-content: center !important;
    padding: 0 !important;
    border-radius: .8rem !important;
    background: #fff !important;
    color: #3e271a !important;
  }
  html.fi .fi-topbar .fi-user-menu-trigger-avatar-wrapper,
  html.fi .fi-topbar .fi-user-menu-trigger-name {
    display: none !important;
  }
  html.fi .fi-topbar .fi-user-menu-trigger::before {
    content: '' !important;
    display: block !important;
    width: 1.25rem !important;
    height: 1rem !important;
    background:
      linear-gradient(currentColor, currentColor) left top / 100% 2px no-repeat,
      linear-gradient(currentColor, currentColor) left center / 100% 2px no-repeat,
      linear-gradient(currentColor, currentColor) left bottom / 100% 2px no-repeat !important;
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

html.fi .fi-topbar-end .filament-panel-topbar-end {
  display: inline-flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  gap: 0.15rem !important;
  min-width: 0 !important;
  margin-inline-start: 0 !important;
}

html.fi .fi-topbar-end .filament-panel-topbar-end .filament-panel-topbar-actions {
  display: inline-flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  gap: 0.25rem !important;
  margin: 0 !important;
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

html.fi .fi-topbar-end .panel-search-trigger {
  display: inline-flex !important;
  width: 2.5rem !important;
  height: 2.5rem !important;
  flex: 0 0 2.5rem !important;
  align-items: center !important;
  justify-content: center !important;
  border: 1px solid transparent !important;
  border-radius: 999px !important;
  background: transparent !important;
  color: #3e271a !important;
  cursor: pointer !important;
  transition: background-color .18s ease, border-color .18s ease, color .18s ease !important;
}

html.fi .fi-topbar-end .panel-search-trigger:hover,
html.fi .fi-topbar-end .panel-search-trigger:focus-visible {
  border-color: #eadfce !important;
  background: #f8f3e9 !important;
  color: #5d4037 !important;
}

html.fi .fi-topbar-end .panel-search-trigger svg {
  display: block !important;
  width: 1.35rem !important;
  height: 1.35rem !important;
}

html.fi .panel-search-dialog {
  position: fixed !important;
  inset: 0 !important;
  display: none;
  flex-direction: column !important;
  width: min(42rem, calc(100vw - 2rem)) !important;
  max-width: none !important;
  max-height: min(78vh, 42rem) !important;
  margin: auto !important;
  padding: 0 !important;
  overflow: hidden !important;
  border: 1px solid #e9dfd2 !important;
  border-radius: 1.25rem !important;
  background: #fff !important;
  color: #26313f !important;
  text-align: left !important;
  box-shadow: 0 24px 70px rgba(35, 25, 18, .24) !important;
}

html.fi .panel-search-dialog[open] {
  display: flex !important;
}

html.fi .panel-search-dialog::backdrop {
  background: rgba(28, 24, 21, .48) !important;
  backdrop-filter: blur(3px);
}

html.fi .panel-search-dialog__header {
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  gap: 1rem !important;
  padding: 1.25rem 1.5rem !important;
  border-bottom: 1px solid #eee7df !important;
  background: linear-gradient(135deg, #fbf8f2, #fff) !important;
}

html.fi .panel-search-dialog__heading {
  display: flex !important;
  align-items: center !important;
  gap: .85rem !important;
}

html.fi .panel-search-dialog__mark {
  display: inline-flex !important;
  width: 2.75rem !important;
  height: 2.75rem !important;
  flex: 0 0 2.75rem !important;
  align-items: center !important;
  justify-content: center !important;
  border-radius: .9rem !important;
  background: #efe5d7 !important;
  color: #5d4037 !important;
}

html.fi .panel-search-dialog__mark svg {
  width: 1.35rem !important;
  height: 1.35rem !important;
  stroke: currentColor !important;
  stroke-width: 1.8 !important;
  stroke-linecap: round !important;
  stroke-linejoin: round !important;
}

html.fi .panel-search-dialog__header h2 {
  margin: 0 !important;
  color: #3e271a !important;
  font-size: 1.1rem !important;
  font-weight: 750 !important;
  line-height: 1.35 !important;
}

html.fi .panel-search-dialog__header p {
  margin: .25rem 0 0 !important;
  color: #76695f !important;
  font-size: .82rem !important;
  line-height: 1.4 !important;
}

html.fi .panel-search-dialog__close {
  display: inline-flex !important;
  width: 2.25rem !important;
  height: 2.25rem !important;
  flex: 0 0 2.25rem !important;
  align-items: center !important;
  justify-content: center !important;
  border: 1px solid #e9dfd2 !important;
  border-radius: 999px !important;
  background: #fff !important;
  color: #64564c !important;
  font-size: 1.4rem !important;
  line-height: 1 !important;
  cursor: pointer !important;
}

html.fi .panel-search-dialog__close:hover {
  background: #f6eee4 !important;
  color: #3e271a !important;
}

html.fi .panel-search-dialog__body {
  padding: 1.4rem 1.5rem 1.5rem !important;
  overflow-y: auto !important;
}

html.fi .panel-search-form {
  display: flex !important;
  align-items: stretch !important;
  gap: .65rem !important;
}

html.fi .panel-search-form__input-wrap {
  display: flex !important;
  min-width: 0 !important;
  min-height: 3rem !important;
  flex: 1 1 auto !important;
  align-items: center !important;
  gap: .65rem !important;
  padding: 0 .9rem !important;
  border: 1px solid #ddd3c7 !important;
  border-radius: .8rem !important;
  background: #fff !important;
  box-shadow: 0 1px 2px rgba(35, 25, 18, .04) !important;
}

html.fi .panel-search-form__input-wrap:focus-within {
  border-color: #9b735c !important;
  box-shadow: 0 0 0 3px rgba(155, 115, 92, .15) !important;
}

html.fi .panel-search-form__input-wrap svg {
  width: 1.15rem !important;
  height: 1.15rem !important;
  flex: 0 0 1.15rem !important;
  stroke: #9a897b !important;
  stroke-width: 1.8 !important;
  stroke-linecap: round !important;
  stroke-linejoin: round !important;
}

html.fi .panel-search-form__input {
  width: 100% !important;
  min-width: 0 !important;
  height: 2.75rem !important;
  padding: 0 !important;
  border: 0 !important;
  outline: 0 !important;
  background: transparent !important;
  color: #26313f !important;
  font: inherit !important;
  font-size: .95rem !important;
  box-shadow: none !important;
}

html.fi .panel-search-form__input::placeholder {
  color: #9a9189 !important;
}

html.fi .panel-search-form__submit {
  min-width: 5.25rem !important;
  padding: 0 1.1rem !important;
  border: 0 !important;
  border-radius: .8rem !important;
  background: #4a3022 !important;
  color: #fff !important;
  font-size: .9rem !important;
  font-weight: 700 !important;
  cursor: pointer !important;
  transition: background-color .18s ease, transform .18s ease !important;
}

html.fi .panel-search-form__submit:hover {
  background: #342116 !important;
  transform: translateY(-1px);
}

html.fi .panel-search-dialog__status {
  min-height: 1.25rem !important;
  margin: .85rem 0 .55rem !important;
  color: #786d64 !important;
  font-size: .82rem !important;
}

html.fi .panel-search-dialog__results {
  display: grid !important;
  max-height: min(52vh, 25rem) !important;
  gap: .55rem !important;
  overflow-y: auto !important;
}

html.fi .panel-search-result {
  display: block !important;
  padding: .8rem .95rem !important;
  border: 1px solid #eee7df !important;
  border-radius: .8rem !important;
  background: #fff !important;
  color: inherit !important;
  text-decoration: none !important;
  transition: border-color .18s ease, background-color .18s ease, transform .18s ease !important;
}

html.fi .panel-search-result:hover {
  border-color: #d7c5b2 !important;
  background: #fbf8f2 !important;
  transform: translateY(-1px);
}

html.fi .panel-search-result__section,
html.fi .panel-search-result__title,
html.fi .panel-search-result__excerpt {
  display: block !important;
}

html.fi .panel-search-result__section {
  color: #9a7353 !important;
  font-size: .68rem !important;
  font-weight: 750 !important;
  letter-spacing: .08em !important;
  text-transform: uppercase !important;
}

html.fi .panel-search-result__title {
  margin-top: .22rem !important;
  color: #30251e !important;
  font-size: .92rem !important;
  font-weight: 700 !important;
}

html.fi .panel-search-result__excerpt {
  margin-top: .2rem !important;
  color: #72675e !important;
  font-size: .82rem !important;
  line-height: 1.45 !important;
}

@media (max-width: 560px) {
  html.fi .panel-search-dialog__header,
  html.fi .panel-search-dialog__body {
    padding-inline: 1rem !important;
  }

  html.fi .panel-search-form {
    flex-direction: column !important;
  }

  html.fi .panel-search-form__submit {
    min-height: 2.8rem !important;
  }
}

/* Keep archive file names editable inline in each FilePond preview card. */
html.fi .archive-file-names {
  position: absolute !important;
  left: 0 !important;
  top: 0 !important;
  width: 1px !important;
  height: 1px !important;
  overflow: hidden !important;
  opacity: 0 !important;
  visibility: hidden !important;
  pointer-events: none !important;
}

html.fi [data-archive-file-upload] .filepond--file-info-main {
  display: flex !important;
  align-items: center !important;
  gap: 0.35rem !important;
}

html.fi [data-archive-file-upload] .archive-file-name-input {
  display: block !important;
  width: min(100%, 20rem) !important;
  min-width: 0 !important;
  padding: 0.2rem 0.4rem !important;
  border: 1px solid rgba(255, 255, 255, 0.25) !important;
  border-radius: 0.375rem !important;
  background: rgba(0, 0, 0, 0.35) !important;
  color: #fff !important;
  font: inherit !important;
  line-height: 1.25 !important;
  pointer-events: auto !important;
}

html.fi [data-archive-file-upload] .archive-file-name-input:focus {
  border-color: #e8d7ad !important;
  outline: 2px solid rgba(232, 215, 173, 0.45) !important;
  outline-offset: 1px !important;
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

html.fi .fi-page-content .fi-btn.fi-loading {
  background-color: #3e271a !important;
  border-color: #3e271a !important;
  color: #fff !important;
  opacity: 1 !important;
}

html.fi .fi-page-content .fi-btn.fi-loading .fi-loading-indicator,
html.fi .fi-page-content .fi-btn .fi-btn-processing-indicator {
  background-color: #f6df9b !important;
  color: #f6df9b !important;
  opacity: 1 !important;
  filter: drop-shadow(0 0 2px rgb(255 255 255 / 45%));
}

/* Keep rich editor tools compact and wrapped inside the editor on narrow screens. */
html.fi .fi-page-content .fi-fo-rich-editor-toolbar,
html.fi .fi-page-content .fi-fo-rich-editor-floating-toolbar {
  box-sizing: border-box !important;
  display: flex !important;
  max-width: 100% !important;
  min-width: 0 !important;
  flex-wrap: wrap !important;
  gap: 0.25rem !important;
}

html.fi .fi-page-content .fi-fo-rich-editor-toolbar {
  width: 100% !important;
}

html.fi .fi-page-content .fi-fo-rich-editor-toolbar-group {
  display: flex !important;
  flex: 0 1 auto !important;
  min-width: 0 !important;
  max-width: 100% !important;
  flex-wrap: wrap !important;
  gap: 0.125rem !important;
}

html.fi .fi-page-content .fi-fo-rich-editor-toolbar button,
html.fi .fi-page-content .fi-fo-rich-editor-floating-toolbar button {
  display: inline-flex !important;
  flex: 0 0 auto !important;
  align-items: center !important;
  justify-content: center !important;
  width: auto !important;
  min-width: 2rem !important;
  height: 2rem !important;
  padding: 0.25rem !important;
  border: 0 !important;
  border-radius: 0.5rem !important;
  background: transparent !important;
  color: #5b4b3d !important;
  box-shadow: none !important;
}

html.fi .fi-page-content .fi-fo-rich-editor-toolbar button:hover,
html.fi .fi-page-content .fi-fo-rich-editor-floating-toolbar button:hover {
  background: rgba(62, 39, 26, 0.08) !important;
  border: 0 !important;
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
<style>
html.fi .fi-modal-window.user-attendance-modal {
  display: flex !important;
  width: min(58rem, calc(100vw - 2rem)) !important;
  max-width: calc(100vw - 2rem) !important;
  max-height: calc(100vh - 2rem) !important;
  flex-direction: column !important;
  overflow: hidden !important;
  border: 1px solid #e9ded3 !important;
  border-radius: 1.35rem !important;
  background: #fffdfa !important;
  box-shadow: 0 24px 70px rgb(38 25 18 / 28%) !important;
}

html.fi .fi-modal-window.user-attendance-modal .fi-modal-header {
  flex: 0 0 auto;
  padding: 1.1rem 1.4rem !important;
  border-bottom: 1px solid #eee6de;
  background: #fffdfa;
}

html.fi .fi-modal-window.user-attendance-modal .fi-modal-header h2 {
  color: #3e271a !important;
  font-size: 1.12rem !important;
  font-weight: 750 !important;
}

html.fi .fi-modal-window.user-attendance-modal .fi-modal-content {
  min-height: 0;
  overflow-x: hidden;
  overflow-y: auto;
  padding: 0 !important;
  overscroll-behavior: contain;
  scrollbar-width: thin;
  scrollbar-color: #c9b5a3 #f7f2ec;
}

html.fi .user-attendance-form {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 1.2rem 1.4rem 1.4rem;
  color: #514238;
}

html.fi .user-attendance-form__summary {
  display: grid;
  gap: .35rem;
  padding: 1rem 1.1rem;
  border: 1px solid #eddfcf;
  border-radius: 1rem;
  background: linear-gradient(135deg, #fbf4e9, #fffaf4);
  color: #604c3e;
  font-size: .88rem;
  line-height: 1.5;
}

html.fi .user-attendance-form__summary p { margin: 0 !important; }
html.fi .user-attendance-form__summary strong { color: #35251c; font-weight: 700; }
html.fi .user-attendance-form__summary .user-attendance-form__radius {
  margin-top: .2rem !important;
  color: #826e5d !important;
  font-size: .78rem;
}

html.fi .user-attendance-form__body {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

html.fi .user-attendance-form__field {
  display: flex;
  min-width: 0;
  flex-direction: column;
  gap: .4rem;
}

html.fi .user-attendance-form__field label {
  color: #564437 !important;
  font-size: .8rem;
  font-weight: 700;
}

html.fi .user-attendance-form__field label span { color: #b42318; }
html.fi .user-attendance-form__field p {
  margin: 0 !important;
  color: #82756b !important;
  font-size: .75rem;
}

html.fi .user-attendance-form__field input[type="file"],
html.fi .user-attendance-form__field input[readonly] {
  width: 100%;
  min-height: 2.8rem;
  border: 1px solid #e3d8ce !important;
  border-radius: .8rem !important;
  background: #fff !important;
  padding: .55rem .7rem !important;
  color: #58493e !important;
  font-size: .82rem !important;
  box-shadow: inset 0 1px 2px rgb(48 31 21 / 3%) !important;
}

html.fi .user-attendance-form__field input[readonly] {
  background: #f8f5f1 !important;
  color: #75675e !important;
  font-variant-numeric: tabular-nums;
}

html.fi .user-attendance-form__field input[type="file"]::file-selector-button {
  margin-right: .65rem;
  border: 0;
  border-radius: .55rem;
  background: #efe6dc;
  padding: .45rem .7rem;
  color: #513a2c;
  font-weight: 650;
  cursor: pointer;
}

html.fi .user-attendance-camera {
  display: flex;
  flex-direction: column;
  gap: .75rem;
  padding: .9rem;
  border: 1px solid #e7ddd3;
  border-radius: 1rem;
  background: #fff;
}

html.fi .user-attendance-camera__heading {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: .75rem;
}

html.fi .user-attendance-camera__heading h3 {
  margin: 0;
  color: #493528 !important;
  font-size: .85rem;
  font-weight: 750;
}

html.fi .user-attendance-camera__heading h3 span { color: #b42318; }
html.fi .user-attendance-camera__heading p {
  margin: .2rem 0 0 !important;
  color: #82756b !important;
  font-size: .74rem;
}

html.fi .user-attendance-camera__badge {
  flex: 0 0 auto;
  padding: .28rem .6rem;
  border-radius: 999px;
  background: #f8eee8;
  color: #8c4d2f;
  font-size: .68rem;
  font-weight: 750;
}

html.fi .user-attendance-camera__preview {
  display: grid;
  min-height: 12rem;
  max-height: 21rem;
  overflow: hidden;
  place-items: center;
  border: 1px dashed #d8c9bb;
  border-radius: .85rem;
  background: #f4f1ed;
}

html.fi .user-attendance-camera__preview video,
html.fi .user-attendance-camera__preview img {
  display: block;
  width: 100%;
  max-height: 21rem;
  aspect-ratio: 4 / 3;
  object-fit: contain;
  background: #25211e;
}

html.fi .user-attendance-camera__preview [hidden] { display: none !important; }
html.fi .user-attendance-camera__preview [data-camera-placeholder] {
  padding: 1.5rem;
  color: #87786c;
  text-align: center;
}
html.fi .user-attendance-camera__preview [data-camera-placeholder] > span {
  display: block;
  color: #a58870;
  font-size: 2.4rem;
  line-height: 1;
}
html.fi .user-attendance-camera__preview [data-camera-placeholder] p {
  margin: .5rem 0 0 !important;
  color: #76685d !important;
  font-size: .8rem;
}

html.fi .user-attendance-camera__actions {
  display: flex;
  flex-wrap: wrap;
  gap: .55rem;
}
html.fi .user-attendance-camera__actions button[hidden] { display: none !important; }

html.fi .user-attendance-camera__actions button {
  min-height: 2.45rem;
  border: 1px solid #ded1c5 !important;
  border-radius: .7rem !important;
  background: #f6f0ea !important;
  padding: .55rem .85rem !important;
  color: #513b2c !important;
  font-size: .78rem;
  font-weight: 700;
  cursor: pointer;
}

html.fi .user-attendance-camera__actions button[data-camera-capture] {
  border-color: #3e271a !important;
  background: #3e271a !important;
  color: #fff !important;
}

html.fi .user-attendance-camera__actions button:disabled {
  cursor: not-allowed;
  opacity: .55;
}

html.fi .user-attendance-camera__status {
  margin: 0 !important;
  color: #77695f !important;
  font-size: .74rem;
  line-height: 1.45;
}

html.fi .user-attendance-form__coordinates {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: .8rem;
}

html.fi .presensi-location-map {
  overflow: hidden;
  padding: .75rem;
  border: 1px solid #e4d9cf;
  border-radius: 1.1rem;
  background: #f8f6f2;
}

html.fi .presensi-location-map__canvas {
  width: 100%;
  height: clamp(15rem, 34vh, 20rem) !important;
  min-height: 15rem !important;
  overflow: hidden;
  border: 1px solid #ded5cc;
  border-radius: .85rem;
  background: #e7e5e0;
}

html.fi .presensi-location-map .mt-3 {
  margin-top: .75rem;
}

html.fi .presensi-location-map [aria-label="Keterangan penanda peta"] {
  display: flex;
  flex-wrap: wrap;
  gap: .45rem .9rem;
  padding: .2rem .15rem;
  color: #706257;
  font-size: .7rem;
}

html.fi .presensi-location-map [aria-label="Keterangan penanda peta"] > span {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
}

html.fi .presensi-location-map [aria-label="Keterangan penanda peta"] > span > span {
  display: inline-block;
  width: .7rem;
  height: .7rem;
  flex: 0 0 auto;
  border-radius: 50%;
}

html.fi .presensi-location-map button,
html.fi .user-attendance-form__actions button {
  min-height: 2.65rem;
  border: 1px solid #3e271a !important;
  border-radius: .75rem !important;
  background: #3e271a !important;
  padding: .65rem 1rem !important;
  color: #fff !important;
  font-size: .82rem;
  font-weight: 700;
  box-shadow: 0 5px 12px rgb(62 39 26 / 14%);
  cursor: pointer;
}

html.fi .presensi-location-map button:hover,
html.fi .user-attendance-form__actions button:hover:not(:disabled) {
  background: #2e1d15 !important;
}

html.fi .user-attendance-form__actions button {
  width: 100%;
  min-height: 3rem;
  font-size: .9rem;
}

html.fi .user-attendance-form__actions button:disabled {
  border-color: #bba99b !important;
  background: #bba99b !important;
  box-shadow: none;
  cursor: not-allowed;
  opacity: .72;
}

html.fi .presensi-location-map [role="status"],
html.fi .user-attendance-form__message {
  margin: 0 !important;
  color: #716257 !important;
  font-size: .78rem;
  line-height: 1.5;
}

html.fi .presensi-location-map [role="status"][data-radius-check="outside"] {
  color: #b42318 !important;
  font-weight: 700;
}

html.fi .presensi-location-map [role="status"][data-radius-check="inside"] {
  color: #147443 !important;
  font-weight: 650;
}

html.fi .user-attendance-form__message:empty { display: none; }

html.fi .user-attendance-form__message[data-state="success"] {
  padding: .75rem 1rem !important;
  border: 1px solid #a7d7b8;
  border-radius: .75rem;
  background: #effaf3;
  color: #17643a !important;
  font-weight: 700;
}

html.fi .presensi-location-map .leaflet-control-zoom a {
  width: 2rem;
  height: 2rem;
  border-color: #e4d9cf;
  color: #493629;
  line-height: 2rem;
}

html.fi .presensi-location-map .leaflet-control-attribution {
  border-radius: .35rem 0 0 0;
  background: rgb(255 253 249 / 90%);
  font-size: .62rem;
}

@media (max-width: 640px) {
  html.fi .fi-modal-window.user-attendance-modal {
    width: calc(100vw - 1rem) !important;
    max-width: calc(100vw - 1rem) !important;
    max-height: calc(100vh - 1rem) !important;
    border-radius: 1rem !important;
  }

  html.fi .user-attendance-form { padding: .9rem; }
  html.fi .user-attendance-form__coordinates { grid-template-columns: 1fr; }
  html.fi .presensi-location-map__canvas { height: 15rem !important; }
  html.fi .user-attendance-camera__preview,
  html.fi .user-attendance-camera__preview video,
  html.fi .user-attendance-camera__preview img { min-height: 10rem; max-height: 16rem; }
}

html.fi .year-dropdown { position: relative; display: inline-block; min-width: 8rem; }
html.fi .year-dropdown select.year-select-control {
  position: absolute !important; width: 1px !important; height: 1px !important;
  padding: 0 !important; border: 0 !important; opacity: 0 !important;
  pointer-events: none !important; clip-path: inset(50%) !important; overflow: hidden !important;
}
html.fi .year-dropdown__trigger {
  display: inline-flex !important; width: 100% !important; min-width: 8rem !important;
  min-height: 2.75rem !important; align-items: center !important; justify-content: space-between !important;
  gap: .75rem !important; padding: .65rem .85rem !important; border: 1px solid #dfd2c6 !important;
  border-radius: .9rem !important; background: #fffdf9 !important; color: #3e271a !important;
  font: inherit !important; font-size: .95rem !important; font-weight: 600 !important;
  box-shadow: 0 2px 7px rgb(62 39 26 / 6%) !important; cursor: pointer !important;
}
html.fi .year-dropdown__trigger:hover,
html.fi .year-dropdown__trigger[aria-expanded="true"] { border-color: #b89a82 !important; background: #fff !important; }
html.fi .year-dropdown__trigger:focus-visible { outline: 0 !important; border-color: #9b7658 !important; box-shadow: 0 0 0 3px rgb(201 162 39 / 20%) !important; }
html.fi .year-dropdown__trigger svg { width: 1rem; height: 1rem; flex: none; transition: transform 150ms ease; }
html.fi .year-dropdown__trigger[aria-expanded="true"] svg { transform: rotate(180deg); }
html.fi .year-dropdown__menu {
  position: absolute; z-index: 1000; inset-inline: 0; top: calc(100% + .4rem);
  min-width: max(100%, 10rem); max-height: 16rem; overflow-y: auto; padding: .35rem;
  border: 1px solid #e5d9ce; border-radius: .85rem; background: #fffdf9;
  box-shadow: 0 14px 32px rgb(42 24 14 / 18%);
}
html.fi .year-dropdown__menu[hidden] { display: none !important; }
html.fi .year-dropdown__option {
  display: block !important; width: 100% !important; padding: .65rem .8rem !important;
  border: 0 !important; border-radius: .55rem !important; background: transparent !important;
  color: #473528 !important; text-align: left !important; font: inherit !important;
  font-size: .9rem !important; cursor: pointer !important;
}
html.fi .year-dropdown__option:hover,
html.fi .year-dropdown__option:focus-visible,
html.fi .year-dropdown__option[aria-selected="true"] { outline: 0 !important; background: #f3e9dd !important; color: #3e271a !important; }
html.fi .year-dropdown__option[aria-selected="true"] { font-weight: 700 !important; }

html.fi .fi-modal-window.user-attendance-modal .fi-modal-close-btn,
html.fi .fi-modal-window.user-attendance-modal .fi-modal-close-btn:hover,
html.fi .fi-modal-window.user-attendance-modal .fi-modal-close-btn:focus,
html.fi .fi-modal-window.user-attendance-modal .fi-modal-close-btn:focus-visible {
  display: inline-flex !important;
  width: 2.5rem !important;
  height: 2.5rem !important;
  align-items: center !important;
  justify-content: center !important;
  border: 0 !important;
  border-radius: 0 !important;
  background: transparent !important;
  box-shadow: none !important;
  color: #5f4433 !important;
}
html.fi .fi-modal-window.user-attendance-modal .fi-modal-close-btn svg {
  display: block !important;
  width: 1.4rem !important;
  height: 1.4rem !important;
  fill: none !important;
  stroke: currentColor !important;
  stroke-width: 2 !important;
}
html.fi .fi-modal-window.user-attendance-modal .fi-modal-close-btn:hover svg { color: #2f2118 !important; }
</style>
<style>
/* Keep table filter triggers consistent and show their funnel icon clearly. */
html.fi .fi-ta-filters-trigger-action-ctn > .fi-icon-btn,
html.fi .fi-ta-filters-trigger-action-ctn > button {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  width: 2.75rem !important;
  min-width: 2.75rem !important;
  height: 2.75rem !important;
  padding: 0 !important;
  border: 1px solid rgba(62, 39, 26, .16) !important;
  border-radius: .9rem !important;
  background: #3e271a !important;
  color: #fff !important;
  box-shadow: 0 5px 14px rgba(62, 39, 26, .16) !important;
  transition: transform .18s ease, background-color .18s ease, box-shadow .18s ease !important;
}
html.fi .fi-ta-filters-trigger-action-ctn > .fi-icon-btn:hover,
html.fi .fi-ta-filters-trigger-action-ctn > button:hover {
  transform: translateY(-1px);
  background: #573923 !important;
  box-shadow: 0 8px 18px rgba(62, 39, 26, .2) !important;
}
html.fi .fi-ta-filters-trigger-action-ctn > .fi-icon-btn svg,
html.fi .fi-ta-filters-trigger-action-ctn > button svg {
  display: block !important;
  width: 1.2rem !important;
  height: 1.2rem !important;
  min-width: 1.2rem !important;
  min-height: 1.2rem !important;
  color: currentColor !important;
  opacity: 1 !important;
  visibility: visible !important;
}
html.fi .fi-ta-filters-trigger-action-ctn .fi-badge {
  min-width: 1.15rem !important;
  height: 1.15rem !important;
  padding-inline: .25rem !important;
  border: 2px solid #fff !important;
  border-radius: 999px !important;
  background: #c28d65 !important;
  color: #fff !important;
  font-size: .68rem !important;
  line-height: 1 !important;
}
html.fi .user-users-page .fi-ta-filters {
  width: min(22rem, calc(100vw - 2rem)) !important;
  padding: 1.1rem !important;
  border: 1px solid #eee4dc !important;
  border-radius: 1.1rem !important;
  background: #fff !important;
  box-shadow: 0 18px 42px rgba(38, 26, 18, .16) !important;
}
html.fi .user-users-page .fi-ta-filters-header {
  display: flex !important;
  align-items: center !important;
  justify-content: space-between !important;
  gap: .75rem !important;
  margin-bottom: 1rem !important;
}
html.fi .user-users-page .fi-ta-filters-heading {
  margin: 0 !important;
  color: #3e271a !important;
  font-size: 1rem !important;
  font-weight: 700 !important;
}
html.fi .user-users-page .fi-ta-filters-header > div { flex: 0 0 auto !important; }
html.fi .user-users-page .fi-ta-filters-header .fi-link {
  padding: .4rem .65rem !important;
  border-radius: .65rem !important;
  background: #f7f1eb !important;
  color: #805637 !important;
  font-size: .78rem !important;
  font-weight: 600 !important;
  white-space: nowrap !important;
}
html.fi .user-users-page .fi-ta-filters form,
html.fi .user-users-page .fi-ta-filters .fi-fo-component-ctn {
  gap: .9rem !important;
}
html.fi .user-users-page .fi-ta-filters .fi-select-input .fi-input-wrp {
  border-color: #e7dcd3 !important;
  border-radius: .75rem !important;
  background: #fff !important;
  color: #3e271a !important;
  box-shadow: none !important;
}
html.fi .user-users-page .fi-ta-filters .fi-select-input .fi-input-wrp:focus-within {
  border-color: #a97852 !important;
  box-shadow: 0 0 0 3px rgba(169, 120, 82, .12) !important;
}
html.fi .user-users-page .fi-ta-filters-actions-ctn {
  display: flex !important;
  justify-content: flex-end !important;
  margin-top: 1rem !important;
}
@media (max-width: 640px) {
  html.fi .user-users-page .fi-ta-filters { width: min(20rem, calc(100vw - 1.5rem)) !important; }
}

@media (max-width: 480px) {
  html.fi .fi-topbar {
    box-sizing: border-box !important;
    height: auto !important;
    width: 100% !important;
    max-width: 100vw !important;
    min-height: 3.5rem !important;
    flex-wrap: wrap !important;
    align-content: center !important;
    gap: .2rem !important;
    row-gap: .15rem !important;
    padding-inline: .35rem !important;
    padding-block: .2rem !important;
  }
  html.fi .fi-topbar > a[aria-label^="Beranda Dasbor"] {
    order: 0 !important;
    flex: 0 1 auto !important;
    min-width: 0 !important;
    max-width: 8.25rem !important;
    margin-inline-end: auto !important;
  }
  html.fi .fi-topbar > a[aria-label^="Beranda Dasbor"] img {
    display: block !important;
    max-width: 100% !important;
    height: 1.5rem !important;
  }
  html.fi .fi-topbar-open-sidebar-btn,
  html.fi .fi-topbar-close-sidebar-btn {
    order: -1 !important;
    flex: 0 0 2rem !important;
    width: 2rem !important;
    margin: 0 .35rem 0 0 !important;
  }
  html.fi .fi-topbar-end {
    box-sizing: border-box !important;
    order: 1 !important;
    flex: 1 1 100% !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    justify-content: flex-end !important;
    gap: .1rem !important;
  }
  html.fi .fi-topbar-end .filament-panel-topbar-actions {
    gap: 0 !important;
    margin: 0 !important;
  }
  html.fi .fi-topbar-end .filament-panel-topbar-actions > button,
  html.fi .fi-topbar-end .filament-panel-topbar-actions [data-notification-toggle],
  html.fi .fi-topbar-end .panel-search-trigger {
    width: 1.55rem !important;
    height: 1.55rem !important;
    flex-basis: 1.55rem !important;
    min-width: 1.55rem !important;
  }
  html.fi .fi-topbar .fi-user-menu-trigger {
    box-sizing: border-box !important;
    flex: 0 1 auto !important;
    min-width: 0 !important;
    max-width: 7.1rem !important;
    gap: .25rem !important;
    padding: .2rem .3rem !important;
  }
  html.fi .fi-topbar .fi-user-menu-trigger-avatar-wrapper {
    width: 1.65rem !important;
    height: 2.2rem !important;
    min-width: 1.65rem !important;
  }
  html.fi .fi-topbar .fi-user-menu-trigger-name {
    display: block !important;
    min-width: 0 !important;
    max-width: 4rem !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    word-break: normal !important;
  }
  html.fi .siprausu-realtime-clock {
    flex: 0 1 auto !important;
    max-width: 6.8rem !important;
    padding-inline: .35rem !important;
  }
  html.fi .siprausu-realtime-clock__date {
    max-width: 5.8rem !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }
  html.fi .fi-dropdown-panel {
    box-sizing: border-box !important;
    width: min(18rem, calc(100vw - 1rem)) !important;
    min-width: min(14rem, calc(100vw - 1rem)) !important;
    max-width: calc(100vw - 1rem) !important;
  }
  html.fi .fi-dropdown-panel .fi-dropdown-header,
  html.fi .fi-dropdown-panel .fi-dropdown-header > div,
  html.fi .fi-dropdown-panel .fi-dropdown-header p {
    box-sizing: border-box !important;
    width: 100% !important;
    min-width: 0 !important;
    max-width: 100% !important;
    overflow-wrap: anywhere !important;
    word-break: break-word !important;
  }
  html.fi .fi-main,
  html.fi .fi-main-ctn,
  html.fi .fi-page,
  html.fi .fi-page-content {
    box-sizing: border-box !important;
    min-width: 0 !important;
    max-width: 100% !important;
  }
}

@media (max-width: 360px) {
  html.fi .fi-topbar {
    height: auto !important;
    min-height: 3.5rem !important;
    flex-wrap: wrap !important;
    align-content: center !important;
    row-gap: .15rem !important;
    padding-block: .2rem !important;
  }
  html.fi .fi-topbar-start {
    flex: 0 0 auto !important;
    min-width: 2.25rem !important;
  }
  html.fi .fi-topbar-end {
    flex: 1 1 100% !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    justify-content: flex-end !important;
    margin-inline-start: 0 !important;
  }
  html.fi .fi-topbar-end .filament-panel-topbar-actions > button,
  html.fi .fi-topbar-end .filament-panel-topbar-actions [data-notification-toggle],
  html.fi .fi-topbar-end .panel-search-trigger {
    width: 1.35rem !important;
    height: 1.35rem !important;
    flex-basis: 1.35rem !important;
    min-width: 1.35rem !important;
  }
  html.fi .fi-topbar .fi-user-menu-trigger {
    max-width: 6rem !important;
  }
  html.fi .fi-topbar .fi-user-menu-trigger-name {
    max-width: 3.25rem !important;
  }
  html.fi .siprausu-realtime-clock {
    max-width: 4.5rem !important;
    min-height: 2.8rem !important;
  }
  html.fi .siprausu-realtime-clock__date {
    max-width: 3.7rem !important;
    white-space: normal !important;
    line-height: 1.05 !important;
  }
  html.fi .siprausu-realtime-clock__time {
    font-size: .65rem !important;
  }
}

html.fi .user-inbox-page {
  display: grid;
  gap: 1.25rem;
}

html.fi .user-inbox-list,
html.fi .user-inbox-reading {
  overflow: hidden;
  border: 1px solid #e8ddd2;
  border-radius: 1.2rem;
  background: #fff;
  box-shadow: 0 10px 26px rgb(62 39 26 / 6%);
}

html.fi .user-inbox-list__header,
html.fi .user-inbox-reading__header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: 1.15rem 1.35rem;
  border-bottom: 1px solid #eee5dc;
  background: linear-gradient(115deg, #fffaf4, #fff);
}

html.fi .user-inbox-list__header h2,
html.fi .user-inbox-reading__header h2 {
  margin: 0;
  color: #3e271a;
  font-size: 1.05rem;
  font-weight: 750;
}

html.fi .user-inbox-list__header p,
html.fi .user-inbox-reading__header p {
  margin: .3rem 0 0;
  color: #78695e;
  font-size: .83rem;
}

html.fi .user-inbox-list__header > span {
  flex: 0 0 auto;
  padding: .4rem .75rem;
  border: 1px solid #eadfd4;
  border-radius: 999px;
  background: #fff;
  color: #684a35;
  font-size: .76rem;
  font-weight: 700;
}

html.fi .user-inbox-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.25rem;
  padding: 1rem 1.35rem;
  border-bottom: 1px solid #f0e8e0;
  transition: background .16s ease;
}

html.fi .user-inbox-item:hover,
html.fi .user-inbox-item.is-selected {
  background: #fffaf4;
}

html.fi .user-inbox-item.is-unread {
  border-left: 3px solid #a97852;
}

html.fi .user-inbox-item__content {
  min-width: 0;
}

html.fi .user-inbox-item__meta {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: .5rem;
  color: #88766a;
  font-size: .73rem;
}

html.fi .user-inbox-item__unread {
  padding: .18rem .5rem;
  border-radius: 999px;
  background: #f4eadf;
  color: #754d31;
  font-size: .67rem;
  font-weight: 750;
}

html.fi .user-inbox-item h3 {
  margin: .35rem 0 0;
  overflow-wrap: anywhere;
  color: #30251e;
  font-size: .95rem;
  font-weight: 700;
}

html.fi .user-inbox-item p {
  margin: .25rem 0 0;
  color: #78695e;
  font-size: .82rem;
  line-height: 1.5;
}

html.fi .user-inbox-item__attachment {
  display: inline-flex;
  margin-top: .45rem;
  color: #795638;
  font-size: .73rem;
  font-weight: 650;
}

html.fi .user-inbox-item__actions {
  display: flex;
  flex: 0 0 auto;
  align-items: center;
  gap: .5rem;
}

html.fi .user-inbox-reading__eyebrow {
  display: block;
  margin-bottom: .4rem;
  color: #9a7758;
  font-size: .66rem;
  font-weight: 750;
  letter-spacing: .12em;
}

html.fi .user-inbox-reading__body {
  padding: 1.4rem;
  overflow-wrap: anywhere;
  color: #30251e;
  font-size: .92rem;
  line-height: 1.7;
}

html.fi .user-inbox-reading__body img {
  max-width: 100%;
  height: auto;
  border-radius: .7rem;
}

html.fi .user-inbox-reading__attachments {
  margin: 0 1.4rem 1.2rem;
  padding: 1rem;
  border: 1px solid #eee3d8;
  border-radius: .9rem;
  background: #fffaf4;
}

html.fi .user-inbox-reading__attachments h3 {
  margin: 0 0 .65rem;
  color: #4a3728;
  font-size: .82rem;
  font-weight: 750;
}

html.fi .user-inbox-reading__attachments > div {
  display: flex;
  flex-wrap: wrap;
  gap: .5rem;
}

html.fi .user-inbox-reading__attachments a {
  display: inline-flex;
  align-items: center;
  gap: .4rem;
  max-width: 100%;
  padding: .5rem .7rem;
  border: 1px solid #e6d6c6;
  border-radius: .7rem;
  background: #fff;
  color: #684a35;
  font-size: .78rem;
  overflow-wrap: anywhere;
}

html.fi .user-inbox-reading__footer {
  padding: .85rem 1.4rem;
  border-top: 1px solid #eee5dc;
  color: #86766a;
  font-size: .75rem;
}

html.fi .user-inbox-empty {
  display: grid;
  justify-items: center;
  gap: .35rem;
  padding: 3rem 1rem;
  color: #78695e;
  text-align: center;
}

html.fi .user-inbox-empty > span {
  display: grid;
  width: 3rem;
  height: 3rem;
  place-items: center;
  margin-bottom: .35rem;
  border-radius: 1rem;
  background: #f6eee5;
  color: #7b5637;
  font-size: 1.4rem;
}

html.fi .user-inbox-empty strong {
  color: #4a3728;
}

html.fi .user-inbox-empty p {
  margin: 0;
  font-size: .83rem;
}

html.fi .user-inbox-pagination {
  padding: .8rem 1.2rem;
}

@media (max-width: 640px) {
  html.fi .user-inbox-list__header,
  html.fi .user-inbox-reading__header {
    align-items: flex-start;
    padding: 1rem;
  }

  html.fi .user-inbox-item {
    align-items: stretch;
    flex-direction: column;
    gap: .8rem;
    padding: 1rem;
  }

  html.fi .user-inbox-item__actions {
    justify-content: flex-end;
  }
}
</style>

<style>
@media (max-width: 480px) {
  html.fi .fi-topbar {
    box-sizing: border-box !important;
    display: flex !important;
    flex-wrap: nowrap !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: .15rem !important;
    width: 100% !important;
    min-width: 0 !important;
    min-height: 3.75rem !important;
    height: 3.75rem !important;
    padding: .25rem .4rem !important;
    overflow: visible !important;
  }

  html.fi .fi-topbar-open-sidebar-btn,
  html.fi .fi-topbar-close-sidebar-btn {
    flex: 0 0 1.9rem !important;
    width: 1.9rem !important;
    min-width: 1.9rem !important;
    margin: 0 .15rem 0 0 !important;
  }

  html.fi .fi-topbar-start {
    display: flex !important;
    flex: 1 1 auto !important;
    align-items: center !important;
    min-width: 0 !important;
    width: auto !important;
    margin: 0 !important;
    gap: .15rem !important;
  }

  html.fi .fi-topbar > a[aria-label^="Beranda Dasbor"],
  html.fi .fi-topbar-start > a[aria-label^="Beranda Dasbor"] {
    display: flex !important;
    flex: 0 1 6.1rem !important;
    width: 6.1rem !important;
    min-width: 0 !important;
    max-width: 6.1rem !important;
    margin: 0 !important;
  }

  html.fi .fi-topbar > a[aria-label^="Beranda Dasbor"] img,
  html.fi .fi-topbar-start > a[aria-label^="Beranda Dasbor"] img {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    height: auto !important;
    max-height: 1.45rem !important;
    object-fit: contain !important;
  }

  html.fi .fi-topbar-end {
    display: flex !important;
    flex: 0 0 auto !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: .12rem !important;
    width: auto !important;
    min-width: 0 !important;
    max-width: none !important;
    margin: 0 0 0 auto !important;
    white-space: nowrap !important;
  }

  html.fi .fi-topbar-end .filament-panel-topbar-actions {
    display: inline-flex !important;
    flex: 0 0 auto !important;
    align-items: center !important;
    gap: 0 !important;
    width: auto !important;
    margin: 0 !important;
  }

  html.fi .fi-topbar-end .filament-panel-topbar-actions > button,
  html.fi .fi-topbar-end .filament-panel-topbar-actions [data-notification-toggle],
  html.fi .fi-topbar-end .filament-panel-topbar-actions .panel-search-trigger {
    box-sizing: border-box !important;
    flex: 0 0 1.75rem !important;
    width: 1.75rem !important;
    height: 2.25rem !important;
    min-width: 1.75rem !important;
    padding: 0 !important;
  }

  html.fi .fi-topbar-end .filament-panel-topbar-actions [data-notification-center] {
    flex: 0 0 1.75rem !important;
    width: 1.75rem !important;
    min-width: 1.75rem !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock {
    box-sizing: border-box !important;
    flex: 0 1 4.45rem !important;
    width: 4.45rem !important;
    min-width: 0 !important;
    max-width: 4.45rem !important;
    min-height: 2.65rem !important;
    padding: .2rem .35rem !important;
    gap: 0 !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__icon {
    display: none !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__content {
    min-width: 0 !important;
    width: 100% !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__date {
    display: block !important;
    max-width: 3.7rem !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    white-space: nowrap !important;
    font-size: .55rem !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__time {
    font-size: .68rem !important;
    line-height: 1.1 !important;
  }

  html.fi .fi-topbar-end .fi-user-menu-trigger {
    box-sizing: border-box !important;
    display: inline-flex !important;
    flex: 0 0 2.2rem !important;
    align-items: center !important;
    justify-content: center !important;
    width: 2.2rem !important;
    height: 2.2rem !important;
    min-width: 2.2rem !important;
    max-width: 2.2rem !important;
    padding: 0 !important;
    border-radius: .7rem !important;
  }

  html.fi .fi-topbar-end .fi-user-menu-trigger-avatar-wrapper,
  html.fi .fi-topbar-end .fi-user-menu-trigger-name {
    display: none !important;
  }

  html.fi .fi-topbar-end .fi-user-menu-trigger::before {
    content: '' !important;
    display: block !important;
    flex: 0 0 1.1rem !important;
    width: 1.1rem !important;
    height: .9rem !important;
    background:
      linear-gradient(currentColor, currentColor) left top / 100% 2px no-repeat,
      linear-gradient(currentColor, currentColor) left center / 100% 2px no-repeat,
      linear-gradient(currentColor, currentColor) left bottom / 100% 2px no-repeat !important;
  }
}

@media (max-width: 360px) {
  html.fi .fi-topbar > a[aria-label^="Beranda Dasbor"],
  html.fi .fi-topbar-start > a[aria-label^="Beranda Dasbor"] {
    flex-basis: 5.2rem !important;
    width: 5.2rem !important;
    max-width: 5.2rem !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock {
    flex-basis: 4rem !important;
    width: 4rem !important;
    max-width: 4rem !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__date {
    max-width: 3.3rem !important;
  }
}

@media (max-width: 480px) {
  html.fi .fi-topbar-end .siprausu-realtime-clock {
    flex-basis: 8.2rem !important;
    width: 8.2rem !important;
    min-width: 8.2rem !important;
    max-width: 8.2rem !important;
    overflow: visible !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__content {
    overflow: visible !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__date {
    max-width: none !important;
    overflow: visible !important;
    text-overflow: clip !important;
    white-space: nowrap !important;
    line-height: 1.05 !important;
  }

  html.fi .fi-topbar-end .siprausu-realtime-clock__time {
    display: block !important;
    max-width: none !important;
    overflow: visible !important;
    white-space: nowrap !important;
    font-size: .54rem !important;
    letter-spacing: -.015em !important;
  }
}

@media (max-width: 360px) {
  html.fi .fi-topbar-end .siprausu-realtime-clock {
    flex-basis: 7.4rem !important;
    width: 7.4rem !important;
    min-width: 7.4rem !important;
    max-width: 7.4rem !important;
  }
}

html.fi .member-message-page .fi-select-input .fi-input-wrp {
  min-height: 3rem !important;
  padding: .35rem .65rem !important;
  border: 1px solid #e5d8cc !important;
  border-radius: .9rem !important;
  background: #fff !important;
  color: #3e271a !important;
  box-shadow: 0 2px 7px rgb(62 39 26 / 5%) !important;
  transition: border-color .16s ease, box-shadow .16s ease !important;
}

html.fi .member-message-page .fi-select-input .fi-input-wrp:focus-within {
  border-color: #a97852 !important;
  box-shadow: 0 0 0 3px rgb(169 120 82 / 13%) !important;
}

html.fi .member-message-page .fi-select-input .fi-input-wrp input {
  min-width: 2rem !important;
  padding: .35rem .45rem !important;
  border: 0 !important;
  background: transparent !important;
  color: #3e271a !important;
  box-shadow: none !important;
}

html.fi .member-message-page .fi-select-input .fi-input-wrp button,
html.fi .member-message-page .fi-select-input .fi-input-wrp .fi-icon-btn {
  min-width: 1.8rem !important;
  width: 1.8rem !important;
  height: 1.8rem !important;
  padding: .3rem !important;
  border: 1px solid #eadfd4 !important;
  border-radius: .65rem !important;
  background: #f8f2eb !important;
  color: #684a35 !important;
  box-shadow: none !important;
}

html.fi .member-message-page .fi-select-input .fi-input-wrp button:hover,
html.fi .member-message-page .fi-select-input .fi-input-wrp .fi-icon-btn:hover {
  border-color: #c5a78c !important;
  background: #f0e5da !important;
  color: #3e271a !important;
}

html.fi .member-message-page .member-message-submit {
  min-height: 2.9rem !important;
  padding: .75rem 1.35rem !important;
  border: 1px solid #3e271a !important;
  border-radius: 999px !important;
  background: linear-gradient(135deg, #4b3020, #754d31) !important;
  color: #fff !important;
  font-weight: 700 !important;
  letter-spacing: .01em !important;
  box-shadow: 0 7px 16px rgb(62 39 26 / 18%) !important;
  transition: transform .16s ease, box-shadow .16s ease, filter .16s ease !important;
}

html.fi .member-message-page .member-message-submit:hover {
  transform: translateY(-1px);
  filter: brightness(1.06);
  box-shadow: 0 9px 20px rgb(62 39 26 / 22%) !important;
}

html.fi .member-message-page .member-message-submit:focus-visible {
  outline: 3px solid rgb(201 162 39 / 45%) !important;
  outline-offset: 3px !important;
}

html.fi .member-message-history {
  overflow: hidden;
  border: 1px solid #eadfd4;
  border-radius: 1.25rem;
  background: #fff;
  box-shadow: 0 10px 28px rgb(62 39 26 / 6%);
}

html.fi .member-message-history__heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  padding: 1.2rem 1.4rem;
  border-bottom: 1px solid #eee5dc;
  background: linear-gradient(115deg, #fffaf4, #fff);
}

html.fi .member-message-history__heading h2 {
  margin: 0;
  color: #3e271a;
  font-size: 1.05rem;
  font-weight: 750;
}

html.fi .member-message-history__heading p,
html.fi .member-message-history__summary p {
  margin: .3rem 0 0;
  color: #78695e;
  font-size: .84rem;
}

html.fi .member-message-history__heading > span {
  flex: 0 0 auto;
  padding: .4rem .75rem;
  border: 1px solid #eadfd4;
  border-radius: 999px;
  background: #fff;
  color: #684a35;
  font-size: .76rem;
  font-weight: 700;
}

html.fi .member-message-history__item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.25rem;
  padding: 1.15rem 1.4rem;
  border-bottom: 1px solid #f0e8e0;
}

html.fi .member-message-history__item:last-of-type {
  border-bottom: 0;
}

html.fi .member-message-history__summary {
  min-width: 0;
}

html.fi .member-message-history__meta {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: .35rem .7rem;
  color: #8a7667;
  font-size: .72rem;
}

html.fi .member-message-history__meta span + span::before {
  content: '•';
  margin-right: .7rem;
  color: #c5a78c;
}

html.fi .member-message-history__summary h3 {
  margin: .45rem 0 0;
  overflow-wrap: anywhere;
  color: #30251e;
  font-size: .98rem;
  font-weight: 700;
}

html.fi .member-message-history__summary p {
  max-width: 55rem;
  line-height: 1.5;
}

html.fi .member-message-history__actions {
  display: flex;
  flex: 0 0 auto;
  align-items: center;
  gap: .55rem;
}

html.fi .member-message-history__actions details {
  position: relative;
}

html.fi .member-message-history__actions details > summary {
  padding: .58rem .9rem;
  border: 1px solid #e5d8cc;
  border-radius: 999px;
  background: #fffaf4;
  color: #684a35;
  cursor: pointer;
  font-size: .8rem;
  font-weight: 650;
  list-style: none;
  white-space: nowrap;
}

html.fi .member-message-history__actions details > summary::-webkit-details-marker {
  display: none;
}

html.fi .member-message-history__actions details[open] > summary,
html.fi .member-message-history__actions details > summary:hover {
  border-color: #c5a78c;
  background: #f4e9dd;
}

html.fi .member-message-history__detail {
  position: absolute;
  z-index: 40;
  top: calc(100% + .55rem);
  right: 0;
  width: min(34rem, calc(100vw - 2rem));
  max-height: min(65vh, 34rem);
  overflow: auto;
  padding: 1rem;
  border: 1px solid #e7dcd3;
  border-radius: 1rem;
  background: #fff;
  box-shadow: 0 16px 36px rgb(44 30 20 / 18%);
}

html.fi .member-message-history__recipients {
  display: grid;
  gap: .4rem;
  margin-bottom: .9rem;
  padding-bottom: .85rem;
  border-bottom: 1px solid #eee5dc;
  color: #4a3728;
  font-size: .78rem;
}

html.fi .member-message-history__recipients small {
  display: block;
  color: #857366;
}

html.fi .member-message-history__body {
  overflow-wrap: anywhere;
  color: #30251e;
  font-size: .88rem;
  line-height: 1.65;
}

html.fi .member-message-history__body img {
  max-width: 100%;
  height: auto;
  border-radius: .6rem;
}

html.fi .member-message-history__attachments {
  display: grid;
  gap: .4rem;
  margin-top: 1rem;
  padding-top: .8rem;
  border-top: 1px solid #eee5dc;
}

html.fi .member-message-history__attachments a {
  color: #724b30;
  font-size: .8rem;
  text-decoration: underline;
  text-underline-offset: 2px;
}

html.fi .member-message-history__empty {
  display: grid;
  justify-items: center;
  gap: .3rem;
  padding: 2.5rem 1rem;
  color: #78695e;
  text-align: center;
}

html.fi .member-message-history__empty strong {
  color: #4a3728;
}

html.fi .member-message-history__empty p {
  margin: 0;
  font-size: .84rem;
}

html.fi .member-message-history__pagination {
  padding: .8rem 1.2rem;
}

@media (max-width: 640px) {
  html.fi .member-message-history__item {
    align-items: stretch;
    flex-direction: column;
    gap: .85rem;
    padding: 1rem;
  }

  html.fi .member-message-history__actions {
    justify-content: flex-end;
  }

  html.fi .member-message-history__detail {
    right: -5rem;
  }
}
</style>
