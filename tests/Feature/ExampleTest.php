<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_dashboard_displays_ntb_malaria_map_and_year_selector(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Surveilans Malaria')
            ->assertSee('Provinsi Nusa Tenggara Barat')
            ->assertSee('Malaria per kabupaten/kota')
            ->assertSee('Pilih tahun data malaria')
            ->assertSee('Daftar kab/kota');
    }

    public function test_malaria_data_has_ten_regions_and_matches_provincial_totals(): void
    {
        $datasetPath = public_path('data/malaria-ntb.json');
        $boundariesPath = public_path('data/ntb-kabupaten-kota.geojson');

        $this->assertFileExists($datasetPath);
        $this->assertFileExists($boundariesPath);

        $dataset = json_decode(file_get_contents($datasetPath), true, 512, JSON_THROW_ON_ERROR);
        $boundaryData = json_decode(file_get_contents($boundariesPath), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame('FeatureCollection', $boundaryData['type']);
        $this->assertCount(10, $boundaryData['features']);

        $boundaryCodes = array_column(array_column($boundaryData['features'], 'properties'), 'kode_kabupaten_kota');
        $this->assertCount(10, array_unique($boundaryCodes));
        $this->assertCount(8, $dataset['years']);

        foreach ($dataset['years'] as $year) {
            $this->assertCount(10, $year['regions']);
            $this->assertSame(
                $year['province']['positive_cases'],
                array_sum(array_column($year['regions'], 'positive_cases')),
            );
            $this->assertSame(
                $year['province']['treated_cases'],
                array_sum(array_column($year['regions'], 'treated_cases')),
            );
        }

        $data2023 = collect($dataset['years'])->firstWhere('year', 2023);
        $sumbawa2023 = collect($data2023['regions'])->firstWhere('code', '52.04');

        $this->assertSame(87, $sumbawa2023['positive_cases']);
        $this->assertSame(85, $sumbawa2023['treated_cases']);
        $this->assertSame(97.7, $sumbawa2023['standard_treatment_percentage']);
    }
}
