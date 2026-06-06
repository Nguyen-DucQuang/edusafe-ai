from __future__ import annotations

from dataclasses import dataclass
from time import monotonic, sleep
from typing import Any
from urllib.error import URLError
from urllib.request import Request, urlopen

import cv2
import numpy as np
from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from fastapi.responses import StreamingResponse
from ultralytics import YOLO


app = FastAPI(title="EduSafeAI Classroom Climate Service")
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=False,
    allow_methods=["GET"],
    allow_headers=["*"],
)

latest_scores_by_source: dict[str, dict[str, Any]] = {}


@dataclass
class ClimateScores:
    people_count: int
    group_count: int
    isolated_count: int
    loneliness_level: str
    loneliness_assessment: str
    participation_score: int
    attention_score: int
    isolation_signal: str
    conflict_signal: str
    harmony_score: int
    engagement_score: int
    gesture_summary: dict[str, int]


model = YOLO("yolov8n-pose.pt")


def _level(value: int) -> str:
    if value >= 70:
        return "Cao"
    if value >= 40:
        return "Trung bình"
    return "Thấp"


def _angle(a: np.ndarray, b: np.ndarray, c: np.ndarray) -> float:
    ba = a - b
    bc = c - b
    cosine = np.dot(ba, bc) / (np.linalg.norm(ba) * np.linalg.norm(bc) + 1e-6)
    return float(np.degrees(np.arccos(np.clip(cosine, -1.0, 1.0))))


def _detect_gestures(keypoints: np.ndarray) -> dict[str, int]:
    summary = {
        "raised_hand": 0,
        "head_down": 0,
        "desk_down": 0,
        "isolated_pose": 0,
        "pointing_or_push": 0,
    }

    for person in keypoints:
        if person.shape[0] < 17:
            continue

        nose = person[0][:2]
        left_shoulder = person[5][:2]
        right_shoulder = person[6][:2]
        left_elbow = person[7][:2]
        right_elbow = person[8][:2]
        left_wrist = person[9][:2]
        right_wrist = person[10][:2]
        shoulders_y = (left_shoulder[1] + right_shoulder[1]) / 2

        if left_wrist[1] < shoulders_y or right_wrist[1] < shoulders_y:
            summary["raised_hand"] += 1

        if nose[1] > shoulders_y - 8:
            summary["head_down"] += 1

        if nose[1] > shoulders_y + 28:
            summary["desk_down"] += 1

        left_arm = _angle(left_shoulder, left_elbow, left_wrist)
        right_arm = _angle(right_shoulder, right_elbow, right_wrist)
        if left_arm > 150 or right_arm > 150:
            summary["pointing_or_push"] += 1

    return summary


def _person_centers(keypoints: np.ndarray) -> list[tuple[float, float]]:
    centers: list[tuple[float, float]] = []
    for person in keypoints:
        valid = person[np.any(person > 0, axis=1)]
        if valid.size == 0:
            continue
        center = valid.mean(axis=0)
        centers.append((float(center[0]), float(center[1])))
    return centers


def _social_layout(keypoints: np.ndarray, frame_shape: tuple[int, ...]) -> tuple[int, int]:
    centers = _person_centers(keypoints)
    total = len(centers)
    if total == 0:
        return 0, 0
    if total == 1:
        return 0, 1

    height, width = frame_shape[:2]
    near_threshold = max(85.0, min(width, height) * 0.18)
    visited = [False] * total
    group_count = 0
    isolated_count = 0

    for start in range(total):
        if visited[start]:
            continue

        stack = [start]
        visited[start] = True
        component_size = 0

        while stack:
            current = stack.pop()
            component_size += 1
            cx, cy = centers[current]

            for other in range(total):
                if visited[other]:
                    continue
                ox, oy = centers[other]
                distance = float(np.hypot(cx - ox, cy - oy))
                if distance <= near_threshold:
                    visited[other] = True
                    stack.append(other)

        if component_size >= 2:
            group_count += 1
        else:
            isolated_count += 1

    return group_count, isolated_count


def _loneliness_assessment(people_count: int, group_count: int, isolated_count: int) -> tuple[str, str]:
    if people_count == 0:
        return "Chưa đủ dữ liệu", "AI chưa nhận diện được người trong khung hình để đánh giá trạng thái cô lập."

    isolated_ratio = isolated_count / max(people_count, 1)
    if isolated_count == 0:
        return "Thấp", "Các học sinh đang ngồi gần nhau theo cụm, chưa thấy tín hiệu cô lập rõ."
    if isolated_ratio >= 0.5 or (isolated_count >= 3 and group_count <= 1):
        return "Cao", "AI phát hiện tỷ lệ học sinh ngồi riêng khá cao; nên quan sát thêm để xem có dấu hiệu cô đơn hoặc bị tách khỏi nhóm không."
    if isolated_ratio >= 0.25 or isolated_count >= 2:
        return "Trung bình", "Có một vài học sinh ngồi tách khỏi nhóm; nên theo dõi thêm trong tiết học và giờ giải lao."
    return "Thấp", "Chỉ có ít tín hiệu ngồi riêng, chưa đủ để kết luận học sinh đang cô đơn."


def _score_keypoints(keypoints: np.ndarray, frame_shape: tuple[int, ...]) -> ClimateScores:
    people_count = int(len(keypoints))
    gestures = _detect_gestures(keypoints)
    group_count, isolated_count = _social_layout(keypoints, frame_shape)
    loneliness_level, loneliness_assessment = _loneliness_assessment(people_count, group_count, isolated_count)

    if people_count == 0:
        return ClimateScores(
            0,
            0,
            0,
            loneliness_level,
            loneliness_assessment,
            0,
            0,
            "Thấp",
            "Thấp",
            0,
            0,
            gestures,
        )

    raised = gestures["raised_hand"]
    inattentive = gestures["head_down"] + gestures["desk_down"]
    conflict = gestures["pointing_or_push"]

    participation = min(100, round((raised / people_count) * 100))
    attention = max(0, 100 - round((inattentive / people_count) * 70))
    conflict_score = min(100, round((conflict / people_count) * 100))
    harmony = max(0, 100 - conflict_score)
    engagement = round((participation * 0.45) + (attention * 0.35) + (harmony * 0.20))
    isolation_score = min(100, round((isolated_count / people_count) * 100))

    return ClimateScores(
        people_count=people_count,
        group_count=group_count,
        isolated_count=isolated_count,
        loneliness_level=loneliness_level,
        loneliness_assessment=loneliness_assessment,
        participation_score=participation,
        attention_score=attention,
        isolation_signal=_level(isolation_score),
        conflict_signal=_level(conflict_score),
        harmony_score=harmony,
        engagement_score=engagement,
        gesture_summary=gestures,
    )


def score_frame(frame: np.ndarray) -> ClimateScores:
    results = model(frame, verbose=False)
    keypoints = results[0].keypoints.xy.cpu().numpy() if results and results[0].keypoints is not None else np.empty((0, 17, 2))
    return _score_keypoints(keypoints, frame.shape)


def _open_capture(source: str | None = None, camera_index: int = 0) -> cv2.VideoCapture:
    if source:
        cleaned = source.strip()
        if cleaned.isdigit():
            capture = cv2.VideoCapture(int(cleaned))
        else:
            capture = cv2.VideoCapture(cleaned)
    else:
        capture = cv2.VideoCapture(camera_index)

    capture.set(cv2.CAP_PROP_BUFFERSIZE, 1)
    capture.set(cv2.CAP_PROP_OPEN_TIMEOUT_MSEC, 2500)
    capture.set(cv2.CAP_PROP_READ_TIMEOUT_MSEC, 2500)
    return capture


def _candidate_sources(source: str) -> list[str]:
    cleaned = source.strip()
    candidates = [cleaned]
    if cleaned.startswith("http://") or cleaned.startswith("https://"):
        base = cleaned.rstrip("/")
        for suffix in ("/video", "/mjpegfeed"):
            if base.endswith(suffix):
                base = base[: -len(suffix)]
                break
        if not base.endswith("/video"):
            candidates.append(base + "/video")
        if not base.endswith("/mjpegfeed"):
            candidates.append(base + "/mjpegfeed")
    return list(dict.fromkeys(candidates))


def _http_probe(source: str, timeout: float = 2.0) -> tuple[bool, str]:
    if not source.startswith(("http://", "https://")):
        return True, "Không cần HTTP probe cho webcam local/RTSP."

    request = Request(source, headers={"User-Agent": "EduSafeAI-Camera-Test"})
    try:
        with urlopen(request, timeout=timeout) as response:
            return response.status < 500, f"HTTP {response.status}"
    except URLError as exc:
        return False, str(exc.reason)
    except TimeoutError:
        return False, "Timeout khi kết nối tới camera"
    except Exception as exc:
        return False, f"{type(exc).__name__}: {exc}"


def _read_first_frame(source: str) -> tuple[bool, np.ndarray | None, str]:
    for candidate in _candidate_sources(source):
        reachable, _ = _http_probe(candidate)
        if not reachable:
            continue

        camera = _open_capture(source=candidate)
        try:
            for _ in range(12):
                ok, frame = camera.read()
                if ok and frame is not None:
                    return True, frame, candidate
                sleep(0.08)
        finally:
            camera.release()
    return False, None, source


def _connect_capture(source: str | None, camera_index: int = 0) -> tuple[cv2.VideoCapture, str]:
    if source:
        for candidate in _candidate_sources(source):
            camera = _open_capture(candidate, camera_index)
            for _ in range(8):
                ok, _ = camera.read()
                if ok:
                    return camera, candidate
                sleep(0.06)
            camera.release()

    fallback = source or str(camera_index)
    return _open_capture(source, camera_index), fallback


def _status_frame(message: str, source: str) -> np.ndarray:
    frame = np.zeros((480, 854, 3), dtype=np.uint8)
    frame[:] = (15, 23, 42)
    cv2.putText(frame, "EduSafeAI Camera Stream", (38, 86), cv2.FONT_HERSHEY_SIMPLEX, 1.0, (255, 255, 255), 2)
    cv2.putText(frame, message, (38, 150), cv2.FONT_HERSHEY_SIMPLEX, 0.72, (203, 213, 225), 2)
    cv2.putText(frame, f"Source: {source}", (38, 208), cv2.FONT_HERSHEY_SIMPLEX, 0.62, (125, 211, 252), 2)
    cv2.putText(frame, "Đang giữ kết nối và tự động kết nối lại...", (38, 268), cv2.FONT_HERSHEY_SIMPLEX, 0.68, (94, 234, 212), 2)
    return frame


def _yield_jpeg(frame: np.ndarray):
    ok, buffer = cv2.imencode(".jpg", frame)
    if ok:
        return b"--frame\r\nContent-Type: image/jpeg\r\n\r\n" + buffer.tobytes() + b"\r\n"
    return b""


def _analyze_frame(frame: np.ndarray) -> tuple[ClimateScores, np.ndarray]:
    results = model(frame, verbose=False)
    keypoints = results[0].keypoints.xy.cpu().numpy() if results and results[0].keypoints is not None else np.empty((0, 17, 2))
    scores = _score_keypoints(keypoints, frame.shape)

    annotated = results[0].plot() if results else frame
    overlay = (
        f"People: {scores.people_count} | Groups: {scores.group_count} | "
        f"Isolated: {scores.isolated_count} | Loneliness: {scores.loneliness_level}"
    )
    cv2.rectangle(annotated, (12, 12), (1040, 58), (15, 23, 42), -1)
    cv2.putText(annotated, overlay, (24, 43), cv2.FONT_HERSHEY_SIMPLEX, 0.8, (255, 255, 255), 2)
    return scores, annotated


def _stream_frames(source: str | None = None, camera_index: int = 0):
    camera, connected_source = _connect_capture(source, camera_index)
    failed_reads = 0
    last_analysis_at = 0.0
    last_annotated = _status_frame("Đang khởi động camera...", connected_source)

    try:
        while True:
            ok, frame = camera.read()
            if not ok or frame is None:
                failed_reads += 1

                if failed_reads >= 8:
                    camera.release()
                    yield _yield_jpeg(_status_frame("Tạm mất khung hình từ camera.", connected_source))
                    sleep(1)
                    camera, connected_source = _connect_capture(source, camera_index)
                    failed_reads = 0
                else:
                    sleep(0.08)
                continue

            failed_reads = 0
            now = monotonic()

            if now - last_analysis_at >= 1.0:
                try:
                    scores, last_annotated = _analyze_frame(frame)
                    latest_scores_by_source[source or str(camera_index)] = scores.__dict__
                    latest_scores_by_source[connected_source] = scores.__dict__
                    last_analysis_at = now
                except Exception as exc:
                    last_annotated = _status_frame(f"Lỗi phân tích frame: {type(exc).__name__}", connected_source)
                    sleep(0.2)

            payload = _yield_jpeg(last_annotated)
            if payload:
                yield payload

            sleep(0.12)
    finally:
        camera.release()


@app.get("/health")
def health() -> dict[str, str]:
    return {"status": "ok"}


@app.get("/classroom-climate/demo")
def demo() -> dict[str, Any]:
    return {
        "class_name": "Lớp 10A",
        "period_label": "Tiết 3",
        "privacy": {
            "face_recognition": False,
            "identity_storage": False,
            "temporary_person_ids_only": True,
        },
        "scores": {
            "participation_score": 78,
            "attention_score": 64,
            "isolation_signal": "Trung bình",
            "conflict_signal": "Thấp",
            "harmony_score": 72,
            "engagement_score": 81,
        },
    }


@app.get("/classroom-climate/webcam")
def webcam_snapshot(camera_index: int = 0) -> dict[str, Any]:
    camera = _open_capture(camera_index=camera_index)
    ok, frame = camera.read()
    camera.release()

    if not ok:
        return {"error": "Không đọc được khung hình từ camera"}

    scores = score_frame(frame)
    return {
        "class_name": "Camera local",
        "period_label": "Live snapshot",
        "privacy": {
            "face_recognition": False,
            "identity_storage": False,
            "temporary_person_ids_only": True,
        },
        "scores": scores.__dict__,
    }


@app.get("/classroom-climate/source-snapshot")
def source_snapshot(source: str, class_name: str = "DroidCam", period_label: str = "Live snapshot") -> dict[str, Any]:
    ok, frame, connected_source = _read_first_frame(source)

    if not ok or frame is None:
        return {
            "error": "Không đọc được khung hình từ nguồn camera",
            "source_hint": "Thử URL DroidCam dạng http://PHONE_IP:4747/video, http://PHONE_IP:4747/mjpegfeed hoặc IP camera RTSP/HTTP.",
        }

    scores = score_frame(frame)
    return {
        "class_name": class_name,
        "period_label": period_label,
        "camera_source": connected_source,
        "privacy": {
            "face_recognition": False,
            "identity_storage": False,
            "temporary_person_ids_only": True,
        },
        "scores": scores.__dict__,
    }


@app.get("/classroom-climate/camera-test")
def camera_test(source: str) -> dict[str, Any]:
    probes = []
    for candidate in _candidate_sources(source):
        reachable, message = _http_probe(candidate)
        probes.append({"source": candidate, "reachable": reachable, "message": message})

    ok, frame, connected_source = _read_first_frame(source)
    if not ok or frame is None:
        return {
            "connected": False,
            "message": "Không đọc được camera. Máy tính chưa truy cập được URL DroidCam hoặc OpenCV chưa đọc được frame.",
            "tried_sources": _candidate_sources(source),
            "probes": probes,
            "fix_hints": [
                "Mở DroidCam trên điện thoại và kiểm tra IP/port đang hiển thị, thường là http://PHONE_IP:4747/video.",
                "Đảm bảo điện thoại và máy tính đang cùng một Wi-Fi, không bật VPN/guest network/client isolation.",
                "Thử mở URL DroidCam bằng Chrome trên máy tính; nếu Chrome cũng không mở được thì vấn đề là mạng/IP, không phải EduSafe AI.",
                "Nếu dùng DroidCam PC Client/webcam ảo, nhập nguồn 0 hoặc 1 thay vì IP URL.",
            ],
        }

    height, width = frame.shape[:2]
    return {
        "connected": True,
        "connected_source": connected_source,
        "frame_width": int(width),
        "frame_height": int(height),
        "message": "Đã đọc được khung hình từ camera.",
    }


@app.get("/classroom-climate/latest")
def latest(source: str | None = None, camera_index: int = 0) -> dict[str, Any]:
    key = source or str(camera_index)
    scores = latest_scores_by_source.get(key)

    if not scores and source:
        for candidate in _candidate_sources(source):
            scores = latest_scores_by_source.get(candidate)
            if scores:
                break

    if not scores:
        return {
            "ready": False,
            "message": "Chưa có dữ liệu phân tích. Hãy bấm Bắt đầu camera và đợi vài giây.",
        }

    return {
        "ready": True,
        "scores": scores,
    }


@app.get("/classroom-climate/stream")
def stream(source: str | None = None, camera_index: int = 0):
    return StreamingResponse(
        _stream_frames(source=source, camera_index=camera_index),
        media_type="multipart/x-mixed-replace; boundary=frame",
    )
