document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('uiSidebar');
    const menuToggle = document.getElementById('menuToggle');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const menuSearch = document.getElementById('menuSearch');
    const menuSearchEmpty = document.getElementById('menuSearchEmpty');
    const themeToggle = document.getElementById('themeToggle');
    const toast = document.getElementById('demoToast');
    let toastTimer;

    const closeSidebar = () => {
        sidebar?.classList.remove('open');
        document.body.classList.remove('sidebar-open');
        menuToggle?.setAttribute('aria-expanded', 'false');
        menuToggle?.setAttribute('aria-label', 'Buka navigasi');
    };

    menuToggle?.addEventListener('click', () => {
        const isOpen = sidebar?.classList.toggle('open') ?? false;
        document.body.classList.toggle('sidebar-open', isOpen);
        menuToggle.setAttribute('aria-expanded', String(isOpen));
        menuToggle.setAttribute('aria-label', isOpen ? 'Tutup navigasi' : 'Buka navigasi');

        if (isOpen) {
            sidebar?.querySelector('a')?.focus();
        }
    });

    sidebarBackdrop?.addEventListener('click', closeSidebar);
    sidebar?.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeSidebar));
    menuSearch?.addEventListener('input', () => {
        const query = menuSearch.value.trim().toLocaleLowerCase();
        const links = sidebar?.querySelectorAll('nav .nav-link') ?? [];
        let visibleCount = 0;

        links.forEach((link) => {
            const matches = link.textContent.trim().toLocaleLowerCase().includes(query);
            link.hidden = !matches;
            visibleCount += Number(matches);
        });

        if (menuSearchEmpty) {
            menuSearchEmpty.hidden = visibleCount > 0;
        }
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeSidebar();
        }
    });

    const setTheme = (theme, persist = true) => {
        document.documentElement.dataset.theme = theme;
        themeToggle?.setAttribute('aria-pressed', String(theme === 'dark'));
        themeToggle?.setAttribute('aria-label', theme === 'dark' ? 'Aktifkan tema terang' : 'Aktifkan tema gelap');

        if (persist) {
            try {
                localStorage.setItem('meeting-ui-theme', theme);
            } catch (error) {
                // The selected theme remains active for this page when storage is unavailable.
            }
        }
    };

    setTheme(document.documentElement.dataset.theme || 'light', false);
    themeToggle?.addEventListener('click', () => {
        setTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark');
    });

    const clientPaginatedTables = [...document.querySelectorAll('table[data-client-pagination]')].map((table) => {
        const getRows = () => [...table.tBodies[0].rows];
        const pageSize = Number(table.dataset.pageSize) || 5;
        const pagination = document.createElement('nav');
        const controls = document.createElement('div');
        let currentPage = 1;

        pagination.className = 'table-pagination';
        pagination.setAttribute('aria-label', 'Navigasi halaman tabel');
        controls.className = 'table-pagination-controls';
        pagination.append(controls);
        table.closest('.table-wrap')?.insertAdjacentElement('afterend', pagination);

        const render = () => {
            const rows = getRows();
            const matchingRows = rows.filter((row) => row.dataset.matchesFilter !== 'false');
            const pageCount = Math.max(1, Math.ceil(matchingRows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const firstVisibleIndex = (currentPage - 1) * pageSize;
            const visibleRows = new Set(matchingRows.slice(firstVisibleIndex, firstVisibleIndex + pageSize));

            rows.forEach((row) => {
                row.hidden = !visibleRows.has(row);
            });

            controls.replaceChildren();
            for (let page = 1; page <= pageCount; page += 1) {
                const pageButton = document.createElement('button');
                pageButton.type = 'button';
                pageButton.textContent = String(page);
                pageButton.setAttribute('aria-label', `Halaman ${page}`);
                if (page === currentPage) {
                    pageButton.className = 'is-current';
                    pageButton.setAttribute('aria-current', 'page');
                }
                pageButton.addEventListener('click', () => {
                    currentPage = page;
                    render();
                });
                controls.append(pageButton);
            }
        };

        return { setPage: (page) => { currentPage = page; }, render };
    });

    const filterRows = () => {
        const query = document.querySelector('[data-search]')?.value.trim().toLowerCase() || '';
        const status = document.querySelector('[data-filter-status]')?.value.toLowerCase() || '';

        document.querySelectorAll('[data-filter-row]').forEach((row) => {
            const matchesQuery = row.textContent.toLowerCase().includes(query);
            const matchesStatus = !status || row.dataset.status === status;
            row.dataset.matchesFilter = String(matchesQuery && matchesStatus);
        });

        clientPaginatedTables.forEach((table) => {
            table.setPage(1);
            table.render();
        });
    };

    document.querySelectorAll('[data-search], [data-filter-status]').forEach((control) => {
        control.addEventListener(control.matches('[data-search]') ? 'input' : 'change', filterRows);
    });
    filterRows();

    const showToast = (message) => {
        if (!toast) {
            return;
        }

        window.clearTimeout(toastTimer);
        toast.textContent = message;
        toast.classList.add('visible');
        toastTimer = window.setTimeout(() => toast.classList.remove('visible'), 3200);
    };

    const roomDialog = document.querySelector('[data-room-dialog]');
    const roomForm = roomDialog?.querySelector('[data-room-form]');
    const roomFormFields = roomDialog?.querySelector('[data-room-form-fields]');
    const roomDetails = roomDialog?.querySelector('[data-room-details]');
    const roomFormActions = roomDialog?.querySelector('[data-room-form-actions]');
    const roomDetailActions = roomDialog?.querySelector('[data-room-detail-actions]');
    const roomDialogTitle = roomDialog?.querySelector('[data-room-title]');
    const roomDialogEyebrow = roomDialog?.querySelector('[data-room-eyebrow]');
    let roomDialogTrigger;

    const openRoomDialog = (trigger, restoreValues = false) => {
        if (!roomDialog || !roomForm || !roomDialogTitle) return;

        const mode = trigger.dataset.roomModal;
        const room = trigger.dataset;
        const isEdit = mode === 'edit';
        const isDetail = mode === 'detail';
        roomDialogTrigger = trigger;
        if (!restoreValues) {
            roomForm.reset();
            roomForm.elements.namedItem('name').value = room.roomName || '';
            roomForm.elements.namedItem('capacity').value = room.roomCapacity || '';
            roomForm.elements.namedItem('location').value = room.roomLocation || '';
            roomForm.elements.namedItem('is_active').value = room.roomStatus || '1';
            roomForm.elements.namedItem('facilities').value = room.roomFacilities || '';
            roomForm.elements.namedItem('description').value = room.roomDescription || '';
        }
        roomForm.elements.namedItem('room_id').value = room.roomId || '';
        roomForm.querySelector('[data-room-method]').disabled = !isEdit;
        if (mode === 'create') {
            roomForm.action = room.roomStoreUrl;
        } else if (isEdit) {
            roomForm.action = room.roomUpdateUrl;
        }

        roomDialogTitle.textContent = isDetail ? room.roomName : `${mode === 'edit' ? 'Edit' : 'Tambah'} Ruangan`;
        roomDialogEyebrow.textContent = isDetail ? 'Informasi ruangan' : 'Lengkapi informasi ruangan';
        roomFormFields.hidden = isDetail;
        roomDetails.hidden = !isDetail;
        roomFormActions.hidden = isDetail;
        roomDetailActions.hidden = !isDetail;
        roomDialog.querySelector('[data-room-submit]').textContent = isEdit ? 'Simpan Perubahan' : 'Simpan Ruangan';

        if (isDetail) {
            roomDialog.querySelector('[data-room-detail-name]').textContent = room.roomName || '';
            roomDialog.querySelector('[data-room-detail-capacity]').textContent = `${room.roomCapacity || ''} orang`;
            roomDialog.querySelector('[data-room-detail-location]').textContent = room.roomLocation || '—';
            roomDialog.querySelector('[data-room-detail-facilities]').textContent = room.roomFacilities || '—';
            roomDialog.querySelector('[data-room-detail-description]').textContent = room.roomDescription || '—';
            const status = roomDialog.querySelector('[data-room-detail-status]');
            status.textContent = room.roomStatus || '';
            status.className = `status ${room.roomStatus === 'Aktif' ? 'approved' : 'rejected'}`;
        }

        if (!roomDialog.open) roomDialog.showModal();
        if (isDetail) {
            roomDialog.querySelector('[data-room-close]')?.focus();
        } else {
            roomForm.elements.namedItem('name').focus();
        }
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-room-modal]');
        if (trigger) {
            openRoomDialog(trigger);
            return;
        }

        if (event.target.closest('[data-room-close]') && roomDialog?.open) {
            roomDialog.close();
        }
    });

    roomForm?.addEventListener('submit', (event) => {
        if (!roomForm.reportValidity()) {
            event.preventDefault();
        }
    });
    roomDialog?.addEventListener('close', () => roomDialogTrigger?.focus());

    if (roomDialog?.dataset.roomInitialMode) {
        const isEdit = roomDialog.dataset.roomInitialMode === 'edit';
        const initialTrigger = isEdit
            ? Array.from(document.querySelectorAll('[data-room-modal="edit"]')).find((trigger) => trigger.dataset.roomId === roomDialog.dataset.roomInitialId)
            : document.querySelector('[data-room-modal="create"]');

        if (initialTrigger) openRoomDialog(initialTrigger, true);
    }

    const roomDeactivateDialog = document.querySelector('[data-room-deactivate-dialog]');
    const roomDeactivateForm = roomDeactivateDialog?.querySelector('[data-room-deactivate-form]');
    let roomDeactivateTrigger;

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-room-deactivate]');
        if (trigger && roomDeactivateDialog && roomDeactivateForm) {
            roomDeactivateTrigger = trigger;
            roomDeactivateForm.action = trigger.dataset.roomDeactivateUrl;
            roomDeactivateDialog.querySelector('[data-room-deactivate-name]').textContent = trigger.dataset.roomName || '';
            if (!roomDeactivateDialog.open) roomDeactivateDialog.showModal();
            roomDeactivateDialog.querySelector('[data-room-deactivate-form] button[type="submit"]').focus();
            return;
        }

        if (event.target.closest('[data-room-deactivate-close]') && roomDeactivateDialog?.open) {
            roomDeactivateDialog.close();
        }
    });
    roomDeactivateDialog?.addEventListener('close', () => roomDeactivateTrigger?.focus());

    const roomInformationDialog = document.querySelector('[data-room-information-dialog]');
    let roomInformationTrigger;

    document.querySelectorAll('[data-room-detail-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            if (!roomInformationDialog) return;

            roomInformationTrigger = trigger;
            roomInformationDialog.querySelector('[data-room-information-name]').textContent = trigger.dataset.roomName || '';
            roomInformationDialog.querySelector('[data-room-information-capacity]').textContent = `${trigger.dataset.roomCapacity || ''} orang`;
            roomInformationDialog.querySelector('[data-room-information-location]').textContent = trigger.dataset.roomLocation || '—';
            roomInformationDialog.querySelector('[data-room-information-facilities]').textContent = trigger.dataset.roomFacilities || '—';
            roomInformationDialog.querySelector('[data-room-information-description]').textContent = trigger.dataset.roomDescription || '—';

            const availability = roomInformationDialog.querySelector('[data-room-information-availability]');
            availability.textContent = trigger.dataset.roomAvailability || '';
            availability.className = `status ${trigger.dataset.roomStatusClass || 'repair'}`;

            const schedules = JSON.parse(trigger.dataset.roomSchedules);
            const scheduleList = roomInformationDialog.querySelector('[data-room-schedule-list]');
            const noSchedules = roomInformationDialog.querySelector('[data-room-schedules-empty]');
            scheduleList.textContent = '';
            schedules.forEach((schedule) => {
                const item = document.createElement('li');
                item.className = 'room-schedule-item';
                const agenda = document.createElement('strong');
                agenda.textContent = schedule.agenda;
                const dateTime = document.createElement('span');
                dateTime.textContent = `${schedule.date} · ${schedule.time}`;
                item.append(agenda, dateTime);
                scheduleList.append(item);
            });
            scheduleList.hidden = schedules.length === 0;
            noSchedules.hidden = schedules.length > 0;
            roomInformationDialog.querySelector('[data-room-schedule-all]').href = trigger.dataset.roomScheduleUrl;

            if (!roomInformationDialog.open) roomInformationDialog.showModal();
            roomInformationDialog.querySelector('[data-room-information-close]').focus();
        });
    });
    roomInformationDialog?.querySelectorAll('[data-room-information-close]').forEach((button) => {
        button.addEventListener('click', () => roomInformationDialog.close());
    });
    roomInformationDialog?.addEventListener('click', (event) => {
        if (event.target === roomInformationDialog) roomInformationDialog.close();
    });
    roomInformationDialog?.addEventListener('close', () => roomInformationTrigger?.focus());

    const bookingRequestDialog = document.querySelector('[data-booking-request-dialog]');
    const bookingRequestForm = bookingRequestDialog?.querySelector('[data-booking-request-form]');
    let bookingRequestTrigger;

    const openBookingRequest = (trigger, preserveValues = false) => {
        if (!bookingRequestDialog || !bookingRequestForm) return;

        bookingRequestTrigger = trigger;
        if (!preserveValues) {
            bookingRequestForm.reset();
            bookingRequestForm.elements.namedItem('room_id').value = trigger?.dataset.bookingRoomId || '';
            bookingRequestForm.elements.namedItem('meeting_date').value = trigger?.dataset.bookingDate || '';
            bookingRequestForm.elements.namedItem('start_time').value = trigger?.dataset.bookingStartTime || '';
            bookingRequestForm.elements.namedItem('end_time').value = trigger?.dataset.bookingEndTime || '';
        }

        if (!bookingRequestDialog.open) bookingRequestDialog.showModal();
        bookingRequestForm.elements.namedItem('meeting_name').focus();
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-booking-request-open]');
        if (trigger) {
            openBookingRequest(trigger);
            return;
        }

        if (event.target.closest('[data-booking-request-close]') && bookingRequestDialog?.open) {
            bookingRequestDialog.close();
        }
    });
    bookingRequestDialog?.addEventListener('click', (event) => {
        if (event.target === bookingRequestDialog) bookingRequestDialog.close();
    });
    bookingRequestDialog?.addEventListener('close', () => {
        if (bookingRequestTrigger?.isConnected) {
            bookingRequestTrigger.focus();
        } else {
            document.querySelector('[data-booking-request-open]')?.focus();
        }
    });
    if (bookingRequestDialog?.dataset.bookingRequestOpenOnLoad === 'true') {
        openBookingRequest(null, true);
    }

    const userDialog = document.querySelector('[data-user-dialog]');
    const userForm = userDialog?.querySelector('[data-user-form]');
    const userDialogTitle = userDialog?.querySelector('[data-user-title]');
    const userSubmit = userDialog?.querySelector('[data-user-submit]');
    const userPassword = userForm?.elements.namedItem('password');
    const userPasswordRequired = userDialog?.querySelector('[data-user-password-required]');
    const userPasswordHint = userDialog?.querySelector('[data-user-password-hint]');
    let userDialogTrigger;

    const openUserDialog = (trigger) => {
        if (!userDialog || !userForm || !userDialogTitle || !userPassword) return;

        const isEdit = trigger.dataset.userModal === 'edit';
        userDialogTrigger = trigger;
        userForm.reset();
        userForm.dataset.mode = isEdit ? 'edit' : 'create';
        userForm.elements.namedItem('name').value = trigger.dataset.userName || '';
        userForm.elements.namedItem('email').value = trigger.dataset.userEmail || '';
        userForm.elements.namedItem('division').value = trigger.dataset.userDivision || '';
        userForm.elements.namedItem('role').value = trigger.dataset.userRole || '';
        userPassword.required = !isEdit;
        userPasswordRequired.hidden = isEdit;
        userPasswordHint.textContent = isEdit ? 'Kosongkan jika tidak ingin mengubah kata sandi.' : '';
        userDialogTitle.textContent = isEdit ? 'Edit Pengguna' : 'Tambah Pengguna';
        userSubmit.textContent = isEdit ? 'Simpan Perubahan (Demo)' : 'Tambah (Demo)';

        if (!userDialog.open) userDialog.showModal();
        userForm.elements.namedItem('name').focus();
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-user-modal]');
        if (trigger) {
            openUserDialog(trigger);
            return;
        }

        if (event.target.closest('[data-user-close]') && userDialog?.open) {
            userDialog.close();
        }
    });

    userForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!userForm.reportValidity()) return;

        const isEdit = userForm.dataset.mode === 'edit';
        userDialog.close();
        showToast(`Form ${isEdit ? 'edit' : 'tambah'} pengguna berhasil divalidasi. Data hanya simulasi dan belum disimpan.`);
    });
    userDialog?.addEventListener('close', () => userDialogTrigger?.focus());

    const divisionDialog = document.querySelector('[data-division-dialog]');
    const divisionForm = divisionDialog?.querySelector('[data-division-form]');
    const divisionTitle = divisionDialog?.querySelector('[data-division-title]');
    const divisionSubmit = divisionDialog?.querySelector('[data-division-submit]');
    const divisionTableBody = document.querySelector('.data-table tbody');
    const divisionRowTemplate = divisionTableBody?.querySelector('[data-filter-row]')?.cloneNode(true);
    let divisionDialogTrigger;
    let divisionDialogRow;

    const openDivisionDialog = (trigger) => {
        if (!divisionDialog || !divisionForm || !divisionTitle) return;

        const isEdit = trigger.dataset.divisionModal === 'edit';
        divisionDialogTrigger = trigger;
        divisionDialogRow = isEdit ? trigger.closest('tr') : null;
        divisionForm.reset();
        divisionForm.dataset.mode = isEdit ? 'edit' : 'create';
        divisionForm.elements.namedItem('name').value = trigger.dataset.divisionName || '';
        divisionForm.elements.namedItem('description').value = trigger.dataset.divisionDescription || '';
        divisionTitle.textContent = isEdit ? 'Edit Divisi' : 'Tambah Divisi';
        divisionSubmit.textContent = isEdit ? 'Simpan Perubahan (Demo)' : 'Tambah (Demo)';

        if (!divisionDialog.open) divisionDialog.showModal();
        divisionForm.elements.namedItem('name').focus();
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-division-modal]');
        if (trigger) {
            openDivisionDialog(trigger);
            return;
        }

        if (event.target.closest('[data-division-close]') && divisionDialog?.open) {
            divisionDialog.close();
        }
    });

    divisionForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!divisionForm.reportValidity()) return;

        const isEdit = divisionForm.dataset.mode === 'edit';
        const name = divisionForm.elements.namedItem('name').value.trim();
        const description = divisionForm.elements.namedItem('description').value.trim();
        const row = divisionDialogRow || divisionRowTemplate?.cloneNode(true);

        if (row) {
            if (!isEdit) {
                row.children[0].textContent = String(divisionTableBody.rows.length + 1);
                row.children[3].textContent = '0 pegawai';
                row.dataset.filterRow = '';
                row.style.display = '';
                divisionTableBody.append(row);
            }

            row.children[1].querySelector('strong').textContent = name;
            row.children[2].textContent = description;
            const editTrigger = row.querySelector('[data-division-modal="edit"]');
            const deleteTrigger = row.querySelector('[data-division-delete]');
            editTrigger.dataset.divisionName = name;
            editTrigger.dataset.divisionDescription = description;
            editTrigger.setAttribute('aria-label', `Edit ${name}`);
            deleteTrigger.dataset.divisionName = name;
            deleteTrigger.setAttribute('aria-label', `Hapus ${name}`);
            filterRows();
        }

        divisionDialog.close();
        showToast(`Divisi berhasil ${isEdit ? 'diperbarui' : 'ditambahkan'}. Perubahan hanya berlaku selama halaman ini terbuka dan belum disimpan ke server.`);
    });
    divisionDialog?.addEventListener('close', () => divisionDialogTrigger?.focus());

    const divisionDeleteDialog = document.querySelector('[data-division-delete-dialog]');
    const divisionDeleteName = divisionDeleteDialog?.querySelector('[data-division-delete-name]');
    let divisionDeleteTrigger;

    document.addEventListener('click', (event) => {
        const deleteTrigger = event.target.closest('[data-division-delete]');
        if (deleteTrigger && divisionDeleteDialog && divisionDeleteName) {
            divisionDeleteTrigger = deleteTrigger;
            divisionDeleteName.textContent = deleteTrigger.dataset.divisionName || '';
            if (!divisionDeleteDialog.open) divisionDeleteDialog.showModal();
            divisionDeleteDialog.querySelector('[data-division-delete-confirm]').focus();
            return;
        }

        if (event.target.closest('[data-division-delete-close]') && divisionDeleteDialog?.open) {
            divisionDeleteDialog.close();
            return;
        }

        if (event.target.closest('[data-division-delete-confirm]') && divisionDeleteDialog?.open && divisionDeleteTrigger) {
            const row = divisionDeleteTrigger.closest('tr');
            row?.remove();
            divisionDeleteDialog.close();
            filterRows();
            document.querySelectorAll('[data-filter-row]').forEach((remainingRow, index) => {
                remainingRow.children[0].textContent = String(index + 1);
            });
            showToast('Divisi berhasil dihapus. Perubahan hanya berlaku selama halaman ini terbuka dan belum disimpan ke server.');
        }
    });
    divisionDeleteDialog?.addEventListener('close', () => {
        if (divisionDeleteTrigger?.isConnected) {
            divisionDeleteTrigger.focus();
        } else {
            document.querySelector('[data-division-modal="create"]')?.focus();
        }
    });

    const approvalDialog = document.querySelector('[data-approval-dialog]');
    const approvalTitle = approvalDialog?.querySelector('[data-approval-title]');
    let approvalDialogTrigger;

    const openApprovalDialog = (trigger) => {
        if (!approvalDialog || !approvalTitle) return;

        approvalDialogTrigger = trigger;
        approvalTitle.textContent = trigger.dataset.approvalAgenda || 'Detail Pengajuan';
        approvalDialog.querySelector('[data-approval-agenda-value]').textContent = trigger.dataset.approvalAgenda || '';
        approvalDialog.querySelector('[data-approval-requester-value]').textContent = trigger.dataset.approvalRequester || '';
        approvalDialog.querySelector('[data-approval-room-value]').textContent = trigger.dataset.approvalRoom || '';
        approvalDialog.querySelector('[data-approval-schedule-value]').textContent = trigger.dataset.approvalSchedule || '';

        const status = approvalDialog.querySelector('[data-approval-status-value]');
        status.textContent = trigger.dataset.approvalStatusLabel || '';
        status.className = `status ${trigger.dataset.approvalStatus || ''}`;

        const isPending = trigger.dataset.approvalStatus === 'pending';
        approvalDialog.querySelectorAll('[data-approval-action]').forEach((button) => {
            button.hidden = !isPending;
        });

        if (!approvalDialog.open) approvalDialog.showModal();
        approvalDialog.querySelector('[data-approval-close]').focus();
    };

    document.addEventListener('click', (event) => {
        const detailTrigger = event.target.closest('[data-approval-detail]');
        if (detailTrigger) {
            openApprovalDialog(detailTrigger);
            return;
        }

        const closeTrigger = event.target.closest('[data-approval-close]');
        if (closeTrigger && approvalDialog?.open) {
            approvalDialog.close();
            return;
        }

        const actionTrigger = event.target.closest('[data-approval-action]');
        if (actionTrigger && approvalDialog?.open) {
            const statusValue = actionTrigger.dataset.approvalAction === 'approve' ? 'approved' : 'rejected';
            const statusLabel = statusValue === 'approved' ? 'Disetujui' : 'Ditolak';
            const row = approvalDialogTrigger?.closest('tr');

            if (approvalDialogTrigger && row) {
                approvalDialogTrigger.dataset.approvalStatus = statusValue;
                approvalDialogTrigger.dataset.approvalStatusLabel = statusLabel;
                row.dataset.status = statusValue;

                const rowStatus = row.querySelector('td:nth-child(6) .status');
                if (rowStatus) {
                    rowStatus.className = `status ${statusValue}`;
                    rowStatus.textContent = statusLabel;
                }
            }

            approvalDialog.close();
            showToast(`Status pengajuan diperbarui menjadi “${statusLabel}”. Perubahan hanya berlaku selama halaman ini terbuka dan belum disimpan ke server.`);
        }
    });
    approvalDialog?.addEventListener('close', () => approvalDialogTrigger?.focus());

    document.querySelectorAll('[data-demo-action]').forEach((element) => {
        element.addEventListener('click', (event) => {
            event.preventDefault();
            showToast(`Mode tampilan: aksi ${element.dataset.demoAction || 'ini'} belum terhubung ke backend.`);
        });
    });

    document.querySelectorAll('form[data-demo-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            event.preventDefault();

            if (!form.reportValidity()) {
                return;
            }

            showToast('Form contoh berhasil divalidasi oleh browser. Data belum disimpan.');
        });
    });

    const bookingDetailDialog = document.querySelector('[data-booking-detail-dialog]');
    let bookingDetailTrigger;

    document.querySelectorAll('[data-booking-detail]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            if (!bookingDetailDialog) return;

            bookingDetailTrigger = trigger;
            bookingDetailDialog.querySelector('[data-booking-detail-title]').textContent = trigger.dataset.bookingAgenda;
            bookingDetailDialog.querySelector('[data-booking-detail-date]').textContent = trigger.dataset.bookingDate;
            bookingDetailDialog.querySelector('[data-booking-detail-time]').textContent = `${trigger.dataset.bookingTime} WIB`;
            bookingDetailDialog.querySelector('[data-booking-detail-room]').textContent = trigger.dataset.bookingRoom;
            bookingDetailDialog.querySelector('[data-booking-detail-organizer]').textContent = trigger.dataset.bookingOrganizer;
            bookingDetailDialog.querySelector('[data-booking-detail-attendees]').textContent = trigger.dataset.bookingAttendees;
            bookingDetailDialog.querySelector('[data-booking-detail-notes]').textContent = trigger.dataset.bookingNotes || '—';

            const status = bookingDetailDialog.querySelector('[data-booking-detail-status]');
            status.className = `status ${trigger.dataset.bookingStatus}`;
            status.textContent = trigger.dataset.bookingStatusLabel;

            if (!bookingDetailDialog.open) {
                bookingDetailDialog.showModal();
            }
        });
    });
    bookingDetailDialog?.querySelectorAll('[data-booking-detail-close]').forEach((button) => {
        button.addEventListener('click', () => bookingDetailDialog.close());
    });
    bookingDetailDialog?.addEventListener('click', (event) => {
        if (event.target === bookingDetailDialog) {
            bookingDetailDialog.close();
        }
    });
    bookingDetailDialog?.addEventListener('close', () => bookingDetailTrigger?.focus());
    bookingDetailDialog?.querySelector('[data-booking-detail-print]')?.addEventListener('click', () => {
        document.body.classList.add('is-printing-booking');
        window.print();
    });
    window.addEventListener('afterprint', () => {
        document.body.classList.remove('is-printing-booking');
    });

    const uiDialog = document.querySelector('[data-ui-dialog]');
    const uiForm = uiDialog?.querySelector('[data-ui-form]');
    const uiTitle = uiDialog?.querySelector('[data-ui-title]');
    const uiEyebrow = uiDialog?.querySelector('[data-ui-eyebrow]');
    const uiContent = uiDialog?.querySelector('[data-ui-content]');
    const uiActions = uiDialog?.querySelector('[data-ui-actions]');
    const uiPage = document.querySelector('[data-ui-role][data-ui-menu]');
    let uiTrigger;

    const fieldDefinitions = {
        ruangan: [
            { name: 'name', label: 'Nama Ruangan', required: true },
            { name: 'capacity', label: 'Kapasitas', type: 'number', required: true },
            { name: 'status', label: 'Status', type: 'select', options: ['Tersedia', 'Perbaikan'], required: true },
            { name: 'facilities', label: 'Fasilitas', type: 'textarea', required: true, wide: true },
        ],
        pengguna: [
            { name: 'name', label: 'Nama Lengkap', required: true },
            { name: 'email', label: 'Email', type: 'email', required: true },
            { name: 'division', label: 'Divisi', type: 'select', options: ['Divisi IT', 'SDM', 'Manajemen', 'Operasional', 'Keuangan'], required: true },
            { name: 'role', label: 'Peran', type: 'select', options: ['Admin', 'Petugas', 'Pimpinan'], required: true },
            { name: 'password', label: 'Kata Sandi', type: 'password', required: false, placeholder: 'Opsional untuk demo' },
        ],
        divisi: [
            { name: 'name', label: 'Nama Divisi', required: true },
            { name: 'description', label: 'Keterangan', required: true },
        ],
        pemesanan: [
            { name: 'title', label: 'Agenda Rapat', required: true, wide: true },
            { name: 'room', label: 'Ruangan', type: 'select', options: ['Selat Malaka', 'Ruang Belawan', 'Ruang Nusantara', 'Ruang Samudera', 'Ruang Andalas', 'Ruang Bahari'], required: true },
            { name: 'date', label: 'Tanggal Rapat', type: 'date', required: true },
            { name: 'start', label: 'Jam Mulai', type: 'time', required: true },
            { name: 'end', label: 'Jam Selesai', type: 'time', required: true },
            { name: 'attendees', label: 'Jumlah Peserta', type: 'number', required: true },
            { name: 'notes', label: 'Catatan Kebutuhan', type: 'textarea', required: false, wide: true },
        ],
    };

    const readRecord = (trigger) => {
        const record = JSON.parse(trigger.dataset.record || '{}');
        Object.entries(trigger.dataset).forEach(([key, value]) => {
            if (key.startsWith('record') && key.length > 6) {
                const field = key.slice(6, 7).toLowerCase() + key.slice(7);
                record[field] = value;
            }
        });
        return record;
    };

    const makeUiButton = (label, className, action) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = className;
        button.textContent = label;
        button.dataset.uiAction = action;
        return button;
    };

    const makeField = (definition, value = '') => {
        const wrapper = document.createElement('label');
        wrapper.className = `calendar-form-field${definition.wide ? ' calendar-form-span' : ''}`;
        const label = document.createElement('span');
        label.textContent = definition.label;
        if (definition.required) {
            const required = document.createElement('b');
            required.textContent = ' *';
            label.append(required);
        }
        wrapper.append(label);

        let control;
        if (definition.type === 'select') {
            control = document.createElement('select');
            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = `Pilih ${definition.label.toLocaleLowerCase('id-ID')}`;
            control.append(placeholder);
            definition.options.forEach((option) => {
                const item = document.createElement('option');
                item.value = option;
                item.textContent = option;
                control.append(item);
            });
        } else if (definition.type === 'textarea') {
            control = document.createElement('textarea');
            control.rows = 3;
        } else {
            control = document.createElement('input');
            control.type = definition.type || 'text';
        }

        control.name = definition.name;
        control.required = Boolean(definition.required);
        if (definition.type === 'number') control.min = '1';
        if (definition.placeholder) control.placeholder = definition.placeholder;
        if (value !== undefined && value !== null) control.value = value;
        wrapper.append(control);
        return wrapper;
    };

    const openUiDialog = (trigger, action = trigger.dataset.uiModal) => {
        if (!uiDialog || !uiContent || !uiActions || !uiForm) return;
        const entity = trigger.dataset.entity || uiPage?.dataset.uiMenu;
        const record = readRecord(trigger);
        uiTrigger = trigger;
        uiContent.replaceChildren();
        uiActions.replaceChildren();
        uiForm.dataset.entity = entity;
        uiForm.dataset.mode = action;

        if (action === 'detail') {
            uiEyebrow.textContent = 'Informasi';
            const details = document.createElement('dl');
            details.className = 'detail ui-detail';
            const labels = {
                name: 'Nama',
                email: 'Email',
                division: 'Divisi',
                role: 'Peran',
                description: 'Keterangan',
                capacity: 'Kapasitas',
                facilities: 'Fasilitas',
                statusLabel: 'Status',
                agenda: 'Agenda',
                room: 'Ruangan',
                date: 'Tanggal',
                time: 'Waktu',
                attendees: 'Jumlah Peserta',
                organizer: 'Pemohon',
                notes: 'Catatan',
                employees: 'Jumlah Pegawai',
            };
            Object.entries(record).forEach(([key, value]) => {
                if (!labels[key] || value === '' || value === undefined || value === null) return;
                const term = document.createElement('dt');
                term.textContent = labels[key];
                const description = document.createElement('dd');
                description.textContent = value;
                details.append(term, description);
            });
            uiContent.append(details);
            uiTitle.textContent = record.title || record.name || record.agenda || 'Detail';
            uiActions.append(makeUiButton('Tutup', 'btn secondary', 'close'));
            if (trigger.dataset.approval === 'pending') {
                const reject = makeUiButton('Tolak', 'btn danger', 'reject');
                const approve = makeUiButton('Setujui', 'btn success', 'approve');
                uiActions.append(reject, approve);
            }
        } else if (action === 'delete') {
            uiEyebrow.textContent = 'Konfirmasi demo';
            uiTitle.textContent = 'Hapus item?';
            const message = document.createElement('p');
            message.className = 'ui-dialog-message';
            message.textContent = `Item “${record.name || record.title || 'ini'}” akan dihapus pada simulasi tampilan. Tidak ada data server yang diubah.`;
            uiContent.append(message);
            uiActions.append(makeUiButton('Batal', 'btn secondary', 'close'), makeUiButton('Hapus (Demo)', 'btn danger', 'confirm-delete'));
        } else {
            const isEdit = action === 'edit';
            uiEyebrow.textContent = 'Mode demo · perubahan tidak disimpan ke server';
            uiTitle.textContent = `${isEdit ? 'Edit' : 'Tambah'} ${entity === 'pemesanan' ? 'Pemesanan' : entity === 'pengguna' ? 'Pengguna' : entity === 'ruangan' ? 'Ruangan' : 'Divisi'}`;
            const fields = document.createElement('div');
            fields.className = 'calendar-form-grid';
            (fieldDefinitions[entity] || []).forEach((definition) => {
                fields.append(makeField(definition, record[definition.name] || ''));
            });
            uiContent.append(fields);
            uiActions.append(makeUiButton('Batal', 'btn secondary', 'close'));
            const submit = document.createElement('button');
            submit.type = 'submit';
            submit.className = 'btn';
            submit.textContent = isEdit ? 'Simpan Perubahan (Demo)' : 'Tambah (Demo)';
            uiActions.append(submit);
        }

        if (!uiDialog.open) uiDialog.showModal();
        uiDialog.querySelector('input, select, textarea, [data-ui-action]')?.focus();
    };

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-ui-modal]');
        if (trigger) {
            event.preventDefault();
            openUiDialog(trigger);
            return;
        }

        const actionButton = event.target.closest('[data-ui-action]');
        if (!actionButton || !uiDialog?.open) return;
        const action = actionButton.dataset.uiAction;
        if (action === 'close') {
            uiDialog.close();
        } else if (action === 'confirm-delete') {
            uiDialog.close();
            showToast('Aksi hapus hanya simulasi tampilan. Data belum diubah.');
        } else if (action === 'approve' || action === 'reject') {
            uiDialog.close();
            showToast(`Aksi ${action === 'approve' ? 'setujui' : 'tolak'} hanya simulasi tampilan.`);
        }
    });

    uiForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        const start = uiForm.elements.namedItem('start');
        const end = uiForm.elements.namedItem('end');

        if (start instanceof HTMLInputElement && end instanceof HTMLInputElement) {
            end.setCustomValidity(end.value && start.value && end.value <= start.value
                ? 'Jam selesai harus setelah jam mulai.'
                : '');
        }

        if (!uiForm.reportValidity()) return;

        const isEdit = uiForm.dataset.mode === 'edit';
        uiDialog.close();
        showToast(`Form ${isEdit ? 'edit' : 'tambah'} berhasil divalidasi. Data hanya simulasi dan belum disimpan.`);
    });

    uiDialog?.querySelectorAll('[data-ui-close]').forEach((button) => {
        button.addEventListener('click', () => uiDialog.close());
    });
    uiDialog?.addEventListener('close', () => uiTrigger?.focus());

    const requestedDialog = new URLSearchParams(window.location.search).get('dialog');
    if (requestedDialog && uiPage) {
        const dialogAction = requestedDialog === 'show' ? 'detail' : requestedDialog;
        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.dataset.uiModal = dialogAction;
        const menu = uiPage.dataset.uiMenu;
        const defaultRecords = {
            ruangan: { name: 'Selat Malaka', capacity: '30', facilities: 'Proyektor, AC, Wi-Fi', status: 'Tersedia' },
            pengguna: { name: 'Andi Pratama', email: 'andi@contoh.id', division: 'Divisi IT', role: 'Admin' },
            divisi: { name: 'Divisi IT', description: 'Teknologi Informasi', employees: '12 pegawai' },
            pemesanan: {
                agenda: 'Koordinasi Divisi IT',
                room: 'Ruang Belawan',
                organizer: 'Siti Aulia',
                date: '07 November 2026',
                time: '11:00–12:30 WIB',
                attendees: '15 orang',
                statusLabel: 'Pending',
                notes: 'Contoh pengajuan untuk demo.',
            },
        };
        const editRecords = {
            ...defaultRecords,
            pemesanan: {
                title: 'Koordinasi Divisi IT',
                room: 'Ruang Belawan',
                date: '2026-11-07',
                start: '11:00',
                end: '12:30',
                attendees: '15',
                notes: 'Contoh pengajuan untuk demo.',
            },
        };
        trigger.dataset.entity = ['approval', 'riwayat'].includes(menu) ? 'pemesanan' : menu;
        const records = dialogAction === 'edit'
            ? editRecords
            : dialogAction === 'detail'
                ? defaultRecords
                : {};
        trigger.dataset.record = JSON.stringify(records[trigger.dataset.entity] || {});
        if (menu === 'approval' && dialogAction === 'detail') {
            trigger.dataset.approval = 'pending';
        }
        openUiDialog(trigger, dialogAction);
        window.history.replaceState({}, '', window.location.pathname);
    }
});
