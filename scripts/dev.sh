#!/bin/bash
set -euo pipefail
cd "$(dirname "$0")/.."
exec python3 scripts/dev.py "${1:-status}"
