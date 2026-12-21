# Needora BD — Budget-Oriented E-Commerce Web Application

**Course:** CSE 3210 — E-Commerce and Web Programming  
**Institution:** Varendra University  
**Section:** D  
**Team:** Farzana Hoque Zim (241311130), Farhan Abid (241311148)

## Project overview
Needora BD is a lightweight academic e-commerce prototype for budget-conscious shoppers. Visitors can browse a small catalogue, filter by category and maximum price, add products to a session-based cart, update quantities, remove products, and review an automatically calculated checkout summary.

## Main features
- Responsive home page and product catalogue
- Category and maximum-budget filtering
- Add, update, and remove cart items
- PHP Session-based cart persistence
- Automatic item subtotal and grand-total calculation
- Demo checkout summary (no real payment processing)

## Technology
HTML5, CSS3, PHP 8+, PHP Sessions, Apache/XAMPP. Product data is stored in `data/products.php` as a PHP associative array. No MySQL database or JSON file is used.

## Run locally with XAMPP
1. Install and open XAMPP.
2. Start Apache.
3. Copy the `Needora-BD` folder into the XAMPP `htdocs` directory.
4. Open `http://localhost/Needora-BD/` in a browser.
5. Add products, update the cart, and open the checkout summary.

## Deployment
Deploy the complete folder to a PHP-enabled web host with PHP 8+ support. Set the document root to this project folder (or upload the folder into the host's public web directory). After deployment, open the public HTTPS URL and test all pages and cart actions. Do not publish private credentials or hosting control-panel details.

## Project structure
- `index.php` — catalogue and filters
- `cart.php` — cart view and quantity updates
- `cart_action.php` — add/update/remove actions
- `checkout.php` — order summary
- `complete.php` — demo checkout completion
- `data/products.php` — sample product data
- `includes/` — shared bootstrap, functions, header, footer
- `assets/style.css` — responsive styling

## Scope and limitations
This is an academic prototype. It does not include customer accounts, an admin dashboard, a database, inventory synchronization, or real payment integration. Product catalogue edits are made in `data/products.php`. PHP session data is temporary and may expire.

## Team contribution
The proposal assigns frontend/UI design and testing to Farzana Hoque Zim, and product data, filtering, session cart logic, and calculations to Farhan Abid. Update this section if the actual contribution differs.
