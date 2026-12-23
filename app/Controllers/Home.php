<?php

namespace App\Controllers;

use App\Models\Cardetails;
use App\Models\CarStatus;
use App\Models\Carnotes;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    protected $helpers = ['url', 'form'];

    /**
     * عرض فورم إضافة مركبة جديدة
     */
    public function index()
    {
        return view('page1', [
            'title'      => 'إدخال بيانات المركبة',
            'car_status' => (new CarStatus())->findAll(),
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
                'required'   => 'رقم اللوحة مطلوب.',
                'max_length' => 'رقم اللوحة طويل جداً.',
                'is_unique'  => 'رقم اللوحة مسجّل مسبقاً.',
            ],
            'name' => [
                'required'   => 'اسم المركبة مطلوب.',
                'max_length' => 'اسم المركبة طويل جداً.',
            ],
            'year' => [
                'required'                   => 'سنة الصنع مطلوبة.',
                'integer'                    => 'سنة الصنع يجب أن تكون رقماً.',
                'greater_than_equal_to'      => 'الرجاء إدخال سنة صنع صحيحة.',
                'less_than_equal_to'         => 'الرجاء إدخال سنة صنع صحيحة.',
            ],
            'status_id' => [
                'required'      => 'الرجاء اختيار حالة المركبة.',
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

        return redirect()->to('/test')->with('success', 'تم الحفظ بنجاح');
    }

    /**
     * جدول المركبات
     */
    public function page2()
    {
        $cars = (new Cardetails())
            ->select('car_details.*, car_status.CarStatusAr')
            ->join('car_status', 'car_status.id = car_details.status_id', 'left')
            ->orderBy('car_details.id', 'DESC')
            ->findAll();

        return view('page2', [
            'title' => 'جدول بيانات المركبات',
            'cars'  => $cars,
        ]);
    }

    /**
     * تفاصيل مركبة مع سجل الملاحظات
     */
    public function car_details($car_id)
    {
        $car = (new Cardetails())->find($car_id);

        if ($car === null) {
            throw PageNotFoundException::forPageNotFound('المركبة غير موجودة');
        }

        return view('page3', [
            'title'      => 'تفاصيل المركبة',
            'cars'       => $car,
            'car_status' => (new CarStatus())->findAll(),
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
                'required'      => 'الرجاء اختيار حالة المركبة.',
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

        return redirect()->to('/car_details/' . $id)->with('success', 'تم تحديث البيانات بنجاح');
    }

   
/**
 * يحفظ ملاحظة لمركبة إذا لم تكن فارغة
 */
private function addNote(int $carId, string $text): void
{
    $text = trim($text);

    if ($text === '') {
        return;
    }

    $createdAt = \CodeIgniter\I18n\Time::now('Asia/Riyadh');

    (new Carnotes())->insert([
        'car_detail_id' => $carId,
        'note_text'     => $text,
        'created_at'    => $createdAt->toDateTimeString(),
    ]);
}

}


