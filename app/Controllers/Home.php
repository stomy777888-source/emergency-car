<?php

namespace App\Controllers;

use App\Models\Cardetails;
use App\Models\CarStatus;
use App\Models\Carnotes;

class Home extends BaseController
{
    protected $helpers = ['url', 'form'];

    // دالة لعرض الصفحة الرئيسية مع الفورم
    public function index()
    {
        $car_status = new CarStatus();
        $data['car_status'] = $car_status->findAll();

        return view('page1', $data);
    }

    // دالة لحفظ بيانات السيارة
    public function car_post()
    {
        $car_details = new Cardetails();

        // الحصول على البيانات المدخلة من الفورم
        $data = [
            'plate_no'   => $this->request->getVar('plate'),
            'car_type'   => $this->request->getVar('name'),
            'model_year' => $this->request->getVar('year'),
            'status_id'  => $this->request->getVar('status_id'),
        ];

        // إدخال البيانات في قاعدة البيانات
        $car_details->insert($data);

        // ✅ بعد إدخال السيارة بنجاح: خزّن الملاحظة (إن وُجدت) في car_notes
        $carId    = $car_details->getInsertID();
        $noteText = trim((string)$this->request->getVar('notes'));

        if ($noteText !== '') {
            $notesModel = new Carnotes();
            $notesModel->insert([
                'car_detail_id' => (int)$carId,
                'note_text'     => $noteText,
                'created_at'    => date('Y-m-d H:i:s'), // مهم إذا الميقريشن بدون DEFAULT
            ]);
        }

        // إضافة رسالة نجاح في الـ Flashdata
        session()->setFlashdata('success', 'تم الحفظ بنجاح');

        // إعادة التوجيه إلى صفحة العرض مع رسالة نجاح
        return redirect()->to('/test');
    }

    // دالة لعرض البيانات من قاعدة البيانات في page2
    public function page2()
    {
        $car_details = new Cardetails();
        $data['cars'] = $car_details->findAll();

        return view('page2', $data);
    }

    public function car_details($car_id)
    {
        $car_details = new Cardetails();
        $data['cars'] = $car_details->where('id', $car_id)->first();
        // هنا نضيف الكود
       $car_status = new CarStatus();
        $data['car_status'] = $car_status->find();
        return view('page3', $data);
    }

    // ✅ دالة لعرض جميع الملاحظات
    // public function notes()
    // {
    //     $noteModel = new Carnotes();
    //     $notes = $noteModel->orderBy('created_at', 'DESC')->findAll();

    //     return view('notes_index', ['notes' => $notes]);
    // }

    // ✅ دالة لعرض ملاحظات سيارة معينة
    // public function notesByCar($carId)
    // {
    //     $noteModel = new Carnotes();
    //     $notes = $noteModel->where('car_detail_id', $carId)->orderBy('created_at', 'DESC')->findAll();

    //     return view('notes_index', [
    //         'notes' => $notes,
    //         'car_detail_id' => $carId
    //     ]);
    // }

    public function update_car($id)
{
    $carModel = new Cardetails();
    $noteModel = new Carnotes();

    // تحديث بيانات السيارة
    $carModel->update($id, [
        'car_type'   => $this->request->getPost('name'),
        'model_year' => $this->request->getPost('year'),
        'status_id'  => $this->request->getPost('status_id'),
    ]);

     $carModel->update($id, $carData);


    // إضافة ملاحظة جديدة إذا موجودة
    $noteText = trim($this->request->getPost('notes'));
    if ($noteText !== '') {
        $noteModel->insert([
            'car_detail_id' => $id,
            'note_text'     => $noteText,
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }

    session()->setFlashdata('success', 'تم تحديث البيانات بنجاح');
    return redirect()->to('page3/'.$id);
}

public function update_status($id)
{
    $carModel = new Cardetails();

    // الحصول على status_id من البيانات المدخلة
    $statusId = $this->request->getPost('status_id');

    // تحديث حالة المركبة في قاعدة البيانات
    $carModel->update($id, [
        'status_id' => $statusId
    ]);

    //هنا نضيف الكود الخاص بإضافة الملاحظة

    // إضافة رسالة نجاح
    session()->setFlashdata('success', 'تم تحديث حالة المركبة بنجاح');
    
    
    // إعادة التوجيه إلى صفحة تفاصيل السيارة بعد التحديث
    return redirect()->to('test');
}

}

