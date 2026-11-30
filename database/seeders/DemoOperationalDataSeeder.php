<?php

namespace Database\Seeders;

use App\Models\AccountingPeriod;
use App\Models\BankAccount;
use App\Models\Booking;
use App\Models\Branch;
use App\Models\ChartOfAccount;
use App\Models\Company;
use App\Models\Consignment;
use App\Models\Customer;
use App\Models\CustomerContract;
use App\Models\CustomerInvoice;
use App\Models\CustomerPayment;
use App\Models\Driver;
use App\Models\DriverAdvance;
use App\Models\DriverSettlement;
use App\Models\FinancialYear;
use App\Models\FuelCard;
use App\Models\FuelEntry;
use App\Models\FuelStation;
use App\Models\FuelSupplier;
use App\Models\GoodsReceiptNote;
use App\Models\GoodsReceiptNoteItem;
use App\Models\InventoryCategory;
use App\Models\InventoryItem;
use App\Models\JobCard;
use App\Models\JournalVoucher;
use App\Models\JournalVoucherItem;
use App\Models\MaintenanceAlert;
use App\Models\OwnerContract;
use App\Models\OwnerLedger;
use App\Models\OwnerPayment;
use App\Models\OwnerSettlement;
use App\Models\ProofOfDelivery;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Quotation;
use App\Models\StockLedgerEntry;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Supplier;
use App\Models\SupplierBill;
use App\Models\Trip;
use App\Models\TripCheckpoint;
use App\Models\TripConsignment;
use App\Models\TripExpense;
use App\Models\TripResource;
use App\Models\UnitOfMeasurement;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\VehicleOwner;
use App\Models\Warehouse;
use App\Models\WarehouseStock;
use App\Services\ChartOfAccountsService;
use App\Services\TenantContextService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoOperationalDataSeeder extends Seeder
{
    /**
     * Seed realistic end-to-end operational, financial, inventory, and portal data
     * for Falcon Express Cargo Ltd (FEC) and Indus Freight Logistics (IFL).
     */
    public function run(): void
    {
        $companyA = Company::withoutGlobalScopes()->where('code', 'FEC')->first();
        if (!$companyA) {
            return;
        }

        $branchLHR = Branch::withoutGlobalScopes()->where('company_id', $companyA->id)->where('code', 'FEC-LHR')->first();
        $branchKHI = Branch::withoutGlobalScopes()->where('company_id', $companyA->id)->where('code', 'FEC-KHI')->first();
        $ownerUser = User::withoutGlobalScopes()->where('email', 'owner@falconexpress.com')->first();

        if (!$branchLHR || !$branchKHI || !$ownerUser) {
            return;
        }

        app(TenantContextService::class)->setTenantContext($companyA, $branchLHR);

        // 1. Seed Chart of Accounts & Bank/Cash Accounts
        app(ChartOfAccountsService::class)->seedDefaultChartOfAccounts($companyA);

        $companyB = Company::withoutGlobalScopes()->where('code', 'IFL')->first();
        if ($companyB) {
            app(ChartOfAccountsService::class)->seedDefaultChartOfAccounts($companyB);
        }

        $bankCoa = ChartOfAccount::withoutGlobalScopes()
            ->where('company_id', $companyA->id)
            ->where('account_code', ChartOfAccount::CODE_BANK_ACCOUNTS)
            ->first();
        $cashCoa = ChartOfAccount::withoutGlobalScopes()
            ->where('company_id', $companyA->id)
            ->where('account_code', ChartOfAccount::CODE_CASH_IN_HAND)
            ->first();
        $arCoa = ChartOfAccount::withoutGlobalScopes()
            ->where('company_id', $companyA->id)
            ->where('account_code', ChartOfAccount::CODE_ACCOUNTS_RECEIVABLE)
            ->first();
        $revCoa = ChartOfAccount::withoutGlobalScopes()
            ->where('company_id', $companyA->id)
            ->where('account_type', ChartOfAccount::TYPE_REVENUE)
            ->first();

        $hblBank = BankAccount::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'account_number' => '0042-79014822-03'],
            [
                'branch_id' => $branchLHR->id,
                'chart_of_account_id' => $bankCoa?->id,
                'account_name' => 'HBL Corporate Freight Operations',
                'account_type' => BankAccount::TYPE_BANK,
                'bank_name' => 'Habib Bank Limited (HBL)',
                'branch_name' => 'Gulberg Corporate Branch, Lahore',
                'iban' => 'PK36HABB0000427901482203',
                'currency' => 'PKR',
                'opening_balance' => 4500000.00,
                'current_balance' => 5120000.00,
                'is_active' => true,
            ]
        );

        BankAccount::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'account_number' => 'CASH-LHR-01'],
            [
                'branch_id' => $branchLHR->id,
                'chart_of_account_id' => $cashCoa?->id,
                'account_name' => 'Lahore Hub Voyage Cash Counter',
                'account_type' => BankAccount::TYPE_CASH_IN_HAND,
                'bank_name' => 'Cash Vault',
                'branch_name' => 'Lahore Central Terminal',
                'currency' => 'PKR',
                'opening_balance' => 500000.00,
                'current_balance' => 435000.00,
                'is_active' => true,
            ]
        );

        // 2. Third-Party Vehicle Owners & Contracts
        $owner1 = VehicleOwner::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'cnic_number' => '35202-8412945-1'],
            [
                'name' => 'Haji Muhammad Akram Awan',
                'company_name' => 'Awan Goods Fleet Associates',
                'phone' => '+92-300-4411229',
                'email' => 'akram@awanfleet.pk',
                'city' => 'Lahore',
                'address' => 'Bund Road Truck Stand, Lahore',
                'bank_name' => 'Meezan Bank',
                'bank_account_title' => 'Awan Goods Fleet Associates',
                'bank_account_number' => '0201-0105829104',
                'bank_iban' => 'PK81MEZN0002010105829104',
                'tax_number' => 'NTN-3391824-7',
                'status' => 'active',
            ]
        );

        $owner2 = VehicleOwner::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'cnic_number' => '42201-6629104-3'],
            [
                'name' => 'Sardar Sheraz Mengal',
                'company_name' => 'Mengal Port Carriers',
                'phone' => '+92-333-2199884',
                'email' => 'sheraz@mengalcarriers.pk',
                'city' => 'Karachi',
                'address' => 'Hawksbay Truck Mauripur, Karachi',
                'bank_name' => 'UBL',
                'bank_account_title' => 'Mengal Port Carriers',
                'bank_account_number' => '0109-248192014',
                'status' => 'active',
            ]
        );

        $ownerContract1 = OwnerContract::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'contract_number' => 'FEC-OC-2026-001'],
            [
                'vehicle_owner_id' => $owner1->id,
                'payment_model' => OwnerContract::MODEL_PERCENTAGE_OF_FREIGHT,
                'rate_amount' => 0,
                'freight_percentage' => 85.00,
                'commission_percentage' => 15.00,
                'deduct_fuel' => true,
                'deduct_toll_taxes' => false,
                'deduct_advances' => true,
                'route_origin' => 'Lahore',
                'route_destination' => 'Karachi',
                'start_date' => now()->subMonths(3)->toDateString(),
                'end_date' => now()->addMonths(9)->toDateString(),
                'status' => 'active',
            ]
        );

        // 3. Commercial Drivers
        $driver1 = Driver::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'cnic_number' => '35201-4455667-1'],
            [
                'branch_id' => $branchLHR->id,
                'name' => 'Ustad Ghulam Rasool',
                'father_name' => 'Bashir Ahmad',
                'phone' => '+92-301-4488221',
                'license_number' => 'LHR-HTV-884920',
                'license_category' => 'HTV / PSV',
                'license_expiry_date' => now()->addMonths(18)->toDateString(),
                'license_issuing_authority' => 'City Traffic Police Lahore',
                'employment_type' => 'permanent',
                'basic_salary' => 45000.00,
                'per_trip_allowance' => 8000.00,
                'daily_batta' => 1500.00,
                'status' => Driver::STATUS_ON_TRIP,
            ]
        );

        $driver2 = Driver::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'cnic_number' => '42101-7788991-5'],
            [
                'branch_id' => $branchKHI->id,
                'name' => 'Muhammad Nawaz Khan',
                'father_name' => 'Dilawar Khan',
                'phone' => '+92-345-8821904',
                'license_number' => 'KHI-HTV-551209',
                'license_category' => 'HTV',
                'license_expiry_date' => now()->addMonths(10)->toDateString(),
                'license_issuing_authority' => 'Sindh Driving License Branch',
                'employment_type' => 'permanent',
                'basic_salary' => 42000.00,
                'per_trip_allowance' => 7500.00,
                'daily_batta' => 1500.00,
                'status' => Driver::STATUS_AVAILABLE,
            ]
        );

        $driver3 = Driver::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'cnic_number' => '36302-9911223-7'],
            [
                'branch_id' => $branchLHR->id,
                'name' => 'Zafar Iqbal Baloch',
                'father_name' => 'Kareem Bakhsh',
                'phone' => '+92-302-7733119',
                'license_number' => 'MLT-HTV-330912',
                'license_category' => 'HTV',
                'license_expiry_date' => now()->addDays(18)->toDateString(),
                'license_issuing_authority' => 'Traffic Police Multan',
                'employment_type' => 'contractual',
                'basic_salary' => 0.00,
                'per_trip_allowance' => 10000.00,
                'daily_batta' => 1500.00,
                'status' => Driver::STATUS_AVAILABLE,
            ]
        );

        // 4. Fleet Vehicles (Company-Owned + Market-Attached)
        $vehicle1 = Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'registration_number' => 'TLJ-8842'],
            [
                'branch_id' => $branchLHR->id,
                'fleet_number' => 'FEC-FLT-001',
                'ownership_type' => Vehicle::OWNERSHIP_COMPANY,
                'vehicle_category' => 'HCV',
                'vehicle_type' => 'TRAILER_22W',
                'make' => 'Hino',
                'model' => 'FM8J 500 Prime Mover',
                'manufacturing_year' => 2023,
                'chassis_number' => 'JHDFM8JLPXX104921',
                'engine_number' => 'J08E-TW49182',
                'payload_capacity_tons' => 45.00,
                'volume_capacity_cbm' => 92.00,
                'fuel_type' => 'DIESEL',
                'fuel_tank_capacity_liters' => 450.00,
                'current_odometer_km' => 148620,
                'registration_expiry_date' => now()->addMonths(11)->toDateString(),
                'insurance_expiry_date' => now()->addMonths(8)->toDateString(),
                'fitness_expiry_date' => now()->addMonths(6)->toDateString(),
                'route_permit_expiry_date' => now()->addMonths(9)->toDateString(),
                'status' => Vehicle::STATUS_ON_TRIP,
                'current_driver_id' => $driver1->id,
            ]
        );

        $vehicle2 = Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'registration_number' => 'TKA-4510'],
            [
                'branch_id' => $branchKHI->id,
                'fleet_number' => 'FEC-FLT-002',
                'ownership_type' => Vehicle::OWNERSHIP_COMPANY,
                'vehicle_category' => 'HCV',
                'vehicle_type' => 'CONTAINER_40FT',
                'make' => 'Volvo',
                'model' => 'FH16 440 Globetrotter',
                'manufacturing_year' => 2022,
                'chassis_number' => 'YV2AS02C9MA884120',
                'engine_number' => 'D13K460-99102',
                'payload_capacity_tons' => 48.00,
                'volume_capacity_cbm' => 96.00,
                'fuel_type' => 'DIESEL',
                'fuel_tank_capacity_liters' => 500.00,
                'current_odometer_km' => 212400,
                'registration_expiry_date' => now()->addMonths(10)->toDateString(),
                'insurance_expiry_date' => now()->addMonths(7)->toDateString(),
                'fitness_expiry_date' => now()->addDays(14)->toDateString(),
                'route_permit_expiry_date' => now()->addMonths(5)->toDateString(),
                'status' => Vehicle::STATUS_AVAILABLE,
                'current_driver_id' => $driver2->id,
            ]
        );

        $vehicle3 = Vehicle::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'registration_number' => 'LES-9921'],
            [
                'branch_id' => $branchLHR->id,
                'vehicle_owner_id' => $owner1->id,
                'active_contract_id' => $ownerContract1->id,
                'fleet_number' => 'FEC-ATT-101',
                'ownership_type' => Vehicle::OWNERSHIP_ATTACHED,
                'vehicle_category' => 'HCV',
                'vehicle_type' => 'FLATBED_10W',
                'make' => 'FAW',
                'model' => 'J6P 375HP 10-Wheeler',
                'manufacturing_year' => 2021,
                'chassis_number' => 'LFWSRXSH7MAD44109',
                'engine_number' => 'CA6DM2-37E4',
                'payload_capacity_tons' => 30.00,
                'volume_capacity_cbm' => 68.00,
                'fuel_type' => 'DIESEL',
                'fuel_tank_capacity_liters' => 380.00,
                'current_odometer_km' => 184300,
                'registration_expiry_date' => now()->addMonths(9)->toDateString(),
                'insurance_expiry_date' => now()->addDays(20)->toDateString(),
                'fitness_expiry_date' => now()->addMonths(4)->toDateString(),
                'route_permit_expiry_date' => now()->addMonths(6)->toDateString(),
                'status' => Vehicle::STATUS_AVAILABLE,
                'current_driver_id' => $driver3->id,
            ]
        );

        $driver1->update(['current_vehicle_id' => $vehicle1->id]);
        $driver2->update(['current_vehicle_id' => $vehicle2->id]);
        $driver3->update(['current_vehicle_id' => $vehicle3->id]);

        // Maintenance & Compliance Alerts
        MaintenanceAlert::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'vehicle_id' => $vehicle2->id, 'alert_type' => MaintenanceAlert::TYPE_FITNESS_EXPIRY],
            [
                'title' => 'Motorway Fitness Certificate Expiring Soon — TKA-4510',
                'description' => 'M-2/N-5 NHA fitness inspection due within 14 days for Volvo FH16 (TKA-4510).',
                'severity' => MaintenanceAlert::SEVERITY_WARNING,
                'due_date' => now()->addDays(14)->toDateString(),
                'is_resolved' => false,
            ]
        );

        MaintenanceAlert::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'vehicle_id' => $vehicle1->id, 'alert_type' => MaintenanceAlert::TYPE_OIL_CHANGE_DUE],
            [
                'title' => '150,000 KM Preventive Lube & Filter Service Due — TLJ-8842',
                'description' => 'Scheduled engine oil & fuel-water separator replacement approaching at 150,000 KM.',
                'severity' => MaintenanceAlert::SEVERITY_INFO,
                'due_odometer_km' => 150000,
                'is_resolved' => false,
            ]
        );

        // 5. Fuel Suppliers, Stations, Cards & Entries
        $psoSupplier = FuelSupplier::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'SUP-PSO'],
            [
                'name' => 'Pakistan State Oil (PSO Corporate Fleet)',
                'contact_person' => 'Kamran Siddiqui',
                'phone' => '+92-21-111-111-776',
                'email' => 'fleetcards@psopk.com',
                'ntn_number' => 'NTN-0711554-8',
                'address' => 'PSO House, Khayaban-e-Iqbal, Clifton, Karachi',
                'credit_limit' => 3000000.00,
                'balance' => 245000.00,
                'payment_terms_days' => 15,
                'status' => FuelSupplier::STATUS_ACTIVE,
            ]
        );

        $psoStation = FuelStation::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'PSO-M2-BHERA'],
            [
                'fuel_supplier_id' => $psoSupplier->id,
                'name' => 'PSO Motorway Service Area (M-2 Sukheki / Multan Rd)',
                'city' => 'Sukheki',
                'address' => 'Main N-5 / Motorway Corridor',
                'phone' => '+92-42-35112200',
                'status' => FuelStation::STATUS_ACTIVE,
            ]
        );

        $fuelCard1 = FuelCard::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'card_number' => '7014-8821-0049-1102'],
            [
                'fuel_supplier_id' => $psoSupplier->id,
                'assigned_vehicle_id' => $vehicle1->id,
                'assigned_driver_id' => $driver1->id,
                'monthly_limit' => 600000.00,
                'current_balance' => 412000.00,
                'expiry_date' => now()->addYears(2)->toDateString(),
                'status' => FuelCard::STATUS_ACTIVE,
            ]
        );

        // 6. Corporate Customers, Contracts, Quotations, Bookings & Consignments (Bilties)
        $cust1 = Customer::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'customer_code' => 'FEC-CUST-001'],
            [
                'branch_id' => $branchLHR->id,
                'customer_type' => Customer::TYPE_CORPORATE,
                'name' => 'Lucky Cement Limited',
                'company_name' => 'Lucky Cement Limited',
                'contact_person' => 'Salman Farooqi (Head of Dispatch)',
                'designation' => 'Supply Chain Manager',
                'phone' => '+92-21-111-786-555',
                'mobile' => '+92-300-8221144',
                'email' => 'logistics@lucky-cement.com',
                'tax_ntn' => 'NTN-0698442-1',
                'tax_strn' => 'STRN-1700482910412',
                'billing_address' => '6-A Muhammad Ali Housing Society, Karachi',
                'billing_city' => 'Karachi',
                'credit_limit' => 10000000.00,
                'credit_days' => 30,
                'payment_terms' => Customer::TERMS_CREDIT_30,
                'current_balance' => 385000.00,
                'status' => Customer::STATUS_ACTIVE,
            ]
        );

        $cust2 = Customer::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'customer_code' => 'FEC-CUST-002'],
            [
                'branch_id' => $branchLHR->id,
                'customer_type' => Customer::TYPE_CORPORATE,
                'name' => 'Nishat Mills Limited',
                'company_name' => 'Nishat Mills Ltd (Export Division)',
                'contact_person' => 'Raza Gillani',
                'designation' => 'Export Logistics Lead',
                'phone' => '+92-42-111-113-333',
                'mobile' => '+92-321-8449900',
                'email' => 'exports@nishatmills.com',
                'tax_ntn' => 'NTN-0801294-3',
                'billing_address' => '7-Main Gulberg, Lahore',
                'billing_city' => 'Lahore',
                'credit_limit' => 8000000.00,
                'credit_days' => 30,
                'payment_terms' => Customer::TERMS_CREDIT_30,
                'current_balance' => 290000.00,
                'status' => Customer::STATUS_ACTIVE,
            ]
        );

        $custContract1 = CustomerContract::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'contract_number' => 'FEC-CC-2026-001'],
            [
                'customer_id' => $cust1->id,
                'contract_title' => 'Annual Long-Haul Bulk Cement & Industrial Dispatch Agreement',
                'rate_type' => CustomerContract::RATE_PER_VEHICLE,
                'base_rate' => 360000.00,
                'payment_terms' => Customer::TERMS_CREDIT_30,
                'credit_days' => 30,
                'credit_limit' => 10000000.00,
                'tax_percentage' => 16.00,
                'start_date' => now()->subMonths(2)->toDateString(),
                'end_date' => now()->addMonths(10)->toDateString(),
                'status' => CustomerContract::STATUS_ACTIVE,
            ]
        );

        $quotation1 = Quotation::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'quotation_number' => 'FEC-QT-00001'],
            [
                'branch_id' => $branchLHR->id,
                'customer_id' => $cust2->id,
                'created_by' => $ownerUser->id,
                'approved_by' => $ownerUser->id,
                'quotation_date' => now()->subDays(8)->toDateString(),
                'valid_until' => now()->addDays(22)->toDateString(),
                'origin_city' => 'Lahore',
                'destination_city' => 'Karachi Port (QICT)',
                'origin_address' => 'Nishat Weaving Unit, Ferozepur Road, Lahore',
                'destination_address' => 'Qasim International Container Terminal, Karachi',
                'cargo_description' => 'Export Cotton Yarn & Denim Bales (40ft Containerized)',
                'cargo_category' => 'Textiles & Apparel',
                'weight_tons' => 42.00,
                'volume_cbm' => 84.00,
                'package_count' => 320,
                'required_vehicle_category' => 'HCV',
                'required_vehicle_type' => 'TRAILER_22W',
                'rate_type' => 'per_vehicle',
                'base_rate' => 350000.00,
                'distance_km' => 1220.00,
                'freight_amount' => 350000.00,
                'loading_charges' => 10000.00,
                'toll_charges' => 15000.00,
                'tax_percentage' => 0.00,
                'tax_amount' => 0.00,
                'net_total_amount' => 375000.00,
                'status' => Quotation::STATUS_APPROVED,
                'approved_at' => now()->subDays(7),
            ]
        );

        $booking1 = Booking::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'booking_number' => 'FEC-BK-00001'],
            [
                'branch_id' => $branchLHR->id,
                'customer_id' => $cust1->id,
                'customer_contract_id' => $custContract1->id,
                'created_by' => $ownerUser->id,
                'booking_date' => now()->subDays(6)->toDateString(),
                'origin_city' => 'Lahore',
                'destination_city' => 'Karachi',
                'origin_address' => 'Industrial Depot, Multan Road, Lahore',
                'destination_address' => 'SITE Industrial Area Warehouse, Karachi',
                'expected_dispatch_date' => now()->subDays(5)->toDateString(),
                'expected_delivery_date' => now()->subDays(2)->toDateString(),
                'payment_terms' => Booking::TERMS_CREDIT,
                'total_freight' => 360000.00,
                'additional_charges' => 25000.00,
                'net_amount' => 385000.00,
                'advance_received' => 0.00,
                'balance_amount' => 385000.00,
                'total_consignments_count' => 1,
                'total_packages_count' => 900,
                'total_weight_tons' => 45.00,
                'status' => Booking::STATUS_COMPLETED,
            ]
        );

        $booking2 = Booking::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'booking_number' => 'FEC-BK-00002'],
            [
                'branch_id' => $branchLHR->id,
                'customer_id' => $cust2->id,
                'quotation_id' => $quotation1->id,
                'created_by' => $ownerUser->id,
                'booking_date' => now()->subDays(1)->toDateString(),
                'origin_city' => 'Lahore',
                'destination_city' => 'Karachi',
                'origin_address' => 'Nishat Export Plant, Ferozepur Road, Lahore',
                'destination_address' => 'Port Qasim QICT Berth 4, Karachi',
                'expected_dispatch_date' => now()->toDateString(),
                'expected_delivery_date' => now()->addDays(2)->toDateString(),
                'payment_terms' => Booking::TERMS_CREDIT,
                'total_freight' => 350000.00,
                'additional_charges' => 25000.00,
                'net_amount' => 375000.00,
                'advance_received' => 85000.00,
                'balance_amount' => 290000.00,
                'total_consignments_count' => 1,
                'total_packages_count' => 320,
                'total_weight_tons' => 42.00,
                'status' => Booking::STATUS_IN_PROGRESS,
            ]
        );

        $consignment1 = Consignment::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'consignment_number' => 'FEC-LR-00101'],
            [
                'branch_id' => $branchLHR->id,
                'booking_id' => $booking1->id,
                'customer_id' => $cust1->id,
                'created_by' => $ownerUser->id,
                'consignment_date' => now()->subDays(5)->toDateString(),
                'consignee_name' => 'Lucky Distribution Depot SITE',
                'consignee_phone' => '+92-21-32579900',
                'consignee_cnic_or_ntn' => 'NTN-0698442-1',
                'consignee_address' => 'Plot B-19, SITE Area, Karachi',
                'consignee_city' => 'Karachi',
                'pickup_point' => 'Lahore Multan Rd Hub',
                'delivery_point' => 'Karachi SITE Depot',
                'cargo_description' => 'Industrial Export Grade Cement Jumbo Bags (900 Bags)',
                'cargo_category' => 'Construction Materials',
                'packaging_type' => Consignment::PACKAGING_BAGS,
                'declared_value' => 2800000.00,
                'gross_weight_kg' => 45000.00,
                'chargeable_weight_kg' => 45000.00,
                'volume_cbm' => 75.00,
                'total_quantity' => 900,
                'dispatched_quantity' => 900,
                'delivered_quantity' => 900,
                'remaining_quantity' => 0,
                'freight_rate' => 360000.00,
                'freight_charge' => 360000.00,
                'handling_charge' => 25000.00,
                'total_charges' => 385000.00,
                'payment_mode' => 'credit',
                'status' => Consignment::STATUS_DELIVERED,
            ]
        );

        $consignment2 = Consignment::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'consignment_number' => 'FEC-LR-00102'],
            [
                'branch_id' => $branchLHR->id,
                'booking_id' => $booking2->id,
                'customer_id' => $cust2->id,
                'created_by' => $ownerUser->id,
                'consignment_date' => now()->toDateString(),
                'consignee_name' => 'QICT Export Clearing Agent — Maersk Line',
                'consignee_phone' => '+92-21-34739100',
                'consignee_cnic_or_ntn' => 'NTN-0801294-3',
                'consignee_address' => 'Berth 4, Port Qasim, Karachi',
                'consignee_city' => 'Karachi',
                'pickup_point' => 'Nishat Ferozepur Rd Plant, Lahore',
                'delivery_point' => 'Port Qasim Terminal, Karachi',
                'cargo_description' => 'Export Combed Cotton Yarn Pallets (320 Pallets)',
                'cargo_category' => 'Textiles & Apparel',
                'packaging_type' => Consignment::PACKAGING_PALLETS,
                'declared_value' => 9400000.00,
                'gross_weight_kg' => 42000.00,
                'chargeable_weight_kg' => 42000.00,
                'volume_cbm' => 84.00,
                'total_quantity' => 320,
                'dispatched_quantity' => 320,
                'delivered_quantity' => 0,
                'remaining_quantity' => 0,
                'freight_rate' => 350000.00,
                'freight_charge' => 350000.00,
                'handling_charge' => 25000.00,
                'total_charges' => 375000.00,
                'payment_mode' => 'credit',
                'status' => Consignment::STATUS_DISPATCHED_IN_TRANSIT,
            ]
        );

        // 7. Trips, Resources, Checkpoints, Fuel Slips, Trip Expenses & PODs
        $trip1 = Trip::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'trip_number' => 'FEC-TR-00051'],
            [
                'branch_id' => $branchLHR->id,
                'vehicle_id' => $vehicle3->id,
                'driver_id' => $driver3->id,
                'trip_date' => now()->subDays(5)->toDateString(),
                'origin_city' => 'Lahore',
                'destination_city' => 'Karachi',
                'planned_route' => 'Lahore -> Multan M-4 -> Sukkur M-5 -> Hyderabad -> Karachi',
                'estimated_departure' => now()->subDays(5)->setHour(8),
                'estimated_arrival' => now()->subDays(3)->setHour(18),
                'actual_departure' => now()->subDays(5)->setHour(8)->setMinute(30),
                'actual_arrival' => now()->subDays(3)->setHour(16)->setMinute(45),
                'departure_odometer_km' => 183080,
                'arrival_odometer_km' => 184300,
                'total_distance_km' => 1220,
                'total_consignments_count' => 1,
                'total_packages_count' => 900,
                'total_weight_tons' => 45.00,
                'total_freight_amount' => 385000.00,
                'trip_status' => Trip::STATUS_OPERATIONALLY_COMPLETED,
                'financial_status' => Trip::FINANCIAL_PARTIALLY_SETTLED,
                'dispatched_by' => $ownerUser->id,
                'operationally_completed_at' => now()->subDays(3)->setHour(17),
            ]
        );

        $trip2 = Trip::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'trip_number' => 'FEC-TR-00052'],
            [
                'branch_id' => $branchLHR->id,
                'vehicle_id' => $vehicle1->id,
                'driver_id' => $driver1->id,
                'trip_date' => now()->toDateString(),
                'origin_city' => 'Lahore',
                'destination_city' => 'Karachi',
                'planned_route' => 'Lahore -> Abdul Hakim M-3 -> Sukkur M-5 -> Port Qasim Karachi',
                'estimated_departure' => now()->subHours(6),
                'estimated_arrival' => now()->addHours(30),
                'actual_departure' => now()->subHours(5),
                'departure_odometer_km' => 148210,
                'total_distance_km' => 1220,
                'total_consignments_count' => 1,
                'total_packages_count' => 320,
                'total_weight_tons' => 42.00,
                'total_freight_amount' => 375000.00,
                'trip_status' => Trip::STATUS_IN_TRANSIT,
                'financial_status' => Trip::FINANCIAL_PENDING,
                'dispatched_by' => $ownerUser->id,
            ]
        );

        TripResource::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'trip_id' => $trip1->id, 'resource_type' => TripResource::TYPE_VEHICLE],
            ['vehicle_id' => $vehicle3->id, 'driver_id' => $driver3->id, 'role' => TripResource::ROLE_PRIMARY_VEHICLE, 'is_active' => false, 'released_at' => now()->subDays(3)]
        );
        TripResource::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'trip_id' => $trip2->id, 'resource_type' => TripResource::TYPE_VEHICLE],
            ['vehicle_id' => $vehicle1->id, 'driver_id' => $driver1->id, 'role' => TripResource::ROLE_PRIMARY_VEHICLE, 'is_active' => true]
        );

        $tc1 = TripConsignment::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'trip_id' => $trip1->id, 'consignment_id' => $consignment1->id],
            [
                'assigned_quantity' => 900,
                'weight_kg' => 45000.00,
                'loading_status' => TripConsignment::LOADING_DELIVERED,
                'delivered_quantity' => 900,
                'damaged_quantity' => 0,
                'short_quantity' => 0,
                'delivery_status' => TripConsignment::DELIVERY_FULL,
                'delivery_time' => now()->subDays(3)->setHour(17),
                'receiver_name' => 'Imran Qureshi (Warehouse Incharge)',
                'receiver_phone' => '+92-300-2299441',
            ]
        );

        TripConsignment::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'trip_id' => $trip2->id, 'consignment_id' => $consignment2->id],
            [
                'assigned_quantity' => 320,
                'weight_kg' => 42000.00,
                'loading_status' => TripConsignment::LOADING_DISPATCHED,
                'delivered_quantity' => 0,
                'delivery_status' => TripConsignment::DELIVERY_PENDING,
            ]
        );

        TripCheckpoint::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'trip_id' => $trip2->id, 'stop_order' => 1],
            [
                'checkpoint_name' => 'Multan M-4 Interchange Weighbridge',
                'actual_arrival' => now()->subHours(1),
                'odometer_km' => 148560,
                'status' => TripCheckpoint::STATUS_PASSED,
                'notes' => 'NHA axle weight cleared, container seal intact.',
            ]
        );

        ProofOfDelivery::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'trip_id' => $trip1->id, 'consignment_id' => $consignment1->id],
            [
                'trip_consignment_id' => $tc1->id,
                'receiver_name' => 'Imran Qureshi (Warehouse Incharge)',
                'receiver_phone' => '+92-300-2299441',
                'receiver_cnic' => '42101-8833221-9',
                'delivery_datetime' => now()->subDays(3)->setHour(17),
                'delivered_quantity' => 900,
                'damaged_quantity' => 0,
                'short_quantity' => 0,
                'status' => ProofOfDelivery::STATUS_VERIFIED,
                'verified_by' => $ownerUser->id,
                'verified_at' => now()->subDays(3)->setHour(18),
            ]
        );

        FuelEntry::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'entry_number' => 'FEC-FUEL-0001'],
            [
                'branch_id' => $branchLHR->id,
                'entry_date' => now()->subDays(5)->toDateString(),
                'fuel_supplier_id' => $psoSupplier->id,
                'fuel_station_id' => $psoStation->id,
                'fuel_card_id' => $fuelCard1->id,
                'vehicle_id' => $vehicle1->id,
                'driver_id' => $driver1->id,
                'trip_id' => $trip2->id,
                'fuel_type' => FuelEntry::FUEL_DIESEL,
                'quantity_liters' => 380.00,
                'rate_per_liter' => 272.50,
                'total_amount' => 103550.00,
                'payment_method' => 'fuel_card',
                'payment_status' => 'paid',
                'previous_odometer_km' => 147100,
                'odometer_km' => 148210,
                'distance_km' => 1110.00,
                'fuel_economy_km_per_liter' => 2.92,
                'cost_per_km' => 93.29,
                'is_full_tank' => true,
                'status' => FuelEntry::STATUS_VERIFIED,
                'created_by' => $ownerUser->id,
            ]
        );

        TripExpense::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'voucher_number' => 'FEC-EXP-0001'],
            [
                'branch_id' => $branchLHR->id,
                'trip_id' => $trip1->id,
                'vehicle_id' => $vehicle3->id,
                'driver_id' => $driver3->id,
                'expense_category' => 'toll_tax',
                'amount' => 14500.00,
                'expense_date' => now()->subDays(4)->toDateString(),
                'payment_method' => 'cash',
                'status' => TripExpense::STATUS_APPROVED,
            ]
        );

        TripExpense::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'voucher_number' => 'FEC-EXP-0002'],
            [
                'branch_id' => $branchLHR->id,
                'trip_id' => $trip1->id,
                'vehicle_id' => $vehicle3->id,
                'driver_id' => $driver3->id,
                'expense_category' => 'driver_allowance',
                'amount' => 10000.00,
                'expense_date' => now()->subDays(3)->toDateString(),
                'payment_method' => 'cash',
                'status' => TripExpense::STATUS_APPROVED,
            ]
        );

        // 8. Workshop Job Card
        JobCard::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'job_card_number' => 'FEC-JC-0001'],
            [
                'branch_id' => $branchKHI->id,
                'vehicle_id' => $vehicle2->id,
                'driver_id' => $driver2->id,
                'workshop_type' => JobCard::WORKSHOP_IN_HOUSE,
                'workshop_name' => 'Falcon Central Fleet Workshop — Karachi',
                'service_type' => JobCard::SERVICE_PREVENTIVE,
                'priority' => 'medium',
                'odometer_km' => 212400,
                'scheduled_date' => now()->subDays(2)->toDateString(),
                'started_at' => now()->subDays(2)->setHour(9),
                'completed_at' => now()->subDays(2)->setHour(15),
                'downtime_hours' => 6.00,
                'labour_charges' => 8500.00,
                'parts_total_cost' => 24000.00,
                'tax_amount' => 0.00,
                'total_cost' => 32500.00,
                'payment_status' => 'paid',
                'status' => JobCard::STATUS_COMPLETED,
                'issue_description' => '210,000 KM scheduled oil, air filter, and brake lining inspection.',
                'work_performed' => 'Replaced 32L 15W-40 diesel oil, primary/secondary filters, and adjusted rear air brakes.',
                'technician_name' => 'Ustad Rafiq Mechanic',
                'created_by' => $ownerUser->id,
                'completed_by' => $ownerUser->id,
            ]
        );

        // 9. Accounting Vouchers, Customer Invoices, Receipts, Driver & Owner Settlements
        $fy = FinancialYear::withoutGlobalScopes()->where('company_id', $companyA->id)->first();
        $period = AccountingPeriod::withoutGlobalScopes()->where('company_id', $companyA->id)->first();

        $jv1 = JournalVoucher::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'voucher_number' => 'FEC-JV-00001'],
            [
                'branch_id' => $branchLHR->id,
                'financial_year_id' => $fy?->id,
                'accounting_period_id' => $period?->id,
                'voucher_date' => now()->subDays(3)->toDateString(),
                'voucher_type' => JournalVoucher::TYPE_JOURNAL,
                'total_debit' => 385000.00,
                'total_credit' => 385000.00,
                'status' => JournalVoucher::STATUS_POSTED,
                'source_module' => 'customer_invoice',
                'trip_id' => $trip1->id,
                'reference_number' => 'FEC-INV-00001',
                'narration' => 'Freight billing accrued for Lucky Cement Ltd — Trip FEC-TR-00051 (LR FEC-LR-00101)',
                'created_by' => $ownerUser->id,
                'posted_by' => $ownerUser->id,
                'posted_at' => now()->subDays(3),
            ]
        );

        if ($arCoa && $revCoa && $jv1->items()->count() === 0) {
            JournalVoucherItem::withoutGlobalScopes()->create([
                'company_id' => $companyA->id,
                'journal_voucher_id' => $jv1->id,
                'chart_of_account_id' => $arCoa->id,
                'entry_type' => 'debit',
                'debit' => 385000.00,
                'credit' => 0.00,
                'description' => 'Receivable from Lucky Cement Ltd',
                'customer_id' => $cust1->id,
                'trip_id' => $trip1->id,
            ]);
            JournalVoucherItem::withoutGlobalScopes()->create([
                'company_id' => $companyA->id,
                'journal_voucher_id' => $jv1->id,
                'chart_of_account_id' => $revCoa->id,
                'entry_type' => 'credit',
                'debit' => 0.00,
                'credit' => 385000.00,
                'description' => 'Long-haul freight revenue recognized',
                'customer_id' => $cust1->id,
                'trip_id' => $trip1->id,
            ]);
        }

        $invoice1 = CustomerInvoice::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'invoice_number' => 'FEC-INV-00001'],
            [
                'branch_id' => $branchLHR->id,
                'customer_id' => $cust1->id,
                'invoice_date' => now()->subDays(3)->toDateString(),
                'due_date' => now()->addDays(27)->toDateString(),
                'subtotal' => 385000.00,
                'tax_amount' => 0.00,
                'discount_amount' => 0.00,
                'total_amount' => 385000.00,
                'paid_amount' => 185000.00,
                'balance_due' => 200000.00,
                'status' => CustomerInvoice::STATUS_PARTIAL,
                'journal_voucher_id' => $jv1->id,
                'created_by' => $ownerUser->id,
            ]
        );

        CustomerPayment::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'receipt_number' => 'FEC-RCP-00001'],
            [
                'branch_id' => $branchLHR->id,
                'customer_id' => $cust1->id,
                'customer_invoice_id' => $invoice1->id,
                'bank_account_id' => $hblBank->id,
                'receipt_date' => now()->subDays(1)->toDateString(),
                'amount' => 185000.00,
                'payment_type' => CustomerPayment::TYPE_INVOICE_PAYMENT,
                'unapplied_amount' => 0.00,
                'payment_method' => CustomerPayment::METHOD_BANK_TRANSFER,
                'reference_number' => 'HBL-RTGS-8849201',
                'bank_name' => 'Habib Bank Limited',
                'status' => CustomerPayment::STATUS_POSTED,
                'received_by' => $ownerUser->id,
            ]
        );

        DriverAdvance::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'driver_id' => $driver1->id, 'advance_number' => 'ADV-FEC-001'],
            [
                'trip_id' => $trip2->id,
                'date' => now()->toDateString(),
                'amount' => 35000.00,
                'settled_amount' => 0.00,
                'balance_amount' => 35000.00,
                'payment_method' => 'cash',
                'reference' => 'CASH-ADV-001',
                'purpose' => 'Voyage en-route toll, weighbridge & batta advance (LHR-KHI)',
                'status' => 'disbursed',
                'disbursed_by' => $ownerUser->id,
            ]
        );

        DriverSettlement::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'settlement_number' => 'FEC-DST-00001'],
            [
                'branch_id' => $branchLHR->id,
                'driver_id' => $driver3->id,
                'trip_id' => $trip1->id,
                'settlement_date' => now()->subDays(2)->toDateString(),
                'total_advances' => 20000.00,
                'driver_allowance' => 10000.00,
                'out_of_pocket_expenses' => 14500.00,
                'net_payable' => 4500.00,
                'net_recoverable' => 0.00,
                'status' => DriverSettlement::STATUS_SETTLED,
                'settled_by' => $ownerUser->id,
                'settled_at' => now()->subDays(2),
                'notes' => 'Settled voyage expenses and trip allowance upon POD verification.',
            ]
        );

        $ownerStl1 = OwnerSettlement::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'settlement_number' => 'FEC-OST-00001'],
            [
                'branch_id' => $branchLHR->id,
                'vehicle_owner_id' => $owner1->id,
                'vehicle_id' => $vehicle3->id,
                'trip_id' => $trip1->id,
                'owner_contract_id' => $ownerContract1->id,
                'settlement_date' => now()->subDays(2)->toDateString(),
                'payment_model' => OwnerSettlement::MODEL_PERCENTAGE_OF_FREIGHT,
                'customer_freight_total' => 385000.00,
                'agreed_owner_payable' => 327250.00,
                'fuel_deduction' => 12250.00,
                'advance_deduction' => 50000.00,
                'total_deductions' => 62250.00,
                'net_payable' => 265000.00,
                'paid_amount' => 165000.00,
                'balance_due' => 100000.00,
                'status' => OwnerSettlement::STATUS_CONFIRMED,
                'payment_status' => OwnerSettlement::PAYMENT_PARTIALLY_PAID,
                'prepared_by' => $ownerUser->id,
                'posted_by' => $ownerUser->id,
                'posted_at' => now()->subDays(2),
            ]
        );

        OwnerPayment::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'payment_number' => 'FEC-OPY-00001'],
            [
                'branch_id' => $branchLHR->id,
                'vehicle_owner_id' => $owner1->id,
                'owner_settlement_id' => $ownerStl1->id,
                'payment_date' => now()->subDays(1)->toDateString(),
                'amount' => 165000.00,
                'payment_method' => OwnerPayment::METHOD_BANK_TRANSFER,
                'payment_reference' => 'MEZN-IBFT-559102',
                'bank_name' => 'Meezan Bank',
                'bank_account_number' => '0201-0105829104',
                'status' => OwnerPayment::STATUS_COMPLETED,
                'created_by' => $ownerUser->id,
            ]
        );

        OwnerLedger::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'vehicle_owner_id' => $owner1->id, 'reference_number' => 'FEC-OST-00001'],
            [
                'branch_id' => $branchLHR->id,
                'trip_id' => $trip1->id,
                'transaction_date' => now()->subDays(2)->toDateString(),
                'transaction_type' => OwnerLedger::TYPE_TRIP_PAYABLE,
                'entry_type' => OwnerLedger::ENTRY_CREDIT,
                'amount' => 265000.00,
                'running_balance' => 265000.00,
                'reference_type' => 'owner_settlement',
                'reference_id' => $ownerStl1->id,
                'description' => 'Net owner share for Trip FEC-TR-00051 (85% freight less advances & diesel)',
                'created_by' => $ownerUser->id,
            ]
        );

        OwnerLedger::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'vehicle_owner_id' => $owner1->id, 'reference_number' => 'FEC-OPY-00001'],
            [
                'branch_id' => $branchLHR->id,
                'trip_id' => $trip1->id,
                'transaction_date' => now()->subDays(1)->toDateString(),
                'transaction_type' => OwnerLedger::TYPE_PAYMENT,
                'entry_type' => OwnerLedger::ENTRY_DEBIT,
                'amount' => 165000.00,
                'running_balance' => 100000.00,
                'reference_type' => 'owner_payment',
                'reference_id' => $ownerStl1->id,
                'description' => 'Partial settlement transfer via Meezan IBFT',
                'created_by' => $ownerUser->id,
            ]
        );

        // 10. Inventory, Warehouses, Spare Parts, Stocks & Procurement
        $uomPcs = UnitOfMeasurement::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'PCS'],
            ['name' => 'Pieces', 'symbol' => 'pc', 'is_active' => true]
        );
        $uomLtr = UnitOfMeasurement::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'LTR'],
            ['name' => 'Liters', 'symbol' => 'L', 'is_active' => true]
        );

        $catFilters = InventoryCategory::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'CAT-FLT'],
            ['name' => 'Filters & Lubrication', 'is_active' => true]
        );
        $catTyres = InventoryCategory::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'CAT-TYR'],
            ['name' => 'Heavy Truck Tyres & Tubes', 'is_active' => true]
        );

        $whLHR = Warehouse::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'WH-LHR-01'],
            [
                'branch_id' => $branchLHR->id,
                'name' => 'Lahore Central Fleet Stores',
                'address' => 'Multan Road Terminal Workshop, Lahore',
                'contact_person' => 'Tariq Mahmood (Storekeeper)',
                'phone' => '+92-42-35889920',
                'is_default' => true,
                'is_active' => true,
            ]
        );

        $whKHI = Warehouse::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'WH-KHI-01'],
            [
                'branch_id' => $branchKHI->id,
                'name' => 'Karachi Port Workshop Store',
                'address' => 'West Wharf Terminal, Karachi',
                'contact_person' => 'Noman Siddiqui',
                'phone' => '+92-21-32448812',
                'is_default' => false,
                'is_active' => true,
            ]
        );

        $supplier1 = Supplier::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'code' => 'SUP-GTR-01'],
            [
                'name' => 'General Tyre & Fleet Parts Pakistan',
                'contact_name' => 'Faisal Rehman',
                'phone' => '+92-21-35080192',
                'email' => 'corporate@gentipak.com',
                'payment_terms_days' => 30,
                'is_active' => true,
            ]
        );

        $itemFilter = InventoryItem::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'item_code' => 'SP-HINO-FLT01'],
            [
                'category_id' => $catFilters->id,
                'primary_uom_id' => $uomPcs->id,
                'name' => 'Hino 500 Fuel-Water Separator Filter Assembly',
                'reorder_level' => 10,
                'safety_stock' => 5,
                'average_cost' => 4200.00,
                'is_active' => true,
            ]
        );

        $itemTyre = InventoryItem::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'item_code' => 'SP-TYR-295-80R'],
            [
                'category_id' => $catTyres->id,
                'primary_uom_id' => $uomPcs->id,
                'name' => '295/80R22.5 Heavy Duty Radial Trailer Tyre',
                'reorder_level' => 8,
                'safety_stock' => 4,
                'average_cost' => 85000.00,
                'is_active' => true,
            ]
        );

        $itemOil = InventoryItem::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'item_code' => 'SP-OIL-15W40'],
            [
                'category_id' => $catFilters->id,
                'primary_uom_id' => $uomLtr->id,
                'name' => 'Shell Rimula R4 X 15W-40 Heavy Duty Diesel Engine Oil',
                'reorder_level' => 100,
                'safety_stock' => 40,
                'average_cost' => 1450.00,
                'is_active' => true,
            ]
        );

        WarehouseStock::withoutGlobalScopes()->updateOrCreate(
            ['company_id' => $companyA->id, 'warehouse_id' => $whLHR->id, 'inventory_item_id' => $itemFilter->id],
            ['quantity_on_hand' => 24, 'quantity_allocated' => 0, 'average_unit_cost' => 4200.00, 'total_valuation' => 100800.00]
        );
        WarehouseStock::withoutGlobalScopes()->updateOrCreate(
            ['company_id' => $companyA->id, 'warehouse_id' => $whLHR->id, 'inventory_item_id' => $itemTyre->id],
            ['quantity_on_hand' => 12, 'quantity_allocated' => 0, 'average_unit_cost' => 85000.00, 'total_valuation' => 1020000.00]
        );
        WarehouseStock::withoutGlobalScopes()->updateOrCreate(
            ['company_id' => $companyA->id, 'warehouse_id' => $whKHI->id, 'inventory_item_id' => $itemOil->id],
            ['quantity_on_hand' => 220, 'quantity_allocated' => 0, 'average_unit_cost' => 1450.00, 'total_valuation' => 319000.00]
        );

        $po1 = PurchaseOrder::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'po_number' => 'FEC-PO-00001'],
            [
                'branch_id' => $branchLHR->id,
                'warehouse_id' => $whLHR->id,
                'supplier_id' => $supplier1->id,
                'order_date' => now()->subDays(7)->toDateString(),
                'expected_delivery_date' => now()->subDays(4)->toDateString(),
                'payment_terms' => '30 Days Credit',
                'status' => PurchaseOrder::STATUS_RECEIVED,
                'subtotal' => 1120800.00,
                'tax_amount' => 0.00,
                'total_amount' => 1120800.00,
                'created_by' => $ownerUser->id,
                'approved_by' => $ownerUser->id,
                'approved_at' => now()->subDays(7),
            ]
        );

        $poItem1 = PurchaseOrderItem::firstOrCreate(
            ['purchase_order_id' => $po1->id, 'inventory_item_id' => $itemTyre->id],
            [
                'quantity_ordered' => 12,
                'quantity_received' => 12,
                'unit_rate' => 85000.00,
                'tax_rate' => 0,
                'subtotal' => 1020000.00,
                'tax_amount' => 0,
                'total_amount' => 1020000.00,
            ]
        );

        $grn1 = GoodsReceiptNote::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'grn_number' => 'FEC-GRN-00001'],
            [
                'branch_id' => $branchLHR->id,
                'warehouse_id' => $whLHR->id,
                'supplier_id' => $supplier1->id,
                'purchase_order_id' => $po1->id,
                'received_date' => now()->subDays(4)->toDateString(),
                'supplier_challan_number' => 'DC-GTR-99812',
                'status' => GoodsReceiptNote::STATUS_VERIFIED,
                'total_received_amount' => 1020000.00,
                'received_by' => $ownerUser->id,
            ]
        );

        GoodsReceiptNoteItem::firstOrCreate(
            ['goods_receipt_note_id' => $grn1->id, 'inventory_item_id' => $itemTyre->id],
            [
                'purchase_order_item_id' => $poItem1->id,
                'quantity_received' => 12,
                'unit_rate' => 85000.00,
                'total_amount' => 1020000.00,
                'batch_or_serial_number' => 'LOT-2026-RAD22',
                'condition_status' => GoodsReceiptNoteItem::CONDITION_GOOD,
            ]
        );

        SupplierBill::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'bill_number' => 'FEC-BILL-00001'],
            [
                'branch_id' => $branchLHR->id,
                'supplier_id' => $supplier1->id,
                'goods_receipt_note_id' => $grn1->id,
                'bill_date' => now()->subDays(4)->toDateString(),
                'due_date' => now()->addDays(26)->toDateString(),
                'subtotal' => 1020000.00,
                'tax_amount' => 0.00,
                'total_amount' => 1020000.00,
                'paid_amount' => 520000.00,
                'balance_due' => 500000.00,
                'status' => SupplierBill::STATUS_PARTIALLY_PAID,
                'created_by' => $ownerUser->id,
            ]
        );

        StockLedgerEntry::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'warehouse_id' => $whLHR->id, 'inventory_item_id' => $itemTyre->id, 'reference_number' => 'FEC-GRN-00001'],
            [
                'transaction_date' => now()->subDays(4)->toDateString(),
                'transaction_type' => 'grn',
                'quantity_in' => 12,
                'quantity_out' => 0,
                'balance_quantity' => 12,
                'balance_valuation' => 1020000.00,
                'unit_cost' => 85000.00,
                'total_cost' => 1020000.00,
                'reference_type' => 'goods_receipt_note',
                'reference_id' => $grn1->id,
                'notes' => 'Received 12 radial trailer tyres against PO FEC-PO-00001',
                'user_id' => $ownerUser->id,
            ]
        );

        $transfer1 = StockTransfer::withoutGlobalScopes()->firstOrCreate(
            ['company_id' => $companyA->id, 'transfer_number' => 'FEC-STR-00001'],
            [
                'from_warehouse_id' => $whLHR->id,
                'to_warehouse_id' => $whKHI->id,
                'transfer_date' => now()->subDays(2)->toDateString(),
                'status' => StockTransfer::STATUS_COMPLETED,
                'total_cost' => 16800.00,
                'notes' => 'Inter-branch filter replenishment sent to Karachi Port Workshop',
                'dispatched_by' => $ownerUser->id,
                'dispatched_at' => now()->subDays(2),
                'received_by' => $ownerUser->id,
                'received_at' => now()->subDays(1),
            ]
        );

        StockTransferItem::firstOrCreate(
            ['stock_transfer_id' => $transfer1->id, 'inventory_item_id' => $itemFilter->id],
            [
                'quantity_transferred' => 4,
                'quantity_received' => 4,
                'unit_cost' => 4200.00,
                'total_cost' => 16800.00,
            ]
        );

        // 11. Dedicated Stakeholder Portal Accounts (Customer, Owner, Driver)
        User::withoutGlobalScopes()->firstOrCreate(
            ['email' => 'portal@luckycement.com'],
            [
                'company_id' => $companyA->id,
                'branch_id' => $branchLHR->id,
                'customer_id' => $cust1->id,
                'name' => 'Salman Farooqi (Lucky Cement Portal)',
                'password' => Hash::make('Password123!'),
                'status' => 'active',
                'is_super_admin' => false,
            ]
        );

        User::withoutGlobalScopes()->firstOrCreate(
            ['email' => 'portal@awanfleet.com'],
            [
                'company_id' => $companyA->id,
                'branch_id' => $branchLHR->id,
                'vehicle_owner_id' => $owner1->id,
                'name' => 'Haji Akram Awan (Owner Portal)',
                'password' => Hash::make('Password123!'),
                'status' => 'active',
                'is_super_admin' => false,
            ]
        );

        User::withoutGlobalScopes()->firstOrCreate(
            ['email' => 'driver@falconexpress.com'],
            [
                'company_id' => $companyA->id,
                'branch_id' => $branchLHR->id,
                'driver_id' => $driver1->id,
                'name' => 'Ustad Ghulam Rasool (Driver App)',
                'password' => Hash::make('Password123!'),
                'status' => 'active',
                'is_super_admin' => false,
            ]
        );
    }
}
