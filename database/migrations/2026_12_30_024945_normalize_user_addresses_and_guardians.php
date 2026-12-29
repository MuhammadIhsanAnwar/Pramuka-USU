<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_addresses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('address_type', ['residence', 'origin']);
            $table->string('country')->nullable();
            $table->string('province')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('village')->nullable();
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->string('street')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'address_type']);
        });

        Schema::create('user_guardians', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('guardian_type', ['father', 'mother', 'guardian']);
            $table->string('name')->nullable();
            $table->string('status', 50)->nullable();
            $table->text('address')->nullable();
            $table->string('phone', 30)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'guardian_type']);
        });

        $addressFields = [
            'country',
            'province',
            'city',
            'district',
            'village',
            'rt',
            'rw',
            'postal_code',
            'street',
        ];

        DB::table('users')->orderBy('id')->chunkById(100, function ($users) use ($addressFields): void {
            foreach ($users as $user) {
                foreach (['domisili' => 'residence', 'asal' => 'origin'] as $prefix => $type) {
                    $address = [];

                    foreach ($addressFields as $field) {
                        $address[$field] = $user->{$prefix.'_'.$field};
                    }

                    if (collect($address)->every(fn (mixed $value): bool => $value === null)) {
                        continue;
                    }

                    DB::table('user_addresses')->insert([
                        'user_id' => $user->id,
                        'address_type' => $type,
                        ...$address,
                        'created_at' => $user->created_at ?? now(),
                        'updated_at' => $user->updated_at ?? now(),
                    ]);
                }

                foreach (['father' => 'father', 'mother' => 'mother', 'guardian' => 'guardian'] as $prefix => $type) {
                    $guardian = [
                        'name' => $user->{$prefix.'_name'},
                        'status' => $user->{$prefix.'_status'},
                        'address' => $user->{$prefix.'_address'},
                        'phone' => $user->{$prefix.'_phone'},
                    ];

                    if (collect($guardian)->every(fn (mixed $value): bool => $value === null)) {
                        continue;
                    }

                    DB::table('user_guardians')->insert([
                        'user_id' => $user->id,
                        'guardian_type' => $type,
                        ...$guardian,
                        'created_at' => $user->created_at ?? now(),
                        'updated_at' => $user->updated_at ?? now(),
                    ]);
                }
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'domisili_country',
                'domisili_province',
                'domisili_city',
                'domisili_district',
                'domisili_village',
                'domisili_rt',
                'domisili_rw',
                'domisili_postal_code',
                'domisili_street',
                'asal_country',
                'asal_province',
                'asal_city',
                'asal_district',
                'asal_village',
                'asal_rt',
                'asal_rw',
                'asal_postal_code',
                'asal_street',
                'father_name',
                'father_status',
                'father_address',
                'father_phone',
                'mother_name',
                'mother_status',
                'mother_address',
                'mother_phone',
                'guardian_name',
                'guardian_status',
                'guardian_address',
                'guardian_phone',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            foreach (['domisili', 'asal'] as $prefix) {
                $table->string($prefix.'_country')->nullable();
                $table->string($prefix.'_province')->nullable();
                $table->string($prefix.'_city')->nullable();
                $table->string($prefix.'_district')->nullable();
                $table->string($prefix.'_village')->nullable();
                $table->string($prefix.'_rt', 10)->nullable();
                $table->string($prefix.'_rw', 10)->nullable();
                $table->string($prefix.'_postal_code', 10)->nullable();
                $table->string($prefix.'_street')->nullable();
            }

            foreach (['father', 'mother', 'guardian'] as $prefix) {
                $table->string($prefix.'_name')->nullable();
                $table->string($prefix.'_status', 50)->nullable();
                $table->text($prefix.'_address')->nullable();
                $table->string($prefix.'_phone', 30)->nullable();
            }
        });

        $addressFields = [
            'country',
            'province',
            'city',
            'district',
            'village',
            'rt',
            'rw',
            'postal_code',
            'street',
        ];

        DB::table('user_addresses')->orderBy('id')->chunkById(100, function ($addresses) use ($addressFields): void {
            foreach ($addresses as $address) {
                $prefix = $address->address_type === 'residence' ? 'domisili' : 'asal';
                $attributes = [];

                foreach ($addressFields as $field) {
                    $attributes[$prefix.'_'.$field] = $address->{$field};
                }

                DB::table('users')->where('id', $address->user_id)->update($attributes);
            }
        });

        DB::table('user_guardians')->orderBy('id')->chunkById(100, function ($guardians): void {
            foreach ($guardians as $guardian) {
                $attributes = [
                    $guardian->guardian_type.'_name' => $guardian->name,
                    $guardian->guardian_type.'_status' => $guardian->status,
                    $guardian->guardian_type.'_address' => $guardian->address,
                    $guardian->guardian_type.'_phone' => $guardian->phone,
                ];

                DB::table('users')->where('id', $guardian->user_id)->update($attributes);
            }
        });

        Schema::dropIfExists('user_guardians');
        Schema::dropIfExists('user_addresses');
    }
};
