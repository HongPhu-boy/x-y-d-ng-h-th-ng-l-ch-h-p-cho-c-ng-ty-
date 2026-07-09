document.addEventListener("DOMContentLoaded", function () {
    // 1. Biểu đồ cột đứng Monthly Volume
    const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');
    new Chart(ctxMonthly, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                data: [42, 58, 70, 61, 88, 94],
                backgroundColor: '#3b82f6', // Xanh dương chủ đạo chuẩn giao diện
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    grid: { color: '#1f2937' }, // Đổi sang màu tối gray-800 để ẩn mờ đường lưới
                    ticks: { color: '#94a3b8' } 
                },
                x: { 
                    grid: { display: false }, 
                    ticks: { color: '#94a3b8' } 
                }
            }
        }
    });

    // 2. Biểu đồ ngang Room Utilization
    const ctxRoom = document.getElementById('roomChart').getContext('2d');
    new Chart(ctxRoom, {
        type: 'bar',
        data: {
            labels: dbRoomLabels, // Nhận từ database MySQL qua PHP chuẩn rồi
            datasets: [{
                data: dbRoomHours, // Nhận từ database MySQL qua PHP chuẩn rồi
                backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444'], // Đa sắc màu cho các phòng
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y', // Biểu đồ cột ngang chuẩn xác
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    grid: { display: false }, 
                    ticks: { color: '#94a3b8' } 
                },
                x: { 
                    grid: { color: '#1f2937' }, // Đổi sang màu tối gray-800 đồng bộ
                    ticks: { color: '#94a3b8' } 
                }
            }
        }
    });
});