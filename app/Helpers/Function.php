<?php



use App\Enums\ImagePhotoType;
use App\Models\Organization;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;
use Illuminate\Support\Facades\Log;




function uploadFile($file, array $requiredFileType, string $path, ?string $maxFileSize)
{
    if (!$file) {
        throw new Error("No file selected");
    }

    $filename   = $file->getClientOriginalName();
    $extension  = strtolower($file->getClientOriginalExtension()); // Convert to lowercase
    $size       = $file->getSize();
    $slugFilename = Str::of($filename)->slug();
    $newFileName = $slugFilename . '.' . $extension;

    $requiredFileType = array_map('strtolower', $requiredFileType); // Ensure all expected types are lowercase

    if (!in_array($extension, $requiredFileType)) {
        $requiredFileTypeString = implode(", ", $requiredFileType);
        throw new Error("Unsupported File Format. Expecting: " . $requiredFileTypeString);
    }

    if ($maxFileSize && $size > $maxFileSize) {
        throw new Error("The maximum filesize required is " . bytesToMB($maxFileSize));
    }

    try {
        $pathToImage = $file->move(public_path($path), $newFileName);
    } catch (\Throwable $err) {
        throw new Error('An error occurred - ' . $err->getMessage());
          Log::channel('slack')->error('Error' . $th->getMessage(), [
                'exception' => $th,
                ]);
    }

    /* Uncomment if you want to optimize image files
    if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif'])) {
        ImageOptimizer::optimize($pathToImage);
    }
    */

    return $newFileName;
}


function bytesToMB($bytes)
{
    return $bytes / (1024 * 1024) . 'MB';
}

function deleteExistFile(string $path, string $fileName)
{
    if (file_exists(public_path($path) . $fileName)) {
        unlink(public_path($path) . $fileName);
    }
    return true;
}

function showFileUrl(string $path, string|null $fileName)
{
    if ($fileName && file_exists(public_path($path) . $fileName)) {
        return url($path . $fileName);
    }
    if (!$fileName && $path == ImagePhotoType::USER_DP->value) {
        return url(ImagePhotoType::USER_DP->value . "defaultDp.png");
    }

    if(!$fileName && $path == ImagePhotoType::LOGO->value)
    {
          return url(ImagePhotoType::LOGO->value . "paycitaLogo.png");
    }
    return null;
}









