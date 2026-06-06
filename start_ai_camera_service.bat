@echo off
cd /d "%~dp0ai"
echo Starting EduSafeAI Classroom Climate Service on http://127.0.0.1:8000
python -m uvicorn classroom_climate_service:app --host 0.0.0.0 --port 8000
