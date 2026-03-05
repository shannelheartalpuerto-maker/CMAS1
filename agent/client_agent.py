import requests
import socket
import os
import time
import platform
import psutil
import json

# CONFIGURATION
SERVER_URL = "http://localhost/api/monitor_heartbeat.php"  # Update this to your server IP
API_KEY = "demo-key"
CHECK_INTERVAL = 5  # Seconds

def get_computer_name():
    return socket.gethostname()

def get_ip_address():
    try:
        s = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
        s.connect(("8.8.8.8", 80))
        ip = s.getsockname()[0]
        s.close()
        return ip
    except:
        return "127.0.0.1"

def get_current_user():
    try:
        return os.getlogin()
    except:
        return "Unknown"

def get_active_window():
    # Cross-platform active window is hard without specific libraries like pygetwindow
    # For this demo, we'll try a simple approach or placeholder
    try:
        if platform.system() == "Windows":
            import ctypes
            hwnd = ctypes.windll.user32.GetForegroundWindow()
            length = ctypes.windll.user32.GetWindowTextLengthW(hwnd)
            buff = ctypes.create_unicode_buffer(length + 1)
            ctypes.windll.user32.GetWindowTextW(hwnd, buff, length + 1)
            return buff.value
        else:
            return "Active Window (Linux/Mac)"
    except:
        return "Unknown Window"

def send_heartbeat():
    payload = {
        "computer_name": get_computer_name(),
        "ip_address": get_ip_address(),
        "user_id": get_current_user(), # In a real deployment, map OS user to Student ID
        "active_window": get_active_window(),
        "current_url": "" # Browser extension needed for URL
    }

    try:
        headers = {'Content-Type': 'application/json', 'X-API-KEY': API_KEY}
        response = requests.post(SERVER_URL, json=payload, headers=headers)
        if response.status_code == 200:
            print(f"Heartbeat sent. Server: {response.json().get('message')}")
        else:
            print(f"Failed to send heartbeat: {response.status_code}")
    except Exception as e:
        print(f"Error sending heartbeat: {e}")

def main():
    print(f"Starting CLMAS Agent on {get_computer_name()}...")
    print(f"Target Server: {SERVER_URL}")
    
    while True:
        send_heartbeat()
        time.sleep(CHECK_INTERVAL)

if __name__ == "__main__":
    main()
