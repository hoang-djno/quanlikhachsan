class BookingManager {
    constructor() {
        this.baseURL = window.location.pathname.includes('/admin/') 
            ? '../../backend/api/'
            : '../backend/api/';
        this.currentUser = this.getCurrentUser();
    }

    getCurrentUser() {
        const userStr = localStorage.getItem('user');
        return userStr ? JSON.parse(userStr) : null;
    }

    async getCustomers() {
        try {
            const response = await fetch(this.baseURL + 'user/get-customers.php', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data.customers;
        } catch (error) {
            console.error('Error fetching customers:', error);
            return [];
        }
    }

    async getBookings() {
        try {
            const response = await fetch(this.baseURL + 'bookings/get-bookings.php', {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data.bookings;
        } catch (error) {
            console.error('Error fetching bookings:', error);
            return [];
        }
    }

    async getUserInfo(userId) {
        try {
            const response = await fetch(this.baseURL + `user/get-user-info.php?id=${userId}`, {
                method: 'GET',
                headers: {
                    'Content-Type': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();
            return data.user;
        } catch (error) {
            console.error('Error fetching user info:', error);
            return null;
        }
    }

    formatCurrency(amount) {
        return new Intl.NumberFormat('vi-VN', {
            style: 'currency',
            currency: 'VND'
        }).format(amount);
    }

    formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('vi-VN');
    }

    // Render customers table for admin
    renderCustomersTable(customers) {
        const tableBody = document.getElementById('customerTableBody');
        if (!tableBody) return;

        tableBody.innerHTML = '';

        customers.forEach(customer => {
            const row = document.createElement('tr');
            row.className = 'customer-card hover:bg-gray-50';
            
            const timeAgo = this.getTimeAgo(customer.created_at);
            
            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <img class="h-10 w-10 rounded-full" src="${customer.avatar}" alt="">
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">${customer.full_name}</div>
                            <div class="text-sm text-gray-500">ID: ${customer.customer_id}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${customer.email}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${customer.phone}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${this.formatDate(customer.created_at)}</div>
                    <div class="text-sm text-gray-500">${timeAgo}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="status-badge status-active">Active</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex space-x-2">
                        <button onclick="bookingManager.editCustomer(${customer.id})" class="action-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </button>
                        <button onclick="bookingManager.viewCustomer(${customer.id})" class="action-btn bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-medium">
                            <i class="fas fa-eye mr-1"></i>View
                        </button>
                        <button onclick="bookingManager.deleteCustomer(${customer.id})" class="action-btn bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-medium">
                            <i class="fas fa-trash mr-1"></i>Delete
                        </button>
                    </div>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
    }

    // Render bookings table for admin
    renderBookingsTable(bookings) {
        const tableBody = document.querySelector('#bookings tbody');
        if (!tableBody) return;

        tableBody.innerHTML = '';

        bookings.forEach(booking => {
            const row = document.createElement('tr');
            row.className = 'booking-card hover:bg-gray-50';
            
            const statusClass = this.getStatusClass(booking.status);
            
            row.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <img class="h-10 w-10 rounded-full" src="${booking.guest_avatar}" alt="">
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">${booking.guest_name}</div>
                            <div class="text-sm text-gray-500">${booking.guest_email}</div>
                            <div class="text-sm text-gray-500">${booking.guest_phone}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">${booking.room_name}</div>
                    <div class="text-sm text-gray-500">${booking.guest_count} Guests</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${this.formatDate(booking.check_in_date)}</div>
                    <div class="text-sm text-gray-500">3:00 PM</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${this.formatDate(booking.check_out_date)}</div>
                    <div class="text-sm text-gray-500">11:00 AM</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">${this.formatCurrency(booking.total_amount)}</div>
                    <div class="text-sm text-gray-500">${booking.nights} nights</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="status-badge ${statusClass}">${this.capitalizeFirst(booking.status)}</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex space-x-2">
                        ${this.getActionButtons(booking)}
                    </div>
                </td>
            `;
            
            tableBody.appendChild(row);
        });
    }

    getStatusClass(status) {
        switch (status) {
            case 'pending': return 'status-pending';
            case 'confirmed': return 'status-confirmed';
            case 'cancelled': return 'status-cancelled';
            case 'completed': return 'status-completed';
            default: return 'status-pending';
        }
    }

    getActionButtons(booking) {
        switch (booking.status) {
            case 'pending':
                return `
                    <button onclick="bookingManager.confirmBooking(${booking.id})" class="action-btn bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-check mr-1"></i>Confirm
                    </button>
                    <button onclick="bookingManager.cancelBooking(${booking.id})" class="action-btn bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button onclick="bookingManager.viewBooking(${booking.id})" class="action-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-eye mr-1"></i>View
                    </button>
                `;
            case 'confirmed':
                return `
                    <button onclick="bookingManager.editBooking(${booking.id})" class="action-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-edit mr-1"></i>Edit
                    </button>
                    <button onclick="bookingManager.cancelBooking(${booking.id})" class="action-btn bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-times mr-1"></i>Cancel
                    </button>
                    <button onclick="bookingManager.viewBooking(${booking.id})" class="action-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-eye mr-1"></i>View
                    </button>
                `;
            case 'cancelled':
                return `
                    <button onclick="bookingManager.viewBooking(${booking.id})" class="action-btn bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-eye mr-1"></i>View
                    </button>
                    <button onclick="bookingManager.restoreBooking(${booking.id})" class="action-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-redo mr-1"></i>Restore
                    </button>
                `;
            case 'completed':
                return `
                    <button onclick="bookingManager.viewBooking(${booking.id})" class="action-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-eye mr-1"></i>View
                    </button>
                    <button onclick="bookingManager.reviewBooking(${booking.id})" class="action-btn bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-star mr-1"></i>Review
                    </button>
                `;
            default:
                return `
                    <button onclick="bookingManager.viewBooking(${booking.id})" class="action-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-medium">
                        <i class="fas fa-eye mr-1"></i>View
                    </button>
                `;
        }
    }

    getTimeAgo(dateString) {
        const now = new Date();
        const date = new Date(dateString);
        const diffInSeconds = Math.floor((now - date) / 1000);
        
        if (diffInSeconds < 60) return 'Just now';
        if (diffInSeconds < 3600) return Math.floor(diffInSeconds / 60) + ' minutes ago';
        if (diffInSeconds < 86400) return Math.floor(diffInSeconds / 3600) + ' hours ago';
        if (diffInSeconds < 2592000) return Math.floor(diffInSeconds / 86400) + ' days ago';
        if (diffInSeconds < 31536000) return Math.floor(diffInSeconds / 2592000) + ' months ago';
        return Math.floor(diffInSeconds / 31536000) + ' years ago';
    }

    capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
    }

    // Customer actions
    async editCustomer(customerId) {
        try {
            // Get current customer data
            const response = await fetch(this.baseURL + `user/get-user-info.php?id=${customerId}`);
            if (!response.ok) {
                throw new Error('Failed to fetch customer data');
            }
            
            const data = await response.json();
            const customer = data.user;
            
            // Show edit modal
            this.showEditCustomerModal(customer);
        } catch (error) {
            console.error('Error editing customer:', error);
            alert('Error loading customer data');
        }
    }

    async viewCustomer(customerId) {
        try {
            const response = await fetch(`${this.baseURL}user/get-customer-details.php?id=${customerId}`);
            if (response.ok) {
                const data = await response.json();
                this.showCustomerDetailsModal(data);
            } else {
                alert('Failed to load customer details');
            }
        } catch (error) {
            console.error('Error loading customer details:', error);
            alert('Error loading customer details');
        }
    }

    showCustomerDetailsModal(data) {
        const { customer, bookings, statistics } = data;
        
        // Create modal HTML
        const modalHTML = `
            <div id="customer-details-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <!-- Header -->
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-900">Customer Details</h3>
                            <button onclick="this.closest('#customer-details-modal').remove()" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                        
                        <!-- Customer Info -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                            <div class="md:col-span-1">
                                <div class="text-center">
                                    <img src="${customer.avatar}" alt="Avatar" class="w-24 h-24 rounded-full mx-auto mb-4">
                                    <h4 class="text-xl font-bold text-gray-900">${customer.full_name}</h4>
                                    <p class="text-gray-600">${customer.customer_id}</p>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Email</label>
                                        <p class="text-sm text-gray-900">${customer.email}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Phone</label>
                                        <p class="text-sm text-gray-900">${customer.phone || 'N/A'}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Address</label>
                                        <p class="text-sm text-gray-900">${customer.address || 'N/A'}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Joined</label>
                                        <p class="text-sm text-gray-900">${this.formatDate(customer.created_at)}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Statistics -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                            <div class="bg-blue-50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-blue-600">${statistics.total_bookings}</div>
                                <div class="text-sm text-gray-600">Total Bookings</div>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-green-600">${statistics.total_days}</div>
                                <div class="text-sm text-gray-600">Total Days</div>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-purple-600">${this.formatCurrency(statistics.total_spent)}</div>
                                <div class="text-sm text-gray-600">Total Spent</div>
                            </div>
                            <div class="bg-orange-50 p-4 rounded-lg text-center">
                                <div class="text-2xl font-bold text-orange-600">${this.formatCurrency(statistics.average_spent_per_booking)}</div>
                                <div class="text-sm text-gray-600">Avg/Booking</div>
                            </div>
                        </div>
                        
                        <!-- Booking History -->
                        <div>
                            <h4 class="text-lg font-bold text-gray-900 mb-4">Booking History</h4>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Guests</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        ${bookings.map(booking => `
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${booking.room_name || `Room ${booking.room_id}`}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    ${this.formatDate(booking.check_in_date)} - ${this.formatDate(booking.check_out_date)}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${booking.guest_count}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${this.formatCurrency(booking.total_amount)}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${this.getStatusClass(booking.status)}">
                                                        ${this.capitalizeFirst(booking.status)}
                                                    </span>
                                                </td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Add modal to page
        document.body.insertAdjacentHTML('beforeend', modalHTML);
    }

    async deleteCustomer(customerId) {
        if (confirm('Bạn có chắc chắn muốn xóa khách hàng này?')) {
            try {
                const response = await fetch(this.baseURL + `user/delete-user.php?id=${customerId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    alert('Xóa khách hàng thành công!');
                    // Reload customer list
                    this.loadAdminData();
                } else {
                    alert('Lỗi: ' + (data.message || 'Không thể xóa khách hàng'));
                }
            } catch (error) {
                console.error('Error deleting customer:', error);
                alert('Lỗi khi xóa khách hàng');
            }
        }
    }

    // Booking actions
    confirmBooking(bookingId) {
        if (confirm('Are you sure you want to confirm this booking?')) {
            alert(`Booking ID ${bookingId} confirmed successfully!`);
            // Implement confirm booking logic
        }
    }

    cancelBooking(bookingId) {
        if (confirm('Are you sure you want to cancel this booking?')) {
            alert(`Booking ID ${bookingId} cancelled successfully!`);
            // Implement cancel booking logic
        }
    }

    editBooking(bookingId) {
        alert(`Editing booking ID: ${bookingId}`);
        // Implement edit booking logic
    }

    viewBooking(bookingId) {
        alert(`Viewing booking ID: ${bookingId}`);
        // Implement view booking logic
    }

    restoreBooking(bookingId) {
        if (confirm('Are you sure you want to restore this booking?')) {
            alert(`Booking ID ${bookingId} restored successfully!`);
            // Implement restore booking logic
        }
    }

    reviewBooking(bookingId) {
        alert(`Opening review form for booking ID: ${bookingId}`);
        // Implement review booking logic
    }

    // Load data for admin dashboard
    async loadAdminData() {
        if (window.location.pathname.includes('/admin/')) {
            const customers = await this.getCustomers();
            this.renderCustomersTable(customers);
            
            const bookings = await this.getBookings();
            this.renderBookingsTable(bookings);
        }
    }

    // Initialize booking manager
    init() {
        this.loadAdminData();
    }

    showEditCustomerModal(customer) {
        const modalHTML = `
            <div id="edit-customer-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
                <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
                    <div class="mt-3">
                        <!-- Header -->
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold text-gray-900">Chỉnh sửa thông tin khách hàng</h3>
                            <button onclick="this.closest('#edit-customer-modal').remove()" class="text-gray-400 hover:text-gray-600">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                        
                        <!-- Edit Form -->
                        <form id="edit-customer-form" class="space-y-4">
                            <input type="hidden" id="edit-customer-id" value="${customer.id}">
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="edit-username" class="block text-sm font-medium text-gray-700">Tên đăng nhập</label>
                                    <input type="text" id="edit-username" value="${customer.username}" 
                                           class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                </div>
                                
                                <div>
                                    <label for="edit-email" class="block text-sm font-medium text-gray-700">Email</label>
                                    <input type="email" id="edit-email" value="${customer.email}" 
                                           class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                </div>
                                
                                <div>
                                    <label for="edit-full-name" class="block text-sm font-medium text-gray-700">Họ và tên</label>
                                    <input type="text" id="edit-full-name" value="${customer.full_name}" 
                                           class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                                </div>
                                
                                <div>
                                    <label for="edit-phone" class="block text-sm font-medium text-gray-700">Số điện thoại</label>
                                    <input type="tel" id="edit-phone" value="${customer.phone || ''}" 
                                           class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label for="edit-address" class="block text-sm font-medium text-gray-700">Địa chỉ</label>
                                    <textarea id="edit-address" rows="3" 
                                              class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">${customer.address || ''}</textarea>
                                </div>
                                
                                <div>
                                    <label for="edit-role" class="block text-sm font-medium text-gray-700">Vai trò</label>
                                    <select id="edit-role" 
                                            class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                        <option value="customer" ${customer.role === 'customer' ? 'selected' : ''}>Khách hàng</option>
                                        <option value="admin" ${customer.role === 'admin' ? 'selected' : ''}>Quản trị viên</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Action Buttons -->
                            <div class="flex justify-end space-x-3 pt-4">
                                <button type="button" onclick="this.closest('#edit-customer-modal').remove()" 
                                        class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                                    Hủy
                                </button>
                                <button type="submit" 
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Cập nhật
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        `;
        
        // Add modal to page
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        // Add form submit handler
        document.getElementById('edit-customer-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            await this.updateCustomer();
        });
    }

    async updateCustomer() {
        const customerId = document.getElementById('edit-customer-id').value;
        const userData = {
            id: customerId,
            username: document.getElementById('edit-username').value,
            email: document.getElementById('edit-email').value,
            full_name: document.getElementById('edit-full-name').value,
            phone: document.getElementById('edit-phone').value,
            address: document.getElementById('edit-address').value,
            role: document.getElementById('edit-role').value
        };

        try {
            const response = await fetch(this.baseURL + 'user/update-user.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(userData)
            });

            const data = await response.json();

            if (response.ok) {
                alert('Cập nhật thông tin khách hàng thành công!');
                // Remove modal
                document.getElementById('edit-customer-modal').remove();
                // Reload customer list
                this.loadAdminData();
            } else {
                alert('Lỗi: ' + (data.message || 'Không thể cập nhật thông tin khách hàng'));
            }
        } catch (error) {
            console.error('Error updating customer:', error);
            alert('Lỗi khi cập nhật thông tin khách hàng');
        }
    }
}

// Initialize booking manager when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    window.bookingManager = new BookingManager();
    bookingManager.init();
});
