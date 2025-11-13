<?php

namespace App\Controllers;
use App\Models\Cardetails;

class Home extends BaseController
{
    protected $helpers = ['url', 'form'];

    public function index()
    {
        return view('page1');
    }

    public function car_post()
    {
        $car_details = new Cardetails();
        $data = [
            'plate_no' => $this->request->getVar('plate'),
            'car_type' => $this->request->getVar('name'),
            'model_year' => $this->request->getVar('year')
        ];
        $inserted_id = $car_details->insert($data);

        //return view('page1');
    }

    public function page2()
    {
        
        return view('page2');
    }
}
