<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private function schemaPath(): string
    {
        return base_path('database/schema/fmitv.mysql.schema.sql');
    }

    /**
     * @return array<int, string>
     */
    private function tableNamesFromSchema(string $sql): array
    {
        $matches = [];
        preg_match_all('/CREATE\\s+TABLE\\s+`([^`]+)`/i', $sql, $matches);

        $tables = $matches[1] ?? [];
        $tables = array_values(array_unique(array_filter(array_map('trim', $tables))));

        return $tables;
    }

    /**
     * @return array<int, string>
     */
    private function statementsFromSchema(string $sql): array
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

    public function up(): void
    {
        $path = $this->schemaPath();
        if (!is_file($path)) {
            throw new RuntimeException("Schema file not found: {$path}");
        }

        $sql = file_get_contents($path);
        if ($sql === false) {
            throw new RuntimeException("Failed to read schema file: {$path}");
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($this->statementsFromSchema($sql) as $stmt) {
            DB::unprepared($stmt);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    public function down(): void
    {
        $path = $this->schemaPath();
        if (!is_file($path)) {
            return;
        }

        $sql = file_get_contents($path);
        if ($sql === false) {
            return;
        }

        $tables = array_reverse($this->tableNamesFromSchema($sql));
        if ($tables === []) {
            return;
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};

