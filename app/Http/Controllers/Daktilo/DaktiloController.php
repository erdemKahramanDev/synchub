<?php

namespace App\Http\Controllers\Daktilo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Checklist;
use App\Models\ConverterData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Auth;
use App\Models\ConverterSetting;
use Exception;
use Carbon\Carbon;
use Throwable;

class DaktiloController extends Controller
{

  protected $databaseName;


  public function index()
  {
    $checkList = Checklist::where('theme', 'daktilo')->get();
    return view('Daktilo.daktilo-home', compact('checkList'));
  }


  public function transferFiles()
  {
    $checkList = Checklist::where('theme', 'daktilo')->get();
    return view('Daktilo.daktilo-transfer', compact('checkList'));
  }
  public function moveFiles()
  {
    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Data dosya yolu bulunamadı.');
    }

    $baslangicYolu = $converterSetting->image_folder;
    $hedefKlasor = $converterSetting->image_folder_last;
    $entryPath = $baslangicYolu . DIRECTORY_SEPARATOR . 'entry';
    $entries = scandir($entryPath);
    $errorMessages = [];

    foreach ($entries as $entry) {
      if ($entry === '.' || $entry === '..') {
        continue;
      }

      $currentEntryPath = $entryPath . DIRECTORY_SEPARATOR . $entry;

      if (is_dir($currentEntryPath)) {
        $jsonFilePath = $currentEntryPath . DIRECTORY_SEPARATOR . 'data.json';

        if (file_exists($jsonFilePath)) {
          try {
            $fileContents = file_get_contents($jsonFilePath);
            if ($fileContents === false) {
              throw new Exception("Dosya okunamadı: $jsonFilePath");
            }

            $jsonContent = json_decode($fileContents, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
              throw new Exception("JSON hatası: " . json_last_error_msg() . " (Dosya: $jsonFilePath)");
            }

            if (isset($jsonContent['published_at'])) {
              $publishedDate = date('Y-m-d', strtotime($jsonContent['published_at']));
              list($year, $month, $day) = explode('-', $publishedDate);
              $targetDirectory = $hedefKlasor . DIRECTORY_SEPARATOR . $year . DIRECTORY_SEPARATOR . $month . DIRECTORY_SEPARATOR . $day;

              if (!is_dir($targetDirectory)) {
                mkdir($targetDirectory, 0755, true);
              }

              $images = glob($currentEntryPath . DIRECTORY_SEPARATOR . '*.{jpg,jpeg,png,gif,webp}', GLOB_BRACE);
              foreach ($images as $imageFilePath) {
                try {
                  $newFilePath = $targetDirectory . DIRECTORY_SEPARATOR . basename($imageFilePath);
                  if (!rename($imageFilePath, $newFilePath)) {
                    throw new Exception("Dosya taşınamadı: $imageFilePath");
                  }
                } catch (Exception $e) {
                  $errorMessages[] = $e->getMessage();
                }
              }
            } else {
              throw new Exception("published_at değeri bulunamadı: $jsonFilePath");
            }
          } catch (Exception $e) {
            $errorMessages[] = $e->getMessage();
          }
        } else {
          $errorMessages[] = "JSON dosyası bulunamadı: $jsonFilePath";
        }
      }
    }

    if (!empty($errorMessages)) {
      return redirect()->route('daktilo-transfer-files')->with('error', implode("\n", $errorMessages));
    }

    return redirect()->route('daktilo-transfer-files')->with('success', 'Dosyalar başarıyla taşındı!');
  }

  public function moveJsonFiles()
  {

    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Data dosya yolu bulunamadı.');
    }

    $baslangicYolu = $converterSetting->data_folder;
    $hedefKlasor = $converterSetting->data_folder_last;

    $entryPath = $baslangicYolu . DIRECTORY_SEPARATOR . 'entry';
    $entries = scandir($entryPath);
    $errorMessages = [];

    foreach ($entries as $entry) {
      if ($entry === '.' || $entry === '..') {
        continue;
      }

      $currentEntryPath = $entryPath . DIRECTORY_SEPARATOR . $entry;

      if (is_dir($currentEntryPath)) {
        $jsonFilePath = $currentEntryPath . DIRECTORY_SEPARATOR . 'data.json';

        if (file_exists($jsonFilePath)) {
          try {
            $fileContents = file_get_contents($jsonFilePath);
            if ($fileContents === false) {
              throw new Exception("Dosya okunamadı: $jsonFilePath");
            }

            $jsonContent = json_decode($fileContents, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
              throw new Exception("JSON hatası: " . json_last_error_msg() . " (Dosya: $jsonFilePath)");
            }

            $folderName = basename($currentEntryPath);

            $newJsonFileName = $folderName . '_' . 'data.json';
            $newJsonFilePath = $hedefKlasor . DIRECTORY_SEPARATOR . $newJsonFileName;

            if (!rename($jsonFilePath, $newJsonFilePath)) {
              throw new Exception("JSON dosyası taşınamadı: $jsonFilePath");
            }
          } catch (Exception $e) {
            $errorMessages[] = $e->getMessage();
          }
        } else {
          $errorMessages[] = "JSON dosyası bulunamadı: $jsonFilePath";
        }
      }
    }

    if (!empty($errorMessages)) {
      return redirect()->route('daktilo-transfer-files')->with('error', implode("\n", $errorMessages));
    }

    return redirect()->route('daktilo-transfer-files')->with('success', 'Dosyalar başarıyla taşındı!');
  }

  public function uploadJsonFiles()
  {
    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Data dosya yolu bulunamadı.');
    }

    $path = $converterSetting->data_folder_last;
    $this->databaseName = $converterSetting->source_db;




    try {
      DB::statement("CREATE DATABASE IF NOT EXISTS `$this->databaseName`");
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Veritabanı oluşturulurken bir hata oluştu: ' . $e->getMessage());
    }


    config(['database.connections.mysql2.database' => $this->databaseName]);


    Schema::connection('mysql2')->create('news', function ($table) {
      $table->id();
      $table->integer('old_id')->nullable();
      $table->longtext('url')->nullable();
      $table->string('type')->nullable();
      $table->longtext('title')->nullable();
      $table->longtext('description')->nullable();
      $table->longtext('content')->nullable();
      $table->string('author')->nullable();
      $table->string('journalists')->nullable();
      $table->string('categories')->nullable();
      $table->json('groups')->nullable();
      $table->json('attachments')->nullable();
      $table->json('comments')->nullable();
      $table->json('extra')->nullable();
      $table->longtext('tags')->nullable();
      $table->string('province')->nullable();
      $table->string('county')->nullable();
      $table->string('status')->nullable();
      $table->timestamp('published_at')->nullable();
      $table->string('unpublished_at')->nullable();
      $table->timestamp('updated_at')->nullable();
      $table->string('ilan_no')->nullable();
    });

    if (!is_dir($path)) {
      return redirect()->back()->with('error', 'Geçersiz klasör yolu.');
    }

    $files = scandir($path);
    foreach ($files as $file) {
      if (pathinfo($file, PATHINFO_EXTENSION) == 'json') {
        $jsonContent = file_get_contents($path . '/' . $file);
        $newsData = json_decode($jsonContent, true);
        $journalists = isset($newsData['journalists']) && is_array($newsData['journalists']) && !empty($newsData['journalists']) ? $newsData['journalists'][0] : null;
        if (empty($journalists)) {
          $journalists = null;
        }
        $categories = is_array($newsData['categories']) ? implode(', ', $newsData['categories']) : null;
        if (empty($categories)) {
          $categories = null;
        }

        $tags = is_array($newsData['tags']) ? implode(', ', $newsData['tags']) : null;
        if (empty($tags)) {
          $tags = null;
        }


        DB::connection('mysql2')->table('news')->insert([
          'id' => $newsData['id'],
          'old_id' => $newsData['old_id'],
          'url' => $newsData['url'],
          'type' => $newsData['type'],
          'title' => $newsData['title'],
          'description' => $newsData['description'],
          'content' => $newsData['content'],
          'author' => $newsData['author'],
          'journalists' => $journalists,
          'categories' => $categories,
          'groups' => json_encode($newsData['groups']),
          'attachments' => json_encode($newsData['attachments']),
          'comments' => json_encode($newsData['comments']),
          'extra' => json_encode($newsData['extra']),
          'tags' => $tags,
          'province' => $newsData['province'],
          'county' => $newsData['county'],
          'status' => $newsData['status'],
          'published_at' => $newsData['published_at'],
          'unpublished_at' => $newsData['unpublished_at'] ?: null,
          'updated_at' => $newsData['updated_at'],
          'ilan_no' => $newsData['ilan_no'] ?? null,
        ]);
      }
    }


    return redirect()->back()->with('success', 'Tüm haberler başarıyla aktarıldı!');
  }

  public function uploadTagJsonFiles()
  {
    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Common Klasör Yolu Bulunamadı.');
    }

    $path = $converterSetting->common_folder;
    $this->databaseName = $converterSetting->source_db;


    try {
      DB::statement("CREATE DATABASE IF NOT EXISTS `$this->databaseName`");
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Veritabanı oluşturulurken bir hata oluştu: ' . $e->getMessage());
    }
    config(['database.connections.mysql2.database' => $this->databaseName]);

    Schema::connection('mysql2')->create('tags', function ($table) {
      $table->id();
      $table->integer('old_id')->nullable();
      $table->string('slug')->nullable();
      $table->string('tag')->nullable();
      $table->timestamps();
    });

    if (!is_dir($path)) {
      return redirect()->back()->with('error', 'Geçersiz klasör yolu.');
    }

    $tagFile = $path . '/tags.json';

    if (file_exists($tagFile)) {
      $jsonContent = file_get_contents($tagFile);
      $data = json_decode($jsonContent, true);

      if (is_array($data)) {
        foreach ($data as $tag) {
          if (isset($tag['id'], $tag['slug'], $tag['tag'])) {
            DB::connection('mysql2')->table('tags')->insert([
              'old_id' => $tag['id'],
              'slug' => $tag['slug'],
              'tag' => $tag['tag'],
              'created_at' => now(),
              'updated_at' => now(),
            ]);
          }
        }
      } else {
        return redirect()->back()->with('error', 'JSON dosyası okunamadı veya hatalı yapı.');
      }
    } else {
      return redirect()->back()->with('error', 'tags.json dosyası bulunamadı.');
    }

    return redirect()->back()->with('success', 'Tüm etiketler başarıyla aktarıldı!');
  }



  public function uploadAuthorJsonFiles()
  {

    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Common Klasör Yolu Bulunamadı.');
    }

    $path = $converterSetting->common_folder;
    $this->databaseName = $converterSetting->source_db;



    try {
      DB::statement("CREATE DATABASE IF NOT EXISTS `$this->databaseName`");
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Veritabanı oluşturulurken bir hata oluştu: ' . $e->getMessage());
    }


    config(['database.connections.mysql2.database' => $this->databaseName]);


    Schema::connection('mysql2')->create('authors', function ($table) {
      $table->id();
      $table->string('name');
      $table->string('email')->unique();
      $table->string('avatar')->nullable();
      $table->string('profile')->nullable();
      $table->timestamps();
    });

    if (!is_dir($path)) {
      return redirect()->back()->with('error', 'Geçersiz klasör yolu.');
    }

    $authorsFile = $path . '/authors.json';

    if (file_exists($authorsFile)) {
      $jsonContent = file_get_contents($authorsFile);
      $data = json_decode($jsonContent, true);

      if (is_array($data)) {
        foreach ($data as $author) {
          if (isset($author['id'], $author['name'], $author['email'])) {
            DB::connection('mysql2')->table('authors')->insert([
              'id' => $author['id'],
              'name' => $author['name'],
              'email' => $author['email'],
              'avatar' => $author['avatar'] ?? null,
              'profile' => $author['profile'] ?? null,
              'created_at' => now(),
              'updated_at' => now(),
            ]);
          }
        }
      } else {
        return redirect()->back()->with('error', 'JSON dosyası okunamadı.');
      }
    } else {
      return redirect()->back()->with('error', 'authors.json dosyası bulunamadı.');
    }

    return redirect()->back()->with('success', 'Tüm yazarlar başarıyla aktarıldı!');
  }



  public function uploadJournalistsJsonFiles()
  {
    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Common Klasör Yolu Bulunamadı.');
    }

    $path = $converterSetting->common_folder;
    $this->databaseName = $converterSetting->source_db;

    try {
      DB::statement("CREATE DATABASE IF NOT EXISTS `$this->databaseName`");
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Veritabanı oluşturulurken bir hata oluştu: ' . $e->getMessage());
    }

    config(['database.connections.mysql2.database' => $this->databaseName]);

    Schema::connection('mysql2')->create('journalists', function ($table) {
      $table->id();
      $table->string('name');
      $table->string('email')->unique();
      $table->timestamps();
    });

    if (!is_dir($path)) {
      return redirect()->back()->with('error', 'Geçersiz klasör yolu.');
    }

    $journalistsFile = $path . '/journalists.json';

    if (file_exists($journalistsFile)) {
      $jsonContent = file_get_contents($journalistsFile);
      $data = json_decode($jsonContent, true);

      if (is_array($data)) {
        foreach ($data as $journalist) {
          if (isset($journalist['id'], $journalist['name'], $journalist['email'])) {
            DB::connection('mysql2')->table('journalists')->insert([
              'id' => $journalist['id'],
              'name' => $journalist['name'],
              'email' => $journalist['email'],
              'created_at' => now(),
              'updated_at' => now(),
            ]);
          }
        }
      } else {
        return redirect()->back()->with('error', 'JSON dosyası okunamadı.');
      }
    } else {
      return redirect()->back()->with('error', 'journalists.json dosyası bulunamadı.');
    }

    return redirect()->back()->with('success', 'Tüm editörler başarıyla aktarıldı!');
  }


  public function uploadCategoriesJsonFiles()
  {
    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Common Klasör Yolu Bulunamadı.');
    }

    $path = $converterSetting->common_folder;
    $this->databaseName = $converterSetting->source_db;

    try {
      DB::statement("CREATE DATABASE IF NOT EXISTS `$this->databaseName`");
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Veritabanı oluşturulurken bir hata oluştu: ' . $e->getMessage());
    }

    config(['database.connections.mysql2.database' => $this->databaseName]);

    Schema::connection('mysql2')->create('categories', function ($table) {
      $table->id();
      $table->integer('parent')->default(0);
      $table->string('title');
      $table->timestamps();
    });

    if (!is_dir($path)) {
      return redirect()->back()->with('error', 'Geçersiz klasör yolu.');
    }

    $categoriesFile = $path . '/categories.json';

    if (file_exists($categoriesFile)) {
      $jsonContent = file_get_contents($categoriesFile);
      $data = json_decode($jsonContent, true);

      if (is_array($data)) {
        foreach ($data as $category) {
          if (isset($category['id'], $category['parent'], $category['title'])) {
            DB::connection('mysql2')->table('categories')->insert([
              'id' => $category['id'],
              'parent' => $category['parent'],
              'title' => $category['title'],
              'created_at' => now(),
              'updated_at' => now(),
            ]);
          }
        }
      } else {
        return redirect()->back()->with('error', 'JSON dosyası okunamadı.');
      }
    } else {
      return redirect()->back()->with('error', 'categories.json dosyası bulunamadı.');
    }

    return redirect()->back()->with('success', 'Tüm kategoriler başarıyla aktarıldı!');
  }

  public function uploadUsersJsonFiles()
  {
    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Common Klasör Yolu Bulunamadı.');
    }

    $path = $converterSetting->common_folder;
    $this->databaseName = $converterSetting->source_db;


    try {
      DB::statement("CREATE DATABASE IF NOT EXISTS `$this->databaseName`");
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Veritabanı oluşturulurken bir hata oluştu: ' . $e->getMessage());
    }

    config(['database.connections.mysql2.database' => $this->databaseName]);


    Schema::connection('mysql2')->create('users', function ($table) {
      $table->id();
      $table->string('email')->unique();
      $table->string('first_name');
      $table->string('last_name');
      $table->string('nick_name')->nullable();
      $table->string('title')->nullable();
      $table->text('bio')->nullable();
      $table->boolean('activated')->default(1);
      $table->timestamp('activated_at')->nullable();
      $table->timestamp('last_login')->nullable();
      $table->timestamps();
    });


    if (!is_dir($path)) {
      return redirect()->back()->with('error', 'Geçersiz klasör yolu.');
    }

    $usersFile = $path . '/users.json';

    if (file_exists($usersFile)) {
      $jsonContent = file_get_contents($usersFile);
      $data = json_decode($jsonContent, true);

      if (is_array($data)) {
        foreach ($data as $user) {
          if (isset($user['id'], $user['email'], $user['first_name'], $user['last_name'])) {
            DB::connection('mysql2')->table('users')->insert([
              'id' => $user['id'],
              'email' => $user['email'],
              'first_name' => $user['first_name'],
              'last_name' => $user['last_name'],
              'nick_name' => $user['nick_name'] ?? null,
              'title' => $user['title'] ?? null,
              'bio' => $user['bio'] ?? null,
              'activated' => $user['activated'],
              'activated_at' => $user['activated_at'] ? \Carbon\Carbon::parse($user['activated_at']) : null,
              'last_login' => $user['last_login'] ? \Carbon\Carbon::parse($user['last_login']) : null,
              'created_at' => $user['created_at']['date'] ? \Carbon\Carbon::parse($user['created_at']['date']) : now(),
              'updated_at' => now(),
            ]);
          }
        }
      } else {
        return redirect()->back()->with('error', 'JSON dosyası okunamadı.');
      }
    } else {
      return redirect()->back()->with('error', 'users.json dosyası bulunamadı.');
    }

    return redirect()->back()->with('success', 'Tüm kullanıcılar başarıyla aktarıldı!');
  }



  public function uploadStatsJsonFiles()
  {
    $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

    if (!$converterSetting) {
      return redirect()->back()->with('error', 'Common Klasör Yolu Bulunamadı.');
    }

    $path = $converterSetting->common_folder;
    $this->databaseName = $converterSetting->source_db;

    try {
      DB::statement("CREATE DATABASE IF NOT EXISTS `$this->databaseName`");
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Veritabanı oluşturulurken bir hata oluştu: ' . $e->getMessage());
    }
    config(['database.connections.mysql2.database' => $this->databaseName]);

    Schema::connection('mysql2')->create('stats', function ($table) {
      $table->id();
      $table->integer('entry_id')->unique();
      $table->integer('hits')->default(0);
      $table->integer('shares')->default(0);
      $table->integer('facebook_shares')->default(0);
      $table->integer('facebook_hits')->default(0);
      $table->integer('twitter_shares')->default(0);
      $table->integer('twitter_hits')->default(0);
      $table->integer('whatsapp_shares')->default(0);
      $table->integer('whatsapp_hits')->default(0);
      $table->timestamps();
    });

    if (!is_dir($path)) {
      return redirect()->back()->with('error', 'Geçersiz klasör yolu.');
    }

    $statsFile = $path . '/stats.json';

    if (file_exists($statsFile)) {
      $jsonContent = file_get_contents($statsFile);
      $data = json_decode($jsonContent, true);

      if (isset($data['entry']) && is_array($data['entry'])) {
        foreach ($data['entry'] as $entryId => $stats) {
          if (isset(
            $stats['hits'],
            $stats['shares'],
            $stats['facebook_shares'],
            $stats['facebook_hits'],
            $stats['twitter_shares'],
            $stats['twitter_hits'],
            $stats['whatsapp_shares'],
            $stats['whatsapp_hits']
          )) {
            DB::connection('mysql2')->table('stats')->insert([
              'entry_id' => $entryId,
              'hits' => $stats['hits'],
              'shares' => $stats['shares'],
              'facebook_shares' => $stats['facebook_shares'],
              'facebook_hits' => $stats['facebook_hits'],
              'twitter_shares' => $stats['twitter_shares'],
              'twitter_hits' => $stats['twitter_hits'],
              'whatsapp_shares' => $stats['whatsapp_shares'],
              'whatsapp_hits' => $stats['whatsapp_hits'],
              'created_at' => now(),
              'updated_at' => now(),
            ]);
          }
        }
      } else {
        return redirect()->back()->with('error', 'JSON dosyası okunamadı veya hatalı yapı.');
      }
    } else {
      return redirect()->back()->with('error', 'stats.json dosyası bulunamadı.');
    }

    return redirect()->back()->with('success', 'Tüm istatistikler başarıyla aktarıldı!');
  }


  public function daktiloData()
  {
    return view('Daktilo.daktilo-data');
  }

  public function daktiloDataCreate(Request $request)
  {
    $user = Auth::user();
    $validated = $request->validate([
      'old_db_name' => 'required|string',
      'new_db_name' => 'required|string',
      'site_extension' => 'required|string',
      'image_extension' => 'required|string',
      'reporter' => 'required|string',
      'reporterReportage' => 'required|string',
      'video' => 'required|string',
      'bik_category_id' => 'required|string',
      'archive_months' => 'required|integer',
    ]);

    $archiveDate = Carbon::now()->subMonths($validated['archive_months']);

    ConverterData::create([
      'theme' => 'Daktilo',
      'old_db_name' => $validated['old_db_name'],
      'new_db_name' => $validated['new_db_name'],
      'url' => $validated['site_extension'],
      'image' => $validated['image_extension'],
      'reporter' => $validated['reporter'],
      'reporterReportage' => $validated['reporterReportage'],
      'video' => $validated['video'],
      'bik_category_id' => $validated['bik_category_id'],
      'archive' => $validated['archive_months'],
      'archive_datetime' => $archiveDate->format('Y-m-d H:i:s'),
      'created_at' => now('Europe/istanbul'),
      'updated_at' => now('Europe/istanbul'),
      'user_id' => $user->id,
    ]);


    return redirect()->route('daktilo.converter')->with('success', 'Veri başarıyla kaydedildi.');
  }

  public function daktiloConverter()
  {
    return view('Daktilo.daktilo-converter');
  }
  public function daktiloDatabaseCreate()
  {
    return view('Daktilo.daktilo-folderdb');
  }

  public function createFolderDatabase(Request $request)
  {
    $dbName1 = $request->input('source_db');
    $dbName2 = $request->input('te_db');
    $imageFolder = $request->input('image_folder');
    $imageFolderLast = $request->input('image_folder_last');
    $dataFolder = $request->input('data_folder');
    $dataFolderLast = $request->input('data_folder_last');
    $commonFolder = $request->input('common_folder');

    try {

      $existingDb1 = DB::select("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?", [$dbName1]);
      $existingDb2 = DB::select("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?", [$dbName2]);

      if (!empty($existingDb1)) {
        return redirect()->back()->with('error', 'Veritabanı "' . $dbName1 . '" zaten mevcut.');
      }

      if (!empty($existingDb2)) {
        return redirect()->back()->with('error', 'Veritabanı "' . $dbName2 . '" zaten mevcut.');
      }

      DB::statement("CREATE DATABASE IF NOT EXISTS `$dbName1` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
      DB::statement("CREATE DATABASE IF NOT EXISTS `$dbName2` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");


      $converterSetting = new ConverterSetting();
      $converterSetting->theme = "Daktilo";
      $converterSetting->source_db = $dbName1;
      $converterSetting->te_db = $dbName2;
      $converterSetting->image_folder = $imageFolder;
      $converterSetting->image_folder_last = $imageFolderLast;
      $converterSetting->data_folder = $dataFolder;
      $converterSetting->data_folder_last = $dataFolderLast;
      $converterSetting->common_folder = $commonFolder;
      $converterSetting->save();
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Veritabanı oluşturulurken bir hata oluştu: ' . $e->getMessage());
    }

    return redirect()->route('daktilo-transfer-files')
      ->with('success', 'Veritabanları başarıyla oluşturuldu. Klasör adları ile kaydedildi.');
  }

  public function transferAll()
  {
    try {

      $this->moveFiles();
      $this->moveJsonFiles();

      return redirect()->back()->with('success', 'Tüm dosyalar başarıyla taşındı.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Taşıma sırasında hata oluştu: ' . $e->getMessage());
    }
  }

  public function uploadAll()
  {
    try {
      $converterSetting = ConverterSetting::where('theme', 'Daktilo')->latest()->first();

      if (!$converterSetting) {
        return redirect()->back()->with('error', 'Hedef Veritabanı Adı Bulunamadı.');
      }


      $this->uploadJsonFiles();
      $this->uploadTagJsonFiles();
      $this->uploadAuthorJsonFiles();
      $this->uploadJournalistsJsonFiles();
      $this->uploadUsersJsonFiles();
      $this->uploadCategoriesJsonFiles();
      $this->uploadStatsJsonFiles();

      return redirect()->back()->with('success', 'Tüm veriler başarıyla yüklendi.');
    } catch (Exception $e) {
      return redirect()->back()->with('error', 'Yükleme sırasında hata oluştu: ' . $e->getMessage());
    }
  }
}
