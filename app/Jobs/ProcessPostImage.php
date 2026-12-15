<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ProcessPostImage implements ShouldQueue
{
    use Queueable;

    // عدد المحاولات عند الفشل
    public int $tries = 3;

    // الانتظار (بالثواني) بين كل محاولة وأخرى
    public int $backoff = 10;

    // حذف الـ Job بصمت إذا حُذف الـ Post قبل تنفيذه
    public bool $deleteWhenMissingModels = true;

    public function __construct(
        protected Post $post,
        protected string $imagePath
    ) {
        // تنفيذ الـ Job فقط بعد اكتمال الـ transaction (إن وُجدت)
        $this->afterCommit();
    }

    public function handle(): void
    {
        $disk = Storage::disk('public');

        // 1. التأكد من وجود الصورة الأصلية
        if (! $disk->exists($this->imagePath)) {
            Log::warning("Post image not found for processing: {$this->imagePath}");
            return;
        }

        // 2. قراءة الصورة كمحتوى Binary
        $imageContent = $disk->get($this->imagePath);

        $manager = new ImageManager(new Driver());
        $image = $manager->read($imageContent);

        // 3. تصغير الصورة إلى عرض 300px كحد أقصى (بدون تكبير الصور الصغيرة)
        $image->scaleDown(width: 300);

        // 4. اسم الملف بامتداد jpg لأن الترميز JPEG
        $thumbnailPath = 'thumbnails/' . pathinfo($this->imagePath, PATHINFO_FILENAME) . '.jpg';

        // 5. حفظ الصورة المصغرة (put ينشئ المجلد تلقائياً)
        $disk->put($thumbnailPath, (string) $image->toJpeg(80));

        // 6. (اختياري) حفظ المسار في جدول posts
        // يتطلب عمود thumbnail_path + إضافته إلى $fillable في الـ Model
        // $this->post->update(['thumbnail_path' => $thumbnailPath]);
    }

    // يُستدعى بعد استنفاد كل المحاولات
    public function failed(\Throwable $e): void
    {
        Log::error("Failed processing image for post {$this->post->id}: {$e->getMessage()}");
    }
}