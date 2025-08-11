// Profile data management
class ProfileManager {
    constructor() {
        this.baseURL = '../backend/api/';
        this.currentUser = this.getCurrentUser();
    }

    getCurrentUser() {
        const userStr = localStorage.getItem('user');
        return userStr ? JSON.parse(userStr) : null;
    }

    // Load profile data from database
    async loadProfileData() {
        try {
            if (!this.currentUser) {
                window.location.href = 'login.html';
                return;
            }

            // Load user info
            const userResponse = await fetch(`${this.baseURL}user/get-user-info.php?id=${this.currentUser.id}`);
            if (userResponse.ok) {
                const userData = await userResponse.json();
                const user = userData.user;
                
                // Update profile information
                this.updateProfileInfo(user);
            }

            // Load booking statistics
            await this.loadBookingStats();
            
        } catch (error) {
            console.error('Error loading profile data:', error);
        }
    }

    // Update profile information display
    updateProfileInfo(user) {
        document.getElementById('profile-name').textContent = user.full_name || 'Guest';
        document.getElementById('profile-role').textContent = user.role === 'admin' ? 'Administrator' : 'Customer';
        document.getElementById('profile-full-name').value = user.full_name || '';
        document.getElementById('profile-email').value = user.email || '';
        document.getElementById('profile-phone').value = user.phone || '';
        document.getElementById('profile-address').value = user.address || '';
        document.getElementById('profile-joined').value = user.created_at ? 
            new Date(user.created_at).toLocaleDateString('vi-VN') : 'N/A';
    }

    // Load booking statistics
    async loadBookingStats() {
        try {
            const response = await fetch(`${this.baseURL}bookings/get-bookings-simple.php`);
            if (response.ok) {
                const data = await response.json();
                const userBookings = data.bookings.filter(booking => booking.user_id == this.currentUser.id);
                
                // Calculate statistics
                const totalBookings = userBookings.length;
                const totalDays = userBookings.reduce((sum, booking) => sum + (booking.nights || 0), 0);
                const totalSpent = userBookings.reduce((sum, booking) => sum + (parseFloat(booking.total_amount) || 0), 0);
                
                // Update stats
                document.getElementById('total-bookings').textContent = totalBookings;
                document.getElementById('total-days').textContent = totalDays;
                document.getElementById('total-spent').textContent = new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).format(totalSpent);
            }
        } catch (error) {
            console.error('Error loading booking stats:', error);
        }
    }

    // Load booking history
    async loadBookingHistory() {
        try {
            if (!this.currentUser) return;

            const response = await fetch(`${this.baseURL}bookings/get-bookings-simple.php`);
            if (response.ok) {
                const data = await response.json();
                const userBookings = data.bookings.filter(booking => booking.user_id == this.currentUser.id);
                
                const bookingHistoryList = document.getElementById('booking-history-list');
                
                if (userBookings.length > 0) {
                    bookingHistoryList.innerHTML = userBookings.map(booking => {
                        const statusClass = this.getStatusClass(booking.status);
                        const statusIcon = this.getStatusIcon(booking.status);
                        const roomName = `Room ${booking.room_id}`; // You can enhance this with room details
                        
                        return `
                            <div class="booking-item">
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div class="flex items-center">
                                        <div class="p-3 ${statusClass.bg} rounded-full mr-4">
                                            <i class="${statusIcon} ${statusClass.text}"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-medium text-gray-900">${roomName}</h3>
                                            <p class="text-sm text-gray-600">${new Date(booking.check_in_date).toLocaleDateString('vi-VN')} - ${new Date(booking.check_out_date).toLocaleDateString('vi-VN')} • ${booking.nights} nights</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-bold text-gray-900">${new Intl.NumberFormat('vi-VN', {style: 'currency', currency: 'VND'}).format(booking.total_amount)}</p>
                                        <span class="text-xs ${statusClass.badge} px-2 py-1 rounded-full">${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}</span>
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('');
                } else {
                    bookingHistoryList.innerHTML = `
                        <div class="text-center text-gray-500 py-8">
                            <i class="fas fa-calendar-times text-4xl mb-4"></i>
                            <p>No booking history found.</p>
                            <button onclick="window.location.href='room-list.html'" 
                                    class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                <i class="fas fa-bed mr-2"></i>Book a Room
                            </button>
                        </div>
                    `;
                }
            }
        } catch (error) {
            console.error('Error loading booking history:', error);
            const bookingHistoryList = document.getElementById('booking-history-list');
            bookingHistoryList.innerHTML = `
                <div class="text-center text-gray-500 py-8">
                    <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                    <p>Unable to load booking history.</p>
                </div>
            `;
        }
    }

    // Helper functions for status styling
    getStatusClass(status) {
        switch (status) {
            case 'confirmed':
                return {
                    bg: 'bg-green-100',
                    text: 'text-green-600',
                    badge: 'bg-green-100 text-green-800'
                };
            case 'pending':
                return {
                    bg: 'bg-yellow-100',
                    text: 'text-yellow-600',
                    badge: 'bg-yellow-100 text-yellow-800'
                };
            case 'cancelled':
                return {
                    bg: 'bg-red-100',
                    text: 'text-red-600',
                    badge: 'bg-red-100 text-red-800'
                };
            case 'completed':
                return {
                    bg: 'bg-gray-100',
                    text: 'text-gray-600',
                    badge: 'bg-gray-100 text-gray-800'
                };
            default:
                return {
                    bg: 'bg-gray-100',
                    text: 'text-gray-600',
                    badge: 'bg-gray-100 text-gray-800'
                };
        }
    }

    getStatusIcon(status) {
        switch (status) {
            case 'confirmed':
                return 'fas fa-calendar';
            case 'pending':
                return 'fas fa-clock';
            case 'cancelled':
                return 'fas fa-times';
            case 'completed':
                return 'fas fa-check';
            default:
                return 'fas fa-calendar';
        }
    }

    // Initialize profile manager
    init() {
        this.loadProfileData();
        this.setupTabHandlers();
    }

    // Setup tab handlers
    setupTabHandlers() {
        const tabs = document.querySelectorAll('.profile-tab');
        const sections = document.querySelectorAll('.profile-section');

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => {
                // Remove active class from all tabs and sections
                tabs.forEach(t => {
                    t.classList.remove('active');
                    t.classList.remove('border-blue-500', 'text-blue-600');
                    t.classList.add('border-transparent', 'text-gray-500');
                });
                sections.forEach(s => s.classList.add('hidden'));

                // Add active class to clicked tab and corresponding section
                tab.classList.add('active', 'border-blue-500', 'text-blue-600');
                tab.classList.remove('border-transparent', 'text-gray-500');
                sections[index].classList.remove('hidden');
                
                // Load booking history when booking tab is clicked
                if (index === 1) {
                    this.loadBookingHistory();
                }
            });
        });
    }
}

// Initialize profile manager when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.profileManager = new ProfileManager();
    profileManager.init();
});
