<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStockToProductsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'stock' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
                'after'      => 'price',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'stock');
    }
}