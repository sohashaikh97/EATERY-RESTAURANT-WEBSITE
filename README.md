🍽️ Eatery – Restaurant Website

Eatery is a responsive restaurant website built to provide an interactive online dining experience. It includes a food menu, shopping cart, table reservation system, contact section, and an admin panel for managing restaurant operations.

✨ Features

- Responsive restaurant website design
- Attractive homepage and hero section
- Food menu with different categories
- Food gallery
- Interactive shopping cart
- Add-to-cart functionality
- Cart quantity management
- Checkout and order confirmation
- Table reservation
- Contact form
- MySQL database integration

## 🛠️ Technologies Used

- HTML5
- CSS3
- JavaScript
- Bootstrap 5
- PHP
- MySQL
- Bootstrap Icons / Unicons

📂 Project Structure


eateryfolder/
│
├── addtocart.php
├── admin.php
├── adminbackend.php
├── cart.php
├── cart-product-quantity.php
├── configexample.php
├── confirmorder.php
├── contactus.php
├── eatery.php
├── eatery-cart.php
├── header.php
├── javascript.js
├── media.css
├── menu.css
├── proceedtocheckout.php
├── reservation.php
├── style.css
├── restaurant_db.sql
│
├── gallery/
└── images/

 🖼️ Images Setup

The `images` and `gallery` folders are not included in this repository to keep the project lightweight.

To display all website images correctly:

1. Create an `images` folder in the project root.
2. Create a `gallery` folder in the project root.
3. Download the required images separately.
4. Place each image in its corresponding folder using the exact filenames referenced in the source code.

**Note:** Make sure the image filenames and folder paths match the code. Otherwise, some images may not display correctly.


⚙️ Installation and Setup

1. Install [XAMPP](https://www.apachefriends.org/).
2. Clone or download this repository.
3. Place the project folder inside the XAMPP `htdocs` directory.
4. Start Apache and MySQL from the XAMPP Control Panel.
5. Open phpMyAdmin:

   `http://localhost/phpmyadmin`

6. Create a database named `restaurant_db`.
7. Select the database and import `restaurant_db.sql`.
8. Rename `config.example.php` to `config.php`.
9. Update your database connection credentials in `config.php`.

▶️ Run the Project

Open your browser and visit:

http://localhost/eatery/eatery.php


👩‍💻 Author

Web Developer passionate about creating modern, responsive, and user-friendly web experiences.

📌 Note

This project is developed for learning and demonstration purposes. It requires a local PHP and MySQL environment or compatible web hosting to run.
