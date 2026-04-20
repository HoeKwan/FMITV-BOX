<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FmitvBaseDataSeeder extends Seeder
{
    private function seedSqlPath(): string
    {
        return base_path('database/seeders/sql/fmitv.base-data.mysql.sql');
    }

    /**
     * @return array<int, string>
     */
    private function statements(string $sql): array
    {
        $sql = preg_replace('/^\xEF\xBB\xBF/', '', $sql) ?? $sql;
        $sql = str_replace("\r\n", "\n", $sql);

        $parts = preg_split("/;\\s*\\n/", $sql) ?: [];
        $stmts = [];
        foreach ($parts as $part) {
            $stmt = trim($part);
            if ($stmt === '') {
                continue;
            }
            $stmts[] = $stmt . ';';
        }

        return $stmts;
    }

    public function run(): void
    {
        $path = $this->seedSqlPath();
        if (!is_file($path)) {
            if ($this->command) {
                $this->command->warn("Seed SQL file not found: {$path}");
            }
            return;
        }

        $sql = file_get_contents($path);
        if ($sql === false) {
            if ($this->command) {
                $this->command->warn("Failed to read seed SQL file: {$path}");
            }
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        foreach ($this->statements($sql) as $stmt) {
            DB::unprepared($stmt);
        }
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
}

