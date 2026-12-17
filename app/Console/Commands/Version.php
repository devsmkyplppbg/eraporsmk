<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class Version extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:version {--force}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (version_compare(phpversion(), '8.2', '<')) {
            $this->error('Versi PHP tidak kompatible! Versi PHP saat ini: '.phpversion().'. Versi PHP yang dibutuhkan: 8.2');
        } else {
            $now = get_setting('app_version');
            $this->info('Versi Aplikasi: '.$now);
            $this->info('Versi Database: '.get_setting('db_version'));
            $this->info('Untuk mengupdate aplikasi, silahkan jalankan: php artisan app:update');
            // Menambahkan opsi konfirmasi interaktif (default: no)
            if ($this->confirm('Apakah Anda ingin mengupdate aplikasi sekarang?', false)) {
                $this->info('Menjalankan proses update...');
                
                // Memanggil artisan command app:update secara langsung
                $exitCode = $this->call('app:update');

                if ($exitCode === self::SUCCESS) {
                    $this->info('Proses update selesai.');
                } else {
                    $this->error('Proses update gagal.');
                }
            } else {
                $this->comment('Update dibatalkan. Anda dapat mengupdate kapan saja dengan menjalankan: php artisan app:update');
            }

            return self::SUCCESS;
        }
    }
    private function prosesUpdate(){
        $token = config('app.github_token');
        $this->info('Silahkan tunggu, sedang proses update aplikasi....');
        exec("git stash");
        exec("git config --global --add safe.directory C:/eRaporSMK/dataweb");
        exec("git pull origin main");
        exec("composer update");
        $this->call('app:update');
    }
}
