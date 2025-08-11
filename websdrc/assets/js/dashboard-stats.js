class DashboardStats {
    constructor() {
        this.baseURL = window.location.pathname.includes('/admin/') 
            ? '../../backend/api/dashboard/get-stats.php'
            : '../backend/api/dashboard/get-stats.php';
    }

    async getStats() {
        try {
            const response = await fetch(this.baseURL, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data.stats;
        } catch (error) {
            console.error('Error fetching stats:', error);
            return null;
        }
    }

    formatNumber(num) {
        return new Intl.NumberFormat('vi-VN').format(num);
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        }).format(amount);
    }

    updateStatsDisplay(stats) {
        if (!stats) return;

        // Cập nhật các thống kê chính cho Dashboard
        const dashboardElements = {
            'total-rooms': stats.total_rooms,
            'available-rooms': stats.available_rooms,
            'booked-rooms': stats.booked_rooms,
            'maintenance-rooms': stats.maintenance_rooms,
            'total-customers': stats.total_customers,
            'total-bookings': stats.total_bookings,
            'total-revenue': this.formatCurrency(stats.total_revenue),
            'occupancy-rate': stats.occupancy_rate + '%',
            'total-admins': stats.total_admins
        };

        // Cập nhật từng element cho Dashboard
        Object.keys(dashboardElements).forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = dashboardElements[id];
            }
        });

        // Cập nhật cho Reports section
        const reportsElements = {
            'reports-total-bookings': stats.total_bookings,
            'reports-available-rooms': stats.available_rooms,
            'month-revenue': this.formatCurrency(stats.month_revenue),
            'reports-total-customers': stats.total_customers
        };

        Object.keys(reportsElements).forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = reportsElements[id];
            }
        });

        // Cập nhật cho Bookings section
        const bookingsElements = {
            'bookings-total-bookings': stats.total_bookings,
            'today-bookings': stats.today_bookings,
            'month-bookings': stats.month_bookings,
            'bookings-total-revenue': this.formatCurrency(stats.total_revenue)
        };

        Object.keys(bookingsElements).forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = bookingsElements[id];
            }
        });

        // Cập nhật cho Guests section
        const guestsElements = {
            'guests-total-customers': stats.total_customers,
            'guests-active-users': stats.total_customers, // Giả sử tất cả customers đều active
            'guests-vip-members': Math.floor(stats.total_customers * 0.1), // Giả sử 10% là VIP
            'total-admins': stats.total_admins
        };

        Object.keys(guestsElements).forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = guestsElements[id];
            }
        });

        // Cập nhật cho Home page
        const homeElements = {
            'home-total-rooms': stats.total_rooms,
            'home-available-rooms': stats.available_rooms,
            'home-total-customers': stats.total_customers,
            'home-total-bookings': stats.total_bookings
        };

        Object.keys(homeElements).forEach(id => {
            const element = document.getElementById(id);
            if (element) {
                element.textContent = homeElements[id];
            }
        });

        // Cập nhật progress bars nếu có
        this.updateProgressBars(stats);
        
        // Cập nhật charts nếu có
        this.updateCharts(stats);
    }

    updateProgressBars(stats) {
        // Tỷ lệ lấp đầy phòng
        const occupancyBar = document.getElementById('occupancy-progress');
        if (occupancyBar) {
            occupancyBar.style.width = stats.occupancy_rate + '%';
            occupancyBar.setAttribute('aria-valuenow', stats.occupancy_rate);
        }

        // Tỷ lệ phòng có sẵn
        const availableBar = document.getElementById('available-progress');
        if (availableBar && stats.total_rooms > 0) {
            const availableRate = (stats.available_rooms / stats.total_rooms) * 100;
            availableBar.style.width = availableRate + '%';
            availableBar.setAttribute('aria-valuenow', availableRate);
        }

        // Tỷ lệ phòng đã đặt
        const bookedBar = document.getElementById('booked-progress');
        if (bookedBar && stats.total_rooms > 0) {
            const bookedRate = (stats.booked_rooms / stats.total_rooms) * 100;
            bookedBar.style.width = bookedRate + '%';
            bookedBar.setAttribute('aria-valuenow', bookedRate);
        }
    }

    updateCharts(stats) {
        // Nếu có Chart.js hoặc thư viện chart khác
        if (typeof Chart !== 'undefined') {
            this.updateRoomStatusChart(stats);
            this.updateRevenueChart(stats);
        }
    }

    updateRoomStatusChart(stats) {
        const ctx = document.getElementById('room-status-chart');
        if (!ctx) return;

        const chart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Có sẵn', 'Đã đặt', 'Bảo trì'],
                datasets: [{
                    data: [stats.available_rooms, stats.booked_rooms, stats.maintenance_rooms],
                    backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    updateRevenueChart(stats) {
        const ctx = document.getElementById('revenue-chart');
        if (!ctx) return;

        // Đây là ví dụ đơn giản, bạn có thể mở rộng để hiển thị doanh thu theo thời gian
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Tổng doanh thu', 'Doanh thu tháng'],
                datasets: [{
                    label: 'Doanh thu (VND)',
                    data: [stats.total_revenue, stats.month_revenue],
                    backgroundColor: ['#3B82F6', '#8B5CF6'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    async loadStats() {
        const stats = await this.getStats();
        if (stats) {
            this.updateStatsDisplay(stats);
        } else {
            console.error('Failed to load dashboard statistics');
        }
    }

    // Auto refresh stats every 30 seconds
    startAutoRefresh() {
        setInterval(() => {
            this.loadStats();
        }, 30000); // 30 seconds
    }
}

// Initialize dashboard stats when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    const dashboardStats = new DashboardStats();
    dashboardStats.loadStats();
    
    // Start auto refresh if on admin dashboard
    if (window.location.pathname.includes('/admin/')) {
        dashboardStats.startAutoRefresh();
    }
});
