# CertChain - Academic Certificate Verification

A PHP/MySQL web application for issuing and verifying academic certificates with simulated blockchain records.

## Run on XAMPP

1. Copy this project folder into `C:\xampp\htdocs\certchain`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open `http://localhost/certchain/`.
4. The app creates the `certificate_blockchain` database and tables automatically on first PHP page load.

Default admin login:

- Email: `admin@certchain.local`
- Password: `admin123`
- Role: `Admin`

## Features

- Admin, institution, and student roles
- Registration, login, logout, and role-based access control
- Certificate uploads with SHA-256 hashing
- Simulated blockchain table linked by previous block hash
- Certificate verification by ID, certificate hash, or block hash
- QR code on certificate details
- Browser print/download as PDF
- Search filters, dashboard statistics, dark mode, loader, alerts, and responsive UI

## Notes

- Uploads are saved in `upload/`.
- QR codes use the public QRServer image endpoint, so internet access is needed for QR images to render.
- If your MySQL username/password differ from XAMPP defaults, update `includes/db.php`.
