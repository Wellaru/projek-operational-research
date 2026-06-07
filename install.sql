-- install.sql
-- SQL script to create database and table for LP Rider Allocation System

CREATE DATABASE IF NOT EXISTS lp_rider_system;
USE lp_rider_system;

CREATE TABLE IF NOT EXISTS lp_problems (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    objective_type VARCHAR(10) NOT NULL, -- 'max' or 'min'
    var1_name VARCHAR(50) NOT NULL,
    var2_name VARCHAR(50) NOT NULL,
    obj_coeff1 DECIMAL(10,2) NOT NULL,
    obj_coeff2 DECIMAL(10,2) NOT NULL,
    constraint1_coeff1 DECIMAL(10,2) NOT NULL,
    constraint1_coeff2 DECIMAL(10,2) NOT NULL,
    constraint1_rhs DECIMAL(10,2) NOT NULL,
    constraint2_coeff1 DECIMAL(10,2) NOT NULL,
    constraint2_coeff2 DECIMAL(10,2) NOT NULL,
    constraint2_rhs DECIMAL(10,2) NOT NULL,
    solution_x DECIMAL(10,2),
    solution_y DECIMAL(10,2),
    optimum_value DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);