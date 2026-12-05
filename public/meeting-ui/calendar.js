document.addEventListener('DOMContentLoaded', () => {
    const root = document.getElementById('meetingCalendar');
    if (!root) {
        return;
    }

    const grid = root.querySelector('[data-calendar-grid]');
    const periodLabel = root.querySelector('[data-calendar-period]');
    const agendaMobile = root.querySelector('[data-calendar-agenda]');
    const roomFilter = root.querySelector('[data-calendar-room]');
    const statusFilter = root.querySelector('[data-calendar-status]');
    const searchInput = root.querySelector('[data-calendar-search]');
    const detailDialog = document.querySelector('[data-calendar-detail]');
    const statusLabels = {
        approved: 'Disetujui',
    };
    const dateKey = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    };

    const fromDateKey = (value) => {
        const [year, month, day] = value.split('-').map(Number);
        return new Date(year, month - 1, day, 12);
    };

    const today = fromDateKey(root.dataset.calendarToday);
    today.setHours(0, 0, 0, 0);
    let activeDate = new Date(today);
    let activeView = 'month';
    let lastTrigger = null;

    const shiftDate = (date, days) => {
        const shifted = new Date(date);
        shifted.setDate(shifted.getDate() + days);
        return shifted;
    };

    const shiftMonth = (date, months) => {
        const shifted = new Date(date);
        const day = shifted.getDate();
        shifted.setDate(1);
        shifted.setMonth(shifted.getMonth() + months);
        shifted.setDate(Math.min(day, new Date(shifted.getFullYear(), shifted.getMonth() + 1, 0).getDate()));
        return shifted;
    };

    const formatDate = (date, options) => new Intl.DateTimeFormat('id-ID', {
        ...options,
        timeZone: 'UTC',
    }).format(new Date(Date.UTC(date.getFullYear(), date.getMonth(), date.getDate(), 12)));

    const formatLongDate = (date) => formatDate(date, {
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });

    const formatTime = (time) => time.replace(':', '.');
    const calendarEvents = document.getElementById('calendarEvents');
    const meetings = calendarEvents ? JSON.parse(calendarEvents.textContent) : [];

    const visibleMeetings = () => {
        const room = roomFilter.value;
        const status = statusFilter.value;
        const query = searchInput.value.trim().toLocaleLowerCase('id-ID');

        return meetings
            .filter((meeting) => (!room || meeting.room === room)
                && (!status || meeting.status === status)
                && (!query || `${meeting.title} ${meeting.room} ${meeting.organizer}`.toLocaleLowerCase('id-ID').includes(query)))
            .sort((a, b) => a.date.localeCompare(b.date) || a.start.localeCompare(b.start));
    };

    const makeEventButton = (meeting, compact = false) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = `calendar-event is-${meeting.status}${compact ? ' is-compact' : ''}`;
        button.title = `${meeting.title} · ${meeting.room} · ${statusLabels[meeting.status]}`;
        button.setAttribute('aria-label', `Lihat detail ${meeting.title}, ${formatLongDate(fromDateKey(meeting.date))}, pukul ${formatTime(meeting.start)}, ${statusLabels[meeting.status]}`);
        button.innerHTML = '<span class="event-title"></span><span class="event-meta"></span>';
        button.querySelector('.event-title').textContent = meeting.title;
        button.querySelector('.event-meta').textContent = `${formatTime(meeting.start)} · ${meeting.room.replace(/^Ruang /, '')}`;
        button.addEventListener('click', () => openDetail(meeting, button));
        return button;
    };

    const renderAgenda = (date, filtered) => {
        agendaMobile.replaceChildren();
        const events = filtered.filter((meeting) => meeting.date === dateKey(date));
        if (!events.length) {
            agendaMobile.hidden = true;
            return;
        }

        agendaMobile.hidden = false;
        const heading = document.createElement('h3');
        heading.textContent = `Agenda ${formatLongDate(date)}`;
        agendaMobile.append(heading);
        events.forEach((meeting) => agendaMobile.append(makeEventButton(meeting)));
    };

    const renderMonth = (filtered) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'calendar-month-view';
        const weekdays = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        const weekdayHeader = document.createElement('div');
        weekdayHeader.className = 'calendar-weekdays';
        weekdays.forEach((weekday) => {
            const label = document.createElement('div');
            label.className = 'calendar-weekday';
            label.textContent = weekday;
            weekdayHeader.append(label);
        });
        wrapper.append(weekdayHeader);

        const firstOfMonth = new Date(activeDate.getFullYear(), activeDate.getMonth(), 1);
        const mondayOffset = (firstOfMonth.getDay() + 6) % 7;
        const start = shiftDate(firstOfMonth, -mondayOffset);
        const daysInMonth = new Date(activeDate.getFullYear(), activeDate.getMonth() + 1, 0).getDate();
        const totalDays = Math.ceil((mondayOffset + daysInMonth) / 7) * 7;
        const dayGrid = document.createElement('div');
        dayGrid.className = 'calendar-month-grid';

        for (let index = 0; index < totalDays; index += 1) {
            const date = shiftDate(start, index);
            const key = dateKey(date);
            const cell = document.createElement('section');
            cell.className = 'calendar-day-cell';
            if (date.getMonth() !== activeDate.getMonth()) cell.classList.add('is-outside-month');
            if (key === dateKey(today)) cell.classList.add('is-today');
            if (key === dateKey(activeDate)) cell.classList.add('is-selected');
            cell.setAttribute('aria-label', formatLongDate(date));

            const dateButton = document.createElement('button');
            dateButton.type = 'button';
            dateButton.className = 'calendar-date';
            dateButton.textContent = String(date.getDate());
            dateButton.setAttribute('aria-label', `Tampilkan agenda ${formatLongDate(date)}`);
            dateButton.addEventListener('click', () => {
                activeDate = date;
                activeView = 'day';
                render();
            });
            cell.append(dateButton);

            const events = filtered.filter((meeting) => meeting.date === key);
            const eventsContainer = document.createElement('div');
            eventsContainer.className = 'calendar-day-events';
            events.slice(0, 3).forEach((meeting) => eventsContainer.append(makeEventButton(meeting)));
            cell.append(eventsContainer);

            if (events.length > 3) {
                const more = document.createElement('button');
                more.type = 'button';
                more.className = 'calendar-more-events';
                more.textContent = `+${events.length - 3} lainnya`;
                more.setAttribute('aria-label', `Lihat ${events.length - 3} agenda lainnya pada ${formatLongDate(date)}`);
                more.addEventListener('click', () => {
                    activeDate = date;
                    activeView = 'day';
                    render();
                });
                cell.append(more);
            }
            dayGrid.append(cell);
        }
        wrapper.append(dayGrid);
        grid.append(wrapper);
    };

    const getWeekStart = (date) => {
        const start = new Date(date);
        start.setDate(start.getDate() - ((start.getDay() + 6) % 7));
        return start;
    };

    const layoutOverlaps = (events) => {
        const sorted = events.map((meeting) => {
            const start = Number(meeting.start.slice(0, 2)) * 60 + Number(meeting.start.slice(3, 5));
            const end = Number(meeting.end.slice(0, 2)) * 60 + Number(meeting.end.slice(3, 5));
            return { meeting, start, end };
        }).sort((a, b) => a.start - b.start);
        const result = [];
        let cluster = [];
        let clusterEnd = -1;

        const flushCluster = () => {
            if (!cluster.length) return;
            const laneEnds = [];
            cluster.forEach((event) => {
                let lane = laneEnds.findIndex((laneEnd) => laneEnd <= event.start);
                if (lane === -1) lane = laneEnds.length;
                laneEnds[lane] = event.end;
                event.lane = lane;
            });
            cluster.forEach((event) => {
                event.laneCount = laneEnds.length;
                result.push(event);
            });
            cluster = [];
            clusterEnd = -1;
        };

        sorted.forEach((event) => {
            if (cluster.length && event.start >= clusterEnd) flushCluster();
            cluster.push(event);
            clusterEnd = Math.max(clusterEnd, event.end);
        });
        flushCluster();
        return result;
    };

    const makeTimedEvent = ({ meeting, start, end, lane, laneCount }, totalMinutes) => {
        const button = makeEventButton(meeting, true);
        button.classList.add('calendar-timed-event');
        button.style.top = `${((start - 420) / totalMinutes) * 100}%`;
        button.style.height = `${Math.max(((end - start) / totalMinutes) * 100, 5.2)}%`;
        button.style.left = `calc(${(lane / laneCount) * 100}% + 2px)`;
        button.style.width = `calc(${100 / laneCount}% - 4px)`;
        return button;
    };

    const renderWeek = (filtered) => {
        const weekStart = getWeekStart(activeDate);
        const dates = Array.from({ length: 7 }, (_, index) => shiftDate(weekStart, index));
        const wrapper = document.createElement('div');
        wrapper.className = 'calendar-time-view calendar-week-view';
        const header = document.createElement('div');
        header.className = 'calendar-time-header';
        header.append(document.createElement('div'));

        dates.forEach((date) => {
            const dayHeader = document.createElement('button');
            dayHeader.type = 'button';
            dayHeader.className = `calendar-time-day${dateKey(date) === dateKey(today) ? ' is-today' : ''}`;
            dayHeader.innerHTML = `<span>${formatDate(date, { weekday: 'short' })}</span><strong>${date.getDate()}</strong>`;
            dayHeader.setAttribute('aria-label', `Tampilkan ${formatLongDate(date)}`);
            dayHeader.addEventListener('click', () => {
                activeDate = date;
                activeView = 'day';
                render();
            });
            header.append(dayHeader);
        });
        wrapper.append(header);

        const body = document.createElement('div');
        body.className = 'calendar-time-body';
        const hours = document.createElement('div');
        hours.className = 'calendar-time-hours';
        for (let hour = 7; hour <= 20; hour += 1) {
            const label = document.createElement('span');
            label.textContent = `${String(hour).padStart(2, '0')}.00`;
            hours.append(label);
        }
        body.append(hours);

        const columns = document.createElement('div');
        columns.className = 'calendar-time-columns';
        dates.forEach((date) => {
            const column = document.createElement('div');
            column.className = 'calendar-time-column';
            column.setAttribute('aria-label', formatLongDate(date));
            const totalMinutes = 13 * 60;
            for (let hour = 0; hour < 13; hour += 1) {
                const line = document.createElement('span');
                line.className = 'calendar-hour-line';
                line.style.top = `${(hour / 13) * 100}%`;
                column.append(line);
            }
            const events = layoutOverlaps(filtered.filter((meeting) => meeting.date === dateKey(date)));
            events.forEach((event) => column.append(makeTimedEvent(event, totalMinutes)));
            columns.append(column);
        });
        body.append(columns);
        wrapper.append(body);
        grid.append(wrapper);
    };

    const renderDay = (filtered) => {
        const wrapper = document.createElement('div');
        wrapper.className = 'calendar-time-view calendar-single-day-view';
        const header = document.createElement('div');
        header.className = 'calendar-day-view-heading';
        header.textContent = formatLongDate(activeDate);
        wrapper.append(header);

        const body = document.createElement('div');
        body.className = 'calendar-time-body';
        const hours = document.createElement('div');
        hours.className = 'calendar-time-hours';
        for (let hour = 7; hour <= 20; hour += 1) {
            const label = document.createElement('span');
            label.textContent = `${String(hour).padStart(2, '0')}.00`;
            hours.append(label);
        }
        body.append(hours);

        const column = document.createElement('div');
        column.className = 'calendar-time-column calendar-day-column';
        const totalMinutes = 13 * 60;
        for (let hour = 0; hour < 13; hour += 1) {
            const line = document.createElement('span');
            line.className = 'calendar-hour-line';
            line.style.top = `${(hour / 13) * 100}%`;
            column.append(line);
        }
        const events = layoutOverlaps(filtered.filter((meeting) => meeting.date === dateKey(activeDate)));
        events.forEach((event) => column.append(makeTimedEvent(event, totalMinutes)));
        body.append(column);
        wrapper.append(body);

        if (!events.length) {
            const empty = document.createElement('p');
            empty.className = 'calendar-empty';
            empty.textContent = 'Belum ada jadwal pada hari ini.';
            wrapper.append(empty);
        }
        grid.append(wrapper);
    };

    const updatePeriod = () => {
        if (activeView === 'month') {
            periodLabel.textContent = formatDate(activeDate, { month: 'long', year: 'numeric' });
        } else if (activeView === 'week') {
            const start = getWeekStart(activeDate);
            const end = shiftDate(start, 6);
            if (start.getMonth() === end.getMonth() && start.getFullYear() === end.getFullYear()) {
                periodLabel.textContent = `${start.getDate()}–${end.getDate()} ${formatDate(end, { month: 'long', year: 'numeric' })}`;
            } else {
                const startLabel = formatDate(start, { month: 'long' });
                const endLabel = formatDate(end, { month: 'long', year: 'numeric' });
                periodLabel.textContent = `${start.getDate()} ${startLabel} – ${end.getDate()} ${endLabel}`;
            }
        } else {
            periodLabel.textContent = formatLongDate(activeDate);
        }
    };

    const render = () => {
        const filtered = visibleMeetings();
        grid.replaceChildren();
        root.querySelectorAll('[data-calendar-view]').forEach((button) => {
            const selected = button.dataset.calendarView === activeView;
            button.setAttribute('aria-pressed', String(selected));
            button.classList.toggle('is-active', selected);
        });
        updatePeriod();

        if (activeView === 'month') {
            renderMonth(filtered);
        } else if (activeView === 'week') {
            renderWeek(filtered);
        } else {
            renderDay(filtered);
        }

        if (!filtered.length && activeView !== 'day') {
            const empty = document.createElement('p');
            empty.className = 'calendar-empty calendar-filter-empty';
            empty.textContent = 'Tidak ada jadwal yang cocok dengan filter.';
            grid.append(empty);
        }

        if (activeView === 'month') {
            renderAgenda(activeDate, filtered);
        } else {
            agendaMobile.hidden = true;
        }
    };

    const openDialog = (dialog, trigger) => {
        if (!dialog || dialog.open) return;
        lastTrigger = trigger;
        dialog.showModal();
    };

    const closeDialog = (dialog) => {
        if (dialog?.open) dialog.close();
    };

    const openDetail = (meeting, trigger) => {
        const title = detailDialog.querySelector('[data-detail-title]');
        title.textContent = meeting.title;
        const status = detailDialog.querySelector('[data-detail-status]');
        status.className = `status ${meeting.status}`;
        status.textContent = statusLabels[meeting.status];
        detailDialog.querySelector('[data-detail-date]').textContent = formatLongDate(fromDateKey(meeting.date));
        detailDialog.querySelector('[data-detail-time]').textContent = `${formatTime(meeting.start)}–${formatTime(meeting.end)} WIB`;
        detailDialog.querySelector('[data-detail-room]').textContent = meeting.room;
        detailDialog.querySelector('[data-detail-organizer]').textContent = meeting.organizer;
        detailDialog.querySelector('[data-detail-attendees]').textContent = Number.isFinite(meeting.attendees)
            ? `${meeting.attendees} orang`
            : '—';
        detailDialog.querySelector('[data-detail-notes]').textContent = meeting.notes || '—';
        openDialog(detailDialog, trigger);
    };

    const closeButtons = document.querySelectorAll('[data-calendar-close]');
    closeButtons.forEach((button) => {
        button.addEventListener('click', () => closeDialog(button.closest('dialog')));
    });
    detailDialog?.addEventListener('click', (event) => {
        if (event.target === detailDialog) closeDialog(detailDialog);
    });
    detailDialog?.addEventListener('close', () => lastTrigger?.focus());

    root.querySelector('[data-calendar-previous]').addEventListener('click', () => {
        if (activeView === 'month') activeDate = shiftMonth(activeDate, -1);
        else activeDate = shiftDate(activeDate, activeView === 'week' ? -7 : -1);
        render();
    });
    root.querySelector('[data-calendar-next]').addEventListener('click', () => {
        if (activeView === 'month') activeDate = shiftMonth(activeDate, 1);
        else activeDate = shiftDate(activeDate, activeView === 'week' ? 7 : 1);
        render();
    });
    root.querySelector('[data-calendar-today]').addEventListener('click', () => {
        activeDate = new Date(today);
        render();
    });
    root.querySelectorAll('[data-calendar-view]').forEach((button) => {
        button.addEventListener('click', () => {
            activeView = button.dataset.calendarView;
            render();
        });
    });
    [roomFilter, statusFilter].forEach((control) => control.addEventListener('change', render));
    searchInput.addEventListener('input', render);

    render();
});
