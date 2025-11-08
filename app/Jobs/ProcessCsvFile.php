<?php

namespace App\Jobs;

use App\Models\FileUpload;
use App\Models\FileRecord;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessCsvFile implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $upload;

    /**
     * Create a new job instance.
     */
    public function __construct(FileUpload $upload)
    {
        $this->upload = $upload;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $filePath = storage_path('app/' . $this->upload->filepath);

        if (!file_exists($filePath)) {
            $this->updateStatus('failed');
            Log::error("CSV file not found: {$filePath}");
            return;
        }

        $this->updateStatus('processing');

        try {
            // Read file and clean UTF-8
            $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            if (empty($lines)) {
                throw new \Exception("CSV file is empty: {$filePath}");
            }

            // Parse header
            $header = str_getcsv(array_shift($lines));
            $header = array_map(fn($h) => trim($h), $header); // trim headers

            foreach ($lines as $index => $line) {
                $row = str_getcsv($line);

                // Skip rows that don't match header length
                if (count($row) !== count($header)) {
                    Log::warning("Skipped row {$index} due to mismatched columns");
                    continue;
                }

                $row = array_combine($header, $row);
                if (!$row || empty($row['UNIQUE_KEY'])) {
                    Log::warning("Skipped row {$index} due to missing UNIQUE_KEY");
                    continue;
                }

                // Clean all fields
                foreach ($row as &$field) {
                    $field = mb_convert_encoding($field, 'UTF-8', 'UTF-8');
                    $field = trim($field);
                }

                // Upsert into database
                FileRecord::updateOrCreate(
                    ['unique_key' => $row['UNIQUE_KEY']],
                    [
                        'product_title' => $row['PRODUCT_TITLE'] ?? null,
                        'product_description' => $row['PRODUCT_DESCRIPTION'] ?? null,
                        'style' => $row['STYLE#'] ?? null,
                        'main_color' => $row['SANMAR_MAINFRAME_COLOR'] ?? null,
                        'size' => $row['SIZE'] ?? null,
                        'color_name' => $row['COLOR_NAME'] ?? null,
                        'piece_price' => $row['PIECE_PRICE'] ?? null,
                    ]
                );
            }

            $this->updateStatus('completed');
            Log::info("CSV processing completed for upload ID: {$this->upload->id}");

        } catch (\Exception $e) {
            $this->updateStatus('failed');
            Log::error("CSV processing failed for upload ID {$this->upload->id}: " . $e->getMessage());
        }
    }

    /**
     * Helper method to update upload status
     */
    protected function updateStatus(string $status): void
    {
        $this->upload->status = $status;
        $this->upload->save();
    }
}
