<?php

namespace App\Controllers;

use App\Models\StatusModel;
use App\Models\VehicleLogModel;
use App\Models\VehicleModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Vehicles extends BaseController
{
    /** Fleet board: readiness, search, filter and the vehicles table. */
    public function index()
    {
        $term     = clean_text($this->request->getGet('q'));
        $statusId = (int) $this->request->getGet('status'); // 0 = all

        $vehicles = new VehicleModel();
        $fleet    = $vehicles->fleet();
        $ready    = count(array_filter(
            $fleet,
            static fn (array $v): bool => (int) $v['status_id'] === StatusModel::IN_SERVICE
        ));

        return view('vehicles/index', [
            'title'    => 'لوحة الأسطول',
            'vehicles' => $vehicles->search($term, $statusId),
            'fleet'    => $fleet,
            'total'    => count($fleet),
            'ready'    => $ready,
            'out'      => count($fleet) - $ready,
            'term'     => $term,
            'statusId' => $statusId,
        ]);
    }

    /** Form for a new vehicle. */
    public function new()
    {
        return view('vehicles/form', [
            'title'    => 'تسجيل مركبة',
            'statuses' => (new StatusModel())->findAll(),
        ]);
    }

    public function create()
    {
        $data = [
            'plate'     => $this->field('plate'),
            'name'      => $this->field('name'),
            'year'      => $this->field('year'),
            'status_id' => $this->field('status_id'),
            'notes'     => $this->note(),
        ];

        if (! $this->validateData($data, $this->vehicleRules() + $this->statusRules(), $this->messages())) {
            return $this->backWithErrors('/vehicles/new');
        }

        $vehicleId = (int) (new VehicleModel())->insert([
            'plate_no'   => $data['plate'],
            'car_type'   => $data['name'],
            'model_year' => $data['year'],
            'status_id'  => (int) $data['status_id'],
        ]);

        (new VehicleLogModel())->add($vehicleId, $data['notes']);

        return redirect()->to('/vehicles')->with('success', 'تم حفظ المركبة.');
    }

    /** One vehicle: its data, a form to change its status, and its history. */
    public function show(string $id)
    {
        $vehicle = $this->findOr404($id);

        return view('vehicles/show', [
            'title'    => 'تفاصيل المركبة',
            'vehicle'  => $vehicle,
            'statuses' => (new StatusModel())->findAll(),
            'log'      => (new VehicleLogModel())->forVehicle((int) $vehicle['id']),
        ]);
    }

    public function updateStatus(string $id)
    {
        $vehicle = $this->findOr404($id);

        $data = [
            'status_id' => $this->field('status_id'),
            'notes'     => $this->note(),
        ];

        if (! $this->validateData($data, $this->statusRules(), $this->messages())) {
            return $this->backWithErrors('/vehicles/' . $vehicle['id']);
        }

        (new VehicleModel())->update($vehicle['id'], ['status_id' => (int) $data['status_id']]);
        (new VehicleLogModel())->add((int) $vehicle['id'], $data['notes']);

        return redirect()->to('/vehicles/' . $vehicle['id'])->with('success', 'تم حفظ التحديث.');
    }

    // ---------------------------------------------------------------- helpers

    private function findOr404(string $id): array
    {
        $vehicle = (new VehicleModel())->findWithStatus((int) $id);

        if ($vehicle === null) {
            throw PageNotFoundException::forPageNotFound('المركبة غير موجودة.');
        }

        return $vehicle;
    }

    /** A one-line text field from the submitted form, cleaned before it is checked and saved. */
    private function field(string $name): string
    {
        return clean_text($this->request->getPost($name));
    }

    /** The note may have several lines, so only its ends are trimmed. */
    private function note(): string
    {
        $note = $this->request->getPost('notes');

        return is_string($note) ? trim($note) : '';
    }

    /** Reopen the form with what the user typed and a message under each wrong field. */
    private function backWithErrors(string $formUrl)
    {
        return redirect()->to($formUrl)->withInput()->with('errors', $this->validator->getErrors());
    }

    private function vehicleRules(): array
    {
        return [
            'plate' => 'required|max_length[50]|is_unique[car_details.plate_no]',
            'name'  => 'required|max_length[50]',
            'year'  => 'required|is_natural|greater_than_equal_to[1970]|less_than_equal_to[' . ((int) date('Y') + 1) . ']',
        ];
    }

    private function statusRules(): array
    {
        return [
            'status_id' => 'required|is_not_unique[car_status.id]',
            'notes'     => 'permit_empty|max_length[1000]',
        ];
    }

    private function messages(): array
    {
        return [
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
                'is_natural'            => 'سنة الصنع يجب أن تكون رقماً.',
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
    }
}
