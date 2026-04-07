<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Customer;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $date = trim((string) $request->query('date', ''));

        $appointments = Appointment::query()
            ->with('customer')
            ->when($date !== '', fn ($query) => $query->whereDate('appointment_date', $date))
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->paginate(10)
            ->withQueryString();

        return view('appointments.index', [
            'appointments' => $appointments,
            'date' => $date,
        ]);
    }

    public function create(): View
    {
        return view('appointments.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'customer_name' => ['required', 'string', 'max:120'],
                'appointment_date' => ['required', 'date', 'after_or_equal:today'],
                'appointment_time' => ['required', 'date_format:H:i'],
            ],
            [
                'customer_name.required' => 'Vui lòng nhập tên khách hàng.',
                'appointment_date.required' => 'Vui lòng chọn ngày đặt lịch.',
                'appointment_date.after_or_equal' => 'Không thể đặt lịch trong quá khứ.',
                'appointment_time.required' => 'Vui lòng chọn giờ đặt lịch.',
                'appointment_time.date_format' => 'Giờ đặt lịch không hợp lệ.',
            ]
        );

        $appointmentDateTime = Carbon::createFromFormat(
            'Y-m-d H:i',
            $validated['appointment_date'] . ' ' . $validated['appointment_time'],
            config('app.timezone')
        );

        if ($appointmentDateTime->lt(now())) {
            return back()
                ->withErrors(['appointment_time' => 'Không thể đặt lịch trong quá khứ.'])
                ->withInput();
        }

        $hasConflict = Appointment::query()
            ->whereDate('appointment_date', $validated['appointment_date'])
            ->whereTime('appointment_time', $validated['appointment_time'])
            ->where('status', Appointment::STATUS_BOOKED)
            ->exists();

        if ($hasConflict) {
            return back()
                ->withErrors(['appointment_time' => 'Khung giờ này đã có người đặt.'])
                ->withInput();
        }

        $customer = Customer::firstOrCreate([
            'name' => $validated['customer_name'],
        ]);

        Appointment::create([
            'customer_id' => $customer->id,
            'appointment_date' => $validated['appointment_date'],
            'appointment_time' => $validated['appointment_time'],
            'status' => Appointment::STATUS_BOOKED,
        ]);

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Đặt lịch thành công.');
    }

    public function cancel(Appointment $appointment): RedirectResponse
    {
        if ($appointment->status === Appointment::STATUS_CANCELED) {
            return redirect()
                ->route('appointments.index')
                ->with('warning', 'Lịch hẹn này đã bị hủy trước đó.');
        }

        $appointment->update([
            'status' => Appointment::STATUS_CANCELED,
        ]);

        return redirect()
            ->route('appointments.index')
            ->with('success', 'Đã hủy lịch hẹn.');
    }
}
