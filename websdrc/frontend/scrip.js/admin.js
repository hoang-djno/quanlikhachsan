function confirmBooking(button) {
    const row = button.parentNode.parentNode;
    row.cells[6].innerText = "Đã xác nhận";
  }

  function cancelBooking(button) {
    const row = button.parentNode.parentNode;
    row.cells[6].innerText = "Đã hủy";
  }