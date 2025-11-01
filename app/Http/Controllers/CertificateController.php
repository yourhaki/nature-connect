<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use App\Models\Certificate;
use App\NotificationClass;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class CertificateController extends Controller
{
    protected $user;
    protected $upcomingActivities;
    public function __construct()
    {
        $this->user = Auth::user();
        $this->upcomingActivities = (new NotificationClass())->getNotification();
    }
    public function index()
    {
        $certificates = Certificate::where('user_id', $this->user->id)
            ->latest()
            ->get();

        return view('certificates.index', [
            'user' => $this->user,
            'certificates' => $certificates,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function viewCertificate(Certificate $certificate)
    {

        return view('certificates.certificate', [
            'certificate' => $certificate,
            'user' => $this->user,
            'upcomingActivities' => $this->upcomingActivities
        ]);
    }
    public function downloadCertificate(Certificate $certificate)
    {
        $data = [
            'firstName' => $this->user->first_name,
            'lastName' => $this->user->last_name,
            'title' => $certificate->registeredActivity->activity->title,
            'date' => Carbon::parse($certificate->registeredActivity->activity->date)->format('F j, Y'),
            'image' => public_path('assets/certification.png')
        ];

        $pdf = Pdf::loadView('certificates.download', $data);
        $pdf->setPaper('A4', 'landscape');
        return $pdf->download('certificate-' . str_replace(' ', '-', $data['firstName'] . ' ' . $data['lastName']) . '.pdf');
    }
}
