<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Course;
use Doctrine\ORM\EntityManagerInterface;
use App\Form\CourseType;
use Symfony\Component\HttpFoundation\Request;
final class CourseController extends AbstractController
{
    #[Route('/courses', name: 'app_course')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {

        $course = new Course();
        $form = $this->createForm(CourseType::class, $course);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($course);
            $entityManager->flush();
            return $this->redirectToRoute('app_course');
        }


        $courses = $entityManager->getRepository(Course::class)->findAll();

        return $this->render('course/index.html.twig', [
            'courses' => $courses,
            'form' => $form->createView(),
        ]);

    }
}
