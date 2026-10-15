#!/bin/bash
cd "$(dirname "$0")"
./scripts/dev.sh start
result=$?
if [ "$result" -eq 0 ]; then open http://127.0.0.1:8085/; fi

echo "Pulsa Enter para cerrar esta ventana."
read -r
exit "$result"
