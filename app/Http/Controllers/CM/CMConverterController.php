<?php

namespace App\Http\Controllers\CM;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ConverterData;
use App\Models\Progress;
use App\Models\TEBilisim\TEArchive;
use App\Models\TEBilisim\TEReportage;
use App\Models\TEBilisim\TEAuthors;
use App\Models\TEBilisim\TESlugs;
use App\Models\TEBilisim\TEUsers;
use App\Models\TEBilisim\TEComments;
use App\Models\TEBilisim\TECommentsLikedIP;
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
use App\Models\TEBilisim\TEDecease;
use App\Models\TEBilisim\TESettings;
use App\Models\CM\HaberHaberler;
use App\Models\CM\HaberKategori;
use App\Models\CM\HaberGaleriKategori;
use App\Models\CM\HaberVideoKategori;
use App\Models\CM\HaberVideo;
use App\Models\CM\Makale;
use App\Models\CM\Hit;
use App\Models\CM\Property;
use App\Models\CM\HaberYazarlar;
use App\Models\CM\Source;
use App\Models\CM\Kullanicilar;
use App\Models\CM\HaberYorumlar;
use App\Models\CM\MakaleYorumlar;
use App\Models\Daktilo\Video;
use App\Models\CM\HaberTags;
use App\Models\CM\HaberTags2;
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

class CMConverterController extends Controller
{
  public function insertUsers(Request $request)
  {
    try {

      $usersId = $request->input('users_id', 0);

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();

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

      $users = Kullanicilar::on('mysql2')
        ->where('id', '>', $usersId)
        ->get();

      if ($users->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak kullanıcı verisi bulunamadı.'], 404);
      }

      $totalUsers = $users->count();
      $currentUser = 0;

      foreach ($users as $user) {
        $nameParts = explode(' ', $user->name_surname);

        if (count($nameParts) == 2) {
          $firstName = $nameParts[0];
          $lastName = $nameParts[1];
        } elseif (count($nameParts) == 3) {
          $firstName = $nameParts[0];
          $lastName = $nameParts[1] . ' ' . $nameParts[2];
        } else {
          $firstName = $nameParts[0];
          $lastName = implode(' ', array_slice($nameParts, 1));
        }

        TEUsers::insert([
          'id' => $user->id . '0',
          'email' => $user->email,
          'password' => '$2y$10$6mnaNd5rS1PwooCPmukr7e345DOzP8vh/Gtio5M.bDX1DqudXAIDS',
          'created_at' => now('Europe/istanbul'),
          'updated_at' => now('Europe/istanbul'),
          'permissions' => '{"xpanel.backups.index":true,"xpanel.backups.create":true,"xpanel.backups.restore":true,"xpanel.backups.destroy":true,"xpanel.plugins.index":true,"xpanel.plugins.edit":true,"xpanel.plugins.remove":true,"te.system":true,"te.appearance":true,"xpanel.category.index":true,"xpanel.categories.create":true,"xpanel.categories.edit":true,"xpanel.categories.destroy":true,"xpanel.contacts.index":true,"xpanel.contacts.edit":true,"xpanel.contacts.destroy":true,"xpanel.logs.index":true,"xpanel.logs.destroy":true,"media.index":true,"files.list":true,"files.create":true,"files.edit":true,"files.trash":true,"files.delete":true,"folders.list":true,"folders.create":true,"folders.edit":true,"folders.trash":true,"folders.delete":true,"xpanel.member.index":true,"xpanel.member.create":true,"xpanel.member.edit":true,"xpanel.member.destroy":true,"xpanel.menus.index":true,"xpanel.menus.create":true,"xpanel.menus.edit":true,"xpanel.menus.destroy":true,"xpanel.mobileapp.index":true,"xpanel.mobileapp.create":true,"xpanel.mobileapp.edit":true,"xpanel.mobileapp.destroy":true,"xpanel.newsletter.index":true,"xpanel.newsletter.edit":true,"xpanel.newsletter.destroy":true,"xpanel.pages.index":true,"xpanel.pages.create":true,"xpanel.pages.edit":true,"xpanel.pages.destroy":true,"xpanel.redirection.index":true,"xpanel.redirection.create":true,"xpanel.redirection.edit":true,"xpanel.redirection.destroy":true,"xpanel.settings.index":true,"xpanel.theme.index":true,"xpanel.theme.activate":true,"xpanel.theme.remove":true,"xpanel.theme.options":true,"xpanel.theme.custom-css":true,"xpanel.users.index":true,"xpanel.users.create":true,"xpanel.users.edit":true,"xpanel.users.destroy":true,"xpanel.roles.index":true,"xpanel.roles.create":true,"xpanel.roles.edit":true,"xpanel.roles.destroy":true,"xpanel.widgets.index":true,"xpanel.activity-log.index":true,"xpanel.activity-log.destroy":true,"xpanel.advert.index":true,"xpanel.advert.create":true,"xpanel.advert.edit":true,"xpanel.advert.destroy":true,"xpanel.agencies.index":true,"xpanel.agencies.create":true,"xpanel.agencies.edit":true,"xpanel.agencies.destroy":true,"plugins.analytics.general":true,"plugins.authors":true,"xpanel.authors.index":true,"xpanel.authors.create":true,"xpanel.authors.edit":true,"xpanel.authors.destroy":true,"xpanel.articles.index":true,"xpanel.articles.create":true,"xpanel.articles.edit":true,"xpanel.articles.destroy":true,"xpanel.biography.index":true,"xpanel.biography.create":true,"xpanel.biography.edit":true,"xpanel.biography.destroy":true,"plugins.blog":true,"xpanel.posts.index":true,"xpanel.posts.create":true,"xpanel.posts.edit":true,"xpanel.posts.destroy":true,"xpanel.categories.index":true,"xpanel.tags.index":true,"xpanel.tags.create":true,"xpanel.tags.edit":true,"xpanel.tags.destroy":true,"xpanel.headlines.index":true,"xpanel.headlines.edit":true,"xpanel.headlines.destroy":true,"xpanel.business.index":true,"xpanel.business.create":true,"xpanel.business.edit":true,"xpanel.business.destroy":true,"xpanel.classified.index":true,"xpanel.classified.create":true,"xpanel.classified.edit":true,"xpanel.classified.destroy":true,"xpanel.comments.index":true,"xpanel.comments.create":true,"xpanel.comments.edit":true,"xpanel.comments.destroy":true,"xpanel.converter.index":true,"xpanel.converter.create":true,"xpanel.converter.edit":true,"xpanel.converter.destroy":true,"xpanel.decease.index":true,"xpanel.decease.create":true,"xpanel.decease.edit":true,"xpanel.decease.destroy":true,"xpanel.galleries.index":true,"xpanel.galleries.create":true,"xpanel.galleries.edit":true,"xpanel.galleries.destroy":true,"xpanel.interview.index":true,"xpanel.interview.create":true,"xpanel.interview.edit":true,"xpanel.interview.destroy":true,"xpanel.languages.index":true,"xpanel.languages.create":true,"xpanel.languages.edit":true,"xpanel.languages.destroy":true,"xpanel.magazine.index":true,"xpanel.magazine.create":true,"xpanel.magazine.edit":true,"xpanel.magazine.destroy":true,"xpanel.onesignal.index":true,"xpanel.onesignal.create":true,"xpanel.onesignal.edit":true,"xpanel.onesignal.destroy":true,"xpanel.polls.index":true,"xpanel.polls.create":true,"xpanel.polls.edit":true,"xpanel.polls.destroy":true,"xpanel.request-log.index":true,"xpanel.request-log.destroy":true,"xpanel.social-login.settings":true,"xpanel.suggest-news.index":true,"xpanel.translations.index":true,"xpanel.translations.create":true,"xpanel.translations.edit":true,"xpanel.translations.destroy":true,"xpanel.program.index":true,"xpanel.program.create":true,"xpanel.program.edit":true,"xpanel.program.destroy":true,"xpanel.schedule.index":true,"xpanel.schedule.create":true,"xpanel.schedule.edit":true,"xpanel.schedule.destroy":true,"xpanel.videos.index":true,"xpanel.videos.create":true,"xpanel.videos.edit":true,"xpanel.videos.destroy":true,"superuser":false,"manage_supers":false}',
          'first_name' => $firstName,
          'last_name' => $lastName,
        ]);
      }

      return response()->json(['message' => 'Kullanıcılar başarıyla aktarıldı!']);
    } catch (Exception $e) {
      Log::error('Error while inserting users: ' . $e->getMessage(), [
        'exception' => $e,
        'trace' => $e->getTraceAsString()
      ]);

      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertArchive(Request $request)
  {
    try {
      $character = ["&#39;", "&#039;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;", "&#8217;", '&amp;uuml;', '&amp;acute;', '&amp;ccedil;', '&amp;ouml;'];
      $change = ["'", "'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'", "'", "ü", "'", 'ç', 'ö', "", ""];

      $archiveId = $request->input('archive_id', 0);

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();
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
        ->where('publish_date', '<=', $tarih)
        ->when($lastConverterData->bik_category_id, function ($query) use ($lastConverterData) {
          return $query->where(function ($subQuery) use ($lastConverterData) {
            $subQuery->where('category_id', '!=', $lastConverterData->bik_category_id)
              ->orWhereNull('category_id');
          });
        })
        ->where('post_type', '!=', 3)
        ->where('id', '>', $archiveId)
        ->get();

      if ($veriler->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak veri bulunamadı.'], 404);
      }

      $totalRecords = $veriler->count();
      $currentRecord = 0;

      foreach ($veriler as $item) {

        $title = str_replace($character, $change, $item['title']);
        $slug = Str::slug($title, '-');
        $counter = 1;
        $originalSlug = $slug;
        while (TESlugs::where('key', $slug)->exists()) {
          $slug = $originalSlug . '-' . $counter;
          $counter++;
        }

        $content = html_entity_decode(str_replace($character, $change, $item['content']));

        $content = preg_replace('/<meta\s+charset=["\']?UTF-8["\']?\s*\/?>/i', '', $content);

        $content = preg_replace_callback('/<([a-z]+)([^>]*)(>)/i', function ($matches) {

          if ($matches[1] == 'a') {
            return $matches[0];
          }

          return '<' . $matches[1] . $matches[3];
        }, $content);

        $converterData = ConverterData::where('theme', 'CM')->latest()->first();
        $image =  $converterData->image;
        $imagePath = $image . '/' . $item['image'] . '.jpg';

        $sources = Source::on('mysql2')->where('id', $item['news_source'])->first();
        $source = $sources && !empty($sources->title) ? $sources->title : null;

        $embed_code = Property::on('mysql2')
          ->where('news_id', $item['id'])
          ->where('name', 'embed_code')
          ->first();


        $embed = ($embed_code && !empty($embed_code->value)) ? $embed_code->value : null;
        $videoDomain = $converterData->video;
        if ($embed && preg_match('/<source\s+src="https?:\/\/[^"]+"/', $embed)) {
          $embed = preg_replace_callback('/(src="https?:\/\/)([^\/]+)(\/.*?")/', function ($matches) use ($videoDomain) {

            $newPath = parse_url($videoDomain, PHP_URL_PATH);

            $newPath = rtrim($newPath, '/') ?: '';

            return $matches[1] . parse_url($videoDomain, PHP_URL_HOST) . $newPath . $matches[3];
          }, $embed);
        }

        $authorId = $item['insert_user_id'] . '0';

        $author = TEUsers::find($authorId);
        $reporter = $lastConverterData->reporter;

        if ($author) {

          $reporter = $author->first_name . ' ' . $author->last_name;
        }

        TEArchive::insert([
          'id' => $item['id'],
          'name' => $title,
          'description' => str_replace($character, $change, $item['short_content']),
          'content' => $content,
          'image' => $imagePath,
          'embed' => $embed,
          'slug' => $slug,
          'hit' => $item['read_count'],
          'author_id' => $item['insert_user_id'] . '0',
          'converted' => 1,
          'author_type' => 'TE\Users\Models\User',
          'status' => $item['status'] == 1 ? 'published' : 'draft',
          'source' => $source ?: null,
          'reporter' => $source ? null : $reporter,
          'created_at' => $item['publish_date'],
          'updated_at' => $item['publish_update'],
        ]);

        TECategorieables::insert([
          [
            'category_id' =>  $item['category_id'],
            'categorieable_type' => 'TE\Blog\Models\Post',
            'categorieable_id' => $item['id'],
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);
      }

      return response()->json(['message' => 'Arşiv tablosu başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertPosts(Request $request)
  {
    try {
      $character = ["&#39;", "&#039;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;", "&#8217;", '&amp;uuml;', '&amp;acute;', '&amp;ccedil;', '&amp;ouml;'];
      $change = ["'", "'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'", "'", "ü", "'", 'ç', 'ö', "", ""];

      $postsId = $request->input('posts_id', 0);

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();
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
          return $query->where('publish_date', '>=', $tarih);
        })
        ->when($lastConverterData->bik_category_id, function ($query) use ($lastConverterData) {
          return $query->where(function ($subQuery) use ($lastConverterData) {
            $subQuery->where('category_id', '!=', $lastConverterData->bik_category_id)
              ->orWhereNull('category_id');
          });
        })
        ->where('post_type', '!=', 3)
        ->where('id', '>', $postsId)
        ->get();


      if ($veriler->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak veri bulunamadı.'], 404);
      }

      $totalRecords = $veriler->count();
      $currentRecord = 0;
      $last20Records = $veriler->take(-20);
      $number = 20;
      foreach ($veriler as $item) {

        $title = str_replace($character, $change, $item['title']);
        $slug = Str::slug($title, '-');
        $counter = 1;
        $originalSlug = $slug;
        while (TESlugs::where('key', $slug)->exists()) {
          $slug = $originalSlug . '-' . $counter;
          $counter++;
        }

        $content = html_entity_decode(str_replace($character, $change, $item['content']));

        $content = preg_replace('/<meta\s+charset=["\']?UTF-8["\']?\s*\/?>/i', '', $content);

        $content = preg_replace_callback('/<([a-z]+)([^>]*)(>)/i', function ($matches) {

          if ($matches[1] == 'a') {
            return $matches[0];
          }

          return '<' . $matches[1] . $matches[3];
        }, $content);

        $converterData = ConverterData::where('theme', 'CM')->latest()->first();
        $image =  $converterData->image;
        $imagePath = $image . '/' . $item['image'] . '.jpg';

        $sources = Source::on('mysql2')->where('id', $item['news_source'])->first();
        $source = $sources && !empty($sources->title) ? $sources->title : null;

        if ($source == null) {
          $source2 = Property::on('mysql2')
            ->where('news_id', $item['id'])
            ->where('name', 'news_source_title')
            ->first();

          $source = $source2 ? $source2->value : null;
        }

        $embed_code = Property::on('mysql2')
          ->where('news_id', $item['id'])
          ->where('name', 'embed_code')
          ->first();


        $embed = ($embed_code && !empty($embed_code->value)) ? $embed_code->value : null;
        $videoDomain = $converterData->video;
        if ($embed && preg_match('/<source\s+src="https?:\/\/[^"]+"/', $embed)) {
          $embed = preg_replace_callback('/(src="https?:\/\/)([^\/]+)(\/.*?")/', function ($matches) use ($videoDomain) {

            $newPath = parse_url($videoDomain, PHP_URL_PATH);

            $newPath = rtrim($newPath, '/') ?: '';

            return $matches[1] . parse_url($videoDomain, PHP_URL_HOST) . $newPath . $matches[3];
          }, $embed);
        }

        $authorId = $item['insert_user_id'] . '0';

        $author = TEUsers::find($authorId);
        $reporter = $lastConverterData->reporter;

        if ($author) {

          $reporter = $author->first_name . ' ' . $author->last_name;
        }

        TEHits::insert([

          'reference_type' => 'TE\Blog\Models\Post',
          'reference_id' => $item['id'],
          'hit' =>  $item['read_count'],
          'created_at' => $item['publish_date'],
          'updated_at' => $item['publish_update'],
        ]);


        TESlugs::insert([
          [
            'key' => $slug,
            'reference_type' => 'TE\Blog\Models\Post',
            'reference_id' => $item['id'],
            'converted' => 1,
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);

        TECategorieables::insert([
          [
            'category_id' =>  $item['category_id'],
            'categorieable_type' => 'TE\Blog\Models\Post',
            'categorieable_id' => $item['id'],
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);

        TEContents::insert([
          [
            'reference_type' => 'TE\Blog\Models\Post',
            'reference_id' => $item['id'],
            'content' => $content,
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);

        TEPosts::insert([
          [
            'id' => $item['id'],
            'name' => $title,
            'author_type' => 'TE\Users\Models\User',
            'author_id' => $item['insert_user_id'] . '0',
            'status'  => $item['status'] == 1 ? 'published' : 'draft',
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);



        $positionValue = $last20Records->contains($item) ? '["headline"]' : '[]';

        TEPostProperties::insert([
          [
            'post_id' => $item['id'],
            'image' => $imagePath,
            'description' => str_replace($character, $change, $item['short_content']),
            'embed' => $embed,
            'position' => $positionValue,
            'source' => $source ?: null,
            'reporter' => $source ? null : $reporter,
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);






        if ($last20Records->contains($item)) {
          TEHeadlines::insert([
            [
              'reference_type' => 'TE\Blog\Models\Post',
              'reference_id' => $item['id'],
              'order' => $number,
              'name' => $title,
              'description' => str_replace($character, $change, $item['short_content']),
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

          TECategorieables::insert([
            [
              'category_id' => $item['category_id'],
              'categorieable_type' => 'TE\Blog\Models\Headlines',
              'categorieable_id' => $number,
              'created_at' => now(),
              'updated_at' => now(),
            ]
          ]);

          $number--;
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

  public function insertNewsPosts(Request $request)
  {
    try {
      $character = ["&#39;", "&#039;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;", "&#8217;", '&amp;uuml;', '&amp;acute;', '&amp;ccedil;', '&amp;ouml;'];
      $change = ["'", "'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'", "'", "ü", "'", 'ç', 'ö', "", ""];

      $bikId = $request->input('bik_id', 0);

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();
      if (!$lastConverterData) {
        return response()->json(['error' => 'ConverterData tablosunda veri bulunamadı.'], 404);
      }

      if ($lastConverterData->bik_category_id == 0) {
        return response()->json(['error' => 'Resmi İlan Sitesi Değil.'], 404);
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
        ->when($lastConverterData->bik_category_id, function ($query) use ($lastConverterData) {
          return $query->where('category_id', '=', $lastConverterData->bik_category_id);
        })
        ->where('post_type', '!=', 3)
        ->where('id', '>', $bikId)
        ->get();

      if ($veriler->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak veri bulunamadı.'], 404);
      }

      $totalRecords = $veriler->count();
      $currentRecord = 0;

      foreach ($veriler as $item) {

        $title = str_replace($character, $change, $item['title']);
        $slug = Str::slug($title, '-');
        $counter = 1;
        $originalSlug = $slug;
        while (TESlugs::where('key', $slug)->exists()) {
          $slug = $originalSlug . '-' . $counter;
          $counter++;
        }

        $content = html_entity_decode(str_replace($character, $change, $item['content']));



        $converterData = ConverterData::where('theme', 'CM')->latest()->first();
        $image =  $converterData->image;
        $imagePath = $image . '/' . $item['image'] . '.jpg';

        $sources = Source::on('mysql2')->where('id', $item['news_source'])->first();
        $source = $sources && !empty($sources->title) ? $sources->title : null;

        $bik_code = Property::on('mysql2')
          ->where('news_id', $item['id'])
          ->where('name', 'bikno')
          ->first();

        $bik_value = $bik_code->value;

        $authorId = $item['insert_user_id'] . '0';

        $author = TEUsers::find($authorId);
        $reporter = $lastConverterData->reporter;

        if ($author) {

          $reporter = $author->first_name . ' ' . $author->last_name;
        }

        TEHits::insert([

          'reference_type' => 'TE\Blog\Models\Post',
          'reference_id' => $item['id'],
          'hit' =>  $item['read_count'],
          'created_at' => $item['publish_date'],
          'updated_at' => $item['publish_update'],
        ]);


        TESlugs::insert([
          [
            'key' => $slug,
            'reference_type' => 'TE\Blog\Models\Post',
            'reference_id' => $item['id'],
            'converted' => 1,
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);

        TECategorieables::insert([
          [
            'category_id' =>  $item['category_id'],
            'categorieable_type' => 'TE\Blog\Models\Post',
            'categorieable_id' => $item['id'],
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);

        TEContents::insert([
          [
            'reference_type' => 'TE\Blog\Models\Post',
            'reference_id' => $item['id'],
            'content' => $content,
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);

        TEPosts::insert([
          [
            'id' => $item['id'],
            'name' => $title,
            'author_type' => 'TE\Users\Models\User',
            'author_id' => $item['insert_user_id'] . '0',
            'status' => $item['status'],
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);




        TEPostProperties::insert([
          [
            'post_id' => $item['id'],
            'image' => $imagePath,
            'description' => str_replace($character, $change, $item['short_content']),
            'position' => '[]',
            'source' => $source ?: null,
            'reporter' => $source ? null : $reporter,
            'bik_id' => $bik_value,
            'created_at' => $item['publish_date'],
            'updated_at' => $item['publish_update'],
          ]
        ]);
      }

      return response()->json(['message' => 'Arşiv tablosu başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertAuthors(Request $request)
  {
    try {
      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();
      $authorsId = $request->input('authors_id', 0);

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

      $authors = HaberYazarlar::on('mysql2')
        ->where('id', '>', $authorsId)
        ->get();

      if ($authors->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak yazar verisi bulunamadı.'], 404);
      }

      $totalAuthors = $authors->count();
      $currentAuthor = 0;

      foreach ($authors as $author) {

        $yazar_name = $author->name_surname;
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
            'image' => $imageUrl . '/d/author/' . $author->id . '_b.jpg',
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

  public function insertCategories(Request $request)
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $categoriesId = $request->input('categories_id', 0);

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();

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

      $categories = HaberKategori::on('mysql2')
        ->where('id', '>', $categoriesId)
        ->get();

      if ($categories->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak haber kategorisi verisi bulunamadı.'], 404);
      }

      foreach ($categories as $item) {


        TECategory::insert([
          [
            'id' => $item['id'],
            'name' => str_replace($character, $change, $item['title']),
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


        TESlugs::insert([
          [
            'key' => Str::slug($item['title']),
            'reference_type' => 'TE\Category\Models\Category',
            'reference_id' => $item['id'],
            'created_at' => now(),
            'updated_at' => now(),
          ]
        ]);
      }

      return response()->json(['message' => 'Kategoriler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
      ], 500);
    }
  }

  public function insertGalleryCategories(Request $request)
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $galleryCategoriesId = $request->input('galleryCategories_id', 0);

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();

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

      $categories = HaberGaleriKategori::on('mysql2')
        ->where('id', '>', $galleryCategoriesId)
        ->get();

      if ($categories->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak galeri kategorisi verisi bulunamadı.'], 404);
      }

      foreach ($categories as $item) {


        TECategory::insert([
          [
            'id' => $item['id'] . '0',
            'name' => str_replace($character, $change, $item['title']),
            'image' => '',
            'reference' => 'TE\Gallery\Models\Gallery',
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
            'reference_id' => $item['id'] . '0',
            'prefix' => 'plugins.gallery::slug.gallery-category',
            'created_at' => now(),
            'updated_at' => now(),
          ]
        ]);
      }

      return response()->json(['message' => 'Galeri Kategorileri başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
      ], 500);
    }
  }

  public function insertVideoCategories(Request $request)
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $videoCategoriesId = $request->input('videoCategories_id', 0);

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();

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

      $categories = HaberVideoKategori::on('mysql2')
        ->where('id', '>', $videoCategoriesId)
        ->get();

      if ($categories->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak video kategorisi verisi bulunamadı.'], 404);
      }

      foreach ($categories as $item) {


        TECategory::insert([
          [
            'id' => $item['id'] . '00',
            'name' => str_replace($character, $change, $item['title']),
            'image' => '',
            'reference' => 'TE\Video\Models\Video',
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
            'reference_id' => $item['id'] . '00',
            'prefix' => 'plugins.video::slug.video-category',
            'created_at' => now(),
            'updated_at' => now(),
          ]
        ]);
      }

      return response()->json(['message' => 'Video Kategorileri başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
      ], 500);
    }
  }

  public function insertTags(Request $request)
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $tagsId = $request->input('tags_id', 0);

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();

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

      $tags = HaberTags::on('mysql2')
        ->where('id', '>', $tagsId)
        ->get();

      if ($tags->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak etiket verisi bulunamadı.'], 404);
      }

      $skippedTags = 0;

      foreach ($tags as $tag) {
        $title = str_replace($character, $change, $tag['tag']);
        Log::info('Title:', ['value' => $title, 'length' => mb_strlen($title, 'UTF-8')]);

        $wordCount = str_word_count($title);
        $titleLength = mb_strlen($title, 'UTF-8');

        if ($titleLength > 120 || $wordCount > 3) {
          $skippedTags++;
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
            'reference_id' => $tag->id,
            'prefix' => 'plugins.blog::slug.tag',
            'created_at' => now('Europe/Istanbul'),
            'updated_at' => now('Europe/Istanbul')
          ]
        ]);

        TETags::insert([
          [
            'id' => $tag['id'],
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

      return response()->json([
        'message' => 'Etiketler başarıyla aktarıldı! 4 kelimeden oluşan ve 120 karakterden uzun etiketler atlandı.Atlanan etiket sayısı: ' . $skippedTags,
      ]);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertPostTags(Request $request)
  {
    try {
      $theme = 'CM';
      $lastConverterData = ConverterData::where('theme', $theme)->latest()->first();

      $postTagId = $request->input('tag_posts_id', 0);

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

      $postTags = HaberTags2::on('mysql2')
        ->where('post_type', '=', 2)
        ->where('tag_id', '>', $postTagId)
        ->get();

      if ($postTags->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak etiket verisi bulunamadı.'], 404);
      }

      foreach ($postTags as $tag) {

        $existingTagCount = TEPostTag::where('post_id', $tag->post_id)->count();

        if ($existingTagCount < 3) {
          TEPostTag::insert([
            'tag_id' => $tag->tag_id,
            'post_id' => $tag->post_id,
            'created_at' => now('Europe/Istanbul'),
            'updated_at' => now('Europe/Istanbul'),
          ]);
        }
      }

      return response()->json(['message' => 'Etiketler eşleştirmesi başarıyla tamamlandı. 3 adetten fazla etiket bağlı haberlerde ilk 3 adet etiket eşleştirilmiştir.']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }

  public function insertComments(Request $request)
  {
    try {

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();
      $commentsId = $request->input('comment_id', 0);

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

      $haberYorumlar = HaberYorumlar::on('mysql2')
        ->where('id', '>', $commentsId)
        ->get();
      $makaleYorumlar = MakaleYorumlar::on('mysql2')
        ->where('id', '>', $commentsId)
        ->get();

      foreach ($haberYorumlar as $item) {
        $referenceType = 'TE\Blog\Models\Post';
        $referenceId = $item->news_id;

        TEComments::insert([
          [
            'name' => $item->__member_name,
            'body' => $item->comment_content,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'ip' => $item->ip,
            'status' => 1,
            'created_at' => $item->date,
            'updated_at' => $item->date
          ]
        ]);
      }

      foreach ($makaleYorumlar as $item) {
        $referenceType = 'TE\Authors\Models\Article';
        $referenceId = $item->author_article_id;

        TEComments::insert([
          [
            'name' => $item->__member_name,
            'body' => $item->comment_content,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'ip' => $item->ip,
            'status' => 1,
            'created_at' => $item->date,
            'updated_at' => $item->date
          ]
        ]);
      }

      return response()->json(['message' => 'Yorumlar başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
      ], 500);
    }
  }

  public function insertGallery(Request $request)
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();

      $galleriesId = $request->input('galleries_id', 0);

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

      $galleries = HaberHaberler::on('mysql2')
        ->where('post_type', '=', 3)
        ->where('id', '>', $galleriesId)
        ->get();

      if ($galleries->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak galeri verisi bulunamadı.'], 404);
      }

      foreach ($galleries as $item) {

        $title = str_replace($character, $change, $item['title']);

        $slug = Str::slug($title, '-');
        $counter = 1;
        $originalSlug = $slug;
        while (TESlugs::where('key', $slug)->exists()) {
          $slug = $originalSlug . '-' . $counter;
          $counter++;
        }

        $converterData = ConverterData::where('theme', 'CM')->latest()->first();
        $image =  $converterData->image;
        $imagePath = $image . '/' . $item['image'] . '.jpg';

        $sources = Source::on('mysql2')->where('id', $item['news_source'])->first();
        $source = $sources && !empty($sources->title) ? $sources->title : null;

        $authorId = $item['insert_user_id'] . '0';

        $author = TEUsers::find($authorId);
        $reporter = $lastConverterData->reporter;

        if ($author) {
          $reporter = $author->first_name . ' ' . $author->last_name;
        }

        $lastCategory = HaberKategori::on('mysql2')->latest('id')->first();
        $categoryId = $lastCategory ? $lastCategory->id + 1 : 1;

        TEHits::insert([
          'reference_type' => 'TE\Gallery\Models\Gallery',
          'reference_id' => $item['id'],
          'hit' =>  $item['read_count'],
          'created_at' => $item['published_at'],
          'updated_at' => $item['updated_at'],
        ]);

        TEGalleries::insert([
          [
            'id' => $item['id'],
            'name' => $title,
            'description' => str_replace($character, $change, $item['short_content']),
            'order' => $item['sira'] ?? 1,
            'image' => $imagePath,
            'source' => $source,
            'user_id' => $authorId,
            'reporter' => $reporter,
            'status' => "published",
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],
          ]
        ]);

        TESlugs::insert([
          [
            'key' => $slug,
            'reference_type' => "TE\Gallery\Models\Gallery",
            'reference_id' => $item['id'],
            'prefix' => 'plugins.gallery::slug.galleries',
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],
          ]
        ]);

        TECategorieables::insert([
          [
            'category_id' =>  $categoryId,
            'categorieable_id' => $item['id'],
            'categorieable_type' => "TE\Gallery\Models\Gallery",
            'created_at' => $item['published_at'],
            'updated_at' => $item['updated_at'],
          ]
        ]);

        $gallery_meta = [];
        if (isset($item['content']) && is_string($item['content'])) {
          $content_data = unserialize($item['content']);

          if (isset($content_data['item']) && is_array($content_data['item'])) {
            foreach ($content_data['item'] as $attachment) {
              if (isset($attachment['file']) && isset($attachment['desc'])) {
                $meta_data = [
                  "img" => $image . '/' . $content_data['path'] . $attachment['file'],
                  "description" => strip_tags($attachment['desc'])
                ];
                array_push($gallery_meta, $meta_data);
              }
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
      }

      return response()->json(['message' => 'Galeriler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }


  public function insertVideo(Request $request)
  {
    try {
      $character = ["&#39;", "&acirc;", "&ccedil;", "&ouml;", "&Ouml;", "&nbsp;", "&uuml;", "&Uuml;", "&quot;", "&ccedil;", "&Ccedil;", "&nbsp;", "&rsquo;", "&lsquo;", "&rdquo;", "&ldquo;"];
      $change = ["'", "a", "ç", "ö", "Ö", " ", "ü", "Ü", "'", "ç", "Ç", " ", "'", "'", "'", "'"];

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();

      $videosId = $request->input('videos_id', 0);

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

      $videos = HaberVideo::on('mysql2')
        ->where('id', '>', $videosId)
        ->get();

      if ($videos->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak video verisi bulunamadı.'], 404);
      }

      foreach ($videos as $item) {
        $title = str_replace($character, $change, $item['title']);
        $description = str_replace($character, $change, $item['short_content']);
        $content = trim(html_entity_decode(str_replace($character, $change, $item['content'])));

        $slug = Str::slug($title, '-');
        $counter = 1;
        $originalSlug = $slug;
        while (TESlugs::where('key', $slug)->exists()) {
          $slug = $originalSlug . '-' . $counter;
          $counter++;
        }

        $converterData = ConverterData::where('theme', 'CM')->latest()->first();
        $image = $converterData->image;
        $imagePath = $image . '/' . $item['image'] . '.jpg';

        $sources = Source::on('mysql2')->where('id', $item['news_source'])->first();
        $source = $sources && !empty($sources->title) ? $sources->title : null;

        $authorId = $item['insert_user_id'] . '0';
        $author = TEUsers::find($authorId);
        $reporter = $lastConverterData->reporter;

        $lastCategory = HaberKategori::on('mysql2')->latest('id')->first();
        $categoryId = $lastCategory->id + 2;

        if ($author) {
          $reporter = $author->first_name . ' ' . $author->last_name;
        }


        if ($item['embed_code']) {
          $url = $item['embed_code'];
        } elseif ($item['video_source']) {

          $video_source = $item['video_source'];
          $video_filename = basename($video_source);
          $url = $converterData->video . '/' . $video_filename;
          $url = '<iframe src="' . $url . '" width="600" height="400" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
        }

        TEHits::insert([
          'reference_type' => 'TE\Video\Models\Video',
          'reference_id' => $item['id'],
          'hit' =>  $item['view_count'],
          'created_at' => $item['insert_date'],
          'updated_at' => $item['insert_date'],
        ]);

        TEVideos::insert([
          [
            'id' => $item['id'],
            'name' => $title,
            'description' => $description,
            'is_featured' => 0,
            'order' => 1,
            'headline' => 0,
            'story' => 0,
            'image' => $imagePath,
            'hide_headline' => 0,
            'media_id' => 0,
            'source' => $source,
            'user_id' => $authorId,
            'reporter' => $reporter,
            'embed' => $url,
            'status' => 'published',
            'created_at' => $item['insert_date'],
            'updated_at' => $item['insert_date'],
          ]
        ]);

        TEContents::insert([
          [
            'reference_type' => 'TE\Video\Models\Video',
            'reference_id' => $item['id'],
            'content' => $content,
            'created_at' => $item['insert_date'],
            'updated_at' => $item['insert_date'],
          ]
        ]);

        TESlugs::insert([
          [
            'key' => $slug,
            'reference_type' => "TE\Video\Models\Video",
            'reference_id' => $item['id'],
            'prefix' => 'plugins.video::slug.video',
            'created_at' => $item['insert_date'],
            'updated_at' => $item['insert_date'],
          ]
        ]);

        TECategorieables::insert([
          [
            'category_id' =>  $categoryId,
            'categorieable_id' => $item['id'],
            'categorieable_type' => "TE\Video\Models\Video",
            'created_at' => $item['insert_date'],
            'updated_at' => $item['insert_date'],
          ]
        ]);
      }

      return response()->json(['message' => 'Videolar başarıyla aktarıldı!']);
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

      $lastConverterData = ConverterData::where('theme', 'CM')->latest()->first();

      $articlesId = $request->input('articles_id', 0);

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

      $articles = Makale::on('mysql2')
        ->where('id', '>', $articlesId)
        ->get();

      if ($articles->isEmpty()) {
        return response()->json(['error' => 'Aktarılacak makale verisi bulunamadı.'], 404);
      }

      foreach ($articles as $article) {

        $title = str_replace($character, $change, $article['title']);

        $slug = Str::slug($title, '-');
        $counter = 1;
        $originalSlug = $slug;
        while (TESlugs::where('key', $slug)->exists()) {
          $slug = $originalSlug . '-' . $counter;
          $counter++;
        }


        TEHits::insert([

          'reference_type' => 'TE\Authors\Models\Article',
          'reference_id' => $article['id'],
          'hit' =>  $article['read_count'],
          'created_at' => $article['date'],
          'updated_at' => $article['date'],
        ]);


        TESlugs::insert([
          [
            'key' => $slug,
            'reference_type' => 'TE\Authors\Models\Article',
            'reference_id' => $article->id,
            'created_at' => $article['date'],
            'updated_at' => $article['date'],
          ]
        ]);

        TEArticles::insert([
          [
            'id' => $article['id'],
            'author_id' => $article['author_id'],
            'user_id' => 1,
            'name' => trim(html_entity_decode(str_replace($character, $change, $article['title']))),
            'status' => 'published',
            'created_at' => $article['date'],
            'updated_at' => $article['date'],

          ]
        ]);

        TEContents::insert([
          [
            'reference_type' => 'TE\Authors\Models\Article',
            'reference_id' => $article['id'],
            'content' => trim(html_entity_decode(str_replace($character, $change, $article['content']))),
            'created_at' => $article['date'],
            'updated_at' => $article['date'],
          ]
        ]);
      }
      return response()->json(['message' => 'Makaleler başarıyla aktarıldı!']);
    } catch (Exception $e) {
      return response()->json([
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ], 500);
    }
  }








  public function CMSettings()
  {

    return view('CM.cm-settings');
  }
}
