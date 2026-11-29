
<?php

require_once __DIR__ . '/../Models/Payment.php';
require_once __DIR__ . '/../Core/BaseController.php';

class BalanceMonitoringController extends \BaseController
{
    private \Payment $paymentModel;

    public function __construct()
    {
        $this->paymentModel = new \Payment();
    }

    public function index(): void
    {
        $assessments = $this->paymentModel->getAssessments();

        $this->view('payments/balance-monitoring', [
            'title' => 'Balance Monitoring',
            'assessments' => $assessments
        ]);
    }
}
