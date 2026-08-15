<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\Response;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Message;
use App\Models\Setting;
use Core\Session;
use App\Services\AiService;

class BlogController extends Controller
{
    public function index(Request $request): Response
    {
        $model = new BlogPost();
        $categories = (new Category())->byType('blog');
        $catSlug = $request->query('category');
        $catId = null;
        if ($catSlug) {
            foreach ($categories as $c) {
                if ($c['slug'] === $catSlug) {
                    $catId = (int) $c['id'];
                    break;
                }
            }
        }
        $posts = $model->published((int) $request->query('page', 1), $catId);

        return $this->view('blog/index', [
            'title' => 'Travel Blog | Graceland Tourism',
            'metaDescription' => 'Travel tips, visa info, wildlife stories, and Rwanda culture from Graceland Tourism.',
            'posts' => $posts,
            'categories' => $categories,
            'activeCategory' => $catSlug,
        ]);
    }

    public function show(Request $request, string $slug): Response
    {
        $model = new BlogPost();
        $post = $model->findBySlug($slug);
        if (!$post) {
            return Response::view('errors/404', ['title' => 'Post Not Found'], 404);
        }
        $model->query("UPDATE blog_posts SET view_count = view_count + 1 WHERE id = ?", [(int) $post['id']]);

        return $this->view('blog/show', [
            'title' => ($post['meta_title'] ?: $post['title']) . ' | Graceland Tourism',
            'metaDescription' => $post['meta_description'] ?: $post['excerpt'],
            'post' => $post,
            'related' => $model->latest(3),
        ]);
    }
}

class GalleryController extends Controller
{
    public function index(Request $request): Response
    {
        $type = $request->query('type');
        $items = (new GalleryItem())->filtered($type ? (string) $type : null, (int) $request->query('page', 1));

        return $this->view('gallery/index', [
            'title' => 'Gallery | Graceland Tourism',
            'metaDescription' => 'Images, videos, drone footage and virtual tours of Rwanda.',
            'items' => $items,
            'activeType' => $type,
            'types' => ['image', 'video', 'drone', 'virtual_tour'],
        ]);
    }
}

class ContactController extends Controller
{
    public function index(Request $request): Response
    {
        $settings = new Setting();
        return $this->view('contact/index', [
            'title' => 'Contact Us | Graceland Tourism',
            'metaDescription' => 'Get in touch with Graceland Tourism in Kigali, Rwanda. Phone, email, WhatsApp, and office location.',
            'phone' => $settings->get('site_phone', '+250 788 000 000'),
            'email' => $settings->get('site_email', 'info@gracelandtourism.com'),
            'whatsapp' => $settings->get('site_whatsapp', '+250788000000'),
            'address' => $settings->get('site_address', 'KN 4 Ave, Kigali, Rwanda'),
            'hours' => $settings->get('working_hours', 'Mon–Sat: 8:00 AM – 6:00 PM'),
        ]);
    }

    public function store(Request $request): Response
    {
        try {
            $data = $this->validate($request, [
                'name' => 'required|min:2|max:100',
                'email' => 'required|email',
                'phone' => 'nullable|max:30',
                'subject' => 'required|min:3|max:255',
                'message' => 'required|min:10|max:5000',
            ]);
        } catch (\Core\ValidationException $e) {
            if ($request->isAjax()) {
                return $this->json(['success' => false, 'errors' => $e->errors()], 422);
            }
            throw $e;
        }

        $msg = new Message();
        $msg->create([
            'sender_id' => $this->userId(),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'body' => $data['message'],
            'type' => 'contact',
            'status' => 'new',
            'created_at' => now(),
        ]);

        Session::flash('success', 'Thank you! We will get back to you within 24 hours.');
        if ($request->isAjax()) {
            return $this->json(['success' => true, 'message' => 'Message sent successfully.']);
        }
        return $this->redirect(url('/contact'));
    }
}

class FaqController extends Controller
{
    public function index(Request $request): Response
    {
        $model = new Faq();
        $q = $request->query('q');
        $faqs = $q ? $model->search((string) $q) : $model->active($request->query('category') ? (string) $request->query('category') : null);

        if ($request->isAjax()) {
            return $this->json(['success' => true, 'faqs' => $faqs]);
        }

        return $this->view('faq/index', [
            'title' => 'FAQ | Graceland Tourism',
            'metaDescription' => 'Frequently asked questions about Rwanda travel, visas, gorilla trekking, bookings and payments.',
            'faqs' => $faqs,
            'categories' => $model->categories(),
            'q' => $q,
            'activeCategory' => $request->query('category'),
        ]);
    }
}

class AiController extends Controller
{
    public function planner(Request $request): Response
    {
        return $this->view('home/ai-planner', [
            'title' => 'AI Trip Planner | Graceland Tourism',
            'metaDescription' => 'Plan your perfect Rwanda trip with our AI trip planner.',
        ]);
    }

    public function plan(Request $request): Response
    {
        $ai = new AiService();
        $result = $ai->planTrip($request->all());
        return $this->json(['success' => true, 'data' => $result]);
    }

    public function chat(Request $request): Response
    {
        $message = (string) $request->input('message', '');
        if (strlen($message) < 2) {
            return $this->json(['success' => false, 'message' => 'Please enter a message.'], 422);
        }
        $ai = new AiService();
        return $this->json(['success' => true, 'reply' => $ai->chat($message)]);
    }

    public function recommend(Request $request): Response
    {
        $ai = new AiService();
        $packages = $ai->recommendPackages($request->all());
        return $this->json(['success' => true, 'packages' => $packages]);
    }
}
