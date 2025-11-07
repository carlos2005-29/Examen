<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'company_name' => 'Tech Solutions S.A.',
                'legal_representative_name' => 'Juan',
                'legal_representative_lastname' => 'Pérez',
                'legal_representative_dni' => '12345678',
                'nit' => '900123456-1',
                'person_type' => 'Jurídica',
                'legal_representative_email' => 'juan@techsolutions.com',
                'legal_name_company' => 'Tech Solutions S.A.',
                'pdf_single_tax_registry' => 'rut_1.pdf',
                'users_iduser' => 1,
            ],
            [
                'company_name' => 'Digital Services Ltda.',
                'legal_representative_name' => 'María',
                'legal_representative_lastname' => 'González',
                'legal_representative_dni' => '23456789',
                'nit' => '900234567-1',
                'person_type' => 'Jurídica',
                'legal_representative_email' => 'maria@digitalservices.com',
                'legal_name_company' => 'Digital Services Ltda.',
                'pdf_single_tax_registry' => 'rut_2.pdf',
                'users_iduser' => 2,
            ],
            [
                'company_name' => 'Innovation Corp',
                'legal_representative_name' => 'Carlos',
                'legal_representative_lastname' => 'Rodríguez',
                'legal_representative_dni' => '34567890',
                'nit' => '900345678-1',
                'person_type' => 'Jurídica',
                'legal_representative_email' => 'carlos@innovation.com',
                'legal_name_company' => 'Innovation Corp',
                'pdf_single_tax_registry' => 'rut_3.pdf',
                'users_iduser' => 3,
            ],
            [
                'company_name' => 'Global Market S.A.',
                'legal_representative_name' => 'Ana',
                'legal_representative_lastname' => 'Martínez',
                'legal_representative_dni' => '45678901',
                'nit' => '900456789-1',
                'person_type' => 'Jurídica',
                'legal_representative_email' => 'ana@globalmarket.com',
                'legal_name_company' => 'Global Market S.A.',
                'pdf_single_tax_registry' => 'rut_4.pdf',
                'users_iduser' => 4,
            ],
            [
                'company_name' => 'Fast Delivery S.A.S.',
                'legal_representative_name' => 'Luis',
                'legal_representative_lastname' => 'Sánchez',
                'legal_representative_dni' => '56789012',
                'nit' => '900567890-1',
                'person_type' => 'Jurídica',
                'legal_representative_email' => 'luis@fastdelivery.com',
                'legal_name_company' => 'Fast Delivery S.A.S.',
                'pdf_single_tax_registry' => 'rut_5.pdf',
                'users_iduser' => 5,
            ],
            [
                'company_name' => 'E-commerce Plus',
                'legal_representative_name' => 'Laura',
                'legal_representative_lastname' => 'López',
                'legal_representative_dni' => '67890123',
                'nit' => '900678901-1',
                'person_type' => 'Jurídica',
                'legal_representative_email' => 'laura@ecommerceplus.com',
                'legal_name_company' => 'E-commerce Plus',
                'pdf_single_tax_registry' => 'rut_6.pdf',
                'users_iduser' => 6,
            ],
            [
                'company_name' => 'Smart Business S.A.',
                'legal_representative_name' => 'Pedro',
                'legal_representative_lastname' => 'Fernández',
                'legal_representative_dni' => '78901234',
                'nit' => '900789012-1',
                'person_type' => 'Jurídica',
                'legal_representative_email' => 'pedro@smartbusiness.com',
                'legal_name_company' => 'Smart Business S.A.',
                'pdf_single_tax_registry' => 'rut_7.pdf',
                'users_iduser' => 7,
            ],
        ];

        foreach ($companies as $company) {
            Company::create($company);
        }
    }
}

