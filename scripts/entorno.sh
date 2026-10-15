# Ejecutar con: source scripts/entorno.sh
CLINICO_ROOT="$(cd "$(dirname "${BASH_SOURCE[0]:-${(%):-%x}}")/.." && pwd)"
export PATH="$CLINICO_ROOT/scripts:/opt/homebrew/opt/php@8.3/bin:/opt/homebrew/opt/postgresql@18/bin:$PATH"
