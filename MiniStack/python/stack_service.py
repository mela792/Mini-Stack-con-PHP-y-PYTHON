#!/usr/bin/env python3
"""Small stack service used by PHP through JSON over stdin/stdout."""

from __future__ import annotations

import json
import sys
from datetime import datetime
from typing import Any


def normalize_items(raw_items: Any) -> list[str]:
    if not isinstance(raw_items, list):
        return []

    return [str(item).strip() for item in raw_items if str(item).strip()]


def handle_stack(payload: dict[str, Any]) -> dict[str, Any]:
    items = normalize_items(payload.get("items", []))
    action = str(payload.get("action", "peek"))
    value = str(payload.get("value", "")).strip()

    message = ""

    if action == "push":
        if not value:
            return {
                "ok": False,
                "error": "Para apilar necesitas escribir un valor.",
            }
        items.append(value)
        message = f"Python apilo: {value}"
    elif action == "pop":
        if items:
            removed = items.pop()
            message = f"Python desapilo: {removed}"
        else:
            message = "La pila estaba vacia, no se pudo desapilar."
    elif action == "clear":
        items.clear()
        message = "Python vacio la pila."
    elif action == "peek":
        message = f"Elemento superior: {items[-1]}" if items else "La pila esta vacia."
    else:
        return {
            "ok": False,
            "error": f"Accion no reconocida: {action}",
        }

    return {
        "ok": True,
        "items": items,
        "top": items[-1] if items else None,
        "size": len(items),
        "message": message,
        "processed_at": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
        "language": "Python",
    }


def main() -> int:
    try:
        payload = json.load(sys.stdin)
        if not isinstance(payload, dict):
            raise ValueError("La entrada debe ser un objeto JSON.")

        print(json.dumps(handle_stack(payload), ensure_ascii=True))
        return 0
    except Exception as exc:  # Keep the PHP side simple for a mini project.
        print(str(exc), file=sys.stderr)
        return 1


if __name__ == "__main__":
    raise SystemExit(main())
