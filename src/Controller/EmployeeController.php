<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use App\DTO\EmployeeProjectRequestDTO;
use App\DTO\EmployeeRequestDTO;
use App\DTO\EmployeeProjectResponseDTO;
use App\Enum\EmployeePosition;
use App\Enum\ProjectRole;
use App\Repository\EmployeeRepository;
use App\Repository\EmployeeProjectRepository;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/employee', name: 'app_employee')]
final class EmployeeController extends AbstractController
{
    #[Route('', name: '_create', methods: ['POST'])]
    public function create(
        Request $request,
        ValidatorInterface $validator,
        EmployeeRepository $repository,
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return $this->json([
                'error' => 'Invalid JSON payload'
            ], Response::HTTP_BAD_REQUEST);
        }

        $projects = [];

        foreach ($data['projects'] ?? [] as $project) {
            $projects[] = new EmployeeProjectRequestDTO(
                projectId: $project['projectId'] ?? null,
                role: $project['role'] ?? null,
            );
        }

        $dto = new EmployeeRequestDTO(
            companyId: $data['companyId'] ?? null,
            firstName: $data['firstName'] ?? null,
            lastName: $data['lastName'] ?? null,
            email: $data['email'] ?? null,
            position: $data['position'] ?? null,
            salary: $data['salary'] ?? null,
            bonus: $data['bonus'] ?? null,
            insuranceAmount: $data['insuranceAmount'] ?? null,
            employmentStartDate: $data['employmentStartDate'] ?? null,
            employmentEndDate: $data['employmentEndDate'] ?? null,
            projects: $projects,
        );

        $errors = $validator->validate($dto);

        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_BAD_REQUEST);
        }

        if (!EmployeePosition::tryFrom($dto->position)) {
            return $this->json([
                'error' => 'Invalid employee position'
            ], Response::HTTP_BAD_REQUEST);
        }

        foreach ($dto->projects as $project) {
            if (!ProjectRole::tryFrom($project->role)) {
                return $this->json([
                    'error' => sprintf('Invalid project role: %s', $project->role)
                ], Response::HTTP_BAD_REQUEST);
            }
        }

        try {
            $result = $repository->create($dto);

            return $this->json($result, Response::HTTP_CREATED);

        } catch (\InvalidArgumentException $e) {

            return $this->json([
                'error' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    #[Route('', name: '_list', methods: ['GET'])]
    public function list(Request $request, EmployeeRepository $repository): JsonResponse
    {

        $page = max(1, $request->query->getInt('page', 1));
        $limit = min(100, $request->query->getInt('limit', 20));

        return $this->json($repository->findAllPaginated($page, $limit));
    }

    #[Route('/{id}/projects', methods: ['GET'])]
    public function projects(
        int $id,
        EmployeeProjectRepository $repo
    ): JsonResponse {

        $results = $repo->findProjectsByEmployee($id);

        return $this->json([
            'employeeId' => $id,
            'projects' => array_map(
                fn (EmployeeProjectResponseDTO $dto) => [
                    'id' => $dto->projectId,
                    'name' => $dto->projectName,
                    'role' => $dto->role
                ],
                $results
            )
        ]);
    }
}
