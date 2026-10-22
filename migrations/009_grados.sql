-- Catálogo de grados con un solo estilo (mayúsculas y abreviaturas), sin repetidos.
UPDATE public.grado SET descripcion = CASE descripcion
    WHEN 'Sgto. 1ro. Dr.' THEN 'SGTO. 1o. DR.'
    WHEN 'Sgto. 2do. Dr.' THEN 'SGTO. 2o. DR.'
    WHEN 'Tte. Adm. Dra.' THEN 'TTE. ADM. DRA.'
    WHEN 'Sbtte. Adm. Dr.' THEN 'SBTTE. ADM. DR.'
    WHEN 'Sbtte. Adm. Lic.' THEN 'SBTTE. ADM. LIC.'
    WHEN 'Sbtte. Adm. Dra.' THEN 'SBTTE. ADM. DRA.'
    WHEN 'Sof. 2do Adm. Lic.' THEN 'SOF. 2o. ADM. LIC.'
    WHEN 'Pol. Adm. Aux.' THEN 'POL. ADM. AUX.'
    WHEN 'Dr.' THEN 'DR.'
    ELSE descripcion END,
    updated_at = now()
WHERE descripcion IN ('Sgto. 1ro. Dr.','Sgto. 2do. Dr.','Tte. Adm. Dra.','Sbtte. Adm. Dr.','Sbtte. Adm. Lic.','Sbtte. Adm. Dra.','Sof. 2do Adm. Lic.','Pol. Adm. Aux.','Dr.');
DELETE FROM public.grado a USING public.grado b
    WHERE a.id > b.id AND upper(btrim(a.descripcion)) = upper(btrim(b.descripcion));
-- Los registros de personal que ya usaban el texto anterior pasan al nuevo.
UPDATE public.personal SET grado = CASE grado
    WHEN 'Sgto. 1ro. Dr.' THEN 'SGTO. 1o. DR.'
    WHEN 'Sgto. 2do. Dr.' THEN 'SGTO. 2o. DR.'
    WHEN 'Tte. Adm. Dra.' THEN 'TTE. ADM. DRA.'
    WHEN 'Sbtte. Adm. Dr.' THEN 'SBTTE. ADM. DR.'
    WHEN 'Sbtte. Adm. Lic.' THEN 'SBTTE. ADM. LIC.'
    WHEN 'Sbtte. Adm. Dra.' THEN 'SBTTE. ADM. DRA.'
    WHEN 'Sof. 2do Adm. Lic.' THEN 'SOF. 2o. ADM. LIC.'
    WHEN 'Pol. Adm. Aux.' THEN 'POL. ADM. AUX.'
    WHEN 'Dr.' THEN 'DR.'
    ELSE grado END
WHERE grado IN ('Sgto. 1ro. Dr.','Sgto. 2do. Dr.','Tte. Adm. Dra.','Sbtte. Adm. Dr.','Sbtte. Adm. Lic.','Sbtte. Adm. Dra.','Sof. 2do Adm. Lic.','Pol. Adm. Aux.','Dr.');
