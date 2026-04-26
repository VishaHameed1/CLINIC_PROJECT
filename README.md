# 🏥 CLINIC_PROJECT

A web-based clinic management system that allows patients to register, schedule appointments, view reports, and manage clinic workflows through a multi-step process.

## 📋 Table of Contents

- [Features](#features)
- [File Structure](#file-structure)
- [Installation](#installation)
- [Usage](#usage)
- [Technologies Used](#technologies-used)
- [Database Setup](#database-setup)
- [Contributing](#contributing)
- [License](#license)

## ✨ Features

- **Patient Registration** – New patients can register through `register.php` and `process_register.php`
- **Multi-step Appointment Booking** – Step-by-step process (`step1.php`, `step2.php`, `step3.php`) for smooth appointment scheduling
- **Appointment Management** – View and manage appointments via `appointment.php`
- **Dashboard** – Central overview of clinic activities (`dashboard.php`)
- **Schedule View** – Check available time slots and schedules (`schedule.php`)
- **Reports** – Generate and view clinic reports (`report.php`)
- **Responsive Design** – Custom styling with `style.css`

## 📁 File Structure

```
CLINIC_PROJECT/
├── index.php                  # Landing page / entry point
├── register.php               # Patient registration form
├── process_register.php       # Handles registration logic
├── step1.php                  # Appointment step 1 (e.g., patient details)
├── step2.php                  # Appointment step 2 (e.g., service selection)
├── step3.php                  # Appointment step 3 (e.g., confirmation)
├── appointment.php            # View/manage appointments
├── dashboard.php              # Admin/staff dashboard
├── schedule.php               # Clinic schedule view
├── report.php                 # Generate reports
└── style.css                  # Styling for all pages
```

## 🚀 Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/VishaHameed1/CLINIC_PROJECT.git
   ```

2. **Move to project directory**
   ```bash
   cd CLINIC_PROJECT
   ```

3. **Set up a local server**
   - Use **XAMPP**, **WAMP**, **MAMP**, or **LAMP**
   - Place the project folder inside `htdocs` (for XAMPP) or `www` (for WAMP)

4. **Start Apache & MySQL** from your server control panel

5. **Create a database** (refer to Database Setup below)

6. **Access the application**
   ```
   http://localhost/CLINIC_PROJECT
   ```

## 💻 Usage

### For Patients:
1. Open `index.php` to access the home page
2. Click on **Register** (`register.php`) to create a new account
3. After registration, book an appointment through the 3-step process:
   - `step1.php` – Enter personal details
   - `step2.php` – Select service/doctor
   - `step3.php` – Confirm booking
4. View your appointments in `appointment.php`

### For Staff/Admin:
- Use `dashboard.php` to view all activities
- Check `schedule.php` for daily/weekly schedules
- Generate reports via `report.php`

## 🛠️ Technologies Used

- **Frontend:** HTML, CSS (`style.css`)
- **Backend:** PHP
- **Database:** MySQL (assumed, based on registration & appointment flow)
- **Server:** Apache (XAMPP/WAMP recommended)

## 🗄️ Database Setup

*Note: Since no `.sql` file was included in the repository, you may need to create tables manually. Suggested table structure:*

```sql
CREATE DATABASE clinic_db;
USE clinic_db;

-- Patients table
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    phone VARCHAR(15),
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Appointments table
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    appointment_date DATE,
    appointment_time TIME,
    service VARCHAR(100),
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id)
);

-- Schedules table (optional)
CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_name VARCHAR(100),
    available_date DATE,
    start_time TIME,
    end_time TIME
);
```

Adjust tables as needed based on your PHP code logic.

## 🤝 Contributing

Contributions are welcome!  
1. Fork the repository  
2. Create a new branch (`git checkout -b feature-branch`)  
3. Commit your changes (`git commit -m 'Add some feature'`)  
4. Push to the branch (`git push origin feature-branch`)  
5. Open a Pull Request

## 📄 License

This project is open-source and available under the [MIT License](LICENSE).

## 👩‍💻 Author

**Visha Hameed** – [GitHub Profile](https://github.com/VishaHameed1)

