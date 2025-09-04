const loginForm = document.getElementById('login-form');
const logoutForm = document.getElementById('logout-form');
const toLogoutButton = document.getElementById('toLogout');
const toLoginButton = document.getElementById('toLogin');

// Chuyển sang form Đăng xuất
toLogoutButton.addEventListener('click', () => {
    loginForm.classList.add('slide-out');
    logoutForm.classList.add('slide-in');
    setTimeout(() => {
        loginForm.classList.remove('active', 'slide-out');
        logoutForm.classList.add('active');
        logoutForm.classList.remove('slide-in');
    }, 800); // Đợi hiệu ứng kết thúc
});

// Chuyển sang form Đăng nhập
toLoginButton.addEventListener('click', () => {
    logoutForm.classList.add('slide-out');
    loginForm.classList.add('slide-in');
    setTimeout(() => {
        logoutForm.classList.remove('active', 'slide-out');
        loginForm.classList.add('active');
        loginForm.classList.remove('slide-in');
    }, 800); // Đợi hiệu ứng kết thúc
});
