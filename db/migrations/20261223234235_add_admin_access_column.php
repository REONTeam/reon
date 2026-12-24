<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class AddAdminAccessColumn extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change(): void
    {
        $table = $this->table('sys_users');
        $table->addColumn('admin_access', 'integer', ['signed' => false, 'limit' => 1, 'default' => 0, 'null' => false]);
        $table->update();
    }
}
