# SafeGas Kitchen 🛡️🔥

**SafeGas Kitchen** is an **IoT-based kitchen gas safety monitoring system** designed to detect potential gas leaks and provide early warnings to help create a safer cooking environment.

The system combines **gas sensors, Arduino-based hardware, a PHP web application, and a database** to monitor gas conditions and display the information through a web-based monitoring interface.

## ✨ Features

* 🔥 Real-time gas monitoring
* 🚨 Gas leak detection
* 📊 Gas level monitoring
* ⚠️ Early warning system
* 🔔 Gas safety alerts
* 🌐 Web-based monitoring dashboard
* 💾 Database-based monitoring records
* 🤖 Arduino-based IoT system
* 🔄 Real-time system status
* 🛡️ Kitchen safety monitoring

## 🏗️ System Architecture

The system consists of three main components:

### 1. Gas Sensor & IoT Hardware

The hardware continuously monitors the gas condition in the kitchen.

The Arduino processes sensor readings and determines whether the detected gas level is within a safe or potentially dangerous range.

### 2. Web Monitoring System

The web application provides an interface for monitoring gas conditions.

Users can view the current gas status and monitor potential safety conditions through the web interface.

### 3. Database

Gas monitoring data is stored in a database for system management and monitoring purposes.

## 🔄 How It Works

```text
Gas Sensor
    │
    ▼
Arduino / IoT Device
    │
    ▼
Gas Level Detection
    │
    ├──────────────► Safe Condition
    │
    └──────────────► Dangerous Condition
                         │
                         ▼
                   Warning / Alert
                         │
                         ▼
                  Web Monitoring
                         │
                         ▼
                      Database
```

The gas sensor continuously detects the surrounding gas concentration.

When the detected level reaches a predefined threshold, the system can identify a potential gas leak and trigger a warning.

## 🛠️ Technologies

### Hardware

* Arduino
* Gas Sensor
* IoT Components
* Warning / Alarm Components

### Software

* PHP
* MySQL
* HTML5
* CSS3
* JavaScript

### Database

* MySQL

## 📂 Project Structure

```text
SafeGas-Kitchen/
│
├── arduino/
│   └── Arduino source code
│
├── img/
│   └── Application assets
│
├── index.php
├── cek.php
├── status.php
├── simpan.php
├── reset.php
├── profil.php
├── monitoring_gas.sql
├── trigger.txt
└── README.md
```

## 🎯 Project Purpose

The project was developed to implement **IoT technology for kitchen safety**, particularly for monitoring gas conditions and providing an early warning when potentially dangerous gas levels are detected.

The system aims to reduce the risk associated with undetected gas leaks by providing continuous monitoring and a digital warning mechanism.

## 🛡️ Safety Concept

SafeGas Kitchen focuses on three main stages:

**Detect → Monitor → Warn**

1. **Detect** potential gas leaks using a gas sensor.
2. **Monitor** gas conditions through the web-based system.
3. **Warn** users when the detected gas level reaches a dangerous threshold.

## 📊 Monitoring Dashboard

The web application provides a centralized interface for viewing the current gas condition and system status.

*Add screenshots of the SafeGas Kitchen dashboard here.*

## 🚀 Future Development

Possible improvements include:

* 📱 Android mobile notifications
* ☁️ Cloud-based monitoring
* 📈 Historical gas-level charts
* 📲 Push notifications
* 🔊 Improved alarm system
* 📡 Remote monitoring
* 🤖 Automated emergency response

## 📌 Project Status

**Completed / Portfolio Project**

This project demonstrates the implementation of **IoT, sensor monitoring, web development, and database integration** for a real-world kitchen safety application.

## 👨‍💻 Author

**Ananta Romadhan**

Junior Full Stack Developer | IoT Engineer

GitHub: [AnantaR07](https://github.com/AnantaR07)

## 📄 License

This project is created for portfolio and educational purposes.
