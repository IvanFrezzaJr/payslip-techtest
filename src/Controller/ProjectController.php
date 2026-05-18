<?php

namespace App\Controller;


use App\DTO\ProjectRequestDTO;
use App\Repository\ProjectRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;


#[Route('/project', name: 'app_project')]
final class ProjectController extends AbstractController
{
    #[Route('', name: '_list', methods: ['GET'])]
    public function list(ProjectRepository $repository): JsonResponse
    {
        $products = $repository->findAll();

        return $this->json($products);
    }

    #[Route('', name: '_create', methods: ['POST'])]
    public function create(
        Request $request,
        ValidatorInterface $validator,
        ProjectRepository $repository
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        if (!is_array($data)) {
            return $this->json([
                'error' => 'Invalid JSON payload'
            ], Response::HTTP_BAD_REQUEST);
        }

        $dto = new ProjectRequestDTO(
            name: $data['name'] ?? null
        );

        $errors = $validator->validate($dto);

        if (count($errors) > 0) {
            return $this->json($errors, Response::HTTP_BAD_REQUEST);
        }

        $result = $repository->create($dto);

        return $this->json([
            'id' => $result->id,
            'name' => $result->name,
        ],  Response::HTTP_CREATED);
    }
}
