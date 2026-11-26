<?php

use App\Models\Employee;
use App\Models\Location;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function employeeOutsideTheirOffice(): Employee
{
    $location = Location::factory()->create([
        'coordinates' => ['north' => 25.0, 'south' => 24.0, 'east' => 47.0, 'west' => 46.0],
    ]);

    return Employee::factory()->create([
        'tenant_id' => $location->tenant_id,
        'location_id' => $location->id,
        'allow_remote_checkin' => false,
        'allow_any_location_checkin' => false,
        'device_fingerprint' => 'fp-abc',
    ]);
}

it('answers in the language the app asks for', function (string $language, string $message) {
    $this->actingAs(employeeOutsideTheirOffice(), 'sanctum')
        ->withHeader('Accept-Language', $language)
        ->postJson(route('api.employee.attendance.punch'), ['type' => 'check_in', 'latitude' => 30.0, 'longitude' => 31.0])
        ->assertUnprocessable()
        ->assertJsonPath('errors.location.0', $message);
})->with([
    'arabic' => ['ar', 'أنت لست داخل موقعك المحدد.'],
    'english' => ['en', 'You are not within your assigned location.'],
    'unsupported falls back to english' => ['fr', 'You are not within your assigned location.'],
]);

it('translates Laravel validation messages too', function () {
    $this->actingAs(employeeOutsideTheirOffice(), 'sanctum')
        ->withHeader('Accept-Language', 'ar')
        ->postJson(route('api.employee.attendance.punch'), [])
        ->assertUnprocessable()
        ->assertJsonPath('errors.type.0', 'حقل النوع مطلوب.');
});

it('uses Arabic dual and plural forms for durations', function (int $minutes, string $expected) {
    app()->setLocale('ar');

    expect(trans_choice(':count minute|:count minutes', $minutes))->toBe($expected);
})->with([
    [1, 'دقيقة'],
    [2, 'دقيقتان'],
    [5, '5 دقائق'],
    [30, '30 دقيقة'],
]);

it('has an Arabic translation for every message the employee API can send', function () {
    $files = [
        ...glob(app_path('Http/Controllers/Api/*.php')),
        ...glob(app_path('Http/Controllers/Api/Ticketing/*.php')),
        ...glob(app_path('Http/Middleware/EnsureApi*.php')),
        app_path('Services/AttendancePunchService.php'),
        app_path('Services/TicketService.php'),
        base_path('bootstrap/app.php'),
    ];
    $arabic = json_decode(file_get_contents(lang_path('ar.json')), true);

    $missing = collect($files)
        ->flatMap(function (string $file) {
            preg_match_all("/(?:__|trans_choice)\\('((?:[^'\\\\]|\\\\.)+)'/", file_get_contents($file), $m);

            return $m[1];
        })
        ->map(fn (string $key) => stripslashes($key))
        ->reject(fn (string $key) => isset($arabic[$key]))
        ->unique()
        ->values();

    expect($missing->all())->toBe([]);
});
