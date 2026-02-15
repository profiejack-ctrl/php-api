<?php

class MigrationController
{
    public function run(Request $request)
    {
        $expectedKey = (string) (getenv('MIGRATION_KEY') ?: '');
        if ($expectedKey === '') {
            Response::json(['error' => 'Migration route is disabled'], 503);
            return;
        }

        $providedKey = (string) ($request->header('X-Migration-Key') ?? $request->query('key', ''));
        if (!hash_equals($expectedKey, $providedKey)) {
            Response::json(['error' => 'Forbidden'], 403);
            return;
        }

        $schemaPath = __DIR__ . '/../../config/schema.sql';
        if (!is_file($schemaPath)) {
            Response::json(['error' => 'Schema file not found'], 500);
            return;
        }

        $sql = file_get_contents($schemaPath);
        if ($sql === false || trim($sql) === '') {
            Response::json(['error' => 'Schema file is empty'], 500);
            return;
        }

        try {
            $db = Database::connection();
            $db->multi_query($sql);

            do {
                $result = $db->store_result();
                if ($result instanceof mysqli_result) {
                    $result->free();
                }
            } while ($db->more_results() && $db->next_result());

            Response::json(['message' => 'Migration completed']);
        } catch (mysqli_sql_exception $e) {
            Response::json(['error' => 'Migration failed', 'message' => $e->getMessage()], 500);
        }
    }
}
