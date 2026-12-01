-- Tambah kolom KML & GeoJSON untuk pemetaan batas bidang Data Tanah (KIB A)
ALTER TABLE `data_tanah`
    ADD COLUMN `kml_file` VARCHAR(255) NULL DEFAULT NULL AFTER `url_kordinat`,
    ADD COLUMN `polygon_geojson` LONGTEXT NULL DEFAULT NULL AFTER `kml_file`;
