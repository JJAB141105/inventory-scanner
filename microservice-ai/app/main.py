from __future__ import annotations

import io
import logging
import os
import time
from contextlib import asynccontextmanager
from typing import AsyncGenerator

import numpy as np
from fastapi import Depends, FastAPI, File, HTTPException, UploadFile
from fastapi.security import APIKeyHeader
from PIL import Image
from ultralytics import YOLO

logger = logging.getLogger("ai_engine")

MODEL_PATH = "/app/models/best.pt"
FALLBACK_MODEL = "yolov11n.pt"
ALLOWED_CONTENT_TYPES: frozenset[str] = frozenset({
    "image/jpeg",
    "image/png",
    "image/webp",
    "image/bmp",
    "image/tiff",
})
MAX_FILE_SIZE_MB = 10
MAX_FILE_SIZE_BYTES = MAX_FILE_SIZE_MB * 1024 * 1024


@asynccontextmanager
async def lifespan(app: FastAPI) -> AsyncGenerator[None, None]:
    model = _load_model()
    app.state.model = model
    logger.info("Modelo YOLO cargado exitosamente y listo para inferencia.")
    yield
    logger.info("Apagando motor de inferencia...")


def _load_model() -> YOLO:
    if os.path.exists(MODEL_PATH):
        logger.info("Cargando modelo custom: %s", MODEL_PATH)
        return YOLO(MODEL_PATH)
    logger.warning(
        "Modelo custom no encontrado en %s. Descargando modelo fallback %s...",
        MODEL_PATH,
        FALLBACK_MODEL,
    )
    return YOLO(FALLBACK_MODEL)


app = FastAPI(
    title="Motor de Vision Artificial - Escaner de Inventario",
    description="Microservicio de inferencia con YOLOv11 para reconocimiento de piezas.",
    version="1.0.0",
    lifespan=lifespan,
)

_token_header = APIKeyHeader(name="X-Internal-Token", auto_error=False)


def _get_settings() -> dict[str, str | None]:
    return {"internal_api_token": os.getenv("INTERNAL_API_TOKEN", "scanner-dev-token-2026")}


async def _verify_token(
    token: str | None = Depends(_token_header),
    settings: dict[str, str | None] = Depends(_get_settings),
) -> str:
    expected = settings["internal_api_token"]
    if not token or token != expected:
        raise HTTPException(status_code=403, detail="Token de autenticacion invalido.")
    return token


@app.exception_handler(413)
async def _file_too_large_handler(request, exc):
    return {
        "status": "error",
        "error": f"Archivo excede el limite de {MAX_FILE_SIZE_MB}MB.",
    }


@app.post(
    "/api/v1/scan",
    dependencies=[Depends(_verify_token)],
    tags=["Inferencia"],
    summary="Escanear imagen para reconocimiento de pieza",
    responses={
        200: {"description": "Prediccion exitosa"},
        400: {"description": "Archivo invalido o no es imagen"},
        403: {"description": "Token de autenticacion invalido"},
        422: {"description": "No se detecto ningun objeto en la imagen"},
    },
)
async def scan_image(
    file: UploadFile = File(..., description="Imagen de la pieza a escanear"),
) -> dict:
    content_type = file.content_type or ""
    if content_type not in ALLOWED_CONTENT_TYPES:
        raise HTTPException(
            status_code=400,
            detail=f"Tipo de archivo no soportado: '{content_type}'. "
            f"Formatos validos: {', '.join(sorted(ALLOWED_CONTENT_TYPES))}.",
        )

    image_bytes = await file.read()

    if len(image_bytes) == 0:
        raise HTTPException(status_code=400, detail="El archivo esta vacio.")

    if len(image_bytes) > MAX_FILE_SIZE_BYTES:
        raise HTTPException(
            status_code=413,
            detail=f"El archivo supera el limite de {MAX_FILE_SIZE_MB}MB.",
        )

    try:
        image = Image.open(io.BytesIO(image_bytes)).convert("RGB")
    except Exception as exc:
        raise HTTPException(
            status_code=400,
            detail="No se pudo leer la imagen. Asegurate de que el archivo no este daniado.",
        ) from exc

    model: YOLO = app.state.model

    start_time = time.perf_counter()
    results = model.predict(source=np.array(image), verbose=False)
    elapsed = round(time.perf_counter() - start_time, 2)

    if not results or len(results[0].boxes) == 0:
        raise HTTPException(
            status_code=422,
            detail="No se detecto ningun objeto en la imagen.",
        )

    top_result = results[0]
    boxes = top_result.boxes

    best_index = int(boxes.conf.argmax())
    class_id = int(boxes.cls[best_index])
    confidence = round(float(boxes.conf[best_index]), 2)
    bbox = boxes.xyxy[best_index].tolist()
    bbox = [round(v, 1) for v in bbox]

    class_name = top_result.names.get(class_id, str(class_id))

    logger.info(
        "Scan completado: clase='%s', confianza=%.2f, tiempo=%.2fs",
        class_name,
        confidence,
        elapsed,
    )

    return {
        "status": "success",
        "data": {
            "codigo_ia": class_name,
            "confianza": confidence,
            "bounding_box": bbox,
        },
    }


@app.get("/", tags=["Salud"])
def health_check() -> dict[str, str]:
    return {
        "status": "online",
        "message": "Motor de IA listo para procesar imagenes.",
    }
