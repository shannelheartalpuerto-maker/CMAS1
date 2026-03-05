# CLMAS Client Agent

This lightweight Python script runs on lab computers to report status to the central monitoring server.

## Installation

1.  **Install Python**: Ensure Python 3.x is installed on the lab computer.
2.  **Install Dependencies**:
    ```bash
    pip install requests psutil
    ```
3.  **Configure**:
    Open `client_agent.py` and update the `SERVER_URL` variable to point to your CLMAS server.
    ```python
    SERVER_URL = "http://YOUR_SERVER_IP/api/monitor_heartbeat.php"
    ```

## Usage

Run the agent in the background:

```bash
python client_agent.py
```

## Features

*   **Identity Detection**: Captures the OS username.
*   **Activity Monitoring**: Detects the currently active window title.
*   **Heartbeat**: Sends status updates every 5 seconds.
