<?php
declare(strict_types=1);

namespace App\Controller;

use App\Repository\GroupRepository;

final class GroupController extends AppController
{
    private GroupRepository $groupRepository;

    public function __construct()
    {
        $this->groupRepository = new GroupRepository();
    }

    public function index(): void
    {
        $groups = $this->groupRepository->findAll();
        $selectedId = isset($_GET['group']) ? (int) $_GET['group'] : ($groups[0]->getId() ?? 1);
        $activeGroup = $this->groupRepository->findById($selectedId);

        if ($activeGroup === null) {
            (new DefaultController())->notFound();
            return;
        }

        $this->render('groups', [
            'pageTitle' => 'Groups - BladeCrew',
            'groups' => $groups,
            'activeGroup' => $activeGroup,
            'messageError' => null,
            'oldMessage' => '',
        ]);
    }

    public function postMessage(): void
    {
        $groupId = (int) ($_POST['group_id'] ?? 1);
        $message = trim((string) ($_POST['message'] ?? ''));

        $activeGroup = $this->groupRepository->findById($groupId);
        if ($activeGroup === null) {
            (new DefaultController())->notFound();
            return;
        }

        if ($message === '' || mb_strlen($message) > 500) {
            http_response_code(422);
            $this->render('groups', [
                'pageTitle' => 'Groups - BladeCrew',
                'groups' => $this->groupRepository->findAll(),
                'activeGroup' => $activeGroup,
                'messageError' => $message === ''
                    ? 'Message cannot be empty.'
                    : 'Message cannot exceed 500 characters.',
                'oldMessage' => $message,
            ]);
            return;
        }

        $this->groupRepository->addMessage($groupId, $message);

        header('Location: /groups?group=' . $groupId);
        exit;
    }
}