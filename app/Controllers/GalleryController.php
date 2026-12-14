<?php
declare(strict_types=1);

require_once APP_PATH . '/Models/Gallery.php';
require_once APP_PATH . '/Models/Event.php';

/**
 * Public & Admin Event-Wise Gallery Controller
 */
class GalleryController extends Controller
{
    public function publicIndex(): void
    {
        $eventId = isset($_GET['event']) ? (int)$_GET['event'] : null;
        $photos = Gallery::getPublic($eventId);
        $eventAlbums = Gallery::getEventsWithPhotos();

        $this->view('public/gallery', [
            'pageTitle' => Language::current() === 'en' ? 'Event Gallery' : 'অনুষ্ঠান গ্যালারি',
            'photos' => $photos,
            'eventAlbums' => $eventAlbums,
            'selectedEventId' => $eventId,
        ], 'public');
    }

    public function adminIndex(): void
    {
        Auth::requireRole('admin');
        $this->view('admin/gallery', [
            'pageTitle' => Language::current() === 'en' ? 'Gallery Manager' : 'গ্যালারি ম্যানেজার',
            'photos' => Gallery::getAllAdmin(),
            'events' => Event::getAllAdmin(),
        ], 'admin');
    }

    public function adminStore(): void
    {
        Auth::requireRole('admin');
        if (!verify_csrf()) {
            flash('error', __('csrf_error'));
            $this->redirect(base_url('admin/gallery'));
        }
        $eventId = !empty($_POST['event_id']) ? (int)$_POST['event_id'] : null;
        $titleBn = sanitize($_POST['title_bn'] ?? '');
        $titleEn = sanitize($_POST['title_en'] ?? '');
        $imageUrl = sanitize($_POST['image_url'] ?? '');

        $added = Gallery::uploadPhotos($_FILES['photos'] ?? null, $eventId, $titleBn, $titleEn);
        if ($imageUrl !== '') {
            Gallery::addUrl($eventId, $titleBn, $titleEn, $imageUrl);
            $added++;
        }

        flash($added > 0 ? 'success' : 'error', $added > 0
            ? (Language::current() === 'en' ? "{$added} photo(s) added to gallery." : "{$added}টি ছবি গ্যালারিতে যুক্ত হয়েছে।")
            : (Language::current() === 'en' ? 'Please upload a photo or provide an image URL.' : 'অনুগ্রহ করে ছবি আপলোড করুন অথবা ছবির লিংক দিন।'));
        $this->redirect(base_url('admin/gallery'));
    }

    public function adminDelete(string $id): void
    {
        Auth::requireRole('admin');
        Gallery::delete((int)$id);
        flash('success', Language::current() === 'en' ? 'Photo removed.' : 'ছবি মুছে ফেলা হয়েছে।');
        $this->redirect(base_url('admin/gallery'));
    }
}
