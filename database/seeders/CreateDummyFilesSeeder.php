<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WebSettings;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class CreateDummyFilesSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('Creating dummy files for testing...');
        
        $webSettings = WebSettings::first();
        if (!$webSettings) {
            $webSettings = WebSettings::create([
                'institution_name' => 'Politeknik Sawunggalih Aji Purworejo',
                'institution_short_name' => 'POLSA',
            ]);
        }

        // Create dummy PDF content
        $dummyPdfContent = '%PDF-1.4
1 0 obj
<<
/Type /Catalog
/Pages 2 0 R
>>
endobj

2 0 obj
<<
/Type /Pages
/Kids [3 0 R]
/Count 1
>>
endobj

3 0 obj
<<
/Type /Page
/Parent 2 0 R
/MediaBox [0 0 612 792]
/Contents 4 0 R
>>
endobj

4 0 obj
<<
/Length 44
>>
stream
BT
/F1 12 Tf
100 700 Td
(Dummy PDF File) Tj
ET
endstream
endobj

xref
0 5
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
0000000206 00000 n 
trailer
<<
/Size 5
/Root 1 0 R
>>
startxref
300
%%EOF';

        // Create temporary files
        $brosurPath = storage_path('app/temp_brosur.pdf');
        $rincianPath = storage_path('app/temp_rincian.pdf');
        
        file_put_contents($brosurPath, $dummyPdfContent);
        file_put_contents($rincianPath, $dummyPdfContent);

        // Add to media collections
        try {
            // Clear existing media
            $webSettings->clearMediaCollection('brosur');
            $webSettings->clearMediaCollection('rincian_biaya');
            
            // Add brosur
            $webSettings->addMedia($brosurPath)
                ->usingName('Brosur Politeknik Sawunggalih Aji')
                ->usingFileName('brosur_polsa.pdf')
                ->toMediaCollection('brosur');
                
            // Add rincian biaya
            $webSettings->addMedia($rincianPath)
                ->usingName('Rincian Biaya Politeknik Sawunggalih Aji')
                ->usingFileName('rincian_biaya_polsa.pdf')
                ->toMediaCollection('rincian_biaya');
                
            $this->command->info('Dummy files created successfully!');
            $this->command->info('- Brosur: ' . $webSettings->getFirstMediaUrl('brosur'));
            $this->command->info('- Rincian Biaya: ' . $webSettings->getFirstMediaUrl('rincian_biaya'));
            
        } catch (\Exception $e) {
            $this->command->error('Error creating dummy files: ' . $e->getMessage());
        } finally {
            // Clean up temporary files
            if (file_exists($brosurPath)) {
                unlink($brosurPath);
            }
            if (file_exists($rincianPath)) {
                unlink($rincianPath);
            }
        }
    }
}