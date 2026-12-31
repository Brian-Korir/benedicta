<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\AdmissionService;
use App\Services\TransferService;
use App\Support\SchoolContext;
use Illuminate\Database\Seeder;

class DemoLearnerSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::where('code', 'BEN')->first();
        if (! $school) {
            return;
        }
        app(SchoolContext::class)->setSchool($school);

        $classId = fn (string $name) => SchoolClass::where('name', $name)->value('id');

        $learners = [
            ['Brian', 'Kip', 'Mwangi', 'Male', '2013-04-12', 'Grade 7A', 'UPI0001', 'David', 'Mwangi', '0712345678', 'Father'],
            ['Mercy', 'Wanjiku', 'Mwangi', 'Female', '2020-08-02', 'PP2 A', 'UPI0002', 'David', 'Mwangi', '0712345678', 'Father'],
            ['Aisha', 'Noor', 'Hassan', 'Female', '2014-02-18', 'Grade 7A', 'UPI0003', 'Noor', 'Hassan', '0722000111', 'Mother'],
            ['Kevin', 'Omondi', 'Otieno', 'Male', '2015-06-30', 'Grade 4A', 'UPI0004', 'Rose', 'Otieno', '0733000222', 'Mother'],
            ['Grace', 'Wanjiru', 'Kamau', 'Female', '2011-09-14', 'Grade 10A', 'UPI0005', 'John', 'Kamau', '0744000333', 'Father'],
            ['Samuel', 'Kibet', 'Rono', 'Male', '2013-11-05', 'Grade 8A', 'UPI0006', 'Elijah', 'Rono', '0755000444', 'Father'],
            ['Faith', 'Achieng', 'Ouma', 'Female', '2013-01-22', 'Grade 7A', 'UPI0007', 'Mercy', 'Ouma', '0766000555', 'Mother'],
            ['Daniel', 'Njoroge', 'Kariuki', 'Male', '2012-03-09', 'Grade 8A', 'UPI0008', 'Peter', 'Kariuki', '0777000666', 'Father'],
            ['Esther', 'Wambui', 'Njeri', 'Female', '2016-07-19', 'Grade 5A', 'UPI0009', 'Ann', 'Njeri', '0788000777', 'Mother'],
            ['Peter', 'Kamau', 'Mwangi', 'Male', '2014-12-01', 'Grade 6A', 'UPI0010', 'Joseph', 'Mwangi', '0799000888', 'Father'],
            ['Mary', 'Atieno', 'Odhiambo', 'Female', '2020-03-27', 'PP2 A', 'UPI0011', 'Grace', 'Odhiambo', '0700111222', 'Mother'],
            ['Joseph', 'Mutua', 'Kyalo', 'Male', '2012-08-11', 'Grade 9A', 'UPI0012', 'Francis', 'Mutua', '0711222333', 'Father'],
        ];

        $admit = app(AdmissionService::class);

        foreach ($learners as [$first, $middle, $last, $gender, $dob, $className, $upi, $gf, $gl, $phone, $rel]) {
            // Avoid duplicates if the seeder runs twice.
            if (Student::where('school_id', $school->id)->where('upi_no', $upi)->exists()) {
                continue;
            }

            $admit->admit([
                'school_id' => $school->id,
                'first_name' => $first,
                'middle_name' => $middle,
                'last_name' => $last,
                'gender' => $gender,
                'date_of_birth' => $dob,
                'upi_no' => $upi,
                'current_class_id' => $classId($className),
                'admission_date' => '2026-01-12',
                'county' => 'Nakuru',
                'guardian_first_name' => $gf,
                'guardian_last_name' => $gl,
                'guardian_phone' => $phone,
                'guardian_relationship' => $rel,
            ]);
        }

        // One internal stream transfer (Faith 7A -> 7B) and one outgoing (Peter).
        $transfers = app(TransferService::class);

        $faith = Student::where('first_name', 'Faith')->where('last_name', 'Ouma')->first();
        $g7b = SchoolClass::where('name', 'Grade 7B')->first();
        if ($faith && $g7b && $faith->current_class_id !== $g7b->id) {
            $transfers->process($faith, [
                'type' => 'internal',
                'transfer_date' => '2026-02-02',
                'to_class_id' => $g7b->id,
                'reason' => 'Stream balancing',
                'reference_no' => 'TR/2026/014',
            ]);
        }

        $peter = Student::where('first_name', 'Peter')->where('last_name', 'Mwangi')->first();
        if ($peter && $peter->status === 'active') {
            $transfers->process($peter, [
                'type' => 'outgoing',
                'transfer_date' => '2026-03-01',
                'to_school_name' => 'Nakuru Primary School',
                'reason' => 'Family relocation',
                'reference_no' => 'TR/2026/021',
            ]);
        }
    }
}
