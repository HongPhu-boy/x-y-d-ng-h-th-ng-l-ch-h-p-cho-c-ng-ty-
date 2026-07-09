/**
 * XYZ Rooms - Room Management Control Script
 * Khớp với api.php kiểu: mọi request đều là POST, có field "action" trong JSON body.
 */
const API_URL = 'api.php';

document.addEventListener('DOMContentLoaded', function() {

    const roomModal = document.getElementById('roomModal');
    const addRoomBtn = document.getElementById('addRoomBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelModalBtn = document.getElementById('cancelModalBtn');
    const roomForm = document.getElementById('roomForm');

    if (addRoomBtn && roomModal) {
        addRoomBtn.addEventListener('click', function(e) {
            e.preventDefault();
            roomForm.reset();
            document.getElementById('roomId').value = '';
            document.getElementById('modalTitle').textContent = 'Add Room';
            showModal();
        });
    }

    const showModal = () => {
        roomModal.classList.add('active');
        roomModal.style.opacity = '1';
        roomModal.style.pointerEvents = 'auto';
        roomModal.style.display = 'flex';
    };

    const hideModal = () => {
        if (roomModal) {
            roomModal.classList.remove('active');
            roomModal.style.opacity = '0';
            roomModal.style.pointerEvents = 'none';
            roomModal.style.display = 'none';
        }
    };

    if (closeModalBtn) closeModalBtn.addEventListener('click', hideModal);
    if (cancelModalBtn) cancelModalBtn.addEventListener('click', hideModal);

    // Ngày tháng tiêu đề
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const todayStr = new Date().toLocaleDateString('en-US', options);
    if (document.getElementById('currentHeaderDate')) {
        document.getElementById('currentHeaderDate').textContent = todayStr;
    }
    if (document.getElementById('timelineDateLabel')) {
        document.getElementById('timelineDateLabel').textContent = new Date().toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'});
    }

    // Submit form Add/Edit Room
    if (roomForm) {
        roomForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(roomForm);
            const data = {};
            formData.forEach((value, key) => { data[key] = value; });

            const amenities = ['projector', 'camera', 'microphone', 'tv_screen', 'whiteboard', 'wifi', 'coffee'];
            amenities.forEach(item => {
                const cb = document.getElementById(item);
                data[item] = (cb && cb.checked) ? 1 : 0;
            });

            // api.php dùng "action" để phân biệt thêm mới hay cập nhật
            data.action = data.id ? 'edit_room' : 'add_room';

            callApi(data)
                .then(resData => {
                    alert(resData.message);
                    if (resData.success) {
                        hideModal();
                        loadData();
                    }
                })
                .catch(err => {
                    console.error("Lỗi lưu phòng:", err);
                    alert('Không lưu được: api.php trả về lỗi không phải JSON. Mở DevTools > Network để xem chi tiết.');
                });
        });
    }

    loadData();
});

// GỌI API DẠNG POST + action (khớp api.php)
function callApi(payload) {
    return fetch(API_URL, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
    }).then(res => res.json());
}

// TẢI DỮ LIỆU PHÒNG + TIMELINE
function loadData() {
    callApi({ action: 'get_bookings_for_timeline', date: getTodayStr() })
        .then(resData => {
            if (!resData.success) {
                console.error("API báo lỗi:", resData.message);
                renderRoomCards([]);
                renderTimeline([], []);
                return;
            }
            renderRoomCards(resData.rooms);
            renderTimeline(resData.rooms, resData.bookings);
        })
        .catch(err => {
            console.error("Lỗi tải dữ liệu (không parse được JSON từ api.php):", err);
            const container = document.getElementById('roomsRowContainer');
            if (container) {
                container.innerHTML = `<div style="padding:20px; color:#ef4444; width:100%;">
                    Không kết nối được api.php hoặc api.php trả về lỗi không phải JSON.
                    Mở DevTools &gt; Network &gt; xem response của request tới api.php để biết chi tiết.
                </div>`;
            }
        });
}

function getTodayStr() {
    const d = new Date();
    const pad = n => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
}

// RENDER DANH SÁCH THẺ PHÒNG HỌP (GRID LAYOUT)
function renderRoomCards(rooms) {
    const container = document.getElementById('roomsRowContainer');
    if (!container) return;
    container.innerHTML = '';

    if (!rooms || rooms.length === 0) {
        container.innerHTML = `<div style="padding:40px; color:#6b7280; text-align:center; width:100%;">Hệ thống trống. Hãy nhấn "Add Room" để khởi tạo.</div>`;
        return;
    }

    const col1 = document.createElement('div');
    col1.className = 'room-column';
    const col2 = document.createElement('div');
    col2.className = 'room-column';

    rooms.forEach((room, index) => {
        const isOccupied = room.status === 'occupied';
        const statusClass = isOccupied ? 'status-occupied' : 'status-available';
        const statusText = isOccupied ? 'occupied' : 'available';

        const cardHTML = `
            <div class="room-card" data-id="${room.id}">
                <div class="room-card-top">
                    <div class="room-info-block">
                        <span class="room-name">${escapeHTML(room.room_name)}</span>
                        <span class="status-badge ${statusClass}">${statusText}</span>
                        <span class="floor-badge">${escapeHTML(room.floor)}</span>
                    </div>
                    <div class="room-card-actions">
                        <i class="fa-regular fa-pen-to-square" onclick="openEditRoom(${room.id})"></i>
                        <i class="fa-regular fa-trash-can btn-action-delete" onclick="deleteRoom(${room.id}, '${escapeHTML(room.room_name)}')"></i>
                    </div>
                </div>
                <div class="room-capacity"><i class="fa-solid fa-user-group"></i> ${room.capacity} seats</div>
                <div class="room-tags">
                    ${room.projector == 1 ? '<span class="tag-item"><i class="fa-solid fa-video"></i> Projector</span>' : ''}
                    ${room.camera == 1 ? '<span class="tag-item"><i class="fa-solid fa-camera"></i> Camera</span>' : ''}
                    ${room.microphone == 1 ? '<span class="tag-item"><i class="fa-solid fa-microphone"></i> Microphone</span>' : ''}
                    ${room.tv_screen == 1 ? '<span class="tag-item"><i class="fa-solid fa-tv"></i> TV Screen</span>' : ''}
                    ${room.whiteboard == 1 ? '<span class="tag-item"><i class="fa-solid fa-chalkboard"></i> Whiteboard</span>' : ''}
                    ${room.wifi == 1 ? '<span class="tag-item"><i class="fa-solid fa-wifi"></i> Wifi</span>' : ''}
                    ${room.coffee == 1 ? '<span class="tag-item"><i class="fa-solid fa-coffee"></i> Coffee</span>' : ''}
                </div>
            </div>
        `;

        if (index % 2 === 0) col1.innerHTML += cardHTML;
        else col2.innerHTML += cardHTML;
    });

    container.appendChild(col1);
    container.appendChild(col2);
}

// XỬ LÝ CHỈNH SỬA PHÒNG (EDIT)
function openEditRoom(id) {
    callApi({ action: 'get_rooms' })
        .then(resData => {
            if (!resData.success) return;
            const room = resData.rooms.find(r => r.id == id);
            if (room) {
                document.getElementById('roomId').value = room.id;
                document.getElementById('room_name').value = room.room_name;
                document.getElementById('capacity').value = room.capacity;
                document.getElementById('floor').value = room.floor;
                if (document.getElementById('status')) document.getElementById('status').value = room.status;
                if (document.getElementById('description')) document.getElementById('description').value = room.description || '';

                const amenities = ['projector', 'camera', 'microphone', 'tv_screen', 'whiteboard', 'wifi', 'coffee'];
                amenities.forEach(item => {
                    const cb = document.getElementById(item);
                    if (cb) cb.checked = room[item] == 1;
                });

                document.getElementById('modalTitle').textContent = 'Edit Room';

                const modal = document.getElementById('roomModal');
                modal.classList.add('active');
                modal.style.opacity = '1';
                modal.style.pointerEvents = 'auto';
                modal.style.display = 'flex';
            }
        });
}

// XỬ LÝ XÓA PHÒNG (DELETE)
function deleteRoom(id, name) {
    if (confirm(`Bạn có chắc chắn muốn xóa phòng họp "${name}"?`)) {
        callApi({ action: 'delete_room', id: id })
            .then(data => {
                alert(data.message);
                if (data.success) loadData();
            })
            .catch(err => console.error("Lỗi xóa phòng:", err));
    }
}

// RENDER TIMELINE LỊCH ĐẶT TRONG NGÀY
function renderTimeline(rooms, bookings) {
    const tBody = document.getElementById('timelineTableBody');
    if (!tBody) return;
    tBody.innerHTML = '';

    if (!rooms || rooms.length === 0) return;

    const startWorkHour = 8;
    const endWorkHour = 17;
    const totalMinutes = (endWorkHour - startWorkHour) * 60;

    rooms.forEach(room => {
        const row = document.createElement('tr');
        row.className = 'room-row-track';

        const nameCell = document.createElement('td');
        nameCell.className = 'room-name-cell';
        nameCell.textContent = room.room_name;
        row.appendChild(nameCell);

        const dataCell = document.createElement('td');
        dataCell.className = 'timeline-data-cell';
        dataCell.colSpan = 10;
        dataCell.style.position = 'relative';

        const roomBookings = bookings.filter(b => b.room_id == room.id);

        roomBookings.forEach(booking => {
            const parseDateTime = (str) => {
                if (!str) return null;
                const parts = str.split(' ');
                const dateParts = parts[0].split('-');
                const timeParts = parts[1].split(':');
                return new Date(dateParts[0], dateParts[1] - 1, dateParts[2], timeParts[0], timeParts[1]);
            };

            const start = parseDateTime(booking.start_time);
            const end = parseDateTime(booking.end_time);

            if (!start || !end) return;

            const startMin = start.getHours() * 60 + start.getMinutes();
            const endMin = end.getHours() * 60 + end.getMinutes();
            const timelineStartMin = startWorkHour * 60;

            if (endMin > timelineStartMin && startMin < endWorkHour * 60) {
                const relativeStart = Math.max(0, startMin - timelineStartMin);
                const relativeEnd = Math.min(totalMinutes, endMin - timelineStartMin);

                const leftPercent = (relativeStart / totalMinutes) * 100;
                const widthPercent = ((relativeEnd - relativeStart) / totalMinutes) * 100;

                const bar = document.createElement('div');
                bar.className = 'booking-bar';
                bar.style.position = 'absolute';
                bar.style.left = `${leftPercent}%`;
                bar.style.width = `${widthPercent}%`;
                bar.style.height = '80%';
                bar.style.top = '10%';
                bar.textContent = booking.title;

                dataCell.appendChild(bar);
            }
        });

        row.appendChild(dataCell);
        tBody.appendChild(row);
    });
}

function escapeHTML(str) {
    if (!str) return '';
    return String(str).replace(/[&<>'"]/g, tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag));
}