<?php

namespace App\Livewire;

use Livewire\Component;

class AttendanceQuickTake extends Component
{
    public array $students = [];

    /** @var array<int, string> */
    public array $statuses = [];

    public bool $submitted = false;

    public string $className = 'Grade 7A';

    public function mount(): void
    {
        $this->students = [
            ['id' => 1, 'name' => 'Brian Mwangi',   'adm' => '2026/0142', 'initial' => 'BM', 'tone' => 'info'],
            ['id' => 2, 'name' => 'Aisha Noor',      'adm' => '2026/0118', 'initial' => 'AN', 'tone' => 'success'],
            ['id' => 3, 'name' => 'Kevin Omondi',    'adm' => '2026/0107', 'initial' => 'KO', 'tone' => 'warning'],
            ['id' => 4, 'name' => 'Grace Wanjiru',   'adm' => '2026/0155', 'initial' => 'GW', 'tone' => 'brand'],
            ['id' => 5, 'name' => 'Samuel Kibet',    'adm' => '2026/0133', 'initial' => 'SK', 'tone' => 'purple'],
            ['id' => 6, 'name' => 'Faith Achieng',   'adm' => '2026/0121', 'initial' => 'FA', 'tone' => 'danger'],
            ['id' => 7, 'name' => 'Daniel Njoroge',   'adm' => '2026/0164', 'initial' => 'DN', 'tone' => 'info'],
            ['id' => 8, 'name' => 'Esther Wambui',   'adm' => '2026/0109', 'initial' => 'EW', 'tone' => 'success'],
        ];

        foreach ($this->students as $s) {
            $this->statuses[$s['id']] = 'present';
        }
    }

    public function setStatus(int $id, string $status): void
    {
        if (in_array($status, ['present', 'late', 'absent'], true)) {
            $this->statuses[$id] = $status;
        }
    }

    public function submit(): void
    {
        $this->submitted = true;
    }

    public function edit(): void
    {
        $this->submitted = false;
    }

    public function render()
    {
        $counts = ['present' => 0, 'late' => 0, 'absent' => 0];
        foreach ($this->statuses as $status) {
            $counts[$status] = ($counts[$status] ?? 0) + 1;
        }

        return view('livewire.attendance-quick-take', [
            'counts' => $counts,
            'total' => count($this->students),
        ]);
    }
}
