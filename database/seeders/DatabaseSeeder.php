<?php

namespace Database\Seeders;

use App\Models\Folder;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin Account ────────────────────────────────────────────
        $admin = User::firstOrCreate(
            ['email' => 'admin@serene.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('admin123'),
                'is_admin' => true,
            ]
        );

        // ── Demo Account ─────────────────────────────────────────────
        $demo = User::firstOrCreate(
            ['email' => 'demo@serene.com'],
            [
                'name'     => 'Demo User',
                'password' => Hash::make('demo123'),
                'is_admin' => false,
            ]
        );

        // ── Demo Folders ─────────────────────────────────────────────
        $personal = Folder::firstOrCreate(
            ['user_id' => $demo->id, 'name' => 'Personal'],
            ['emoji' => '🏠']
        );
        $work = Folder::firstOrCreate(
            ['user_id' => $demo->id, 'name' => 'Work'],
            ['emoji' => '💼']
        );
        $ideas = Folder::firstOrCreate(
            ['user_id' => $demo->id, 'name' => 'Ideas'],
            ['emoji' => '💡']
        );

        // ── Demo Notes ───────────────────────────────────────────────
        $notes = [
            [
                'title'       => 'Welcome to SereneNotepad 👋',
                'content'     => "This is your personal, private workspace.\n\nHere you can:\n• Create and organize notes\n• Pin important notes\n• Mark favorites with a star\n• Archive notes you don't need daily\n• Delete notes to trash and restore them\n\nEnjoy your elegant, distraction-free space.",
                'folder_id'   => $personal->id,
                'is_pinned'   => true,
                'is_favorite' => true,
            ],
            [
                'title'       => 'Project Kickoff Meeting Notes',
                'content'     => "Date: January 15, 2025\nAttendees: Sarah, James, Liu, Priya\n\nAgenda:\n1. Review Q1 goals\n2. Assign responsibilities\n3. Set sprint timeline\n\nAction Items:\n- Sarah: Prepare wireframes by Friday\n- James: Set up dev environment\n- Liu: Write technical spec document\n- Priya: Schedule stakeholder review\n\nNext meeting: January 22, 2025",
                'folder_id'   => $work->id,
                'is_pinned'   => false,
                'is_favorite' => false,
            ],
            [
                'title'       => 'App Idea — Habit Tracker',
                'content'     => "A minimalist habit tracker app.\n\nCore Features:\n- Daily habit check-ins\n- Streak tracking with visual calendar\n- Gentle reminders (not pushy)\n- Weekly progress summary\n- Dark/light mode\n\nDesign Philosophy:\n- Calm, monochrome palette\n- No gamification noise\n- Focus on consistency over perfection\n\nMonetization: One-time purchase, no subscription.",
                'folder_id'   => $ideas->id,
                'is_pinned'   => false,
                'is_favorite' => true,
            ],
            [
                'title'       => 'Reading List 2025',
                'content'     => "Books to read this year:\n\n✓ The Creative Act — Rick Rubin\n✓ Sapiens — Yuval Noah Harari\n□ Deep Work — Cal Newport\n□ The Design of Everyday Things — Don Norman\n□ A Philosophy of Software Design — John Ousterhout\n□ Zero to One — Peter Thiel\n□ Atomic Habits — James Clear\n\nCurrently reading: Deep Work",
                'folder_id'   => $personal->id,
                'is_pinned'   => false,
                'is_favorite' => false,
            ],
            [
                'title'       => 'Weekly Review — Template',
                'content'     => "# Weekly Review\n\nDate: ___________\n\n## What went well?\n\n\n## What could be better?\n\n\n## Top 3 priorities for next week:\n1.\n2.\n3.\n\n## Gratitude:\n\n\n## Energy level this week: /10",
                'folder_id'   => $work->id,
                'is_pinned'   => true,
                'is_favorite' => false,
            ],
            [
                'title'       => 'SaaS Business Idea',
                'content'     => "AI-powered contract review tool for freelancers.\n\nProblem: Freelancers sign contracts without legal review.\n\nSolution: Upload a PDF contract → AI highlights red flags, missing clauses, and unusual terms in plain English.\n\nTarget: Freelancers, consultants, small agencies\n\nPricing: $9/month or $2 per scan\n\nMVP scope:\n- PDF upload\n- Clause extraction\n- Risk score\n- Plain-English summary",
                'folder_id'   => $ideas->id,
                'is_pinned'   => false,
                'is_favorite' => true,
            ],
        ];

        foreach ($notes as $noteData) {
            Note::firstOrCreate(
                ['user_id' => $demo->id, 'title' => $noteData['title']],
                array_merge($noteData, ['user_id' => $demo->id])
            );
        }

        // ── Admin folders & notes ────────────────────────────────────
        $adminFolder = Folder::firstOrCreate(
            ['user_id' => $admin->id, 'name' => 'System'],
            ['emoji' => '⚙️']
        );

        Note::firstOrCreate(
            ['user_id' => $admin->id, 'title' => 'Admin Notes'],
            [
                'user_id'   => $admin->id,
                'folder_id' => $adminFolder->id,
                'title'     => 'Admin Notes',
                'content'   => "Admin dashboard is accessible at /admin\n\nTest accounts:\n- admin@serene.com / admin123\n- demo@serene.com / demo123",
                'is_pinned' => true,
            ]
        );

        $this->command->info('✅ Seeder complete!');
        $this->command->info('   Admin → admin@serene.com / admin123');
        $this->command->info('   Demo  → demo@serene.com  / demo123');
    }
}
