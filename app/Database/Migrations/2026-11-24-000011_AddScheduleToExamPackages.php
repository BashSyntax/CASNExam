<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddScheduleToExamPackages extends Migration
{
    public function up()
    {
        $fields = [];

        if (! $this->db->fieldExists('is_scheduled_event', 'exam_packages')) {
            $fields['is_scheduled_event'] = [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'is_featured',
            ];
        }
        if (! $this->db->fieldExists('scheduled_start', 'exam_packages')) {
            $fields['scheduled_start'] = [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'is_scheduled_event',
            ];
        }
        if (! $this->db->fieldExists('scheduled_end', 'exam_packages')) {
            $fields['scheduled_end'] = [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'scheduled_start',
            ];
        }
        if (! $this->db->fieldExists('announcement_text', 'exam_packages')) {
            $fields['announcement_text'] = [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'scheduled_end',
            ];
        }
        if (! $this->db->fieldExists('max_attempts', 'exam_packages')) {
            $fields['max_attempts'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'announcement_text',
            ];
        }

        if ($fields !== []) {
            $this->forge->addColumn('exam_packages', $fields);
        }
    }

    public function down()
    {
        foreach (['max_attempts', 'announcement_text', 'scheduled_end', 'scheduled_start', 'is_scheduled_event'] as $col) {
            if ($this->db->fieldExists($col, 'exam_packages')) {
                $this->forge->dropColumn('exam_packages', $col);
            }
        }
    }
}

