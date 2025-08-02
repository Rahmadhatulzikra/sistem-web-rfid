CREATE TABLE data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    shift ENUM('Shift 1', 'Shift 2', 'Shift 3') NOT NULL,
    tanggal DATE NOT NULL,
    waktu TIME NOT NULL,
    keterangan VARCHAR(255),
    status VARCHAR(50)
);