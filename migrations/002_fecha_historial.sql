-- New histories always receive their registration timestamp when it is omitted.
ALTER TABLE medic.historial ALTER COLUMN fecha SET DEFAULT CURRENT_TIMESTAMP;
