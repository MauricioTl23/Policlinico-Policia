#!/bin/bash
cd "$(dirname "$0")"
./scripts/dev.sh backup
result=$?

echo "Pulsa Enter para cerrar esta ventana."
read -r
exit "$result"
