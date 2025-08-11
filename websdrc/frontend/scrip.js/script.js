function showForm(id) {
  const sections = document.querySelectorAll(".form-section");
  sections.forEach((sec) => sec.classList.remove("active"));
  document.getElementById(id).classList.add("active");
}