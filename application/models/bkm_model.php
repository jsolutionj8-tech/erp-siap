<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * BKM Traksi & Aktivitas Kendaraan.
 *
 *   payroll.bkmhdr (1) ──< payroll.bkmupahdtl (n)
 *                     └──< payroll.bkmvehicledtl (n)
 *
 * Satu transaksi = satu BKMNO. Header + kedua detail selalu disimpan dalam
 * satu transaksi database (lihat save()).
 */
class Bkm_model extends CI_Model
{
    const LOOKUP_LIMIT = 30;

    // =====================================================================
    // Hak PT
    // =====================================================================

    /** Daftar kode PT yang boleh diakses user (dari session_hak_pt). */
    public function allowed_pt()
    {
        $raw = $this->session->userdata('session_hak_pt');
        $pts = array();
        foreach ((array) $raw as $p) {
            $p = trim(str_replace("'", '', (string) $p));
            if ($p !== '') $pts[] = $p;
        }
        return array_values(array_unique($pts));
    }

    public function can_pt($kode_pt)
    {
        return in_array(trim((string) $kode_pt), $this->allowed_pt(), true);
    }

    public function list_pt()
    {
        $pts = $this->allowed_pt();
        if (!$pts) return array();
        $in = implode(',', array_fill(0, count($pts), '?'));
        return $this->db->query(
            "SELECT trim(kode_pt) AS kode, trim(nama_pt) AS nama FROM accounting.tperusahaan
              WHERE trim(kode_pt) IN ($in) ORDER BY kode_pt", $pts
        )->result();
    }

    // =====================================================================
    // Lookup master
    // =====================================================================

    public function sections()
    {
        return $this->db->query("SELECT trim(kode_lokasi) AS kode, trim(nama_lokasi) AS nama FROM setup_lokasi ORDER BY kode_lokasi")->result();
    }

    public function attendances()
    {
        return $this->db->query("SELECT trim(kode_absen) AS kode, trim(keterangan) AS nama FROM payroll.master_kode_absen ORDER BY kode_absen")->result();
    }

    private function like($q)
    {
        return '%' . str_replace(array('\\', '%', '_'), array('\\\\', '\\%', '\\_'), trim((string) $q)) . '%';
    }

    public function lookup($type, $kode_pt, $q)
    {
        $like = $this->like($q);
        $lim  = self::LOOKUP_LIMIT;
        switch ($type) {
            case 'employee':
                return $this->db->query(
                    "SELECT trim(no_npk) AS kode, trim(nama) AS nama FROM payroll.master_biodata
                      WHERE trim(kode_pt) = ? AND tgl_keluar IS NULL AND coalesce(trim(nama), '') <> '' AND (no_npk ILIKE ? OR nama ILIKE ?)
                      ORDER BY nama LIMIT $lim", array($kode_pt, $like, $like))->result();
            case 'activity':
                return $this->db->query(
                    "SELECT trim(kode_activity) AS kode, trim(nama_activity) AS nama, trim(satuan) AS satuan
                       FROM accounting.setup_kode_activity
                      WHERE kode_pt = ? AND level = '5' AND (kode_activity ILIKE ? OR nama_activity ILIKE ?)
                      ORDER BY kode_activity LIMIT $lim", array($kode_pt, $like, $like))->result();
            case 'block':
                return $this->db->query(
                    "SELECT DISTINCT trim(kode_blok) AS kode, trim(kode_blok) || ' (TT ' || coalesce(trim(tahun_tanam), '-') || ')' AS nama
                       FROM landclearing.master_blok
                      WHERE trim(kode_pt) = ? AND kode_blok ILIKE ?
                      ORDER BY 1 LIMIT $lim", array($kode_pt, $like))->result();
            case 'vehicle':
                return $this->db->query(
                    "SELECT trim(kode_barcode) AS kode, trim(nama_barang) || ' · ' || trim(no_polisi) AS nama
                       FROM inventory.master_barang_asset
                      WHERE kode_pt = ? AND coalesce(trim(no_polisi), '') NOT IN ('', '-')
                        AND (kode_barcode ILIKE ? OR nama_barang ILIKE ? OR no_polisi ILIKE ?)
                      ORDER BY kode_barcode LIMIT $lim", array($kode_pt, $like, $like, $like))->result();
            case 'gang':
                return $this->db->query(
                    "SELECT DISTINCT trim(h.npk_mandor) AS kode,
                            coalesce(trim(b.nama), trim(h.npk_mandor)) || coalesce(' · ' || nullif(trim(h.ket_mandor), ''), '') AS nama
                       FROM payroll.setup_mandor_heading h
                       LEFT JOIN payroll.master_biodata b ON b.no_npk = h.npk_mandor
                      WHERE h.kode_pt = ? AND (h.npk_mandor ILIKE ? OR b.nama ILIKE ? OR h.ket_mandor ILIKE ?)
                      ORDER BY 2 LIMIT $lim", array($kode_pt, $like, $like, $like))->result();
        }
        return array();
    }

    /** Anggota kemandoran aktif (untuk mengisi detail upah otomatis). */
    public function gang_members($kode_pt, $npk_mandor)
    {
        return $this->db->query(
            "SELECT DISTINCT trim(d.no_npk) AS kode, trim(b.nama) AS nama
               FROM payroll.setup_mandor_detail d
               JOIN payroll.master_biodata b ON b.no_npk = d.no_npk AND b.tgl_keluar IS NULL
              WHERE d.kode_pt = ? AND d.npk_mandor = ?
              ORDER BY 2", array($kode_pt, $npk_mandor))->result();
    }

    // =====================================================================
    // Daftar & detail
    // =====================================================================

    public function search($kode_pt, $tgl1, $tgl2, $q)
    {
        $params = array($kode_pt, $tgl1, $tgl2);
        $where = '';
        if (trim((string) $q) !== '') {
            $like = $this->like($q);
            $where = " AND (h.bkmno ILIKE ? OR h.gangcode ILIKE ? OR m.nama ILIKE ? OR h.vehiclecode ILIKE ?)";
            array_push($params, $like, $like, $like, $like);
        }
        return $this->db->query(
            "SELECT h.bkmno, to_char(h.bkmdate, 'DD/MM/YYYY') AS bkmdate, h.sectioncode, trim(s.nama_lokasi) AS section_nama,
                    h.gangcode, trim(m.nama) AS gang_nama, h.vehiclecode, h.postingflg,
                    (SELECT count(*) FROM payroll.bkmupahdtl u WHERE u.bkmno = h.bkmno) AS jml_upah,
                    (SELECT coalesce(sum(mandays), 0) FROM payroll.bkmupahdtl u WHERE u.bkmno = h.bkmno) AS total_hk,
                    (SELECT count(*) FROM payroll.bkmvehicledtl v WHERE v.bkmno = h.bkmno) AS jml_kendaraan
               FROM payroll.bkmhdr h
               LEFT JOIN setup_lokasi s ON trim(s.kode_lokasi) = h.sectioncode
               LEFT JOIN payroll.master_biodata m ON trim(m.no_npk) = h.gangcode
              WHERE h.fcba = ? AND h.rowstate = 'A' AND h.bkmdate BETWEEN ?::date AND ?::date $where
              ORDER BY h.bkmdate DESC, h.bkmno DESC LIMIT 500", $params)->result();
    }

    public function get($bkmno)
    {
        $h = $this->db->query(
            "SELECT h.*, to_char(h.bkmdate, 'DD/MM/YYYY') AS bkmdate_txt,
                    trim(m.nama) AS gang_nama, trim(sp.nama) AS supervisi1_nama,
                    trim(a.nama_barang) || ' · ' || trim(a.no_polisi) AS vehicle_nama
               FROM payroll.bkmhdr h
               LEFT JOIN payroll.master_biodata m ON trim(m.no_npk) = h.gangcode
               LEFT JOIN payroll.master_biodata sp ON trim(sp.no_npk) = h.supervisi1
               LEFT JOIN inventory.master_barang_asset a ON a.kode_pt = h.fcba AND trim(a.kode_barcode) = h.vehiclecode
              WHERE h.bkmno = ? AND h.rowstate = 'A'", array($bkmno))->row();
        if (!$h) return null;

        $upah = $this->db->query(
            "SELECT u.*, to_char(u.in_fin, 'HH24:MI') AS in_fin, to_char(u.out_fin, 'HH24:MI') AS out_fin,
                    trim(b.nama) AS employee_nama, trim(k.nama_activity) AS act_nama
               FROM payroll.bkmupahdtl u
               LEFT JOIN payroll.master_biodata b ON trim(b.no_npk) = u.employeecode
               LEFT JOIN accounting.setup_kode_activity k ON k.kode_pt = u.fcba AND trim(k.kode_activity) = u.actcode
              WHERE u.bkmno = ? ORDER BY u.linenokey", array($bkmno))->result();

        $veh = $this->db->query(
            "SELECT v.*, v.\"time\" AS jam, trim(b.nama) AS employee_nama, trim(hp.nama) AS helper_nama,
                    trim(k.nama_activity) AS act_nama, trim(a.nama_barang) || ' · ' || trim(a.no_polisi) AS vehicle_nama
               FROM payroll.bkmvehicledtl v
               LEFT JOIN payroll.master_biodata b ON trim(b.no_npk) = v.employeecode
               LEFT JOIN payroll.master_biodata hp ON trim(hp.no_npk) = v.helpercode
               LEFT JOIN accounting.setup_kode_activity k ON k.kode_pt = v.fcba AND trim(k.kode_activity) = v.actcode
               LEFT JOIN inventory.master_barang_asset a ON a.kode_pt = v.fcba AND trim(a.kode_barcode) = v.vehiclecode
              WHERE v.bkmno = ? ORDER BY v.linenokey", array($bkmno))->result();

        return array('header' => $h, 'upah' => $upah, 'kendaraan' => $veh);
    }

    // =====================================================================
    // Simpan (header + detail dalam SATU transaksi database)
    // =====================================================================

    /**
     * @param array  $in    ['header'=>[...], 'upah'=>[[...],...], 'kendaraan'=>[[...],...]]
     * @param string $npk   user yang menyimpan
     * @param string $ip
     * @return array ['ok'=>bool, 'bkmno'=>..., 'errors'=>[...]]
     */
    public function save(array $in, $npk, $ip)
    {
        $h    = isset($in['header']) ? (array) $in['header'] : array();
        $upah = isset($in['upah']) ? array_values((array) $in['upah']) : array();
        $veh  = isset($in['kendaraan']) ? array_values((array) $in['kendaraan']) : array();

        $errors = $this->validate($h, $upah, $veh);
        if ($errors) return array('ok' => false, 'errors' => $errors);

        $pt    = trim($h['fcba']);
        $date  = $this->to_iso_date($h['bkmdate']);
        $bkmno = trim((string) (isset($h['bkmno']) ? $h['bkmno'] : ''));
        $now   = date('Y-m-d H:i:s');

        // db_debug dimatikan agar error SQL menjadi exception (bukan halaman error) sehingga rollback pasti jalan
        $prevDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        $this->db->trans_begin();
        try {
            if ($bkmno === '') {
                // ---------- header baru ----------
                $bkmno = $this->next_number($pt, $date);
                $this->q(
                    "INSERT INTO payroll.bkmhdr (bkmno, bkmdate, sectioncode, gangcode, supervisi1, createdate, lastupdate,
                                                 fcentry, fcedit, fcip, fcba, postingflg, rowstate, document_classification, vehiclecode)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '0', 'A', 'TRAKSI', ?)",
                    array($bkmno, $date, $this->nz($h, 'sectioncode'), $this->nz($h, 'gangcode'), $this->nz($h, 'supervisi1'),
                          $now, $now, $npk, $npk, $ip, $pt, $this->nz($h, 'vehiclecode')));
                $oldUpah = $oldVeh = array();
            } else {
                // ---------- ubah header ----------
                $cur = $this->q("SELECT fcba, postingflg FROM payroll.bkmhdr WHERE bkmno = ? AND rowstate = 'A' FOR UPDATE", array($bkmno))->row();
                if (!$cur) throw new RuntimeException('BKM ' . $bkmno . ' tidak ditemukan.');
                if ($cur->postingflg === '1') throw new RuntimeException('BKM ' . $bkmno . ' sudah diposting dan tidak bisa diubah.');
                if (trim($cur->fcba) !== $pt) throw new RuntimeException('PT pada BKM tidak boleh diganti.');
                $this->q(
                    "UPDATE payroll.bkmhdr SET bkmdate = ?, sectioncode = ?, gangcode = ?, supervisi1 = ?, vehiclecode = ?,
                            lastupdate = ?, fcedit = ?, fcip = ?
                      WHERE bkmno = ?",
                    array($date, $this->nz($h, 'sectioncode'), $this->nz($h, 'gangcode'), $this->nz($h, 'supervisi1'),
                          $this->nz($h, 'vehiclecode'), $now, $npk, $ip, $bkmno));
                // simpan jejak pembuat baris lama agar tidak hilang saat detail ditulis ulang
                $oldUpah = $this->audit_map('payroll.bkmupahdtl', $bkmno);
                $oldVeh  = $this->audit_map('payroll.bkmvehicledtl', $bkmno);
                $this->q("DELETE FROM payroll.bkmupahdtl WHERE bkmno = ?", array($bkmno));
                $this->q("DELETE FROM payroll.bkmvehicledtl WHERE bkmno = ?", array($bkmno));
            }

            // ---------- detail upah ----------
            $line = 0;
            foreach ($upah as $r) {
                $line++;
                $a = $this->audit_for($oldUpah, $r, $now, $npk);
                $this->q(
                    "INSERT INTO payroll.bkmupahdtl (bkmno, employeecode, attendance, actcode, locationcode, mandays, unit, output,
                                                     chargeunit, in_fin, out_fin, allowance_code, allowance_amt, linenokey, remarks,
                                                     createdate, lastupdate, fcentry, fcedit, fcip, fcba)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                    array($bkmno, trim($r['employeecode']), $this->nz($r, 'attendance'), $this->nz($r, 'actcode'),
                          $this->nz($r, 'locationcode'), $this->num($r, 'mandays'), $this->nz($r, 'unit'), $this->num($r, 'output'),
                          $this->nz($r, 'chargeunit'), $this->nz($r, 'in_fin'), $this->nz($r, 'out_fin'),
                          $this->nz($r, 'allowance_code'), $this->num($r, 'allowance_amt'), $line, $this->nz($r, 'remarks'),
                          $a['createdate'], $now, $a['fcentry'], $npk, $ip, $pt));
            }

            // ---------- detail aktivitas kendaraan ----------
            $line = 0;
            foreach ($veh as $r) {
                $line++;
                $a = $this->audit_for($oldVeh, $r, $now, $npk);
                $this->q(
                    "INSERT INTO payroll.bkmvehicledtl (bkmno, employeecode, vehiclecode, actcode, locationcode, categorytransport,
                                                        \"time\", hours, unit, output, trip, chargeunit, remarks,
                                                        createdate, lastupdate, fcentry, fcedit, fcip, fcba, linenokey, helpercode)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                    array($bkmno, $this->nz($r, 'employeecode'), trim($r['vehiclecode']), $this->nz($r, 'actcode'),
                          $this->nz($r, 'locationcode'), $this->nz($r, 'categorytransport'), $this->nz($r, 'time'),
                          $this->num($r, 'hours'), $this->nz($r, 'unit'), $this->num($r, 'output'), (int) $this->num($r, 'trip'),
                          $this->nz($r, 'chargeunit'), $this->nz($r, 'remarks'),
                          $a['createdate'], $now, $a['fcentry'], $npk, $ip, $pt, $line, $this->nz($r, 'helpercode')));
            }

            if ($this->db->trans_status() === false) {
                throw new RuntimeException('Gagal menyimpan ke database.');
            }
            $this->db->trans_commit();
            $this->master->log('BKM Traksi simpan ' . $bkmno);
            return array('ok' => true, 'bkmno' => $bkmno);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            return array('ok' => false, 'errors' => array($e->getMessage()));
        } finally {
            $this->db->db_debug = $prevDebug;
        }
    }

    public function delete($bkmno, $npk, $ip)
    {
        $cur = $this->db->query("SELECT postingflg FROM payroll.bkmhdr WHERE bkmno = ? AND rowstate = 'A'", array($bkmno))->row();
        if (!$cur) return array('ok' => false, 'errors' => array('BKM tidak ditemukan.'));
        if ($cur->postingflg === '1') return array('ok' => false, 'errors' => array('BKM sudah diposting, tidak bisa dihapus.'));
        // soft delete: nomor tidak dipakai ulang, detail tetap ada untuk audit
        $this->db->query("UPDATE payroll.bkmhdr SET rowstate = 'D', lastupdate = now(), fcedit = ?, fcip = ? WHERE bkmno = ?",
            array($npk, $ip, $bkmno));
        $this->master->log('BKM Traksi hapus ' . $bkmno);
        return array('ok' => true);
    }

    public function set_posting($bkmno, $flag, $npk, $ip)
    {
        $flag = $flag ? '1' : '0';
        $cur = $this->db->query("SELECT postingflg FROM payroll.bkmhdr WHERE bkmno = ? AND rowstate = 'A'", array($bkmno))->row();
        if (!$cur) return array('ok' => false, 'errors' => array('BKM tidak ditemukan.'));
        if ($flag === '1') {
            $n = $this->db->query("SELECT (SELECT count(*) FROM payroll.bkmupahdtl WHERE bkmno = ?) + (SELECT count(*) FROM payroll.bkmvehicledtl WHERE bkmno = ?) AS n",
                array($bkmno, $bkmno))->row()->n;
            if ((int) $n === 0) return array('ok' => false, 'errors' => array('BKM tanpa detail tidak bisa diposting.'));
        }
        $this->db->query("UPDATE payroll.bkmhdr SET postingflg = ?, lastupdate = now(), fcedit = ?, fcip = ? WHERE bkmno = ?",
            array($flag, $npk, $ip, $bkmno));
        $this->master->log('BKM Traksi ' . ($flag === '1' ? 'posting ' : 'batal posting ') . $bkmno);
        return array('ok' => true);
    }

    public function header_pt($bkmno)
    {
        $r = $this->db->query("SELECT trim(fcba) AS fcba FROM payroll.bkmhdr WHERE bkmno = ?", array($bkmno))->row();
        return $r ? $r->fcba : null;
    }

    // =====================================================================
    // Internal
    // =====================================================================

    /** Query yang melempar exception bila gagal (dipakai di dalam transaksi). */
    private function q($sql, array $params = array())
    {
        $r = $this->db->query($sql, $params);
        if ($r === false) {
            throw new RuntimeException('Database: ' . $this->db->_error_message());
        }
        return $r;
    }

    /** BKM/{PT}/{yymm}/{0001}. Advisory lock mencegah nomor ganda saat simpan bersamaan. */
    private function next_number($pt, $isoDate)
    {
        $prefix = 'BKM/' . $pt . '/' . date('ym', strtotime($isoDate)) . '/';
        $this->q("SELECT pg_advisory_xact_lock(hashtext(?))", array($prefix));
        $row = $this->q(
            "SELECT coalesce(max(substring(bkmno FROM '[0-9]+$')::int), 0) + 1 AS n FROM payroll.bkmhdr WHERE bkmno LIKE ?",
            array($prefix . '%'))->row();
        return $prefix . str_pad($row->n, 4, '0', STR_PAD_LEFT);
    }

    private function validate(array $h, array $upah, array $veh)
    {
        $e = array();
        $pt = trim((string) (isset($h['fcba']) ? $h['fcba'] : ''));
        if ($pt === '' || !$this->can_pt($pt)) $e[] = 'PT tidak valid atau Anda tidak memiliki akses ke PT tersebut.';
        if (!$this->to_iso_date(isset($h['bkmdate']) ? $h['bkmdate'] : '')) $e[] = 'Tanggal BKM wajib diisi (format dd/mm/yyyy).';
        if (!count($upah) && !count($veh)) $e[] = 'Isi minimal satu baris upah karyawan atau aktivitas kendaraan.';
        if (count($upah) > 300 || count($veh) > 300) $e[] = 'Maksimal 300 baris per detail.';

        $hkPerEmp = array();
        foreach ($upah as $i => $r) {
            $n = $i + 1;
            if (trim((string) (isset($r['employeecode']) ? $r['employeecode'] : '')) === '') $e[] = "Upah baris $n: karyawan wajib diisi.";
            foreach (array('mandays', 'output', 'allowance_amt') as $f) {
                if (isset($r[$f]) && $r[$f] !== '' && (!is_numeric($r[$f]) || $r[$f] < 0)) $e[] = "Upah baris $n: $f harus angka ≥ 0.";
            }
            foreach (array('in_fin', 'out_fin') as $f) {
                if (!empty($r[$f]) && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $r[$f])) $e[] = "Upah baris $n: jam $f harus format HH:MM.";
            }
            $emp = trim((string) (isset($r['employeecode']) ? $r['employeecode'] : ''));
            $hkPerEmp[$emp] = (isset($hkPerEmp[$emp]) ? $hkPerEmp[$emp] : 0) + (float) (isset($r['mandays']) ? $r['mandays'] : 0);
        }
        foreach ($hkPerEmp as $emp => $hk) {
            if ($emp !== '' && $hk > 1.5) $e[] = "Total HK karyawan $emp = $hk (maksimal 1,5 HK per hari).";
        }
        foreach ($veh as $i => $r) {
            $n = $i + 1;
            if (trim((string) (isset($r['vehiclecode']) ? $r['vehiclecode'] : '')) === '') $e[] = "Kendaraan baris $n: kendaraan wajib diisi.";
            foreach (array('hours', 'output', 'trip') as $f) {
                if (isset($r[$f]) && $r[$f] !== '' && (!is_numeric($r[$f]) || $r[$f] < 0)) $e[] = "Kendaraan baris $n: $f harus angka ≥ 0.";
            }
            if (isset($r['hours']) && is_numeric($r['hours']) && $r['hours'] > 24) $e[] = "Kendaraan baris $n: jam kerja maksimal 24.";
        }
        if ($e) return $e;

        // kode master harus ada
        $e = array_merge($e,
            $this->missing_codes($upah, 'employeecode', "SELECT trim(no_npk) AS k FROM payroll.master_biodata WHERE trim(no_npk) IN (%s)", array(), 'Karyawan'),
            $this->missing_codes($veh, 'vehiclecode', "SELECT trim(kode_barcode) AS k FROM inventory.master_barang_asset WHERE kode_pt = ? AND trim(kode_barcode) IN (%s)", array($pt), 'Kendaraan'),
            $this->missing_codes(array_merge($upah, $veh), 'actcode', "SELECT trim(kode_activity) AS k FROM accounting.setup_kode_activity WHERE kode_pt = ? AND trim(kode_activity) IN (%s)", array($pt), 'Aktivitas')
        );
        if (!empty($h['vehiclecode'])) {
            $e = array_merge($e, $this->missing_codes(array($h), 'vehiclecode', "SELECT trim(kode_barcode) AS k FROM inventory.master_barang_asset WHERE kode_pt = ? AND trim(kode_barcode) IN (%s)", array($pt), 'Kendaraan header'));
        }
        return $e;
    }

    private function missing_codes(array $rows, $field, $sql, array $pre, $label)
    {
        $codes = array();
        foreach ($rows as $r) {
            $v = trim((string) (isset($r[$field]) ? $r[$field] : ''));
            if ($v !== '') $codes[$v] = true;
        }
        if (!$codes) return array();
        // key array numerik berubah jadi int di PHP -> paksa string agar binding CI memberi tanda kutip
        $codes = array_map("strval", array_keys($codes));
        $found = array();
        foreach ($this->db->query(sprintf($sql, implode(',', array_fill(0, count($codes), '?'))), array_merge($pre, $codes))->result() as $r) {
            $found[$r->k] = true;
        }
        $miss = array_diff($codes, array_map("strval", array_keys($found)));
        return $miss ? array($label . ' tidak dikenal: ' . implode(', ', $miss)) : array();
    }

    private function audit_map($table, $bkmno)
    {
        $map = array();
        foreach ($this->db->query("SELECT linenokey, createdate, fcentry FROM $table WHERE bkmno = ?", array($bkmno))->result() as $r) {
            $map[(int) $r->linenokey] = $r;
        }
        return $map;
    }

    private function audit_for(array $old, array $row, $now, $npk)
    {
        $k = isset($row['linenokey']) ? (int) $row['linenokey'] : 0;
        if ($k && isset($old[$k])) return array('createdate' => $old[$k]->createdate, 'fcentry' => $old[$k]->fcentry);
        return array('createdate' => $now, 'fcentry' => $npk);
    }

    private function nz(array $a, $k)
    {
        if (!isset($a[$k])) return null;
        $v = trim((string) $a[$k]);
        return $v === '' ? null : $v;
    }

    private function num(array $a, $k)
    {
        return (isset($a[$k]) && is_numeric($a[$k])) ? (float) $a[$k] : 0;
    }

    /** dd/mm/yyyy atau yyyy-mm-dd -> yyyy-mm-dd (false bila tidak valid). */
    public function to_iso_date($s)
    {
        $s = trim((string) $s);
        if (preg_match('#^(\d{1,2})[/_-](\d{1,2})[/_-](\d{4})$#', $s, $m) && checkdate($m[2], $m[1], $m[3])) {
            return sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        }
        if (preg_match('#^(\d{4})-(\d{2})-(\d{2})$#', $s, $m) && checkdate($m[2], $m[3], $m[1])) return $s;
        return false;
    }
}
