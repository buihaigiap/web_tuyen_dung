-- =========================================
-- DB: He thong tuyen dung (core)
-- Tac gia: Thu Ha
-- Mo ta: Schema co ban website tuyen dung
-- =========================================

-- Bang vai tro
CREATE TABLE vai_tros (
    vai_tro_id INT NOT NULL PRIMARY KEY,
    ten_vai_tro VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL UNIQUE,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tai khoan
CREATE TABLE tai_khoans (
    tai_khoan_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ten_dn VARCHAR(100) CHARACTER SET utf8mb4 NOT NULL,
    mat_khau_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    dien_thoai VARCHAR(50) CHARACTER SET utf8mb4 NULL,
    vai_tro_id INT NOT NULL,
    kich_hoat BOOLEAN NOT NULL DEFAULT TRUE,
    dang_nhap_cuoi_luc DATETIME NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    xoa_luc DATETIME NULL,
    UNIQUE (ten_dn),
    UNIQUE (email),
    CONSTRAINT FK_tai_khoans_vai_tros 
        FOREIGN KEY (vai_tro_id) REFERENCES vai_tros(vai_tro_id)
);


-- Admin
CREATE TABLE admins (
    admin_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    tai_khoan_id BIGINT NOT NULL UNIQUE,
    ho_ten VARCHAR(150) CHARACTER SET utf8mb4 NULL,
    ghi_chu VARCHAR(500) CHARACTER SET utf8mb4 NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT FK_admins_tai_khoans FOREIGN KEY (tai_khoan_id)
        REFERENCES tai_khoans(tai_khoan_id) ON DELETE CASCADE
);

-- Cong ty
CREATE TABLE cong_tys (
    cong_ty_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ten_cong_ty VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    slug VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    ma_so_thue VARCHAR(50) CHARACTER SET utf8mb4 NULL,
    website VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    nganh_nghe VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    quy_mo VARCHAR(100) CHARACTER SET utf8mb4 NULL,
    logo_url VARCHAR(500) CHARACTER SET utf8mb4 NULL,
    bia_url VARCHAR(500) CHARACTER SET utf8mb4 NULL,
    gioi_thieu TEXT CHARACTER SET utf8mb4 NULL,
    dia_chi_tru_so VARCHAR(500) CHARACTER SET utf8mb4 NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    xoa_luc DATETIME NULL,
    UNIQUE (ten_cong_ty)
);

-- Nha tuyen dung
CREATE TABLE nha_tuyen_dungs (
    nha_td_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    tai_khoan_id BIGINT NOT NULL UNIQUE,
    cong_ty_id BIGINT NULL,
    ho_ten VARCHAR(150) CHARACTER SET utf8mb4 NULL,
    chuc_danh VARCHAR(150) CHARACTER SET utf8mb4 NULL,
    email_cong_viec VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT FK_nha_td_tai_khoans FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoans(tai_khoan_id) ON DELETE CASCADE,
    CONSTRAINT FK_nha_td_cong_tys FOREIGN KEY (cong_ty_id) REFERENCES cong_tys(cong_ty_id) ON DELETE SET NULL
);

-- Ung vien
CREATE TABLE ung_viens (
    ung_vien_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    tai_khoan_id BIGINT NOT NULL UNIQUE,
    ho_ten VARCHAR(150) CHARACTER SET utf8mb4 NULL,
    ngay_sinh DATE NULL,
    gioi_tinh VARCHAR(20) CHARACTER SET utf8mb4 NULL,
    noi_o VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    tieu_de_cv VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    gioi_thieu TEXT CHARACTER SET utf8mb4 NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT FK_ung_viens_tai_khoans FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoans(tai_khoan_id) ON DELETE CASCADE
);

-- Nhom nganh
CREATE TABLE nhom_nganhs (
    nhom_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ten_nhom VARCHAR(200) CHARACTER SET utf8mb4 NOT NULL UNIQUE,
    slug VARCHAR(255) CHARACTER SET utf8mb4 NULL UNIQUE
);

-- Tin tuyen dung
CREATE TABLE tin_td (
    tin_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    cong_ty_id BIGINT NOT NULL,
    nha_td_id BIGINT NOT NULL,
    tieu_de VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    slug VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    mo_ta TEXT CHARACTER SET utf8mb4 NULL,
    yeu_cau TEXT CHARACTER SET utf8mb4 NULL,
    noi_lam_viec VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    hinh_thuc_lv INT NULL,
    che_do_lv INT NULL,
    luong_min DECIMAL(18,2) NULL,
    luong_max DECIMAL(18,2) NULL,
    tien_te VARCHAR(10) CHARACTER SET utf8mb4 NULL,
    cap_do_kn INT NULL,
    so_luong INT NOT NULL DEFAULT 1,
    trang_thai_tin INT NOT NULL DEFAULT 0,
    dang_luc DATETIME NULL,
    het_han_luc DATETIME NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    xoa_luc DATETIME NULL,
    CONSTRAINT FK_tin_td_cong_tys FOREIGN KEY (cong_ty_id) REFERENCES cong_tys(cong_ty_id) ON DELETE CASCADE,
    CONSTRAINT FK_tin_td_nha_td FOREIGN KEY (nha_td_id) REFERENCES nha_tuyen_dungs(nha_td_id) ON DELETE CASCADE,
    CHECK ((luong_min IS NULL OR luong_max IS NULL) OR (luong_min <= luong_max)),
    CHECK ((dang_luc IS NULL OR het_han_luc IS NULL) OR (dang_luc <= het_han_luc))
);

CREATE INDEX IX_tin_td_trang_thai_dang_luc ON tin_td(trang_thai_tin, dang_luc);
CREATE INDEX IX_tin_td_cong_ty ON tin_td(cong_ty_id);
CREATE INDEX IX_tin_td_nha_td ON tin_td(nha_td_id);

-- Lien ket tin - nhom
CREATE TABLE tin_nhom (
    tin_id BIGINT NOT NULL,
    nhom_id BIGINT NOT NULL,
    PRIMARY KEY (tin_id, nhom_id),
    CONSTRAINT FK_tin_nhom_tin FOREIGN KEY (tin_id) REFERENCES tin_td(tin_id) ON DELETE CASCADE,
    CONSTRAINT FK_tin_nhom_nhom FOREIGN KEY (nhom_id) REFERENCES nhom_nganhs(nhom_id) ON DELETE CASCADE
);

-- Ky nang tu dien
CREATE TABLE kn_tu_dien (
    kn_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ten_kn VARCHAR(200) CHARACTER SET utf8mb4 NOT NULL UNIQUE,
    slug VARCHAR(255) CHARACTER SET utf8mb4 NULL
);

-- CV
CREATE TABLE cvs (
    cv_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ung_vien_id BIGINT NOT NULL,
    tieu_de VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    tep_url VARCHAR(500) CHARACTER SET utf8mb4 NULL,
    noi_dung_json TEXT CHARACTER SET utf8mb4 NULL,
    mac_dinh BOOLEAN NOT NULL DEFAULT FALSE,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT FK_cvs_ung_viens FOREIGN KEY (ung_vien_id) REFERENCES ung_viens(ung_vien_id) ON DELETE CASCADE
);

CREATE INDEX IX_cvs_ung_vien ON cvs(ung_vien_id);

-- Ky nang ung vien
CREATE TABLE ung_vien_kn (
    ung_vien_id BIGINT NOT NULL,
    kn_id BIGINT NOT NULL,
    muc_do INT NULL,
    PRIMARY KEY (ung_vien_id, kn_id),
    CONSTRAINT FK_ung_vien_kn_ung FOREIGN KEY (ung_vien_id) REFERENCES ung_viens(ung_vien_id) ON DELETE CASCADE,
    CONSTRAINT FK_ung_vien_kn_kn FOREIGN KEY (kn_id) REFERENCES kn_tu_dien(kn_id) ON DELETE CASCADE
);

-- Ky nang yeu cau trong tin
CREATE TABLE tin_kn (
    tin_id BIGINT NOT NULL,
    kn_id BIGINT NOT NULL,
    muc_quan_trong INT NULL,
    PRIMARY KEY (tin_id, kn_id),
    CONSTRAINT FK_tin_kn_tin FOREIGN KEY (tin_id) REFERENCES tin_td(tin_id) ON DELETE CASCADE,
    CONSTRAINT FK_tin_kn_kn FOREIGN KEY (kn_id) REFERENCES kn_tu_dien(kn_id) ON DELETE CASCADE
);

-- Ung tuyen
CREATE TABLE ung_tuyens (
    ung_tuyen_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    tin_id BIGINT NOT NULL,
    ung_vien_id BIGINT NOT NULL,
    cv_id BIGINT NULL,
    thu_ung_tuyen TEXT CHARACTER SET utf8mb4 NULL,
    nguon VARCHAR(100) CHARACTER SET utf8mb4 NULL,
    trang_thai_ut INT NOT NULL DEFAULT 0,
    nop_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_tt_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    cap_nhat_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT FK_ung_tuyens_tin FOREIGN KEY (tin_id) REFERENCES tin_td(tin_id) ON DELETE CASCADE,
    CONSTRAINT FK_ung_tuyens_uv FOREIGN KEY (ung_vien_id) REFERENCES ung_viens(ung_vien_id) ON DELETE CASCADE,
    CONSTRAINT FK_ung_tuyens_cv FOREIGN KEY (cv_id) REFERENCES cvs(cv_id) ON DELETE SET NULL
);

CREATE INDEX IX_ung_tuyens_tin_trangthai ON ung_tuyens(tin_id, trang_thai_ut);
CREATE INDEX IX_ung_tuyens_uv_trangthai ON ung_tuyens(ung_vien_id, trang_thai_ut);

-- Lich su trang thai ung tuyen
CREATE TABLE lich_su_trang_thai_ut (
    ls_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ung_tuyen_id BIGINT NOT NULL,
    tu_tt INT NULL,
    sang_tt INT NOT NULL,
    doi_boi_tai_khoan_id BIGINT NOT NULL,
    ghi_chu VARCHAR(500) CHARACTER SET utf8mb4 NULL,
    doi_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT FK_ls_ut_ung_tuyens FOREIGN KEY (ung_tuyen_id) REFERENCES ung_tuyens(ung_tuyen_id) ON DELETE CASCADE,
    CONSTRAINT FK_ls_ut_tai_khoans FOREIGN KEY (doi_boi_tai_khoan_id) REFERENCES tai_khoans(tai_khoan_id)
);

CREATE INDEX IX_ls_ut_ung ON lich_su_trang_thai_ut(ung_tuyen_id, doi_luc DESC);

-- Tin yeu thich
CREATE TABLE tin_yeu_thich (
    yt_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ung_vien_id BIGINT NOT NULL,
    tin_id BIGINT NOT NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (ung_vien_id, tin_id),
    FOREIGN KEY (ung_vien_id) REFERENCES ung_viens(ung_vien_id) ON DELETE CASCADE,
    FOREIGN KEY (tin_id) REFERENCES tin_td(tin_id) ON DELETE CASCADE
);

-- Theo doi cong ty
CREATE TABLE theo_doi_cty (
    td_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ung_vien_id BIGINT NOT NULL,
    cong_ty_id BIGINT NOT NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (ung_vien_id, cong_ty_id),
    FOREIGN KEY (ung_vien_id) REFERENCES ung_viens(ung_vien_id) ON DELETE CASCADE,
    FOREIGN KEY (cong_ty_id) REFERENCES cong_tys(cong_ty_id) ON DELETE CASCADE
);

-- Tin nhan
CREATE TABLE tin_nhans (
    tn_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ung_tuyen_id BIGINT NOT NULL,
    gui_boi_tai_khoan_id BIGINT NOT NULL,
    nhan_boi_tai_khoan_id BIGINT NOT NULL,
    noi_dung TEXT CHARACTER SET utf8mb4 NOT NULL,
    da_doc BOOLEAN NOT NULL DEFAULT FALSE,
    gui_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (ung_tuyen_id) REFERENCES ung_tuyens(ung_tuyen_id) ON DELETE CASCADE,
    FOREIGN KEY (gui_boi_tai_khoan_id) REFERENCES tai_khoans(tai_khoan_id),
    FOREIGN KEY (nhan_boi_tai_khoan_id) REFERENCES tai_khoans(tai_khoan_id)
);

CREATE INDEX IX_tn_ung_tuyen_thoigian ON tin_nhans(ung_tuyen_id, gui_luc DESC);

-- Thong bao
CREATE TABLE thong_baos (
    tb_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    tai_khoan_id BIGINT NOT NULL,
    loai_tb INT NOT NULL,
    tieu_de VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    noi_dung TEXT CHARACTER SET utf8mb4 NULL,
    da_doc BOOLEAN NOT NULL DEFAULT FALSE,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (tai_khoan_id) REFERENCES tai_khoans(tai_khoan_id) ON DELETE CASCADE
);

CREATE INDEX IX_thong_baos_tk_da_doc ON thong_baos(tai_khoan_id, da_doc, tao_luc DESC);

-- Dinh kem
CREATE TABLE dinh_kems (
    dk_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    chu_so_huu_tai_khoan_id BIGINT NOT NULL,
    tep_url VARCHAR(500) CHARACTER SET utf8mb4 NOT NULL,
    ten_tep VARCHAR(255) CHARACTER SET utf8mb4 NULL,
    mime_type VARCHAR(100) CHARACTER SET utf8mb4 NULL,
    doi_tuong VARCHAR(50) CHARACTER SET utf8mb4 NOT NULL,
    doi_tuong_id BIGINT NOT NULL,
    tao_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (chu_so_huu_tai_khoan_id) REFERENCES tai_khoans(tai_khoan_id) ON DELETE CASCADE
);

-- Lien he
CREATE TABLE lien_hes (
    lien_he_id BIGINT AUTO_INCREMENT PRIMARY KEY,
    ten VARCHAR(150) CHARACTER SET utf8mb4 NOT NULL,
    email VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    tieu_de VARCHAR(255) CHARACTER SET utf8mb4 NOT NULL,
    noi_dung TEXT CHARACTER SET utf8mb4 NOT NULL,
    gui_luc DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Du lieu khoi tao
INSERT IGNORE INTO vai_tros (vai_tro_id, ten_vai_tro) VALUES
(1, 'admin'),
(2, 'nha_tuyen_dung'),
(3, 'ung_vien');
