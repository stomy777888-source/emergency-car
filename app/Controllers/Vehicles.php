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
            'since'    => (new VehicleLogModel())->lastStatusChanges(),
            'term'     => $term,
            'statusId' => $statusId,
        ]);
    }

    /** Form for a new vehicle. */
    public function new()
    {
        return view('vehicles/form', [
            'title'    => 'تسجيل مركبة',
            'vehicle'  => null,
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

        $statusId = (int) $data['status_id'];

        // The vehicle and its first history entry are saved together, or not at all.
        $db = db_connect();
        $db->transException(true)->transStart(); // without transException, a failed query is hidden

        $vehicleId = (int) (new VehicleModel())->insert([
            'plate_no'   => $data['plate'],
            'car_type'   => $data['name'],
            'model_year' => $data['year'],
            'status_id'  => $statusId,
        ]);
        (new VehicleLogModel())->add($vehicleId, $data['notes'], $statusId);

        $db->transComplete();

        return redirect()->to('/vehicles')->with('success', 'تم حفظ المركبة ' . $data['plate'] . '.');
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

    /** Form to correct a vehicle's data. The status has its own form on the vehicle's page. */
    public function edit(string $id)
    {
        return view('vehicles/form', [
            'title'   => 'تعديل المركبة',
            'vehicle' => $this->findOr404($id),
        ]);
    }

    public function update(string $id)
    {
        $vehicle = $this->findOr404($id);
        $url     = '/vehicles/' . $vehicle['id'];

        $data = [
            'plate' => $this->field('plate'),
            'name'  => $this->field('name'),
            'year'  => $this->field('year'),
        ];

        if (! $this->validateData($data, $this->vehicleRules((int) $vehicle['id']), $this->messages())) {
            return $this->backWithErrors($url . '/edit');
        }

        (new VehicleModel())->update($vehicle['id'], [
            'plate_no'   => $data['plate'],
            'car_type'   => $data['name'],
            'model_year' => $data['year'],
        ]);

        return redirect()->to($url)->with('success', 'تم حفظ التعديلات.');
    }

    /** Change the status, add a note, or both. */
    public function updateStatus(string $id)
    {
        $vehicle = $this->findOr404($id);
        $url     = '/vehicles/' . $vehicle['id'];

        $data = [
            'status_id' => $this->field('status_id'),
            'notes'     => $this->note(),
        ];

        if (! $this->validateData($data, $this->statusRules(), $this->messages())) {
            return $this->backWithErrors($url);
        }

        $statusId = (int) $data['status_id'];
        $changed  = $statusId !== (int) $vehicle['status_id'];

        if (! $changed && $data['notes'] === '') {
            return redirect()->to($url)->with('error', 'لم يتغيّر شيء. اختر حالة مختلفة أو اكتب ملاحظة.');
        }

        // The new status and its history entry are saved together, or not at all.
        $db = db_connect();
        $db->transException(true)->transStart();

        if ($changed) {
            (new VehicleModel())->update($vehicle['id'], ['status_id' => $statusId]);
        }
        (new VehicleLogModel())->add((int) $vehicle['id'], $data['notes'], $changed ? $statusId : null);

        $db->transComplete();

        return redirect()->to($url)->with('success', $changed ? 'تم تغيير الحالة.' : 'تمت إضافة الملاحظة.');
    }

    /** Remove a vehicle. The database removes its history with it (ON DELETE CASCADE). */
    public function delete(string $id)
    {
        $vehicle = $this->findOr404($id);

        (new VehicleModel())->delete($vehicle['id']);

        return redirect()->to('/vehicles')->with('success', 'تم حذف المركبة ' . $vehicle['plate_no'] . '.');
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

    /** @param int $ignoreId the vehicle being edited, which may keep its own plate */
    private function vehicleRules(int $ignoreId = 0): array
    {
        return [
            'plate' => "required|max_length[50]|is_unique[car_details.plate_no,id,{$ignoreId}]",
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
