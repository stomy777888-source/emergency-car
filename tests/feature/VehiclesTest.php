<?php

namespace Tests\Feature;

use App\Database\Seeds\StatusSeeder;
use App\Models\StatusModel;
use CodeIgniter\Database\Exceptions\DatabaseException;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\TestResponse;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Sends real requests through the routes, filters, controllers and models.
 * Every test starts with freshly built tables in the test database (see app/Config/Database.php).
 *
 * @internal
 */
final class VehiclesTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $seed      = StatusSeeder::class;

    // ------------------------------------------------------------------ board

    public function testBoardShowsHowManyVehiclesAreReady(): void
    {
        $this->addVehicle('أ ب ح 1');
        $this->addVehicle('أ ب ح 2');
        $this->addVehicle('أ ب ح 3', StatusModel::OUT_OF_SERVICE);

        $page = $this->get('vehicles');

        $page->assertOK();
        $page->assertSee('2', 'strong');
        $page->assertSee('من 3 مركبات داخل الخدمة');
        $page->assertSee('67%');
    }

    public function testEmptyFleetInvitesTheUserToAddAVehicle(): void
    {
        $this->get('vehicles')->assertSee('لم تُسجَّل أي مركبة بعد');
    }

    public function testBoardShowsHowLongAVehicleHasBeenOut(): void
    {
        $id = $this->addVehicle('أ ب ح 1', StatusModel::OUT_OF_SERVICE);
        $this->db->table('car_notes')->insert([
            'car_detail_id' => $id,
            'status_id'     => StatusModel::OUT_OF_SERVICE,
            'note_text'     => '',
            'created_at'    => date('Y-m-d H:i:s', strtotime('-3 days')),
        ]);

        $this->get('vehicles')->assertSee('منذ 3 أيام');
    }

    public function testSearchLooksInPlatesAndNames(): void
    {
        $this->addVehicle('أ ب ح 1024', name: 'مرسيدس');
        $this->addVehicle('د ر س 2208', name: 'تويوتا');

        $byPlate = $this->get('vehicles', ['q' => '١٠٢٤']); // typed with Arabic digits
        $byPlate->assertSee('أ ب ح 1024', 'td');
        $byPlate->assertDontSee('د ر س 2208', 'td');

        $byName = $this->get('vehicles', ['q' => 'تويو']);
        $byName->assertSee('د ر س 2208', 'td');
        $byName->assertDontSee('أ ب ح 1024', 'td');
    }

    public function testPercentSignInSearchIsAnOrdinaryCharacter(): void
    {
        $this->addVehicle('أ ب ح 1024');

        $this->get('vehicles', ['q' => '%'])->assertSee('لا توجد مركبات مطابقة');
    }

    public function testFilterByStatus(): void
    {
        $this->addVehicle('أ ب ح 1');
        $this->addVehicle('أ ب ح 2', StatusModel::OUT_OF_SERVICE);

        $page = $this->get('vehicles', ['status' => StatusModel::OUT_OF_SERVICE]);

        $page->assertSee('أ ب ح 2', 'td');
        $page->assertDontSee('أ ب ح 1', 'td');
    }

    // --------------------------------------------------------------- register

    public function testNewVehicleIsSavedWithItsFirstHistoryEntry(): void
    {
        $response = $this->submit('vehicles', $this->form());

        $response->assertRedirectTo('vehicles');
        $this->seeInDatabase('car_details', ['plate_no' => 'أ ب ح 1024', 'car_type' => 'مرسيدس', 'model_year' => '2023']);
        $this->seeInDatabase('car_notes', ['status_id' => StatusModel::IN_SERVICE, 'note_text' => 'فحص أولي']);
    }

    public function testSamePlateTypedDifferentlyIsStillADuplicate(): void
    {
        $this->addVehicle('أ ب ح 1024');

        $response = $this->submit('vehicles', $this->form(['plate' => '  أ ب  ح ١٠٢٤ ']));

        $response->assertRedirectTo('vehicles/new');
        $this->assertArrayHasKey('plate', session('errors'));
        $this->seeNumRecords(1, 'car_details', []);
    }

    public function testFailedSaveIsNeverReportedAsSaved(): void
    {
        $this->db->query('RENAME TABLE car_notes TO car_notes_away'); // the history entry cannot be written

        try {
            $this->submit('vehicles', $this->form());
            $this->fail('The error was hidden from the user.');
        } catch (DatabaseException) {
            $this->seeNumRecords(0, 'car_details', []); // the vehicle was rolled back with it
        } finally {
            $this->db->query('RENAME TABLE car_notes_away TO car_notes');
            $this->db->resetTransStatus(); // the other tests share this connection
        }
    }

    #[DataProvider('invalidForms')]
    public function testInvalidFormIsRefused(array $changes, string $wrongField): void
    {
        $response = $this->submit('vehicles', $this->form($changes));

        $response->assertRedirectTo('vehicles/new');
        $this->assertSame([$wrongField], array_keys(session('errors')));
        $this->seeNumRecords(0, 'car_details', []);
    }

    public static function invalidForms(): iterable
    {
        yield 'no plate'         => [['plate' => ' '], 'plate'];
        yield 'no name'          => [['name' => ''], 'name'];
        yield 'year is text'     => [['year' => 'abcd'], 'year'];
        yield 'year too old'     => [['year' => '1969'], 'year'];
        yield 'year too far'     => [['year' => (string) ((int) date('Y') + 2)], 'year'];
        yield 'unknown status'   => [['status_id' => '9'], 'status_id'];
        yield 'very long note'   => [['notes' => str_repeat('أ', 1001)], 'notes'];
        yield 'plate is a list'  => [['plate' => ['x']], 'plate'];
    }

    // ------------------------------------------------------------------- edit

    public function testVehicleCanBeEditedAndKeepItsPlate(): void
    {
        $id = $this->addVehicle('أ ب ح 1024', year: '2020');

        $response = $this->submit("vehicles/{$id}", ['plate' => 'أ ب ح 1024', 'name' => 'تويوتا', 'year' => '2021']);

        $response->assertRedirectTo("vehicles/{$id}");
        $this->seeInDatabase('car_details', ['id' => $id, 'car_type' => 'تويوتا', 'model_year' => '2021']);
    }

    public function testEditCannotTakeAnotherVehiclesPlate(): void
    {
        $this->addVehicle('أ ب ح 1');
        $id = $this->addVehicle('أ ب ح 2');

        $response = $this->submit("vehicles/{$id}", ['plate' => 'أ ب ح 1', 'name' => 'تويوتا', 'year' => '2021']);

        $response->assertRedirectTo("vehicles/{$id}/edit");
        $this->seeInDatabase('car_details', ['id' => $id, 'plate_no' => 'أ ب ح 2']);
    }

    // ----------------------------------------------------------------- status

    public function testStatusChangeIsRecordedInTheHistory(): void
    {
        $id = $this->addVehicle('أ ب ح 1');

        $response = $this->submit("vehicles/{$id}/status", ['status_id' => StatusModel::OUT_OF_SERVICE, 'notes' => 'عطل في المكابح']);

        $response->assertRedirectTo("vehicles/{$id}");
        $this->seeInDatabase('car_details', ['id' => $id, 'status_id' => StatusModel::OUT_OF_SERVICE]);
        $this->seeInDatabase('car_notes', ['car_detail_id' => $id, 'status_id' => StatusModel::OUT_OF_SERVICE, 'note_text' => 'عطل في المكابح']);
    }

    public function testNoteAloneDoesNotCountAsAStatusChange(): void
    {
        $id = $this->addVehicle('أ ب ح 1');

        $this->submit("vehicles/{$id}/status", ['status_id' => StatusModel::IN_SERVICE, 'notes' => 'غسيل']);

        $this->seeInDatabase('car_notes', ['car_detail_id' => $id, 'status_id' => null, 'note_text' => 'غسيل']);
    }

    public function testSavingWithoutAnyChangeAddsNothing(): void
    {
        $id = $this->addVehicle('أ ب ح 1');

        $response = $this->submit("vehicles/{$id}/status", ['status_id' => StatusModel::IN_SERVICE, 'notes' => '']);

        $response->assertSessionHas('error');
        $this->seeNumRecords(0, 'car_notes', []);
    }

    // ----------------------------------------------------------------- delete

    public function testDeletingAVehicleRemovesItsHistory(): void
    {
        $id = $this->addVehicle('أ ب ح 1');
        $this->submit("vehicles/{$id}/status", ['status_id' => StatusModel::IN_SERVICE, 'notes' => 'ملاحظة']);

        $response = $this->submit("vehicles/{$id}/delete");

        $response->assertRedirectTo('vehicles');
        $this->seeNumRecords(0, 'car_details', []);
        $this->seeNumRecords(0, 'car_notes', []);
    }

    // ----------------------------------------------------------------- safety

    public function testFormWithoutCsrfTokenIsRefused(): void
    {
        $this->post('vehicles', $this->form());

        $this->seeNumRecords(0, 'car_details', []);
    }

    public function testTextFromUsersIsEscaped(): void
    {
        $id = $this->addVehicle('أ ب ح 1', name: '<script>alert(1)</script>');

        $page = $this->get("vehicles/{$id}");

        $page->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;');
        $this->assertStringNotContainsString('<script>alert(1)', $page->getBody());
    }

    public function testUnknownVehicleIsNotFound(): void
    {
        $this->expectException(PageNotFoundException::class);

        $this->get('vehicles/999');
    }

    #[DataProvider('oldAddresses')]
    public function testOldAddressesStillWork(string $old, string $new): void
    {
        $this->get($old)->assertRedirectTo($new);
    }

    public static function oldAddresses(): iterable
    {
        yield ['/', 'vehicles'];
        yield ['test', 'vehicles'];
        yield ['form', 'vehicles/new'];
        yield ['car_details/7', 'vehicles/7'];
    }

    // ---------------------------------------------------------------- helpers

    private function addVehicle(
        string $plate,
        int $statusId = StatusModel::IN_SERVICE,
        string $name = 'مرسيدس',
        string $year = '2023',
    ): int {
        $this->db->table('car_details')->insert([
            'plate_no'   => $plate,
            'car_type'   => $name,
            'model_year' => $year,
            'status_id'  => $statusId,
        ]);

        return $this->db->insertID();
    }

    /** A form for a new vehicle that is filled in correctly, with some fields changed. */
    private function form(array $changes = []): array
    {
        return $changes + [
            'plate'     => 'أ ب ح 1024',
            'name'      => 'مرسيدس',
            'year'      => '2023',
            'status_id' => (string) StatusModel::IN_SERVICE,
            'notes'     => 'فحص أولي',
        ];
    }

    /** Post a form the way the browser does, with its CSRF token. */
    private function submit(string $path, array $data = []): TestResponse
    {
        return $this->post($path, $data + [csrf_token() => csrf_hash()]);
    }
}
