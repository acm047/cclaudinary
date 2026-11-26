<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Las migraciones originales crearon las tablas solo con id/timestamps.
     * Esta migración aditiva completa los campos de cada tabla sin borrar datos.
     */
    public function up(): void
    {
        if (Schema::hasTable('areas') && ! Schema::hasColumn('areas', 'name')) {
            Schema::table('areas', function (Blueprint $table): void {
                $table->string('name');
            });
        }

        if (Schema::hasTable('training_centers')) {
            Schema::table('training_centers', function (Blueprint $table): void {
                if (! Schema::hasColumn('training_centers', 'name')) {
                    $table->string('name');
                }
                if (! Schema::hasColumn('training_centers', 'location')) {
                    $table->string('location');
                }
            });
        }

        if (! Schema::hasTable('teachers')) {
            Schema::create('teachers', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->foreignId('area_id')->constrained('areas')->onDelete('cascade');
                $table->foreignId('training_center_id')->constrained('training_centers')->onDelete('cascade');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('courses')) {
            Schema::table('courses', function (Blueprint $table): void {
                if (! Schema::hasColumn('courses', 'course_number')) {
                    $table->string('course_number');
                }
                if (! Schema::hasColumn('courses', 'day')) {
                    $table->string('day');
                }
                if (! Schema::hasColumn('courses', 'area_id')) {
                    $table->foreignId('area_id')->constrained('areas')->onDelete('cascade');
                }
                if (! Schema::hasColumn('courses', 'training_center_id')) {
                    $table->foreignId('training_center_id')->constrained('training_centers')->onDelete('cascade');
                }
            });
        }

        if (Schema::hasTable('course_teacher')) {
            Schema::table('course_teacher', function (Blueprint $table): void {
                if (! Schema::hasColumn('course_teacher', 'course_id')) {
                    $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                }
                if (! Schema::hasColumn('course_teacher', 'teacher_id')) {
                    $table->foreignId('teacher_id')->constrained('teachers')->onDelete('cascade');
                }
            });
        }

        if (Schema::hasTable('computers')) {
            Schema::table('computers', function (Blueprint $table): void {
                if (! Schema::hasColumn('computers', 'number')) {
                    $table->string('number');
                }
                if (! Schema::hasColumn('computers', 'brand')) {
                    $table->string('brand');
                }
            });
        }

        if (Schema::hasTable('apprentices')) {
            Schema::table('apprentices', function (Blueprint $table): void {
                if (! Schema::hasColumn('apprentices', 'name')) {
                    $table->string('name');
                }
                if (! Schema::hasColumn('apprentices', 'email')) {
                    $table->string('email');
                }
                if (! Schema::hasColumn('apprentices', 'cell_number')) {
                    $table->string('cell_number');
                }
                if (! Schema::hasColumn('apprentices', 'course_id')) {
                    $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
                }
                if (! Schema::hasColumn('apprentices', 'computer_id')) {
                    $table->foreignId('computer_id')->nullable()->constrained('computers')->onDelete('set null');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('apprentices')) {
            Schema::table('apprentices', function (Blueprint $table): void {
                $table->dropForeign(['course_id']);
                $table->dropForeign(['computer_id']);
                $table->dropColumn([
                    'name', 'email', 'cell_number', 'course_id', 'computer_id',
                ]);
            });
        }

        if (Schema::hasTable('course_teacher')) {
            Schema::table('course_teacher', function (Blueprint $table): void {
                $table->dropForeign(['course_id']);
                $table->dropForeign(['teacher_id']);
                $table->dropColumn(['course_id', 'teacher_id']);
            });
        }

        if (Schema::hasTable('courses')) {
            Schema::table('courses', function (Blueprint $table): void {
                $table->dropForeign(['area_id']);
                $table->dropForeign(['training_center_id']);
                $table->dropColumn([
                    'course_number', 'day', 'area_id', 'training_center_id',
                ]);
            });
        }

        Schema::dropIfExists('teachers');

        if (Schema::hasTable('training_centers')) {
            Schema::table('training_centers', function (Blueprint $table): void {
                $table->dropColumn(['name', 'location']);
            });
        }

        if (Schema::hasTable('areas')) {
            Schema::table('areas', function (Blueprint $table): void {
                $table->dropColumn('name');
            });
        }
    }
};
