document.addEventListener("DOMContentLoaded", () => {
  const slidesContainer = document.getElementById("slide-container");
  const totalSlides = document.querySelectorAll(".slide").length;
  let currentIndex = 0;
  function nextSlide() {
    currentIndex = (currentIndex + 1) % totalSlides;
    slidesContainer.style.transform = `translateX(-${currentIndex * 100}%)`;
  }
  if (slidesContainer && totalSlides > 0) {
    setInterval(nextSlide, 3000);
  }
});
// VALIDATE REGISTER
const form = document.getElementById("registerForm");

if (form) {
  form.addEventListener("submit", function (e) {
    const user = form.user.value.trim();
    const pass = form.pass.value;
    const repass = form.repass.value;

    const userRegex = /^[A-Za-z][A-Za-z0-9_]{3,19}$/;
    const passRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/;

    if (!userRegex.test(user)) {
      alert("Tên đăng nhập phải bắt đầu bằng chữ và dài 4-20 ký tự");
      e.preventDefault();
      return;
    }

    if (!passRegex.test(pass)) {
      alert("Mật khẩu phải có chữ hoa, chữ thường, số và ≥8 ký tự");
      e.preventDefault();
      return;
    }

    if (pass !== repass) {
      alert("Mật khẩu nhập lại không khớp");
      e.preventDefault();
      return;
    }
  });
}
