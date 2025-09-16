<?php


namespace Modules\DashboardModule\Services\Statistics;


use Modules\PurchaseModule\Repositories\Purchase\PurchaseRepository;
use Modules\PurchaseModule\Repositories\PurchaseReturn\PurchaseReturnRepository;
use Modules\SaleModule\Entities\Sale;
use Modules\SaleModule\Repositories\Sale\SaleRepository;
use Modules\SaleModule\Repositories\SaleReturn\SaleReturnRepository;
use Modules\TransactionModule\Repositories\Export\ExportRepository;
use Modules\TransactionModule\Repositories\Import\ImportRepository;

class StatisticsService
{
    use StatisticsServiceHelper;

    public function __construct()
    {
    }

    public function statistics(array $data)
    {
        $response = [];


        return return_msg(true,"",$response);
    }
}
