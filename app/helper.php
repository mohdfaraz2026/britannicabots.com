<?php

use App\Helpers\FileStorageHelper;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;

define('TO_EMAIL', 'farazahmad280@gmail.com');
define('TO_NAME', 'Mohd Faraz');
define('CC_EMAIL', '4hm3df4r42@gmail.com');
define('CC_NAME', 'Britannica Bots Team');

// echo "faraz";
if (!function_exists('printArray')) {
  function printArray($data)
  {
    echo "<pre>";
    print_r($data);
    echo "</pre>";
  }
}
if (!function_exists('getFormattedDate')) {
  function getFormattedDate($date, $formate)
  {
    return date($formate, strtotime($date));
  }
}
if (!function_exists('slugify')) {
  function slugify($text)
  {
    // Swap out Non "Letters" with a -
    $text = preg_replace('/[^\\pL\d]+/u', '-', $text);
    // Trim out extra -'s
    $text = trim($text, '-');
    // Convert letters that we have left to the closest ASCII representation
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // Make text lowercase
    $text = strtolower($text);
    // Strip out anything we haven't been able to convert
    $text = preg_replace('/[^-\w]+/', '', $text);
    return $text;
  }
}
if (!function_exists('dateDiff')) {
  function dateDiff($date1, $date2)
  {
    $date1_ts = strtotime($date1);
    $date2_ts = strtotime($date2);
    return $days_between = ceil(abs($date2_ts - $date1_ts) / 86400);
  }
}
if (!function_exists('aurl')) {
  function aurl($path = null)
  {
    if ($path != '') {
      return url('/admin/' . $path);
    } else {
      return url('/admin/');
    }
  }
}
if (!function_exists('replaceTag')) {
  function replaceTag($string, $array)
  {
    foreach ($array as $key => $value) {
      $string = $string == null ? null : str_replace('%' . $key . '%', $value, $string);
    }
    $string = trim(preg_replace('/\s+/', ' ', $string));
    $string = ucwords($string);
    return $string;
  }
}


if (! function_exists('cdnPath')) {
  function cdnPath($cdn, $asset)
  {
    return '//' . rtrim($cdn, '/') . '/' . ltrim($asset, '/');
  }
}

// global CDN link helper function
if (! function_exists('cdn')) {
  function cdn($asset)
  {
    // Verify if KeyCDN URLs are present in the config file
    if (! Config::get('app.cdn')) {
      return asset($asset);
    }

    // Get file name incl extension and CDN URLs
    $cdns = Config::get('app.cdn');
    $assetName = basename($asset);

    // Remove query string
    $assetName = explode("?", $assetName)[0];

    // Select the CDN URL based on the extension
    foreach ($cdns as $cdn => $types) {
      if (preg_match('/^.*\.(' . $types . ')$/i', $assetName)) {
        return cdnPath($cdn, $asset);
      }
    }

    // In case of no match use the last in the array
    end($cdns);
    return cdnPath(key($cdns), $asset);
  }
}

if (!function_exists('reacturl')) {
  function reacturl($path = null)
  {
    $path = strtolower($path);
    return 'https://www.react.educationmalaysia.in/' . $path;
  }
}
if (! function_exists('storage_cdn')) {
  function storage_cdn($asset)
  {
    // Verify if KeyCDN URLs are present in the config file
    if (! Config::get('app.cdn')) {
      return asset('storage/' . $asset);
    }

    // Get file name incl extension and CDN URLs
    $cdns = Config::get('app.cdn');
    $assetName = basename($asset);

    // Remove query string
    $assetName = explode("?", $assetName)[0];

    // Select the CDN URL based on the extension
    foreach ($cdns as $cdn => $types) {
      if (preg_match('/^.*\.(' . $types . ')$/i', $assetName)) {
        return cdnPath($cdn, $asset);
      }
    }

    // In case of no match use the last in the array
    end($cdns);
    return cdnPath(key($cdns), $asset);
  }
}

if (!function_exists('upload_file')) {
  /**
   * Global helper for file upload
   *
   * @param \Illuminate\Http\UploadedFile|null $file
   * @param string $folder
   * @param string|null $oldFilePath
   * @param string|null $extension
   * @return array|null ['filename' => string, 'path' => string]
   */
  function upload_file(?\Illuminate\Http\UploadedFile $file, string $folder, ?string $oldFilePath = null, ?string $extension = null): ?array
  {
    return FileStorageHelper::upload($file, $folder, $oldFilePath, $extension);
  }
}
if (!function_exists('delete_file')) {
  function delete_file(?string $filePath): bool
  {
    if ($filePath && Storage::disk('public')->exists($filePath)) {
      return Storage::disk('public')->delete($filePath);
    }
    return false;
  }
}

if (! function_exists('storage_url')) {
  function storage_url($path)
  {
    return asset('storage/' . ltrim($path, '/'));
  }
}

if (! function_exists('generateMathQuestion2')) {
  /**
   * Generate a random math question and return question + answer.
   *
   * @return array ['label' => string, 'answer' => int]
   */
  function generateMathQuestion2(): array
  {
    $num1 = rand(1, 9);
    $num2 = rand(1, 9);

    $operations = [
      '+' => $num1 + $num2,
      '-' => $num1 - $num2,
    ];

    $operator = Arr::random(array_keys($operations));

    return [
      'label'  => "What is {$num1} {$operator} {$num2}?",
      'answer' => $operations[$operator],
    ];
  }
}
if (!function_exists('pipeToJson')) {
  /**
   * Convert a pipe-separated string into JSON array.
   *
   * @param string|null $string
   * @return string|null
   */
  function pipeToJson(?string $string): ?string
  {
    if (empty($string)) {
      return null;
    }

    // 1) Convert string → array
    $array = array_map('trim', explode('|', $string));

    // 2) Convert array → JSON
    return json_encode($array);
  }
}
if (!function_exists('jsonToPipe')) {
  /**
   * Convert a JSON array into a pipe-separated string.
   *
   * @param string|null $json
   * @return string|null
   */
  function jsonToPipe(?string $json): ?string
  {
    if (empty($json)) {
      return null;
    }

    $array = json_decode($json, true);

    if (!is_array($array)) {
      return null;
    }

    return implode(' | ', $array);
  }
}
if (!function_exists('arrayToPipe')) {
  /**
   * Convert an array into a pipe-separated string.
   *
   * @param array|null $array
   * @return string|null
   */
  function arrayToPipe(?array $array): ?string
  {
    if (empty($array)) {
      return null;
    }

    return implode(' | ', $array);
  }
}
