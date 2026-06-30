/**
 * XYZ Rooms - Room Management Control Script
 */
const API_URL = 'api.php';

document.addEventListener('DOMContentLoaded', function() {
    console.log("Hệ thống khởi chạy thành công!");

    // 1. Khởi tạo liên kết các phần tử DOM giao diện Modal
    const roomModal = document.getElementById('roomModal');
    const addRoomBtn = document.getElementById('addRoomBtn');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const cancelModalBtn = document.getElementById('cancelModalBtn');
    const roomForm = document.getElementById('roomForm');

    // 2. [CỐ LẬP LỖI NÚT BẤM] - Định nghĩa tương tác tương tác mở/đóng Modal độc lập trước
    if (addRoomBtn && roomModal) {
        addRoomBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log("Đã kích hoạt sự kiện click nút Add Room");
            
            // Khởi tạo trạng thái form trống
            roomForm.reset();
            document.getElementById('roomId').value = '';
            document.getElementById('modalTitle').textContent = 'Add Room';
            
            // Thêm class hiển thị đồng thời ép CSS inline phòng lỗi cache đường dẫn
            roomModal.classList.add('active');
            roomModal.style.opacity = '1';
            roomModal.style.pointerEvents = 'auto';
            roomModal.style.display = 'flex';
        });
    } else {
        console.error("Lỗi: Không thể định vị được phần tử 'addRoomBtn' hoặc 'roomModal' trong HTML!");
    }

    // Hàm thực thi đóng Modal popup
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

    // 3. Khởi tạo thông tin ngày tháng tiêu đề Header
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    const todayStr = new Date().toLocaleDateString('en-US', options);
    if (document.getElementById('currentHeaderDate')) {
        document.getElementById('currentHeaderDate').textContent = todayStr;
    }
    if (document.getElementById('timelineDateLabel')) {
        document.getElementById('timelineDateLabel').textContent = new Date().toLocaleDateString('en-US', {month: 'long', day: 'numeric', year: 'numeric'});
    }

    // 4. Đồng bộ dữ liệu Form submit lưu xuống CSDL qua API
    if (roomForm) {
        roomForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(roomForm);
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });

            // Chuyển đổi trạng thái checkbox sang dạng nhị phân int (0/1) để lưu vào database
            const amenities = ['projector', 'camera', 'microphone', 'tv_screen', 'whiteboard', 'wifi', 'coffee'];
            amenities.forEach(item => {
                const cb = document.getElementById(item);
                data[item] = (cb && cb.checked) ? 1 : 0;
            });

            fetch(API_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(resData => {
                alert(resData.message);
                if (resData.success) {
                    hideModal();
                    loadData(); // Tải lại lưới phòng họp mới cập nhật
                }
            })
            .catch(err => console.error("Lỗi đồng bộ form lưu trữ:", err));
        });
    }

    // Tiến hành tải danh sách đổ lên giao diện sau khi nạp xong sự kiện
    loadData();
});

// HÀM FETCH DỮ LIỆU TỪ BACKEND API
function loadData() {
    Promise.all([
        fetch(`${API_URL}?action=get_rooms`).then(res => res.json()).catch(() => []),
        fetch(`${API_URL}?action=get_timeline`).then(res => res.json()).catch(() => [])
    ])
    .then(([rooms, bookings]) => {
        renderRoomCards(rooms);
        renderTimeline(rooms, bookings);
    })
    .catch(err => console.error("Lỗi tải thông tin API:", err));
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
        const isOccupied = room.status === 'occupied' || room.status === '2';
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
    fetch(`${API_URL}?action=get_rooms`)
    .then(res => res.json())
    .then(rooms => {
        const room = rooms.find(r => r.id == id);
        if (room) {
            document.getElementById('roomId').value = room.id;
            document.getElementById('room_name').value = room.room_name;
            document.getElementById('capacity').value = room.capacity;
            document.getElementById('floor').value = room.floor;
            if(document.getElementById('status')) document.getElementById('status').value = room.status;
            if(document.getElementById('description')) document.getElementById('description').value = room.description || '';
            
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
        fetch(`${API_URL}?id=${id}`, { method: 'DELETE' })
        .then(res => res.json())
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
        dataCell.style.position = 'relative'; // Đảm bảo thanh bar căn chỉnh tuyệt đối chuẩn trong ô này

        // Lọc lịch đặt của phòng hiện tại
        const roomBookings = bookings.filter(b => b.room_id == room.id);
        
        roomBookings.forEach(booking => {
            // Hàm xử lý bóc tách chuỗi datetime "YYYY-MM-DD HH:MM:SS" thủ công chống lỗi lệch múi giờ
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
                bar.style.backgroundColor = '#3b82f6'; // Màu xanh dương biểu thị dải lịch bận
                bar.style.color = '#fff';
                bar.style.borderRadius = '4px';
                bar.style.display = 'flex';
                bar.style.alignItems = 'center';
                bar.style.justifyContent = 'center';
                bar.style.fontSize = '12px';
                bar.style.fontWeight = '500';
                bar.style.zIndex = '10';
                bar.style.boxShadow = '0 2px 4px rgba(0,0,0,0.2)';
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
    return str.replace(/[&<>'"]/g, tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag));
}