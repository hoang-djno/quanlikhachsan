// Room Management API Handler
class RoomAPI {
    constructor() {
        // Determine the correct path to backend API based on current page location
        const currentPath = window.location.pathname;
        if (currentPath.includes('/admin/')) {
            this.baseURL = '../../backend/api/room';
        } else if (currentPath.includes('/frontend/')) {
            this.baseURL = '../backend/api/room';
        } else {
            this.baseURL = 'backend/api/room';
        }
    }

    // Get all rooms
    async getRooms() {
        try {
            const url = `${this.baseURL}/get-room.php`;
            console.log('Fetching rooms from:', url);
            const response = await fetch(url);
            const data = await response.json();
            
            if (response.ok) {
                return {
                    success: true,
                    rooms: data.rooms
                };
            } else {
                return {
                    success: false,
                    message: data.message || 'Failed to fetch rooms'
                };
            }
        } catch (error) {
            console.error('Get rooms error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Get one room by id
    async getRoomById(roomId) {
        try {
            const response = await fetch(`${this.baseURL}/get-room.php?id=${encodeURIComponent(roomId)}`);
            const data = await response.json();
            if (response.ok) {
                return { success: true, room: data.rooms && data.rooms[0] };
            }
            return { success: false, message: data.message || 'Failed to fetch room' };
        } catch (error) {
            console.error('Get room error:', error);
            return { success: false, message: 'Network error. Please try again.' };
        }
    }

    // Add new room
    async addRoom(roomData) {
        try {
            const response = await fetch(`${this.baseURL}/add-room.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(roomData)
            });

            const data = await response.json();
            
            if (response.ok) {
                return {
                    success: true,
                    message: data.message,
                    room_id: data.room_id
                };
            } else {
                return {
                    success: false,
                    message: data.message || 'Failed to add room'
                };
            }
        } catch (error) {
            console.error('Add room error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Update room
    async updateRoom(roomId, roomData) {
        try {
            const response = await fetch(`${this.baseURL}/update-room.php`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: roomId,
                    ...roomData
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
                    message: data.message || 'Failed to update room'
                };
            }
        } catch (error) {
            console.error('Update room error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Delete room
    async deleteRoom(roomId) {
        try {
            const response = await fetch(`${this.baseURL}/delete-room.php`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ id: roomId })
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
                    message: data.message || 'Failed to delete room'
                };
            }
        } catch (error) {
            console.error('Delete room error:', error);
            return {
                success: false,
                message: 'Network error. Please try again.'
            };
        }
    }

    // Render rooms in admin dashboard
    renderRooms(rooms) {
        const roomList = document.getElementById('room-list') || document.getElementById('home-featured-rooms');
        if (!roomList) return;

        roomList.innerHTML = '';
        
        // Check if we're on admin page
        const isAdminPage = window.location.pathname.includes('/admin/');
        
        rooms.forEach(room => {
            const roomCard = `
                <div class="room-card bg-white rounded-lg shadow-sm border p-6 mb-4 cursor-pointer" data-room-id="${room.id}">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <img src="${room.image || 'https://images.unsplash.com/photo-1566669437685-d1c82f5d0e3e?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'}" 
                                 alt="${room.room_number}" 
                                 class="w-16 h-16 rounded-lg object-cover mr-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">${room.room_number}</h3>
                                <p class="text-sm text-gray-600">${room.room_type}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-blue-600">$${room.price}/night</p>
                            <span class="status-badge status-${room.status}">${room.status}</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-sm text-gray-600">Capacity</p>
                            <p class="font-medium">${room.capacity} guests</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Amenities</p>
                            <p class="font-medium">${room.amenities ? room.amenities.join(', ') : 'Standard'}</p>
                        </div>
                    </div>
                    ${isAdminPage ? `
                        <div class="flex space-x-2">
                            <button class="edit-room-btn bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-sm" 
                                    data-room-id="${room.id}">
                                <i class="fas fa-edit mr-1"></i>Edit
                            </button>
                            <button class="delete-room-btn bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm" 
                                    data-room-id="${room.id}">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </div>
                    ` : `
                        <div class="flex justify-end">
                            <button class="view-room-btn bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm font-medium" 
                                    onclick="window.location.href='chitietphong.html?id=${room.id}'">
                                <i class="fas fa-eye mr-1"></i>View Details
                            </button>
                        </div>
                    `}
                </div>
            `;
            roomList.innerHTML += roomCard;
        });

        // Add event listeners for edit and delete buttons only on admin page
        if (isAdminPage) {
            this.addRoomEventListeners();
        }
    }

    // Add event listeners for room actions
    addRoomEventListeners() {
        // Edit room buttons
        document.querySelectorAll('.edit-room-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const roomId = this.getAttribute('data-room-id');
                // Open edit modal or form
                console.log('Edit room:', roomId);
            });
        });

        // Delete room buttons
        document.querySelectorAll('.delete-room-btn').forEach(btn => {
            btn.addEventListener('click', async function() {
                const roomId = this.getAttribute('data-room-id');
                if (confirm('Are you sure you want to delete this room?')) {
                    const result = await roomAPI.deleteRoom(roomId);
                    if (result.success) {
                        alert(result.message);
                        // Refresh room list
                        loadRooms();
                    } else {
                        alert(result.message);
                    }
                }
            });
        });
    }
}

// Initialize Room API
const roomAPI = new RoomAPI();

// Load rooms function
async function loadRooms() {
    const result = await roomAPI.getRooms();
    if (result.success) {
        roomAPI.renderRooms(result.rooms);
    } else {
        console.error('Failed to load rooms:', result.message);
    }
}

// Room form handler
document.addEventListener('DOMContentLoaded', function() {
    const roomForm = document.getElementById('room-form');
    
    if (roomForm) {
        roomForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            // Get selected amenities from checkboxes
            const amenities = [];
            formData.getAll('amenities').forEach(amenity => {
                amenities.push(amenity);
            });
            
            const roomData = {
                room_number: formData.get('room_number'),
                room_type: formData.get('room_type'),
                capacity: parseInt(formData.get('capacity')),
                price: parseFloat(formData.get('price')),
                description: formData.get('description'),
                amenities: amenities,
                status: formData.get('status')
            };
            
            // Show loading state
            const submitBtn = roomForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Adding Room...';
            submitBtn.disabled = true;

            const result = await roomAPI.addRoom(roomData);
            
            if (result.success) {
                alert('Room added successfully!');
                roomForm.reset();
                // Refresh room list
                loadRooms();
            } else {
                alert(result.message);
            }
            
            // Reset button
            submitBtn.textContent = originalText;
            submitBtn.disabled = false;
        });
    }

    // Load rooms on page load
    if (document.getElementById('room-list')) {
        loadRooms();
    }
    
    // Load room details on chitietphong.html
    if (window.location.pathname.includes('chitietphong.html')) {
        loadRoomDetails();
    }
    
    // Load featured rooms on index.html
    if (document.getElementById('home-featured-rooms')) {
        loadFeaturedRooms();
    }
});

// Load room details for chitietphong.html
async function loadRoomDetails() {
    const urlParams = new URLSearchParams(window.location.search);
    const roomId = urlParams.get('id');
    
    if (!roomId) {
        console.error('No room ID provided');
        return;
    }

    const result = await roomAPI.getRoom(roomId);
    if (result.success && result.room) {
        const room = result.room;
        
        // Update room details
        const roomMainImg = document.getElementById('room-main-img');
        const statusBadge = document.getElementById('status-badge');
        const priceTag = document.getElementById('price-tag');
        const infoTitle = document.getElementById('info-title');
        const infoSub = document.getElementById('info-sub');
        
        if (roomMainImg) roomMainImg.src = room.image || '/assets/images/default-room.jpg';
        if (statusBadge) {
            statusBadge.textContent = room.status;
            statusBadge.className = `status-badge status-${room.status}`;
        }
        if (priceTag) priceTag.textContent = `$${room.price}/night`;
        if (infoTitle) infoTitle.textContent = room.room_number;
        if (infoSub) infoSub.textContent = room.room_type;
        
        // Update amenities
        const amenitiesList = document.getElementById('amenities-list');
        if (amenitiesList && room.amenities) {
            amenitiesList.innerHTML = room.amenities.map(amenity => 
                `<div class="flex items-center space-x-3">
                    <i class="fas fa-check text-blue-600"></i>
                    <span class="text-gray-700">${amenity}</span>
                </div>`
            ).join('');
        }
        
        // Initialize booking functionality
        initializeBookingForm(room);
    } else {
        console.error('Failed to load room details:', result.message);
    }
}

// Load featured rooms for home page
async function loadFeaturedRooms() {
    const result = await roomAPI.getRooms();
    if (result.success && result.rooms.length > 0) {
        // Take first 6 rooms as featured
        const featuredRooms = result.rooms.slice(0, 6);
        roomAPI.renderRooms(featuredRooms);
    }
}

// Booking functionality
function initializeBookingForm(room) {
    const pricePerNightEl = document.getElementById('price-per-night');
    const numberOfNightsEl = document.getElementById('number-of-nights');
    const totalAmountEl = document.getElementById('total-amount');
    const bookNowBtn = document.getElementById('book-now-btn');
    const checkInDate = document.getElementById('check-in-date');
    const checkOutDate = document.getElementById('check-out-date');
    const bookingForm = document.getElementById('booking-form');

    if (!bookingForm) return;

    // Set price per night
    if (pricePerNightEl) {
        pricePerNightEl.textContent = `$${room.price}`;
    }

    // Set minimum dates
    const today = new Date().toISOString().split('T')[0];
    if (checkInDate) checkInDate.min = today;
    if (checkOutDate) checkOutDate.min = today;

    // Calculate total when dates change
    function calculateTotal() {
        if (!checkInDate || !checkOutDate) return null;
        
        const checkIn = new Date(checkInDate.value);
        const checkOut = new Date(checkOutDate.value);
        
        if (checkIn && checkOut && checkOut > checkIn) {
            const nights = Math.ceil((checkOut - checkIn) / (1000 * 60 * 60 * 24));
            const total = nights * parseFloat(room.price);
            
            if (numberOfNightsEl) numberOfNightsEl.textContent = nights;
            if (totalAmountEl) totalAmountEl.textContent = `$${total}`;
            if (bookNowBtn) bookNowBtn.textContent = `Book Now - $${total}`;
            
            return { nights, total };
        } else {
            if (numberOfNightsEl) numberOfNightsEl.textContent = '0';
            if (totalAmountEl) totalAmountEl.textContent = '$0';
            if (bookNowBtn) bookNowBtn.textContent = 'Book Now - $0';
            return null;
        }
    }

    // Update checkout min date when checkin changes
    if (checkInDate) {
        checkInDate.addEventListener('change', function() {
            const checkInValue = this.value;
            const nextDay = new Date(checkInValue);
            nextDay.setDate(nextDay.getDate() + 1);
            if (checkOutDate) checkOutDate.min = nextDay.toISOString().split('T')[0];
            
            // Clear checkout if it's before new checkin
            if (checkOutDate && checkOutDate.value && checkOutDate.value <= checkInValue) {
                checkOutDate.value = '';
            }
            
            calculateTotal();
        });
    }

    if (checkOutDate) {
        checkOutDate.addEventListener('change', calculateTotal);
    }

    // Handle booking form submission
    bookingForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const calculation = calculateTotal();
        if (!calculation) {
            alert('Please select valid check-in and check-out dates.');
            return;
        }

        // Check if user is logged in
        const user = getUserFromStorage();
        if (!user) {
            alert('Please log in to make a booking.');
            window.location.href = 'login.html';
            return;
        }

        // Prepare booking data
        const formData = new FormData(this);
        const bookingData = {
            customer_id: user.id,
            room_id: room.id,
            check_in_date: formData.get('check_in_date'),
            check_out_date: formData.get('check_out_date'),
            total_amount: calculation.total,
            special_requests: formData.get('special_requests') || '',
            status: 'pending',
            payment_method: 'pending',
            payment_status: 'pending'
        };

        // Show loading state
        const originalText = bookNowBtn.textContent;
        bookNowBtn.textContent = 'Processing...';
        bookNowBtn.disabled = true;

        try {
            const result = await createBooking(bookingData);
            
            if (result.success) {
                alert('Booking created successfully! We will contact you soon to confirm your reservation.');
                bookingForm.reset();
                calculateTotal();
            } else {
                alert('Booking failed: ' + result.message);
            }
        } catch (error) {
            alert('Network error. Please try again.');
            console.error('Booking error:', error);
        }

        // Reset button
        bookNowBtn.textContent = originalText;
        bookNowBtn.disabled = false;
    });
}

// Create booking function
async function createBooking(bookingData) {
    try {
        const response = await fetch('../backend/api/bookings/create-booking.php', {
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
                booking_id: data.booking_id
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

// Helper function to get user from storage
function getUserFromStorage() {
    try {
        const userData = localStorage.getItem('userData') || localStorage.getItem('user');
        return userData ? JSON.parse(userData) : null;
    } catch (error) {
        console.error('Error getting user from storage:', error);
        return null;
    }
}
