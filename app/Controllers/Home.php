<?php

namespace App\Controllers;

use App\Models\Cardetails;
use App\Models\CarStatus;
use App\Models\Carnotes;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    protected $helpers = ['url', 'form', 'ui'];

    /** معرّفات الحالات كما يزرعها StatusSeeder */
    private const STATUS_IN_SERVICE = 1;
    private const STATUS_OUT_OF_SERVICE = 2;

    /**
     * فورم تسجيل مركبة جديدة
     */
    public function index()
    {
        return view('page1', [
            'title'      => 'تسجيل مركبة',
            'car_status' => (new CarStatus())->findAll(),
            'statusOut'  => self::STATUS_OUT_OF_SERVICE,
        ]);
    }

    /**
     * حفظ مركبة جديدة (مع ملاحظة اختيارية)
     */
    public function car_post()
    {
        $rules = [
            'plate'     => 'required|max_length[50]|is_unique[car_details.plate_no]',
            'name'      => 'required|max_length[50]',
            'year'      => 'required|integer|greater_than_equal_to[1970]|less_than_equal_to[' . ((int) date('Y') + 1) . ']',
            'status_id' => 'required|is_not_unique[car_status.id]',
            'notes'     => 'permit_empty|max_length[1000]',
        ];

        $messages = [
            'plate' => [
                'required'   => 'أدخل رقم اللوحة.',
                'max_length' => 'رقم اللوحة طويل جداً.',
                'is_unique'  => 'رقم اللوحة هذا مسجّل مسبقاً.',
            ],
            'name' => [
                'required'   => 'أدخل اسم المركبة.',
                'max_length' => 'اسم المركبة طويل جداً.',
            ],
            'year' => [
                'required'              => 'أدخل سنة الصنع.',
                'integer'               => 'سنة الصنع يجب أن تكون رقماً.',
                'greater_than_equal_to' => 'أدخل سنة صنع صحيحة.',
                'less_than_equal_to'    => 'أدخل سنة صنع صحيحة.',
            ],
            'status_id' => [
                'required'      => 'اختر حالة المركبة.',
                'is_not_unique' => 'حالة المركبة غير صحيحة.',
            ],
            'notes' => [
                'max_length' => 'الملاحظة طويلة جداً (الحد 1000 حرف).',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $carModel = new Cardetails();
        $carModel->insert([
            'plate_no'   => trim((string) $this->request->getPost('plate')),
            'car_type'   => trim((string) $this->request->getPost('name')),
            'model_year' => (int) $this->request->getPost('year'),
            'status_id'  => (int) $this->request->getPost('status_id'),
        ]);

        $this->addNote((int) $carModel->getInsertID(), (string) $this->request->getPost('notes'));

        return redirect()->to('/test')->with('success', 'تم حفظ المركبة.');
    }

    /**
     * لوحة الأسطول: شريط الجاهزية + جدول المركبات مع بحث وفلترة
     */
    public function page2()
    {
        $q      = trim((string) $this->request->getGet('q'));
        $status = (int) $this->request->getGet('status'); // 0 = الكل

        // كل المركبات (خفيفة) لشريط الجاهزية والعدّادات
        $fleet = (new Cardetails())
            ->select('id, plate_no, car_type, status_id')
            ->orderBy('id', 'ASC')
            ->findAll();

        $total = count($fleet);
        $ready = count(array_filter($fleet, static fn ($c) => (int) $c['status_id'] === self::STATUS_IN_SERVICE));

        // الجدول بعد تطبيق البحث والفلتر
        $list = (new Cardetails())
            ->select('car_details.*, car_status.CarStatusAr')
            ->join('car_status', 'car_status.id = car_details.status_id', 'left');

        if ($status > 0) {
            $list->where('car_details.status_id', $status);
        }

        if ($q !== '') {
            // نتعامل مع % و _ كحروف عادية داخل البحث (CodeIgniter يضيف ESCAPE '!')
            $term = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $q);

            $list->groupStart()
                ->like('car_details.plate_no', $term, 'both', true)
                ->orLike('car_details.car_type', $term, 'both', true)
                ->groupEnd();
        }

        return view('page2', [
            'title'       => 'لوحة الأسطول',
            'cars'        => $list->orderBy('car_details.id', 'DESC')->findAll(),
            'fleet'       => $fleet,
            'total'       => $total,
            'ready'       => $ready,
            'out'         => $total - $ready,
            'q'           => $q,
            'status'      => $status,
            'statusOut'   => self::STATUS_OUT_OF_SERVICE,
            'statusReady' => self::STATUS_IN_SERVICE,
        ]);
    }

    /**
     * تفاصيل مركبة مع سجل الملاحظات
     */
    public function car_details($car_id)
    {
        $car = (new Cardetails())
            ->select('car_details.*, car_status.CarStatusAr')
            ->join('car_status', 'car_status.id = car_details.status_id', 'left')
            ->find($car_id);

        if ($car === null) {
            throw PageNotFoundException::forPageNotFound('المركبة غير موجودة');
        }

        return view('page3', [
            'title'      => 'تفاصيل المركبة',
            'cars'       => $car,
            'car_status' => (new CarStatus())->findAll(),
            'statusOut'  => self::STATUS_OUT_OF_SERVICE,
            'notes'      => (new Carnotes())
                ->where('car_detail_id', $car_id)
                ->orderBy('created_at', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll(),
        ]);
    }

    /**
     * تحديث حالة المركبة وإضافة ملاحظة جديدة (إن وُجدت)
     */
    public function update_status($id)
    {
        $carModel = new Cardetails();

        if ($carModel->find($id) === null) {
            throw PageNotFoundException::forPageNotFound('المركبة غير موجودة');
        }

        $rules = [
            'status_id' => 'required|is_not_unique[car_status.id]',
            'notes'     => 'permit_empty|max_length[1000]',
        ];

        $messages = [
            'status_id' => [
                'required'      => 'اختر حالة المركبة.',
                'is_not_unique' => 'حالة المركبة غير صحيحة.',
            ],
            'notes' => [
                'max_length' => 'الملاحظة طويلة جداً (الحد 1000 حرف).',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $carModel->update($id, [
            'status_id' => (int) $this->request->getPost('status_id'),
        ]);

        $this->addNote((int) $id, (string) $this->request->getPost('notes'));

        return redirect()->to('/car_details/' . $id)->with('success', 'تم حفظ التحديث.');
    }

    /**
     * يحفظ ملاحظة لمركبة إذا لم تكن فارغة.
     * وقت الإنشاء تكتبه قاعدة البيانات (DEFAULT CURRENT_TIMESTAMP) ليتطابق مع وقت المركبة.
     */
    private function addNote(int $carId, string $text): void
    {
        $text = trim($text);

        if ($text === '') {
            return;
        }

        (new Carnotes())->insert([
            'car_detail_id' => $carId,
            'note_text'     => $text,
        ]);
    }
}
