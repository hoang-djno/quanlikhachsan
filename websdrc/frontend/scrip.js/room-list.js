// Gợi ý JS đơn giản – thêm click handler vào từng phòng
document.querySelectorAll(".room-card").forEach((card) => {
  card.addEventListener("click", () => {
    const roomName = card.querySelector("h3").textContent;
    alert("Bạn đã chọn " + roomName);
  });
});
