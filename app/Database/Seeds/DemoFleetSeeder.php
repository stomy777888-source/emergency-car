<?php

namespace App\Database\Seeds;

use App\Models\StatusModel;
use CodeIgniter\Database\Seeder;

/**
 * A made-up fleet, so the board has something to show.
 *
 * Dates are counted back from today, and a plate that is already saved is
 * skipped, so the seeder is safe to run again.
 */
class DemoFleetSeeder extends Seeder
{
    private const IN  = StatusModel::IN_SERVICE;
    private const OUT = StatusModel::OUT_OF_SERVICE;

    public function run()
    {
        foreach ($this->fleet() as [$plate, $name, $year, $log]) {
            if ($this->db->table('car_details')->where('plate_no', $plate)->countAllResults() > 0) {
                continue;
            }

            // The current status is the last one in the log.
            $statuses = array_filter(array_column($log, 2));

            $this->db->table('car_details')->insert([
                'plate_no'   => $plate,
                'car_type'   => $name,
                'model_year' => $year,
                'status_id'  => end($statuses),
                'created_at' => $this->daysAgo($log[0][0], $log[0][1]),
            ]);
            $vehicleId = $this->db->insertID();

            foreach ($log as [$days, $time, $statusId, $note]) {
                $this->db->table('car_notes')->insert([
                    'car_detail_id' => $vehicleId,
                    'status_id'     => $statusId,
                    'note_text'     => $note,
                    'created_at'    => $this->daysAgo($days, $time),
                ]);
            }
        }
    }

    private function daysAgo(int $days, string $time): string
    {
        return date('Y-m-d', strtotime("-{$days} days")) . " {$time}:00";
    }

    /** Plate, name, year, and the log: days ago, time, new status (or null), note. */
    private function fleet(): array
    {
        return [
            ['أ ب ح 1024', 'مرسيدس سبرنتر', '2023', [
                [44, '08:10', self::IN, ''],
                [13, '10:25', null, 'تغيير زيت المحرك والفلاتر.'],
            ]],
            ['ح د ر 3317', 'مرسيدس سبرنتر', '2023', [
                [44, '08:20', self::IN, ''],
            ]],
            ['س ص ط 4581', 'تويوتا هايس', '2021', [
                [44, '08:35', self::IN, ''],
                [20, '13:05', self::OUT, 'صيانة دورية في الورشة.'],
                [19, '15:40', self::IN, 'انتهت الصيانة وعادت المركبة إلى الخدمة.'],
            ]],
            ['د ر س 2208', 'تويوتا هايس', '2021', [
                [43, '09:00', self::IN, 'سُجّلت بعد الفحص الأولي.'],
                [18, '11:15', null, 'استبدال الإطارات الأمامية.'],
                [3, '07:50', self::OUT, 'عطل في تكييف كابينة المريض. أُرسلت إلى الورشة.'],
                [1, '12:30', null, 'الورشة: القطعة المطلوبة تصل خلال يومين.'],
            ]],
            ['ع ق ك 7746', 'فورد ترانزيت', '2022', [
                [43, '09:10', self::IN, ''],
            ]],
            ['ل م ن 5903', 'فورد ترانزيت', '2022', [
                [43, '09:25', self::IN, ''],
                [6, '16:45', null, 'فحص بطارية جهاز الصدمات. النتيجة سليمة.'],
            ]],
            ['ب ح د 6192', 'شيفروليه إكسبريس', '2019', [
                [42, '10:05', self::IN, ''],
                [12, '08:15', self::OUT, 'تسريب في دورة التبريد.'],
            ]],
            ['ر س ص 8450', 'مرسيدس سبرنتر', '2024', [
                [30, '09:30', self::IN, 'مركبة جديدة.'],
            ]],
            ['ط ع ق 1739', 'تويوتا هايس', '2020', [
                [30, '09:45', self::IN, ''],
                [9, '14:20', null, 'تعبئة أسطوانات الأكسجين.'],
            ]],
            ['ك ل م 9065', 'مرسيدس سبرنتر', '2024', [
                [16, '11:00', self::IN, 'مركبة جديدة.'],
            ]],
        ];
    }
}
