<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Migration_Update317 extends CI_Migration {

    public function up() {
        // Ensure VUSD + KHR exist for POS dual-currency support.
        $existing = [];
        $q = $this->db->select('code')->get('currencies');
        if ($q && $q->num_rows() > 0) {
            foreach ($q->result() as $row) {
                $existing[strtoupper($row->code)] = true;
            }
        }

        if (empty($existing['VUSD'])) {
            $this->db->insert('currencies', [
                'code'        => 'VUSD',
                'name'        => 'VUSD',
                'rate'        => 1.0000,
                'auto_update' => 0,
                'symbol'      => '$',
            ]);
        }

        if (empty($existing['KHR'])) {
            $this->db->insert('currencies', [
                'code'        => 'KHR',
                'name'        => 'Cambodian Riel',
                'rate'        => 4100.0000,
                'auto_update' => 0,
                'symbol'      => '៛',
            ]);
        }
    }

    public function down() { }
}

