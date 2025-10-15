<?php

namespace App\Http\Controllers\Backup;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

class BackupController extends Controller
{
    public function backupJson()
    {
        return view('backup.backup');
    }

    public function exportTables(Request $request)
    {
        ini_set('memory_limit', '-1');
        $host = $request->input('host');
        $user = $request->input('user');
        $password = $request->input('password');
        $database = $request->input('database');

        Config::set('database.connections.custom', [
            'driver' => 'mysql',
            'host' => $host,
            'port' => '3306',
            'database' => $database,
            'username' => $user,
            'password' => $password,
            'unix_socket' => env('DB_SOCKET', ''),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => 'InnoDB',
        ]);

        try {
            DB::connection('custom')->getPdo();

            $tables = [
                'TE_advert',
                'TE_articles',
                'TE_article_tags',
                'TE_authors',
                'TE_archive',
                'TE_categorieables',
                'TE_categories',
                'TE_comments',
                'TE_contents',
                'TE_decease',
                'TE_galleries',
                'TE_gallery_meta',
                'TE_magazine',
                'TE_media_files',
                'TE_hits',
                'TE_polls',
                'TE_poll_options',
                'TE_poll_votes',
                'TE_posts',
                'TE_post_properties',
                'TE_post_tags',
                'TE_slugs',
                'TE_tags',
                'TE_videos',
                'TE_video_tags',
                'TE_tv_programs',
                'TE_users',
                'TE_tv_schedule',
            ];

            $backupData = [];

            foreach ($tables as $table) {
                if (DB::connection('custom')->getSchemaBuilder()->hasTable($table)) {
                    if ($table === 'TE_users') {
                        $backupData[$table] = DB::connection('custom')->table($table)
                            ->whereNotIn('email', ['tebilisim38@gmail.com', 'tebilisim34@gmail.com'])
                            ->get();
                    } else {
                        $backupData[$table] = DB::connection('custom')->table($table)->get();
                    }
                } else {
                    continue;
                }
            }

            if (empty($backupData)) {
                return back()->with('error', 'Yedek alınacak tablo bulunamadı veya tüm tablolar yok.');
            }

            $zip = new \ZipArchive();
            $zipFileName = $database . '.zip';
            $tempFile = tempnam(sys_get_temp_dir(), $zipFileName);

            if ($zip->open($tempFile, \ZipArchive::CREATE) !== true) {
                return back()->with('error', 'Zip dosyası oluşturulurken bir hata oluştu. Lütfen tekrar deneyin.');
            }

            foreach ($backupData as $table => $data) {
                $jsonContent = json_encode($data, JSON_PRETTY_PRINT);
                $zip->addFromString($table . '.json', $jsonContent);
            }

            $zip->close();

            return response()->download($tempFile, $zipFileName)->deleteFileAfterSend(true);
        } catch (\PDOException $e) {
            return back()->with('error', 'Veritabanı bağlantısı sağlanamadı: ' . $e->getMessage());
        } catch (\ZipArchive $e) {
            return back()->with('error', 'Zip dosyası oluşturulurken bir hata oluştu. Lütfen tekrar deneyin.');
        } catch (\Exception $e) {
            return back()->with('error', 'Beklenmeyen bir hata oluştu: ' . $e->getMessage());
        }
    }
}
