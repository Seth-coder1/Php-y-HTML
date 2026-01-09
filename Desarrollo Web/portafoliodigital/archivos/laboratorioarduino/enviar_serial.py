#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Puente web → Arduino por puerto serie.
Uso:
  python enviar_serial.py --port COM3 --baud 9600 --value 5342
  python enviar_serial.py --port /dev/ttyACM0 --baud 9600 --value 5342
"""

import argparse
import sys
import time

try:
    import serial  # pyserial
except Exception as e:
    print("ERROR: pyserial no está instalado. Instala con: pip install pyserial", file=sys.stderr)
    sys.exit(2)

def main():
    parser = argparse.ArgumentParser()
    parser.add_argument("--port", required=True, help="Puerto serie, p.ej. COM3 o /dev/ttyACM0")
    parser.add_argument("--baud", type=int, default=9600)
    parser.add_argument("--value", required=True, help="Número entero no negativo")
    args = parser.parse_args()

    # Validación básica
    if not args.value.isdigit():
        print("ERROR: value debe ser entero no negativo", file=sys.stderr)
        sys.exit(3)

    payload = args.value.strip() + "\n"

    try:
        # timeout pequeño para robustez
        with serial.Serial(args.port, args.baud, timeout=2, write_timeout=2) as ser:
            # Algunos boards reinician al abrir el puerto
            time.sleep(0.2)
            ser.write(payload.encode("ascii"))
            ser.flush()
            # Pequeña espera para que el micro lea
            time.sleep(0.1)
        sys.exit(0)
    except Exception as e:
        print(f"ERROR de serie: {e}", file=sys.stderr)
        sys.exit(1)

if __name__ == "__main__":
    main()
