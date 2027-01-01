<?php

namespace App\Services;

use App\Models\AssessmentScore;
use App\Models\AttendanceRecord;
use App\Models\Homework;
use App\Models\ReportCard;
use App\Models\Student;

/**
 * Achievement badges derived from real attendance, CBC results and class work.
 * No class ranking or peer comparison is used.
 */
class BadgeService
{
    /**
     * @return array<int, array{code:string,name:string,icon:string,earned:bool,description:string}>
     */
    public function for(Student $student): array
    {
        $attTotal = AttendanceRecord::where('student_id', $student->id)->count();
        $attPresent = AttendanceRecord::where('student_id', $student->id)
            ->whereIn('status', ['present', 'late'])->count();
        $attPct = $attTotal ? (int) round($attPresent / $attTotal * 100) : 0;

        $card = ReportCard::with('subjects')->where('student_id', $student->id)->latest('id')->first();
        $mean = $card?->mean_score !== null ? (float) $card->mean_score : null;
        $subjects = $card?->subjects ?? collect();

        $math = $subjects->firstWhere('subject_name', 'Mathematics');
        $science = $subjects->firstWhere('subject_name', 'Integrated Science');
        $mathStrong = $math && ($math->level === 'EE' || (float) $math->score >= 80);
        $scienceStrong = $science && ($science->level === 'EE' || (float) $science->score >= 80);

        $homeworkCount = $student->current_class_id
            ? Homework::where('class_id', $student->current_class_id)->count()
            : 0;

        $hasScores = AssessmentScore::where('student_id', $student->id)->exists();

        return [
            ['code' => 'perfect', 'name' => 'Perfect Attendance', 'icon' => 'check-circle', 'earned' => $attTotal > 0 && $attPresent === $attTotal, 'description' => 'Present every recorded school day'],
            ['code' => 'att90', 'name' => 'Attendance Star', 'icon' => 'shield-check', 'earned' => $attPct >= 90, 'description' => "{$attPct}% attendance this term"],
            ['code' => 'mathstar', 'name' => 'Math Star', 'icon' => 'sparkles', 'earned' => (bool) $mathStrong, 'description' => 'EE or 80+ in Mathematics'],
            ['code' => 'science', 'name' => 'Science Explorer', 'icon' => 'sparkles', 'earned' => (bool) $scienceStrong, 'description' => 'EE or 80+ in Integrated Science'],
            ['code' => 'allrounder', 'name' => 'All-rounder', 'icon' => 'academic-cap', 'earned' => $mean !== null && $mean >= 70 && $subjects->count() >= 2, 'description' => 'Mean 70%+ across learning areas'],
            ['code' => 'rising', 'name' => 'Rising Star', 'icon' => 'trending-up', 'earned' => $mean !== null && $mean >= 60 && $mean < 80, 'description' => 'Strong, steady progress'],
            ['code' => 'hwready', 'name' => 'Homework Ready', 'icon' => 'book-open', 'earned' => $homeworkCount >= 2, 'description' => 'Homework is set for your class'],
            ['code' => 'assessed', 'name' => 'CBC Learner', 'icon' => 'chart-bar', 'earned' => $hasScores, 'description' => 'Has strand assessments recorded'],
        ];
    }
}
