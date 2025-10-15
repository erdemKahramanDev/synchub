<?php

namespace App\Http\Controllers\Daktilo;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ConverterData;
use App\Models\Progress;
use App\Models\TEBilisim\TEArchive;
use App\Models\TEBilisim\TEReportage;
use App\Models\TEBilisim\TEAuthors;
use App\Models\TEBilisim\TESlugs;
use App\Models\TEBilisim\TEUsers;
use App\Models\TEBilisim\TEArticles;
use App\Models\TEBilisim\TEVideos;
use App\Models\TEBilisim\TEHits;
use App\Models\TEBilisim\TECategory;
use App\Models\TEBilisim\TEPosts;
use App\Models\TEBilisim\TEHeadlines;
use App\Models\TEBilisim\TEPostProperties;
use App\Models\TEBilisim\TECategorieables;
use App\Models\TEBilisim\TEContents;
use App\Models\TEBilisim\TEGalleryMeta;
use App\Models\TEBilisim\TEGalleries;
use App\Models\TEBilisim\TEComments;
use App\Models\TEBilisim\TEDecease;
use App\Models\TEBilisim\TESettings;
use App\Models\Daktilo\HaberHaberler;
use App\Models\Daktilo\HaberKategori;
use App\Models\Daktilo\HaberMakale;
use App\Models\Daktilo\HaberGallery;
use App\Models\Daktilo\Hit;
use App\Models\Daktilo\Kullanicilar;
use App\Models\Daktilo\HaberYazarlar;
use App\Models\Daktilo\Video;
use App\Models\Daktilo\HaberTags;
use App\Models\Daktilo\Reportage;
use App\Models\TEBilisim\TETags;
use App\Models\TEBilisim\TEPostTag;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class DaktiloConverterController extends Controller
{
  public function insertUsers(Request $request)
  {
    try {

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }


      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');


      $users = Kullanicilar::on('mysql2')->get();

      if ($users->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak kullanıcı verisi bulunamadı.'], 404);
      }

      $totalUsers = $users->count();
      $currentUser = 0;


      foreach ($users as $user) {

        $nameParts = explode(' ', $user->name);
        $firstName = $nameParts[0] ?? '';
        $surname = $nameParts[1] ?? '';


        TEUsers::insert([
          'id' => $user->id,
          'email' => $user->email,
          'password' => '$2y$10$6mnaNd5rS1PwooCPmukr7e345DOzP8vh/Gtio5M.bDX1DqudXAIDS',
          'created_at' => now(),
          'updated_at' => now(),
          'permissions' => '{"xpanel.backups.index":true,"xpanel.backups.create":true,"xpanel.backups.restore":true,"xpanel.backups.destroy":true,"xpanel.plugins.index":true,"xpanel.plugins.edit":true,"xpanel.plugins.remove":true,"te.system":true,"te.appearance":true,"xpanel.category.index":true,"xpanel.categories.create":true,"xpanel.categories.edit":true,"xpanel.categories.destroy":true,"xpanel.contacts.index":true,"xpanel.contacts.edit":true,"xpanel.contacts.destroy":true,"xpanel.logs.index":true,"xpanel.logs.destroy":true,"media.index":true,"files.list":true,"files.create":true,"files.edit":true,"files.trash":true,"files.delete":true,"folders.list":true,"folders.create":true,"folders.edit":true,"folders.trash":true,"folders.delete":true,"xpanel.member.index":true,"xpanel.member.create":true,"xpanel.member.edit":true,"xpanel.member.destroy":true,"xpanel.menus.index":true,"xpanel.menus.create":true,"xpanel.menus.edit":true,"xpanel.menus.destroy":true,"xpanel.mobileapp.index":true,"xpanel.mobileapp.create":true,"xpanel.mobileapp.edit":true,"xpanel.mobileapp.destroy":true,"xpanel.newsletter.index":true,"xpanel.newsletter.edit":true,"xpanel.newsletter.destroy":true,"xpanel.pages.index":true,"xpanel.pages.create":true,"xpanel.pages.edit":true,"xpanel.pages.destroy":true,"xpanel.redirection.index":true,"xpanel.redirection.create":true,"xpanel.redirection.edit":true,"xpanel.redirection.destroy":true,"xpanel.settings.index":true,"xpanel.theme.index":true,"xpanel.theme.activate":true,"xpanel.theme.remove":true,"xpanel.theme.options":true,"xpanel.theme.custom-css":true,"xpanel.users.index":true,"xpanel.users.create":true,"xpanel.users.edit":true,"xpanel.users.destroy":true,"xpanel.roles.index":true,"xpanel.roles.create":true,"xpanel.roles.edit":true,"xpanel.roles.destroy":true,"xpanel.widgets.index":true,"xpanel.activity-log.index":true,"xpanel.activity-log.destroy":true,"xpanel.advert.index":true,"xpanel.advert.create":true,"xpanel.advert.edit":true,"xpanel.advert.destroy":true,"xpanel.agencies.index":true,"xpanel.agencies.create":true,"xpanel.agencies.edit":true,"xpanel.agencies.destroy":true,"plugins.analytics.general":true,"plugins.authors":true,"xpanel.authors.index":true,"xpanel.authors.create":true,"xpanel.authors.edit":true,"xpanel.authors.destroy":true,"xpanel.articles.index":true,"xpanel.articles.create":true,"xpanel.articles.edit":true,"xpanel.articles.destroy":true,"xpanel.biography.index":true,"xpanel.biography.create":true,"xpanel.biography.edit":true,"xpanel.biography.destroy":true,"plugins.blog":true,"xpanel.posts.index":true,"xpanel.posts.create":true,"xpanel.posts.edit":true,"xpanel.posts.destroy":true,"xpanel.categories.index":true,"xpanel.tags.index":true,"xpanel.tags.create":true,"xpanel.tags.edit":true,"xpanel.tags.destroy":true,"xpanel.headlines.index":true,"xpanel.headlines.edit":true,"xpanel.headlines.destroy":true,"xpanel.business.index":true,"xpanel.business.create":true,"xpanel.business.edit":true,"xpanel.business.destroy":true,"xpanel.classified.index":true,"xpanel.classified.create":true,"xpanel.classified.edit":true,"xpanel.classified.destroy":true,"xpanel.comments.index":true,"xpanel.comments.create":true,"xpanel.comments.edit":true,"xpanel.comments.destroy":true,"xpanel.converter.index":true,"xpanel.converter.create":true,"xpanel.converter.edit":true,"xpanel.converter.destroy":true,"xpanel.decease.index":true,"xpanel.decease.create":true,"xpanel.decease.edit":true,"xpanel.decease.destroy":true,"xpanel.galleries.index":true,"xpanel.galleries.create":true,"xpanel.galleries.edit":true,"xpanel.galleries.destroy":true,"xpanel.interview.index":true,"xpanel.interview.create":true,"xpanel.interview.edit":true,"xpanel.interview.destroy":true,"xpanel.languages.index":true,"xpanel.languages.create":true,"xpanel.languages.edit":true,"xpanel.languages.destroy":true,"xpanel.magazine.index":true,"xpanel.magazine.create":true,"xpanel.magazine.edit":true,"xpanel.magazine.destroy":true,"xpanel.onesignal.index":true,"xpanel.onesignal.create":true,"xpanel.onesignal.edit":true,"xpanel.onesignal.destroy":true,"xpanel.polls.index":true,"xpanel.polls.create":true,"xpanel.polls.edit":true,"xpanel.polls.destroy":true,"xpanel.request-log.index":true,"xpanel.request-log.destroy":true,"xpanel.social-login.settings":true,"xpanel.suggest-news.index":true,"xpanel.translations.index":true,"xpanel.translations.create":true,"xpanel.translations.edit":true,"xpanel.translations.destroy":true,"xpanel.program.index":true,"xpanel.program.create":true,"xpanel.program.edit":true,"xpanel.program.destroy":true,"xpanel.schedule.index":true,"xpanel.schedule.create":true,"xpanel.schedule.edit":true,"xpanel.schedule.destroy":true,"xpanel.videos.index":true,"xpanel.videos.create":true,"xpanel.videos.edit":true,"xpanel.videos.destroy":true,"superuser":false,"manage_supers":false}',
          'first_name' => $user->first_name,
          'last_name' => $user->last_name,
        ]);

        $currentUser++;


        if ($currentUser % 10 === 0) {
          echo json_encode(['currentUser' => $currentUser, 'totalUsers' => $totalUsers]);
          ob_flush();
          flush();
        }
      }

      return response()->json(['message' => 'Kullanıcılar başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertArchive(Request $request)
  {
    try {
      $character = ["&#39;", "&#039;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();
      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->archive == 0) {
        return response()->json(['error' => 'Arşive Aktarmak İstemiyorsanız Butona Tıklamanıza Gerek Yoktur.'], 400);
      }


      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $tarih = $lastConverterData->archive_datetime;

      $veriler = HaberHaberler::on('mysql2')
        ->where('published_at', '<=', $tarih)
        ->when($lastConverterData->bik_category_id, function ($query) use ($lastConverterData) {
          return $query->where(function ($subQuery) use ($lastConverterData) {
            $subQuery->where('categories', '!=', $lastConverterData->bik_category_id)
              ->orWhereNull('categories');
          });
        })
        ->get();


      if ($veriler->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak veri bulunamadı.'], 404);
      }

      $totalRecords = $veriler->count();
      $currentRecord = 0;

      foreach ($veriler as $item) {
        if ($item['type'] == 'post') {
          $title = str_replace($character, $change, $item['title']);
          $slug = Str::slug($title, '-');
          $counter = 1;
          $originalSlug = $slug;
          while (TESlugs::where('key', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
          }

          $source = null;
          $content = trim(html_entity_decode(str_replace($character, $change, $item['content'])));

          if (strpos($content, 'Kaynak:') !== false) {
            preg_match('/<span[^>]*>Kaynak:\s*<\/span>\s*<span[^>]*>(.*?)<\/span>/i', $content, $matches);
            if (isset($matches[1])) {
              $source = $matches[1];
              $content = str_replace($matches[0], '', $content);
            }
          }

          $lastConverterImageData = ConverterData::latest()->first();
          $imageData = null;

          if ($lastConverterImageData && $lastConverterImageData->image) {
            $imageData = $lastConverterImageData->image;
          }
          $embed = null;
          $image = null;
          $attachments = json_decode($item->attachments, true);

          if (is_array($attachments)) {
            foreach ($attachments as $attachment) {
              if ($attachment['type'] == 'image') {

                $image = $attachment['name'];
              }

              if ($attachment['type'] == 'embed') {

                $embed = $attachment['embed'];


                if (strpos($embed, 'video.daktilo.com') !== false) {
                  $embed = preg_replace('/https:\/\/video\.daktilo\.com\/sites\/\d+\//', $lastConverterData->video, $embed);
                }
              }
            }
          }

          $publishedAtFormatted = Carbon::parse($item->published_at)->format('Y/m/d');


          $imagePath = $imageData ? $imageData . '/' . $publishedAtFormatted . '/' . basename($image) : null;

          $authorId = $item['journalists'] ?? 2;

          $author = TEUsers::find($authorId);
          $reporter = $lastConverterData->reporter;

          if ($author) {

            $reporter = $author->first_name . ' ' . $author->last_name;
          }

          $hitRecord = Hit::on('mysql2')->where('entry_id', $item['id'])->first();
          $hitCount = $hitRecord ? $hitRecord->hits : 0;


          TEArchive::insert([
            'id' => $item['id'],
            'name' => $title,
            'description' => str_replace($character, $change, $item['description']),
            'content' => $content,
            'image' => $imagePath,
            'embed' => $embed,
            'slug' => $slug,
            'hit' => $hitCount,
            'author_id' => !empty($item['journalists']) ? $item['journalists'] : 2,
            'converted' => 1,
            'author_type' => 'TE\Users\Models\User',
            'status' => $item['status'],
            'source' => $source,
            'reporter' => $reporter,
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],

          ]);
        }
      }

      return response()->json(['message' => 'Arşiv tablosu başarıyla aktarıldı!']);
    } catch (Exception $e) {
      Log::error('Hata oluştu:', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ]);

      return response()->json([
        'error' => 'İşlem sırasında bir hata oluştu.',
        'details' => $e->getMessage()
      ], 500);
    }
  }

  public function insertAuthors(Request $request)
  {
    try {
      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $authors = HaberYazarlar::on('mysql2')->get();

      if ($authors->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak yazar verisi bulunamadı.'], 404);
      }

      $totalAuthors = $authors->count();
      $currentAuthor = 0;

      foreach ($authors as $author) {

        $yazar_name = $author->name;
        $imageUrl = $lastConverterData->url ?? '';
        TESlugs::insert([
          [
            'key' => Str::slug($yazar_name, '-'),
            'reference_type' => 'TE\Authors\Models\Author',
            'reference_id' => $author->id,
            'created_at' => now('Europe/Istanbul'),
            'updated_at' => now('Europe/Istanbul')
          ]
        ]);

        TEAuthors::insert([
          [
            'id' => $author->id,
            'name' => $yazar_name,
            'email' => $author->email,
            'image' => $imageUrl . '/authors/' . $author->id . '-avatar.jpg',
            'status' => 1,
            'order' => 1,
            'created_at' => now('Europe/Istanbul'),
            'updated_at' => now('Europe/Istanbul')
          ]
        ]);
      }

      return response()->json(['message' => 'Yazarlar başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertArticles(Request $request)
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $articles = HaberMakale::on('mysql2')->get();

      if ($articles->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak makale verisi bulunamadı.'], 404);
      }

      $totalArticles = $articles->count();
      $currentArticles = 0;

      foreach ($articles as $article) {
        if ($article['type'] == 'article') {
          $title = str_replace($character, $change, $article['title']);
          $slug = Str::slug($title, '-');
          $counter = 1;
          $originalSlug = $slug;
          while (TESlugs::where('key', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
          }

          $hitRecord = Hit::on('mysql2')->where('entry_id', $article['id'])->first();
          $hitCount = $hitRecord ? $hitRecord->hits : 0;
          TEHits::insert([

            'reference_type' => 'TE\Authors\Models\Article',
            'reference_id' => $article['id'],
            'hit' =>  $hitCount,
            'created_at' => $article['published_at'],
            'updated_at' => $article['updated_at'],
          ]);


          TESlugs::insert([
            [
              'key' => $slug,
              'reference_type' => 'TE\Authors\Models\Article',
              'reference_id' => $article->id,
              'created_at' => now('Europe/Istanbul'),
              'updated_at' => now('Europe/Istanbul')
            ]
          ]);

          TEArticles::insert([
            [
              'id' => $article['id'],
              'author_id' => $article['author'],
              'user_id' => 1,
              'name' => trim(html_entity_decode(str_replace($character, $change, $article['title']))),
              'description' => $article['description'],
              'status' => 'published',
              'created_at' => $article['published_at'],
              'updated_at' => $article['updated_at'],

            ]
          ]);

          TEContents::insert([
            [
              'reference_type' => 'TE\Authors\Models\Article',
              'reference_id' => $article['id'],
              'content' => trim(html_entity_decode(str_replace($character, $change, $article['content']))),
              'created_at' => $article['published_at'],
              'updated_at' => $article['updated_at'],
            ]
          ]);
        }
      }
      return response()->json(['message' => 'Makaleler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertCategorieables()
  {
    try {

      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];


      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }


      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');


      $items = HaberHaberler::on('mysql2')->get();


      $types = [
        'photo-post' => ['model' => 'TE\Gallery\Models\Gallery', 'suffix' => '0'],
        'video-post' => ['model' => 'TE\Video\Models\Video', 'suffix' => '00'],
        'post' => ['model' => 'TE\Blog\Models\Post', 'suffix' => ''],
      ];

      foreach ($items as $item) {
        $type = $item['type'];

        if (!isset($types[$type])) {
          continue;
        }


        $categoryIds = explode(',', $item['categories']);

        foreach ($categoryIds as $category_id) {
          $categoryId = trim($category_id);


          if (empty($categoryId)) {
            continue;
          }

          $finalCategoryId = $categoryId . $types[$type]['suffix'];


          TECategorieables::on('mysql3')->insert([
            [
              'category_id' => $finalCategoryId,
              'categorieable_type' => $types[$type]['model'],
              'categorieable_id' => $item['id'],
              'created_at' => now(),
              'updated_at' => now(),
            ]
          ]);
        }
      }

      return response()->json(['message' => 'Kategoriler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertCategories()
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $items = HaberKategori::on('mysql2')->get();

      $types = [
        'gallery' => [
          'reference' => 'TE\Gallery\Models\Gallery',
          'suffix' => '0',
          'slug_prefix' => 'plugins.gallery::slug.gallery-category',
        ],
        'video' => [
          'reference' => 'TE\Video\Models\Video',
          'suffix' => '00',
          'slug_prefix' => 'plugins.video::slug.video-category',
        ],
        'post' => [
          'reference' => 'TE\Blog\Models\Post',
          'suffix' => '',
          'slug_prefix' => '',
        ],
      ];

      foreach ($types as $typeKey => $type) {


        foreach ($items as $item) {
          $categoryId = $item['id'] . $type['suffix'];

          TECategory::insert([
            [
              'id' => $categoryId,
              'name' => str_replace($character, $change, $item['title']),
              'image' => '',
              'reference' => $type['reference'],
              'order' => 1,
              'author_id' => 1,
              'count' => 1,
              'author_type' => '',
              'status' => 1,
              'created_at' => now(),
              'updated_at' => now(),
            ]
          ]);


          TESlugs::insert([
            [
              'key' => Str::slug($item['title']),
              'reference_type' => 'TE\Category\Models\Category',
              'reference_id' => $categoryId,
              'prefix' => $type['slug_prefix'],
              'created_at' => now(),
              'updated_at' => now(),
            ]
          ]);
        }
      }

      return response()->json(['message' => 'Kategoriler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
      ], 500);
    }
  }

  public function insertTags()
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];


      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }


      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $tags = HaberTags::on('mysql2')->get();

      if ($tags->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak etiket verisi bulunamadı.'], 404);
      }

      $totalTags = $tags->count();
      $currentTags = 0;

      foreach ($tags as $tag) {
        $title = str_replace($character, $change, $tag['tag']);
        Log::info('Title:', ['value' => $title, 'length' => mb_strlen($title, 'UTF-8')]);


        if (mb_strlen($title, 'UTF-8') > 120) {
          Log::warning("120 karakterden uzun etiket bulundu, atlanıyor.", ['title' => $title]);

          echo json_encode(['message' => "Bu etiket çok uzun, atlanıyor: $title"]);
          continue;
        }


        $slug = Str::slug($title, '-');
        $counter = 1;
        $originalSlug = $slug;
        while (TESlugs::where('key', $slug)->exists()) {
          $slug = $originalSlug . '-' . $counter;
          $counter++;
        }


        TESlugs::insert([
          [
            'key' => $slug,
            'reference_type' => 'TE\Blog\Models\Tag',
            'reference_id' => $tag->old_id,
            'prefix' => 'plugins.blog::slug.tag',
            'created_at' => now('Europe/Istanbul'),
            'updated_at' => now('Europe/Istanbul')
          ]
        ]);

        TETags::insert([
          [
            'id' => $tag['old_id'],
            'name' => $title,
            'author_id' => 1,
            'author_type' => 1,
            'parent_id' => 0,
            'status' => 1,
            'created_at' => now('Europe/Istanbul'),
            'updated_at' => now('Europe/Istanbul'),
          ]
        ]);
      }


      return response()->json(['message' => 'Etiketler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertGallery()
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $galleries = HaberGallery::on('mysql2')->get();

      if ($galleries->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak galeri verisi bulunamadı.'], 404);
      }

      $totalGalleries = $galleries->count();
      $currentGalleries = 0;

      foreach ($galleries as $item) {
        if ($item['type'] == 'photo-post') {
          $title = str_replace($character, $change, $item['title']);


          $title_slug = Str::slug($title, '-');
          $counter = 1;
          $originalSlug = $title_slug;
          while (TESlugs::where('key', $title_slug)->exists()) {
            $title_slug = $originalSlug . '-' . $counter;
            $counter++;
          }

          $source = null;
          $content = trim(html_entity_decode(str_replace($character, $change, $item['content'])));

          if (strpos($content, 'Kaynak:') !== false) {
            preg_match('/<span[^>]*>Kaynak:\s*<\/span>\s*<span[^>]*>(.*?)<\/span>/i', $content, $matches);
            if (isset($matches[1])) {
              $source = $matches[1];
              $content = str_replace($matches[0], '', $content);
            }
          }

          $lastConverterImageData = ConverterData::latest()->first();
          $imageData = null;

          if ($lastConverterImageData && $lastConverterImageData->image) {
            $imageData = $lastConverterImageData->image;
          }

          $image = null;
          $attachments = json_decode($item->attachments, true);

          if (is_array($attachments)) {
            foreach ($attachments as $attachment) {
              if ($attachment['type'] == 'image') {
                $image = $attachment['name'];
                break;
              }
            }
          }


          $publishedAtFormatted = Carbon::parse($item->published_at)->format('Y/m/d');


          $imagePath = $imageData ? $imageData . '/' . $publishedAtFormatted . '/' . basename($image) : null;


          $authorId = $item['journalists'] ?? 2;

          $author = TEUsers::find($authorId);
          $reporter = $lastConverterData->reporter;

          if ($author) {

            $reporter = $author->first_name . ' ' . $author->last_name;
          }

          $hitRecord = Hit::on('mysql2')->where('entry_id', $item['id'])->first();
          $hitCount = $hitRecord ? $hitRecord->hits : 0;
          TEHits::insert([

            'reference_type' => 'TE\Gallery\Models\Gallery',
            'reference_id' => $item['id'],
            'hit' =>  $hitCount,
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],
          ]);


          TEGalleries::insert([
            [
              'id' => $item['id'],
              'name' => $title,
              'description' => $item['description'],
              'order' => $item['sira'] ?? 1,
              'image' => $imagePath,
              'source' => $source,
              'user_id' => !empty($item['journalists']) ? $item['journalists'] : 2,
              'reporter' => $reporter,
              'status' => "published",
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEContents::insert([
            [
              'reference_type' => 'TE\Gallery\Models\Gallery',
              'reference_id' => $item['id'],
              'content' => trim(html_entity_decode(str_replace($character, $change, $item['content']))),
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);




          TESlugs::insert([
            [
              'key' => $title_slug,
              'reference_type' => "TE\Gallery\Models\Gallery",
              'reference_id' => $item['id'],
              'prefix' => 'plugins.gallery::slug.galleries',
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          $gallery_meta = [];
          if (is_array($attachments)) {
              foreach ($attachments as $attachment) {
                  if ($attachment['type'] === 'image') {
                      $individualImagePath = $imageData ? $imageData . '/' . $publishedAtFormatted . '/' . basename($attachment['name']) : null;

                      $gallery_meta[] = [
                          "img" => $individualImagePath,
                          "description" => $attachment['description'] ?? ''
                      ];
                  }
              }
          }



          if (count($gallery_meta) > 0) {
            TEGalleryMeta::insert([
              [
                'images' => json_encode($gallery_meta),
                'reference_type' => "TE\Gallery\Models\Gallery",
                'reference_id' => $item['id'],
                'created_at' => now(),
                'updated_at' => now()
              ]
            ]);
          }

          $currentGalleries++;
        }
      }

      return response()->json(['message' => 'Galeriler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertVideo()
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $videos = Video::on('mysql2')->get();

      if ($videos->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak video verisi bulunamadı.'], 404);
      }

      $totalVideos = $videos->count();
      $currentVideos = 0;

      foreach ($videos as $item) {
        if ($item['type'] == 'video-post') {
          $title = str_replace($character, $change, $item['title']);
          $title_slug = Str::slug($title, '-');
          $counter = 1;
          $originalSlug = $title_slug;

          while (TESlugs::where('key', $title_slug)->exists()) {
            $title_slug = $originalSlug . '-' . $counter;
            $counter++;
          }

          $content = trim(html_entity_decode(str_replace($character, $change, $item['content'])));

          $source = null;
          if (strpos($content, 'Kaynak:') !== false) {
            preg_match('/<span[^>]*>Kaynak:\s*<\/span>\s*<span[^>]*>(.*?)<\/span>/i', $content, $matches);
            if (isset($matches[1])) {
              $source = $matches[1];
              $content = str_replace($matches[0], '', $content);
            }
          }

          $lastConverterImageData = ConverterData::latest()->first();
          $imageData = $lastConverterImageData ? $lastConverterImageData->image : null;
          $embed = null;
          $image = null;
          $attachments = json_decode($item->attachments, true);

          if (is_array($attachments)) {
            foreach ($attachments as $attachment) {
              if ($attachment['type'] == 'image') {

                $image = $attachment['name'];
              }

              if ($attachment['type'] == 'embed') {

                $embed = $attachment['embed'];


                if (strpos($embed, 'video.daktilo.com') !== false) {
                  $embed = preg_replace('/https:\/\/video\.daktilo\.com\/sites\/\d+\//', $lastConverterData->video, $embed);
                }
              }
            }
          }
          Log::info('id:', ['id' => $item['id']]);
          Log::info('Embed Code:', ['embed' => $embed]);
          Log::info('Attachments:', ['attachments' => $attachments]);

          $publishedAtFormatted = Carbon::parse($item->published_at)->format('Y/m/d');
          $imagePath = $imageData ? $imageData . '/' . $publishedAtFormatted . '/' . basename($image) : null;

          $authorId = $item['journalists'] ?? 2;
          $author = TEUsers::find($authorId);
          $reporter = $lastConverterData->reporter;

          if ($author) {
            $reporter = $author->first_name . ' ' . $author->last_name;
          }

          $hitRecord = Hit::on('mysql2')->where('entry_id', $item['id'])->first();
          $hitCount = $hitRecord ? $hitRecord->hits : 0;
          TEHits::insert([

            'reference_type' => 'TE\Video\Models\Video',
            'reference_id' => $item['id'],
            'hit' =>  $hitCount,
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],
          ]);


          TEVideos::insert([
            [
              'id' => $item['id'],
              'name' => $title,
              'description' => $item['description'],
              'is_featured' => 0,
              'order' => 1,
              'headline' => 0,
              'story' => 0,
              'image' => $imagePath,
              'hide_headline' => 0,
              'media_id' => 0,
              'source' => $source,
              'user_id' => !empty($item['journalists']) ? $item['journalists'] : 2,
              'reporter' => $reporter,
              'embed' => $embed,
              'status' => 'published',
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEContents::insert([
            [
              'reference_type' => 'TE\Video\Models\Video',
              'reference_id' => $item['id'],
              'content' => $content,
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TESlugs::insert([
            [
              'key' => $title_slug,
              'reference_type' => "TE\Video\Models\Video",
              'reference_id' => $item['id'],
              'prefix' => 'plugins.video::slug.video',
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);
        }
      }

      return response()->json(['message' => 'Videolar başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertPost()
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();
      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $tarih = $lastConverterData->archive_datetime;

      $veriler = HaberHaberler::on('mysql2')
        ->when($lastConverterData->archive == 0, function ($query) {
          return $query;
        }, function ($query) use ($tarih) {
          return $query->where('published_at', '>=', $tarih);
        })
        ->when($lastConverterData->bik_category_id, function ($query) use ($lastConverterData) {
          return $query->where(function ($subQuery) use ($lastConverterData) {
            $subQuery->where('categories', '!=', $lastConverterData->bik_category_id)
              ->orWhereNull('categories');
          });
        })
        ->get();


      if ($veriler->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak veri bulunamadı.'], 404);
      }

      $last20Records = $veriler->take(-20); // Son 20 kaydı al
      $number = 20;
      foreach ($veriler as $item) {
        if ($item['type'] == 'post') {
          $title = str_replace($character, $change, $item['title']);
          $slug = Str::slug($title, '-');
          $counter = 1;
          $originalSlug = $slug;
          while (TESlugs::where('key', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
          }

          $source = null;
          $content = trim(html_entity_decode(str_replace($character, $change, $item['content'])));

          if (strpos($content, 'Kaynak:') !== false) {
            preg_match('/<span[^>]*>Kaynak:\s*<\/span>\s*<span[^>]*>(.*?)<\/span>/i', $content, $matches);
            if (isset($matches[1])) {
              $source = $matches[1];
              $content = str_replace($matches[0], '', $content);
            }
          }

          $lastConverterImageData = ConverterData::latest()->first();
          $imageData = null;

          if ($lastConverterImageData && $lastConverterImageData->image) {
            $imageData = $lastConverterImageData->image;
          }
          $embed = null;
          $image = null;
          $attachments = json_decode($item->attachments, true);

          if (is_array($attachments)) {
            foreach ($attachments as $attachment) {
              if ($attachment['type'] == 'image') {

                $image = $attachment['name'];
              }

              if ($attachment['type'] == 'embed') {

                $embed = $attachment['embed'];


                if (strpos($embed, 'video.daktilo.com') !== false) {
                  $embed = preg_replace('/https:\/\/video\.daktilo\.com\/sites\/\d+\//', $lastConverterData->video, $embed);
                }
              }
            }
          }

          $publishedAtFormatted = Carbon::parse($item->published_at)->format('Y/m/d');


          $imagePath = $imageData ? $imageData . '/' . $publishedAtFormatted . '/' . basename($image) : null;

          $authorId = $item['journalists'] ?? 2;

          $author = TEUsers::find($authorId);
          $reporter = $lastConverterData->reporter;

          if ($author) {

            $reporter = $author->first_name . ' ' . $author->last_name;
          }

          $hitRecord = Hit::on('mysql2')->where('entry_id', $item['id'])->first();
          $hitCount = $hitRecord ? $hitRecord->hits : 0;
          TEHits::insert([

            'reference_type' => 'TE\Blog\Models\Post',
            'reference_id' => $item['id'],
            'hit' =>  $hitCount,
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],
          ]);


          TESlugs::insert([
            [
              'key' => $slug,
              'reference_type' => 'TE\Blog\Models\Post',
              'reference_id' => $item['id'],
              'created_at' => $item['published_at'],
              'converted'  => 1,
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEContents::insert([
            [
              'reference_type' => 'TE\Blog\Models\Post',
              'reference_id' => $item['id'],
              'content' => trim(html_entity_decode(str_replace($character, $change, $item['content']))),
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEPosts::insert([
            [
              'id' => $item['id'],
              'name' => $title,
              'author_type' => 'TE\Users\Models\User',
              'author_id' => !empty($item['journalists']) ? $item['journalists'] : 2,
              'status' => $item['status'],
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);


          $positionValue = $last20Records->contains($item) ? '["headline"]' : '[]';

          TEPostProperties::insert([
            [
              'post_id' => $item['id'],
              'image' => $imagePath,
              'description' => str_replace($character, $change, $item['description']),
              'embed' => $embed,
              'position' => $positionValue,
              'source' => $source,
              'reporter' => $reporter,
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);






          if ($last20Records->contains($item)) {
            TEHeadlines::insert([
              [
                'reference_type' => 'TE\Blog\Models\Post',
                'reference_id' => $item['id'],
                'order' => $number,
                'name' => $title,
                'description' => str_replace($character, $change, $item['description']),
                'url' => '/' . $slug,
                'image' => $imagePath,
                'properties' => null,
                'location' => 'headline',
                'pinned' => 0,
                'hide_headline' => 0,
                'status' => 'published',
                'created_at' => $item['published_at'],
                'updated_at' => $item['updated_at'],
              ]
            ]);

            if (!empty($item['categories'])) {
              $categoryIds = is_array($item['categories']) ? $item['categories'] : explode(',', $item['categories']);

              foreach ($categoryIds as $categoryId) {
                TECategorieables::on('mysql3')->insert([
                  [
                    'category_id' => trim($categoryId),
                    'categorieable_type' => 'TE\Blog\Models\Headlines',
                    'categorieable_id' => $number,
                    'created_at' => now(),
                    'updated_at' => now(),
                  ]
                ]);
              }
            }


            $number--;
          }
        }
      }

      return response()->json(['message' => 'Haberler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }


  public function insertNewsPost()
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();
      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $tarih = $lastConverterData->archive_datetime;

      $bik_category_id_data = ConverterData::latest('bik_category_id')->first();

      Log::info('id:', ['id' =>  $bik_category_id_data]);
      if ($bik_category_id_data && $bik_category_id_data->bik_category_id == 0) {
        return response()->json(['error' => 'Resmi İlan Sitesi Değil.'], 400);
      }


      $veriler = HaberHaberler::on('mysql2')
        ->when($lastConverterData->bik_category_id, function ($query) use ($lastConverterData) {
          return $query->where('categories', '=', $lastConverterData->bik_category_id);
        })
        ->get();

      if ($veriler->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak veri bulunamadı.'], 404);
      }

      $totalRecords = $veriler->count();
      $currentRecord = 0;

      foreach ($veriler as $item) {
        if ($item['type'] == 'post') {
          $title = str_replace($character, $change, $item['title']);
          $slug = Str::slug($title, '-');
          $counter = 1;
          $originalSlug = $slug;
          while (TESlugs::where('key', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
          }

          $source = null;
          $content = trim(html_entity_decode(str_replace($character, $change, $item['content'])));

          if (strpos($content, 'Kaynak:') !== false) {
            preg_match('/<span[^>]*>Kaynak:\s*<\/span>\s*<span[^>]*>(.*?)<\/span>/i', $content, $matches);
            if (isset($matches[1])) {
              $source = $matches[1];
              $content = str_replace($matches[0], '', $content);
            }
          }

          $lastConverterImageData = ConverterData::latest()->first();
          $imageData = null;

          if ($lastConverterImageData && $lastConverterImageData->image) {
            $imageData = $lastConverterImageData->image;
          }
          $embed = null;
          $image = null;
          $attachments = json_decode($item->attachments, true);

          if (is_array($attachments)) {
            foreach ($attachments as $attachment) {
              if ($attachment['type'] == 'image') {

                $image = $attachment['name'];
              }

              if ($attachment['type'] == 'embed') {

                $embed = $attachment['embed'];


                if (strpos($embed, 'video.daktilo.com') !== false) {
                  $embed = preg_replace('/https:\/\/video\.daktilo\.com\/sites\/\d+\//', $lastConverterData->video, $embed);
                }
              }
            }
          }

          $publishedAtFormatted = Carbon::parse($item->published_at)->format('Y/m/d');


          $imagePath = $imageData ? $imageData . '/' . $publishedAtFormatted . '/' . basename($image) : null;

          $authorId = $item['journalists'] ?? 2;

          $author = TEUsers::find($authorId);
          $reporter = $lastConverterData->reporter;

          if ($author) {

            $reporter = $author->first_name . ' ' . $author->last_name;
          }

          $hitRecord = Hit::on('mysql2')->where('entry_id', $item['id'])->first();
          $hitCount = $hitRecord ? $hitRecord->hits : 0;
          TEHits::insert([

            'reference_type' => 'TE\Blog\Models\Post',
            'reference_id' => $item['id'],
            'hit' =>  $hitCount,
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],
          ]);



          TESlugs::insert([
            [
              'key' => $slug,
              'reference_type' => 'TE\Blog\Models\Post',
              'reference_id' => $item['id'],
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEContents::insert([
            [
              'reference_type' => 'TE\Blog\Models\Post',
              'reference_id' => $item['id'],
              'content' => trim(html_entity_decode(str_replace($character, $change, $item['content']))),
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEPosts::insert([
            [
              'id' => $item['id'],
              'name' => $title,
              'author_type' => 'TE\Users\Models\User',
              'author_id' => !empty($item['journalists']) ? $item['journalists'] : 2,
              'status' => $item['status'],
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEPostProperties::insert([
            [
              'post_id' => $item['id'],
              'image' => $imagePath,
              'description' => str_replace($character, $change, $item['description']),
              'embed' => $embed,
              'position' => '[]',
              'source' => $source,
              'reporter' => $reporter,
              'bik_id' => $item['ilan_no'],
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);
        }
      }

      return response()->json(['message' => 'Resmi İlanlar başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertReportage()
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $reportages = Reportage::on('mysql2')
        ->where('type', 'reportage')
        ->get();


      if ($reportages->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak röportaj verisi bulunamadı.'], 404);
      }

      $totalReportages = $reportages->count();
      $currentReportages = 0;

      foreach ($reportages as $item) {
        if ($item['type'] == 'reportage') {
          $title = str_replace($character, $change, $item['title']);
          $title_slug = Str::slug($title, '-');
          $counter = 1;
          $originalSlug = $title_slug;

          while (TESlugs::where('key', $title_slug)->exists()) {
            $title_slug = $originalSlug . '-' . $counter;
            $counter++;
          }

          $content = trim(html_entity_decode(str_replace($character, $change, $item['content'])));

          $source = null;
          if (strpos($content, 'Kaynak:') !== false) {
            preg_match('/<span[^>]*>Kaynak:\s*<\/span>\s*<span[^>]*>(.*?)<\/span>/i', $content, $matches);
            if (isset($matches[1])) {
              $source = $matches[1];
              $content = str_replace($matches[0], '', $content);
            }
          }

          $lastConverterImageData = ConverterData::latest()->first();
          $imageData = $lastConverterImageData ? $lastConverterImageData->image : null;
          $embed = null;
          $image = null;
          $attachments = json_decode($item->attachments, true);

          if (is_array($attachments)) {
            foreach ($attachments as $attachment) {
              if ($attachment['type'] == 'image') {

                $image = $attachment['name'];
              }

              if ($attachment['type'] == 'embed') {

                $embed = $attachment['embed'];


                if (strpos($embed, 'video.daktilo.com') !== false) {
                  $embed = preg_replace('/https:\/\/video\.daktilo\.com\/sites\/\d+\//', $lastConverterData->video, $embed);
                }
              }
            }
          }


          $publishedAtFormatted = Carbon::parse($item->published_at)->format('Y/m/d');
          $imagePath = $imageData ? $imageData . '/' . $publishedAtFormatted . '/' . basename($image) : null;

          $authorId = $item['journalists'] ?? 2;
          $author = TEUsers::find($authorId);
          $reporter = $lastConverterData->reporterReportage;

          if ($author) {
            $reporter = $author->first_name . ' ' . $author->last_name;
          }

          $hitRecord = Hit::on('mysql2')->where('entry_id', $item['id'])->first();
          $hitCount = $hitRecord ? $hitRecord->hits : 0;
          TEHits::insert([

            'reference_type' => 'TE\Interview\Models\Interview',
            'reference_id' => $item['id'],
            'hit' =>  $hitCount,
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],
          ]);

          TESlugs::insert([
            [
              'key' => $title_slug,
              'reference_type' => 'TE\Interview\Models\Interview',
              'reference_id' => $item['id'],
              'created_at' => $item['published_at'],
              'prefix' => 'plugins.interview::slug.interview',
              'converted' => 1,
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEContents::insert([
            [
              'reference_type' => 'TE\Interview\Models\Interview',
              'reference_id' => $item['id'],
              'content' => $content,
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);

          TEReportage::insert([
            [
              'id' => $item['id'],
              'name' => $title,
              'description' => str_replace($character, $change, $item['description']),
              'reporter' => $reporter,
              'with' => $reporter,
              'image' => $imagePath,
              'status' => 'published',
              'user_id' => $authorId,
              'created_at' => $item['published_at'],
              'updated_at' => $item['updated_at'],
            ]
          ]);



          $currentReportages++;
        }
      }

      return response()->json(['message' => 'Röportajlar başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertDecease()
  {
      try {
          $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
          $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

          $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();
          if (!$lastConverterData) {
              return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
          }

          if ($lastConverterData->old_db_name) {
              config(['database.connections.mysql2.database' => $lastConverterData->old_db_name]);
          }

          if ($lastConverterData->new_db_name) {
              config(['database.connections.mysql3.database' => $lastConverterData->new_db_name]);
          }

          DB::purge('mysql2');
          DB::purge('mysql3');

          $deceases = Reportage::on('mysql2')->where('type', 'vefat')->get();
          if ($deceases->isEmpty()) {
              return response()->json(['error' => 'Aktarılacak vefat verisi bulunamadı.'], 404);
          }

          $maxId = TECategory::max('id') ?? 0;
          $newCategoryId = $maxId + 1;

          TECategory::on('mysql3')->insert([
              [
                  'id' => $newCategoryId,
                  'name' => 'Vefat Haberleri',
                  'image' => '',
                  'reference' => 'TE\Blog\Models\Post',
                  'order' => 1,
                  'author_id' => 1,
                  'count' => 1,
                  'author_type' => '',
                  'status' => 1,
                  'created_at' => now(),
                  'updated_at' => now(),
              ]
          ]);

          foreach ($deceases as $item) {
              $title = str_replace($character, $change, $item['title']);
              $slug = Str::slug($title, '-');
              $originalSlug = $slug;
              $counter = 1;

              while (TESlugs::where('key', $slug)->exists()) {
                  $slug = $originalSlug . '-' . $counter++;
              }

              $content = trim(html_entity_decode(str_replace($character, $change, $item['content'])));
              $source = null;

              if (strpos($content, 'Kaynak:') !== false) {
                  preg_match('/<span[^>]*>Kaynak:\s*<\/span>\s*<span[^>]*>(.*?)<\/span>/i', $content, $matches);
                  if (isset($matches[1])) {
                      $source = $matches[1];
                      $content = str_replace($matches[0], '', $content);
                  }
              }

              $lastConverterImageData = ConverterData::latest()->first();
              $imageData = $lastConverterImageData->image ?? null;

              $embed = null;
              $image = null;
              $attachments = json_decode($item->attachments, true);

              if (is_array($attachments)) {
                  foreach ($attachments as $attachment) {
                      if ($attachment['type'] === 'image') {
                          $image = $attachment['name'];
                      }
                      if ($attachment['type'] === 'embed') {
                          $embed = $attachment['embed'];
                          if (strpos($embed, 'video.daktilo.com') !== false) {
                              $embed = preg_replace('/https:\/\/video\.daktilo\.com\/sites\/\d+\//', $lastConverterData->video, $embed);
                          }
                      }
                  }
              }

              $publishedAtFormatted = Carbon::parse($item->published_at)->format('Y/m/d');
              $imagePath = $imageData ? $imageData . '/' . $publishedAtFormatted . '/' . basename($image) : null;

              $authorId = $item['journalists'] ?? 2;
              $author = TEUsers::find($authorId);
              $reporter = $author ? $author->first_name . ' ' . $author->last_name : $lastConverterData->reporter;

              $hitCount = Hit::on('mysql2')->where('entry_id', $item['id'])->value('hits') ?? 0;

              TEHits::insert([
                  'reference_type' => 'TE\Blog\Models\Post',
                  'reference_id' => $item['id'],
                  'hit' => $hitCount,
                  'created_at' => $item['published_at'],
                  'updated_at' => $item['updated_at'],
              ]);

              TESlugs::insert([
                  'key' => $slug,
                  'reference_type' => 'TE\Blog\Models\Post',
                  'reference_id' => $item['id'],
                  'converted' => 1,
                  'created_at' => $item['published_at'],
                  'updated_at' => $item['updated_at'],
              ]);

              TEContents::insert([
                  'reference_type' => 'TE\Blog\Models\Post',
                  'reference_id' => $item['id'],
                  'content' => $content,
                  'created_at' => $item['published_at'],
                  'updated_at' => $item['updated_at'],
              ]);

              TEPosts::insert([
                  'id' => $item['id'],
                  'name' => $title,
                  'author_type' => 'TE\Users\Models\User',
                  'author_id' => $authorId,
                  'status' => $item['status'],
                  'created_at' => $item['published_at'],
                  'updated_at' => $item['updated_at'],
              ]);

              TEPostProperties::insert([
                  'post_id' => $item['id'],
                  'image' => $imagePath,
                  'description' => str_replace($character, $change, $item['description']),
                  'embed' => $embed,
                  'position' => '[]',
                  'source' => $source,
                  'reporter' => $reporter,
                  'created_at' => $item['published_at'],
                  'updated_at' => $item['updated_at'],
              ]);



                TECategorieables::on('mysql3')->insert([
                    'category_id' => $newCategoryId,
                    'categorieable_type' => 'TE\Blog\Models\Post',
                    'categorieable_id' => $item['id'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
          }

          return response()->json([
              'message' => 'Vefatlar başarıyla aktarıldı!',
          ]);

      } catch (Exception $e) {
          return response()->json([
              'error' => $e->getMessage(),
              'trace' => $e->getTraceAsString()
          ], 500);
      }
  }

  public function insertComments()
  {
    try {
        $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
        $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

        $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

        if (!$lastConverterData) {
            return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
        }

        if ($lastConverterData->old_db_name) {
            $oldDbName = $lastConverterData->old_db_name;
            config(['database.connections.mysql2.database' => $oldDbName]);
        }

        if ($lastConverterData->new_db_name) {
            $newDbName = $lastConverterData->new_db_name;
            config(['database.connections.mysql3.database' => $newDbName]);
        }

        DB::purge('mysql2');
        DB::purge('mysql3');

        $haberYorumlar = HaberHaberler::on('mysql2')->select('id', 'type', 'comments')->get();

        foreach ($haberYorumlar as $item) {
            switch ($item->type) {
                case 'post':
                    $referenceType = 'TE\Blog\Models\Post';
                    break;
                case 'article':
                    $referenceType = 'TE\Authors\Models\Article';
                    break;
                case 'photo-post':
                    $referenceType = 'TE\Gallery\Models\Gallery';
                    break;
                case 'video-post':
                    $referenceType = 'TE\Video\Models\Video';
                    break;
                case 'vefat':
                      $referenceType = 'TE\Blog\Models\Post';
                      break;
                default:
                    continue;
            }

            $referenceId = $item->id;
            $comments = json_decode($item->comments, true);

            if (!is_array($comments)) {
                continue;
            }

            foreach ($comments as $comment) {
                $status = isset($comment['status']) && $comment['status'] === 'approved' ? 1 : 0;

                TEComments::insert([
                    [
                        'name' => trim(html_entity_decode(str_replace($character, $change, $comment['anonym_name']))) ?? 'Anonim',
                        'body' =>trim(html_entity_decode(str_replace($character, $change, $comment['body']))),
                        'reference_type' => $referenceType,
                        'reference_id' => $referenceId,
                        'ip' => $comment['ip_address'] ?? null,
                        'status' =>  $status,
                        'created_at' => $comment['created_at'] ?? now(),
                        'updated_at' => $comment['created_at'] ?? now(),
                    ]
                ]);
            }
        }

        return response()->json(['message' => 'Yorumlar başarıyla aktarıldı!']);
    } catch (Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ], 500);
    }
  }


  public function insertPostTags()
  {
    try {
      $theme = 'Daktilo';
      $lastConverterData = ConverterData::where('theme', $theme)->latest()->first();

      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->old_db_name) {
        $oldDbName = $lastConverterData->old_db_name;
        config(['database.connections.mysql2.database' => $oldDbName]);
      }

      if ($lastConverterData->new_db_name) {
        $newDbName = $lastConverterData->new_db_name;
        config(['database.connections.mysql3.database' => $newDbName]);
      }

      DB::purge('mysql2');
      DB::purge('mysql3');

      $haberEtiketler = HaberHaberler::on('mysql2')->get();

      if ($haberEtiketler->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak etiket verisi bulunamadı.'], 404);
      }



      foreach ($haberEtiketler as $etiket) {
        $tags = explode(',', $etiket->tags);

        foreach ($tags as $tag) {
          $tag = trim($tag);

          if (!empty($tag) && is_numeric($tag)) {
            if ($etiket['type'] == 'post') {
              $existingTagCount = TEPostTag::where('post_id', $etiket->id)->count();

              if ($existingTagCount < 3) {
                TEPostTag::insert([
                  'tag_id' => $tag,
                  'post_id' => $etiket->id,
                  'created_at' => now('Europe/Istanbul'),
                  'updated_at' => now('Europe/Istanbul'),
                ]);
              }
            }
          }
        }
      }

      return response()->json(['message' => 'Etiketler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function daktiloSettings()
  {

    return view('Daktilo.daktilo-settings');
  }

  public function daktiloSettingsCreate(Request $request)
  {
    $lastConverterData = ConverterData::where('theme', 'Daktilo')->latest()->first();

    if (!$lastConverterData) {
      return response()->json(['error' => 'No data found in ConverterData table.'], 404);
    }

    if ($lastConverterData->new_db_name) {
      $newDbName = $lastConverterData->new_db_name;
      config(['database.connections.mysql3.database' => $newDbName]);
    }

    DB::purge('mysql3');


    $settings = [
      'sitename' => $request->input('sitename'),
      'siteurl' => $request->input('siteurl'),
      'google_analytics_ga_id' => $request->input('google_analytics_ga_id'),
      'theme-flow-enable_amp' => $request->input('theme-flow-enable_amp'),
      'theme-flow-enable_amp_after_title' => $request->input('theme-flow-enable_amp_after_title'),
      'theme-flow-seo_title' => $request->input('theme-flow-seo_title'),
      'theme-flow-seo_description' => $request->input('theme-flow-seo_description'),
      'theme-flow-seo_h1_title' => $request->input('theme-flow-seo_h1_title'),
      'theme-flow-footer_text' => $request->input('theme-flow-footer_text'),
      'theme-flow-show_hit' => $request->input('theme-flow-show_hit'),
      'theme-flow-enable_infinite' => $request->input('theme-flow-enable_infinite'),
      'bik_js' => $request->input('bik_js')
    ];


    foreach ($settings as $key => $value) {
      $setting = TESettings::on('mysql3')->where('key', $key)->first();
      if ($setting) {
        $setting->value = $value;
        $setting->save();
      } else {
        TESettings::on('mysql3')->create([
          'key' => $key,
          'value' => $value,
        ]);
      }
    }

    return redirect()->route('home')->with('success', 'Settings have been updated successfully.');
  }
}
