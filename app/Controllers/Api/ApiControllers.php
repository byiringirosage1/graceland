<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use Core\Controller;
use Core\Request;
use Core\Response;
use App\Models\User;
use App\Models\Package;
use App\Models\Destination;
use App\Models\Booking;
use App\Services\AuthService;
use App\Services\JwtService;
use App\Services\BookingService;
use App\Services\AiService;

class AuthApiController extends Controller
{
    public function login(Request $request): Response
    {
        $email = (string) $request->input('email', '');
        $password = (string) $request->input('password', '');

        $users = new User();
        $user = $users->findByEmail($email);
        if (!$user || !$users->verifyPassword($user, $password)) {
            return $this->json(['success' => false, 'message' => 'Invalid credentials'], 401);
        }

        $token = JwtService::encode([
            'sub' => (int) $user['id'],
            'email' => $user['email'],
            'role_id' => (int) $user['role_id'],
        ]);

        return $this->json([
            'success' => true,
            'token' => $token,
            'token_type' => 'Bearer',
            'expires_in' => config('jwt.expiry'),
            'user' => $users->forSession($user),
        ]);
    }

    public function register(Request $request): Response
    {
        try {
            $data = $this->validate($request, [
                'first_name' => 'required|min:2',
                'last_name' => 'required|min:2',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:8',
            ]);
        } catch (\Core\ValidationException $e) {
            return $this->json(['success' => false, 'errors' => $e->errors()], 422);
        }

        $id = (new User())->createUser($data);
        $user = (new User())->find($id);
        $token = JwtService::encode(['sub' => $id, 'email' => $user['email'], 'role_id' => 7]);

        return $this->json([
            'success' => true,
            'token' => $token,
            'user' => (new User())->forSession($user),
        ], 201);
    }

    public function me(Request $request): Response
    {
        $userId = (int) $request->getAttribute('api_user_id');
        $user = (new User())->find($userId);
        if (!$user) {
            return $this->json(['success' => false, 'message' => 'User not found'], 404);
        }
        return $this->json(['success' => true, 'user' => (new User())->forSession($user)]);
    }
}

class PackageApiController extends Controller
{
    public function index(Request $request): Response
    {
        $result = (new Package())->search($request->all(), (int) $request->query('page', 1), (int) $request->query('per_page', 12));
        return $this->json(['success' => true, ...$result]);
    }

    public function show(Request $request, string $slug): Response
    {
        $package = (new Package())->findBySlug($slug);
        if (!$package) {
            return $this->json(['success' => false, 'message' => 'Not found'], 404);
        }
        $model = new Package();
        return $this->json([
            'success' => true,
            'data' => $package,
            'gallery' => $model->gallery((int) $package['id']),
            'availability' => $model->availability((int) $package['id']),
            'extras' => $model->extras((int) $package['id']),
            'reviews' => $model->reviews((int) $package['id']),
        ]);
    }
}

class DestinationApiController extends Controller
{
    public function index(Request $request): Response
    {
        $result = (new Destination())->search($request->all(), (int) $request->query('page', 1));
        return $this->json(['success' => true, ...$result]);
    }

    public function show(Request $request, string $slug): Response
    {
        $model = new Destination();
        $dest = $model->findBySlug($slug);
        if (!$dest) {
            return $this->json(['success' => false, 'message' => 'Not found'], 404);
        }
        return $this->json([
            'success' => true,
            'data' => $dest,
            'packages' => $model->packages((int) $dest['id']),
            'hotels' => $model->hotels((int) $dest['id']),
            'gallery' => $model->gallery((int) $dest['id']),
        ]);
    }
}

class BookingApiController extends Controller
{
    public function store(Request $request): Response
    {
        $userId = (int) $request->getAttribute('api_user_id');
        try {
            $result = (new BookingService())->create([
                ...$request->all(),
                'user_id' => $userId,
                'source' => 'api',
            ]);
            return $this->json(['success' => true, 'booking' => $result['booking']], 201);
        } catch (\Throwable $e) {
            return $this->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function index(Request $request): Response
    {
        $userId = (int) $request->getAttribute('api_user_id');
        $result = (new Booking())->forUser($userId, (int) $request->query('page', 1));
        return $this->json(['success' => true, ...$result]);
    }

    public function show(Request $request, string $number): Response
    {
        $userId = (int) $request->getAttribute('api_user_id');
        $booking = (new Booking())->findByNumber($number);
        if (!$booking || (int) $booking['user_id'] !== $userId) {
            return $this->json(['success' => false, 'message' => 'Not found'], 404);
        }
        return $this->json(['success' => true, 'data' => (new Booking())->withDetails((int) $booking['id'])]);
    }
}

class SearchApiController extends Controller
{
    public function index(Request $request): Response
    {
        $q = (string) $request->query('q', '');
        $packages = (new Package())->search(['q' => $q], 1, 10);
        $destinations = (new Destination())->search(['q' => $q], 1, 5);
        return $this->json([
            'success' => true,
            'packages' => $packages['data'],
            'destinations' => $destinations['data'],
        ]);
    }
}

class AiApiController extends Controller
{
    public function chat(Request $request): Response
    {
        $reply = (new AiService())->chat((string) $request->input('message', ''));
        return $this->json(['success' => true, 'reply' => $reply]);
    }

    public function plan(Request $request): Response
    {
        return $this->json(['success' => true, 'data' => (new AiService())->planTrip($request->all())]);
    }

    public function recommend(Request $request): Response
    {
        return $this->json(['success' => true, 'packages' => (new AiService())->recommendPackages($request->all())]);
    }
}
