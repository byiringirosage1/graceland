<?php

declare(strict_types=1);

namespace App\Controllers;

use Core\Controller;
use Core\Request;
use Core\Response;
use App\Models\TeamMember;
use App\Models\Partner;
use App\Models\SiteStatistic;

class AboutController extends Controller
{
    public function index(Request $request): Response
    {
        $team = new TeamMember();
        $partners = new Partner();
        $stats = new SiteStatistic();

        return $this->view('about/index', [
            'title' => 'About Us | Graceland Tourism',
            'metaDescription' => 'Learn about Graceland Tourism – Rwanda\'s premium safari and tour company dedicated to unforgettable African adventures.',
            'team' => $team->raw("SELECT * FROM team_members WHERE is_active = 1 ORDER BY sort_order"),
            'partners' => $partners->where('is_active', 1),
            'statistics' => $stats->all('sort_order', 'ASC'),
            'awards' => \Core\Database::getInstance()->fetchAll("SELECT * FROM awards ORDER BY sort_order"),
        ]);
    }
}
