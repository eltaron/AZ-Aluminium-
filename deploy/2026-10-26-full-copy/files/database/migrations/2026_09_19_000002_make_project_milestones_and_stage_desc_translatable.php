<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Project milestones: title + description become translatable JSON ───
        Schema::table('project_milestones', function (Blueprint $table) {
            $table->json('title_translated')->nullable();
            $table->json('description_translated')->nullable();
        });

        DB::table('project_milestones')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                DB::table('project_milestones')->where('id', $row->id)->update([
                    'title_translated' => $row->title !== null && $row->title !== ''
                        ? json_encode(['en' => $row->title], JSON_UNESCAPED_UNICODE)
                        : null,
                    'description_translated' => $row->description !== null && $row->description !== ''
                        ? json_encode(['en' => $row->description], JSON_UNESCAPED_UNICODE)
                        : null,
                ]);
            }
        });

        Schema::table('project_milestones', function (Blueprint $table) {
            $table->dropColumn(['title', 'description']);
        });

        Schema::table('project_milestones', function (Blueprint $table) {
            $table->renameColumn('title_translated', 'title');
            $table->renameColumn('description_translated', 'description');
        });

        // ─── Project stages: description becomes translatable JSON ───
        Schema::table('project_stages', function (Blueprint $table) {
            $table->json('description_translated')->nullable();
        });

        DB::table('project_stages')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                DB::table('project_stages')->where('id', $row->id)->update([
                    'description_translated' => $row->description !== null && $row->description !== ''
                        ? json_encode(['en' => $row->description], JSON_UNESCAPED_UNICODE)
                        : null,
                ]);
            }
        });

        Schema::table('project_stages', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('project_stages', function (Blueprint $table) {
            $table->renameColumn('description_translated', 'description');
        });
    }

    public function down(): void
    {
        Schema::table('project_milestones', function (Blueprint $table) {
            $table->string('title_plain')->nullable();
            $table->text('description_plain')->nullable();
        });

        DB::table('project_milestones')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                DB::table('project_milestones')->where('id', $row->id)->update([
                    'title_plain' => static::jsonToPlain($row->title),
                    'description_plain' => static::jsonToPlain($row->description),
                ]);
            }
        });

        Schema::table('project_milestones', function (Blueprint $table) {
            $table->dropColumn(['title', 'description']);
        });

        Schema::table('project_milestones', function (Blueprint $table) {
            $table->renameColumn('title_plain', 'title');
            $table->renameColumn('description_plain', 'description');
        });

        Schema::table('project_stages', function (Blueprint $table) {
            $table->text('description_plain')->nullable();
        });

        DB::table('project_stages')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                DB::table('project_stages')->where('id', $row->id)->update([
                    'description_plain' => static::jsonToPlain($row->description),
                ]);
            }
        });

        Schema::table('project_stages', function (Blueprint $table) {
            $table->dropColumn('description');
        });

        Schema::table('project_stages', function (Blueprint $table) {
            $table->renameColumn('description_plain', 'description');
        });
    }

    protected static function jsonToPlain(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $data = is_string($value) ? json_decode($value, true) : $value;

        if (! is_array($data)) {
            return (string) $value;
        }

        return $data['en'] ?? (count($data) ? (string) reset($data) : null);
    }
};
