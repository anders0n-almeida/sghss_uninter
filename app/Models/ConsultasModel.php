<?php

namespace App\Models;

use CodeIgniter\Model;

class ConsultasModel extends Model
{
    protected $table            = 'consultas';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_paciente',
        'id_profissional_saude',
        'data_hora',
        'tipo',
        'status'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    // Custom Methods
    public function findFullData($id_consulta = null, $id_paciente = null, $id_medico = null) {
        $builder = $this->builder("$this->table AS c");

        $builder->select('
            c.id,
            c.id_paciente,
            p.nome AS nome_paciente,
            p.cpf AS cpf_paciente,
            c.id_profissional_saude,
            ps.nome AS nome_profissional_saude,
            ps.especialidade,
            ps.crm AS crm_profissional_saude,
            c.data_hora,
            c.tipo,
            c.status
        ')
        ->join('pacientes AS p', 'p.id = c.id_paciente', 'left')
        ->join('profissionais_saude AS ps', 'ps.id = c.id_profissional_saude', 'left');

        if ($id_consulta) {
            $builder->where('c.id', $id_consulta);
        }
        if ($id_paciente) {
            $builder->where('c.id_paciente', $id_paciente);
        }
        if ($id_medico) {
            $builder->where('c.id_profissional_saude', $id_medico);
        }

        return $builder->get()->getResultArray();
    }
}
