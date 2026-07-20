<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArchitectDesigner extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'country',
        'state',
        'city',
        'design_plans',
    ];

    public function getTableColumns() {
        $columns = $this->getConnection()->getSchemaBuilder()->getColumnListing($this->getTable());

        return array_values($columns);
    }
}
