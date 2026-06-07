# Food Delivery Rider Allocation System – Profit Maximisation (LP)

## Group Members
- Azizzul Qhusainie (2240225)
- Nur Asyraf Qusairy (2240209)
- Muhammad Taufiq (2240224)

**Course:** Linear Programming & Decision Support Systems  
**Submission Date:** 8th June 2026 (TSC)

## Project Description
This web‑based system solves a **Linear Programming (LP) problem** for a **Food Delivery Rider Allocation** scenario.  
The rider earns **RM (profit)** per delivery – each zone has a different profit value.  
The goal is to **maximise total profit (RM)** subject to **two constraints**:  
- **Time limit** (hours per delivery for each zone)  
- **Distance limit** (km per delivery for each zone)  

The system uses **exactly two decision variables** and **two constraints** (plus non‑negativity).  
The LP solver implements the **graphical method (corner point enumeration)** – not Simplex – as required by the project instructions.

## Features
- User‑friendly web interface (PHP + MySQL)
- Input decision variables, objective function (maximise profit / minimise cost), and two constraints
- Automatic solving using corner points (origin, axis intercepts, intersection of constraints)
- Displays optimal solution, decision variable values, and optimum profit value
- Save problems & solutions to MySQL database
- View all saved problems with details
- Fully responsive design

## Technologies Used
- PHP 7.4+ (procedural)
- MySQL 5.7+
- HTML5, CSS3
- Apache / any PHP‑enabled server

## Installation Instructions

### 1. Requirements
- XAMPP / WAMP / LAMP or any web server with PHP & MySQL
- Git (for cloning, optional)

### 2. Setup Database
- Open phpMyAdmin or MySQL CLI
- Run the SQL script provided in `install.sql` (located in the project root)
- This will create the database `lp_rider_system` and table `lp_problems`.

### 3. Configure Database Connection
- Open `db_config.php`
- Update database credentials if necessary (default: host `localhost`, user `root`, password empty)

### 4. Deploy the System
- Copy all project files to your web server directory (e.g., `htdocs/lp_rider_system/`)
- Start Apache and MySQL services

### 5. Access the Application
- Open browser and navigate to: `http://localhost/lp_rider_system/index.php`

## How to Use
1. From the homepage, click **"New Problem"**
2. Fill in:
   - Problem title
   - Objective type: **Maximize** (for profit) or Minimize (for cost)
   - Names of two decision variables (e.g., Zone A Deliveries, Zone B Deliveries)
   - Objective coefficients (profit per delivery in each zone, e.g., 8 RM for Zone A, 12 RM for Zone B)
   - Constraint 1 (Time): coefficients (hours per delivery) and RHS (total hours available)
   - Constraint 2 (Distance): coefficients (km per delivery) and RHS (total km budget)
3. Click **"Solve LP Problem"**
4. The system displays:
   - LP formulation
   - Optimal values of decision variables (number of deliveries per zone)
   - Maximum total profit
   - All evaluated corner points
5. Optionally, click **"Save to Database"** to store the problem and solution.
6. View all saved problems via **"Saved Problems"** menu.

## Example Use Case (Profit Maximisation)
- **Rider shift:** 4 hours total, max 60 km distance
- **Zone A:** 0.2 hours (12 min) & 2 km per delivery, profit = 8 RM/delivery
- **Zone B:** 0.4 hours (24 min) & 6 km per delivery, profit = 12 RM/delivery  
- **Objective:** Maximise profit = 8·A + 12·B  

**Optimal Solution (by corner points):**  
- (20 deliveries in Zone A, 0 in Zone B) → profit = 160 
- Time used = 4 hours (full), distance used = 40 km (60 km available)  
- Reason: Time is the binding constraint; adding more Zone B would reduce total deliveries due to higher time per delivery.

## File Structure"# lp-rider-allocation" 
