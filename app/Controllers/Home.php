<?php

namespace App\Controllers;
use App\Models\Cardetails;

class Home extends BaseController
{
    protected $helpers = ['url', 'form'];

    // دالة لعرض الصفحة الرئيسية مع الفورم
    public function index()
    {
        return view('page1');
    }

    // دالة لحفظ بيانات السيارة
    public function car_post()
    {
        $car_details = new Cardetails();

        // الحصول على البيانات المدخلة من الفورم
        $data = [
            'plate_no' => $this->request->getVar('plate'),
            'car_type' => $this->request->getVar('name'),
            'model_year' => $this->request->getVar('year')
        ];

        // إدخال البيانات في قاعدة البيانات
        $car_details->insert($data);

        // إعادة التوجيه إلى صفحة العرض مع رسالة نجاح
        return redirect()->to('/form')->with('success', 'تم إضافة السيارة بنجاح');
    }

    // دالة لعرض البيانات من قاعدة البيانات في page2
    public function page2()
    {
        $car_details = new Cardetails();

        // جلب جميع البيانات من جدول car_details
        $data['cars'] = $car_details->findAll();

        // تمرير البيانات إلى view
        return view('page2', $data);
    }
}
