// Admin Dashboard API Handler
class AdminAPI {
    constructor() {
        this.baseURL = '/backend/api/admin';
    }

    // Get dashboard statistics
    async getDashboardStats() {
        try {
            const response = await fetch(`${this.baseURL}/dashboard-stats.php`);
            const data = await response.json();
            
            if (response.ok) {
                return {
                    success: true,
                    stats: data.stats
                };
            } else {
                return {
                    success: false,
                    message: data.message || 'Failed to fetch dashboard stats'
                };
            }
        } catch (error) {
            console.error('Get dashboard stats error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Get analytics data
    async getAnalytics() {
        try {
            const response = await fetch(`${this.baseURL}/analytics.php`);
            const data = await response.json();
            
            if (response.ok) {
                return {
                    success: true,
                    analytics: data.analytics
                };
            } else {
                return {
                    success: false,
                    message: data.message || 'Failed to fetch analytics'
                };
            }
        } catch (error) {
            console.error('Get analytics error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Update settings
    async updateSettings(settingsData) {
        try {
            const response = await fetch(`${this.baseURL}/settings.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(settingsData)
            });

            const data = await response.json();
            
            if (response.ok) {
                return {
                    success: true,
                    message: data.message
                };
            } else {
                return {
                    success: false,
                    message: data.message || 'Failed to update settings'
                };
            }
        } catch (error) {
            console.error('Update settings error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Update dashboard statistics display
    updateDashboardStats(stats) {
        // Update total rooms
        const totalRoomsElement = document.getElementById('total-rooms');
        if (totalRoomsElement) {
            totalRoomsElement.textContent = stats.total_rooms || 0;
        }

        // Update available rooms
        const availableRoomsElement = document.getElementById('available-rooms');
        if (availableRoomsElement) {
            availableRoomsElement.textContent = stats.available_rooms || 0;
        }

        // Update occupied rooms
        const occupiedRoomsElement = document.getElementById('occupied-rooms');
        if (occupiedRoomsElement) {
            occupiedRoomsElement.textContent = stats.occupied_rooms || 0;
        }

        // Update maintenance rooms
        const maintenanceRoomsElement = document.getElementById('maintenance-rooms');
        if (maintenanceRoomsElement) {
            maintenanceRoomsElement.textContent = stats.maintenance_rooms || 0;
        }

        // Update total bookings
        const totalBookingsElement = document.getElementById('total-bookings');
        if (totalBookingsElement) {
            totalBookingsElement.textContent = stats.total_bookings || 0;
        }

        // Update pending bookings
        const pendingBookingsElement = document.getElementById('pending-bookings');
        if (pendingBookingsElement) {
            pendingBookingsElement.textContent = stats.pending_bookings || 0;
        }

        // Update confirmed bookings
        const confirmedBookingsElement = document.getElementById('confirmed-bookings');
        if (confirmedBookingsElement) {
            confirmedBookingsElement.textContent = stats.confirmed_bookings || 0;
        }

        // Update cancelled bookings
        const cancelledBookingsElement = document.getElementById('cancelled-bookings');
        if (cancelledBookingsElement) {
            cancelledBookingsElement.textContent = stats.cancelled_bookings || 0;
        }

        // Update total customers
        const totalCustomersElement = document.getElementById('total-customers');
        if (totalCustomersElement) {
            totalCustomersElement.textContent = stats.total_customers || 0;
        }

        // Update active customers
        const activeCustomersElement = document.getElementById('active-customers');
        if (activeCustomersElement) {
            activeCustomersElement.textContent = stats.active_customers || 0;
        }

        // Update VIP customers
        const vipCustomersElement = document.getElementById('vip-customers');
        if (vipCustomersElement) {
            vipCustomersElement.textContent = stats.vip_customers || 0;
        }

        // Update new customers this month
        const newCustomersElement = document.getElementById('new-customers');
        if (newCustomersElement) {
            newCustomersElement.textContent = stats.new_customers_this_month || 0;
        }

        // Update monthly revenue
        const monthlyRevenueElement = document.getElementById('monthly-revenue');
        if (monthlyRevenueElement) {
            monthlyRevenueElement.textContent = `$${(stats.monthly_revenue || 0).toLocaleString()}`;
        }

        // Update active guests
        const activeGuestsElement = document.getElementById('active-guests');
        if (activeGuestsElement) {
            activeGuestsElement.textContent = stats.active_guests || 0;
        }
    }

    // Update analytics charts
    updateAnalyticsCharts(analytics) {
        // Update revenue chart
        if (window.revenueChart && analytics.revenue_data) {
            window.revenueChart.data.labels = analytics.revenue_data.labels;
            window.revenueChart.data.datasets[0].data = analytics.revenue_data.values;
            window.revenueChart.update();
        }

        // Update occupancy chart
        if (window.occupancyChart && analytics.occupancy_data) {
            window.occupancyChart.data.datasets[0].data = analytics.occupancy_data.values;
            window.occupancyChart.update();
        }

        // Update room type performance
        if (analytics.room_type_performance) {
            this.updateRoomTypePerformance(analytics.room_type_performance);
        }

        // Update guest satisfaction
        if (analytics.guest_satisfaction) {
            this.updateGuestSatisfaction(analytics.guest_satisfaction);
        }

        // Update top performing services
        if (analytics.top_services) {
            this.updateTopServices(analytics.top_services);
        }
    }

    // Update room type performance
    updateRoomTypePerformance(performance) {
        const container = document.getElementById('room-type-performance');
        if (!container) return;

        container.innerHTML = '';
        
        performance.forEach(item => {
            const performanceItem = `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg mb-2">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full mr-3" style="background-color: ${item.color}"></div>
                        <span class="font-medium">${item.room_type}</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-gray-900">${item.occupancy_rate}%</div>
                        <div class="text-xs text-gray-600">$${item.avg_revenue}/night</div>
                    </div>
                </div>
            `;
            container.innerHTML += performanceItem;
        });
    }

    // Update guest satisfaction
    updateGuestSatisfaction(satisfaction) {
        const container = document.getElementById('guest-satisfaction');
        if (!container) return;

        container.innerHTML = '';
        
        satisfaction.forEach(item => {
            const satisfactionItem = `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg mb-2">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full mr-3" style="background-color: ${item.color}"></div>
                        <span class="font-medium">${item.category}</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-gray-900">${item.rating}/5</div>
                        <div class="text-xs text-gray-600">${item.reviews} reviews</div>
                    </div>
                </div>
            `;
            container.innerHTML += satisfactionItem;
        });
    }

    // Update top performing services
    updateTopServices(services) {
        const container = document.getElementById('top-services');
        if (!container) return;

        container.innerHTML = '';
        
        services.forEach((service, index) => {
            const serviceItem = `
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg mb-2">
                    <div class="flex items-center">
                        <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center mr-3 text-xs font-bold text-blue-600">
                            ${index + 1}
                        </div>
                        <span class="font-medium">${service.name}</span>
                    </div>
                    <div class="text-right">
                        <div class="text-sm font-bold text-gray-900">$${service.revenue}</div>
                        <div class="text-xs text-gray-600">${service.orders} orders</div>
                    </div>
                </div>
            `;
            container.innerHTML += serviceItem;
        });
    }
}

// Initialize Admin API
const adminAPI = new AdminAPI();

// Load dashboard stats
async function loadDashboardStats() {
    const result = await adminAPI.getDashboardStats();
    if (result.success) {
        adminAPI.updateDashboardStats(result.stats);
    } else {
        console.error('Failed to load dashboard stats:', result.message);
    }
}

// Load analytics
async function loadAnalytics() {
    const result = await adminAPI.getAnalytics();
    if (result.success) {
        adminAPI.updateAnalyticsCharts(result.analytics);
    } else {
        console.error('Failed to load analytics:', result.message);
    }
}

// Settings form handler
document.addEventListener('DOMContentLoaded', function() {
    const settingsForm = document.getElementById('settings-form');
    
    if (settingsForm) {
        settingsForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const settingsData = {
                hotel_name: formData.get('hotel_name'),
                hotel_address: formData.get('hotel_address'),
                hotel_phone: formData.get('hotel_phone'),
                hotel_email: formData.get('hotel_email'),
                check_in_time: formData.get('check_in_time'),
                check_out_time: formData.get('check_out_time'),
                cancellation_policy: formData.get('cancellation_policy'),
                email_notifications: formData.get('email_notifications') === 'on',
                sms_notifications: formData.get('sms_notifications') === 'on',
                maintenance_mode: formData.get('maintenance_mode') === 'on'
            };
            
            // Show loading state
            const submitBtn = settingsForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Saving Settings...';
            submitBtn.disabled = true;

            const result = await adminAPI.updateSettings(settingsData);
            
            if (result.success) {
                alert('Settings updated successfully!');
            } else {
                alert(result.message);
            }
            
            // Reset button
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
    }

    // Load dashboard stats on page load
    if (document.getElementById('total-rooms')) {
        loadDashboardStats();
    }

    // Load analytics on page load
    if (document.getElementById('revenue-chart')) {
        loadAnalytics();
    }
});
