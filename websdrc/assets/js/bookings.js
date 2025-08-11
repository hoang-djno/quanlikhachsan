// Booking Management API Handler
class BookingAPI {
    constructor() {
        this.baseURL = '/backend/api/bookings';
    }

    // Get all bookings
    async getBookings() {
        try {
            const response = await fetch(`${this.baseURL}/get-bookings.php`);
            const data = await response.json();
            
            if (response.ok) {
                return {
                    success: true,
                    bookings: data.bookings
                };
            } else {
                return {
                    success: false,
                    message: data.message || 'Failed to fetch bookings'
                };
            }
        } catch (error) {
            console.error('Get bookings error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Create new booking
    async createBooking(bookingData) {
        try {
            const response = await fetch(`${this.baseURL}/create-booking.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(bookingData)
            });

            const data = await response.json();
            
            if (response.ok) {
                return {
                    success: true,
                    message: data.message,
                    booking: data.booking
                };
            } else {
                return {
                    success: false,
                    message: data.message || 'Failed to create booking'
                };
            }
        } catch (error) {
            console.error('Create booking error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Update booking
    async updateBooking(bookingId, bookingData) {
        try {
            const response = await fetch(`${this.baseURL}/update-booking.php`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: bookingId,
                    ...bookingData
                })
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
                    message: data.message || 'Failed to update booking'
                };
            }
        } catch (error) {
            console.error('Update booking error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Delete booking
    async deleteBooking(bookingId) {
        try {
            const response = await fetch(`${this.baseURL}/delete-booking.php`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: bookingId })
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
                    message: data.message || 'Failed to delete booking'
                };
            }
        } catch (error) {
            console.error('Delete booking error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Get booking by ID
    async getBookingById(bookingId) {
        try {
            const response = await fetch(`${this.baseURL}/get-booking.php?id=${bookingId}`);
            const data = await response.json();
            
            if (response.ok) {
                return {
                    success: true,
                    booking: data.booking
                };
            } else {
                return {
                    success: false,
                    message: data.message || 'Failed to fetch booking'
                };
            }
        } catch (error) {
            console.error('Get booking error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Render bookings in admin dashboard
    renderBookings(bookings) {
        const bookingList = document.getElementById('booking-list');
        if (!bookingList) return;

        bookingList.innerHTML = '';
        
        bookings.forEach(booking => {
            const bookingCard = `
                <div class="booking-card bg-white rounded-lg shadow-sm border p-6 mb-4">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                                <i class="fas fa-user text-blue-600"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">${booking.guest_name}</h3>
                                <p class="text-sm text-gray-600">${booking.guest_email}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-blue-600">$${booking.total_amount}</p>
                            <span class="status-badge status-${booking.status}">${booking.status}</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Room</p>
                            <p class="font-medium">${booking.room_number}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Dates</p>
                            <p class="font-medium">${booking.check_in} - ${booking.check_out}</p>
                        </div>
                    </div>
                    <div class="flex space-x-2">
                        <button class="view-booking-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" 
                                data-booking-id="${booking.id}">
                            <i class="fas fa-eye mr-1"></i>View
                        </button>
                        <button class="edit-booking-btn bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm" 
                                data-booking-id="${booking.id}">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </button>
                        <button class="delete-booking-btn bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm" 
                                data-booking-id="${booking.id}">
                            <i class="fas fa-trash mr-1"></i>Delete
                        </button>
                    </div>
                </div>
            `;
            bookingList.innerHTML += bookingCard;
        });

        // Add event listeners for booking actions
        this.addBookingEventListeners();
    }

    // Add event listeners for booking actions
    addBookingEventListeners() {
        // View booking buttons
        document.querySelectorAll('.view-booking-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const bookingId = this.getAttribute('data-booking-id');
                // Open booking details modal
                console.log('View booking:', bookingId);
            });
        });

        // Edit booking buttons
        document.querySelectorAll('.edit-booking-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const bookingId = this.getAttribute('data-booking-id');
                // Open edit booking modal
                console.log('Edit booking:', bookingId);
            });
        });

        // Delete booking buttons
        document.querySelectorAll('.delete-booking-btn').forEach(btn => {
            btn.addEventListener('click', async function() {
                const bookingId = this.getAttribute('data-booking-id');
                if (confirm('Are you sure you want to delete this booking?')) {
                    const result = await bookingAPI.deleteBooking(bookingId);
                    if (result.success) {
                        alert(result.message);
                        // Refresh booking list
                        loadBookings();
                    } else {
                        alert(result.message);
                    }
                }
            });
        });
    }
}

// Initialize Booking API
const bookingAPI = new BookingAPI();

// Load bookings function
async function loadBookings() {
    const result = await bookingAPI.getBookings();
    if (result.success) {
        bookingAPI.renderBookings(result.bookings);
    } else {
        console.error('Failed to load bookings:', result.message);
    }
}

// Booking form handler
document.addEventListener('DOMContentLoaded', function() {
    const bookingForm = document.getElementById('booking-form');
    
    if (bookingForm) {
        bookingForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const bookingData = {
                room_id: parseInt(formData.get('room_id')),
                guest_name: formData.get('guest_name'),
                guest_email: formData.get('guest_email'),
                guest_phone: formData.get('guest_phone'),
                check_in: formData.get('check_in'),
                check_out: formData.get('check_out'),
                adults: parseInt(formData.get('adults')),
                children: parseInt(formData.get('children')),
                special_requests: formData.get('special_requests')
            };
            
            // Show loading state
            const submitBtn = bookingForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Creating Booking...';
            submitBtn.disabled = true;

            const result = await bookingAPI.createBooking(bookingData);
            
            if (result.success) {
                alert('Booking created successfully!');
                bookingForm.reset();
                // Redirect to booking confirmation page
                window.location.href = '/booking-confirmation.html';
            } else {
                alert(result.message);
            }
            
            // Reset button
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
    }

    // Load bookings on page load (for admin dashboard)
    if (document.getElementById('booking-list')) {
        loadBookings();
    }
});
