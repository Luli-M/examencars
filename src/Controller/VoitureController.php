<?php

namespace App\Controller;
use App\Entity\Voiture;
use App\Form\VoitureType;
use App\Repository\VoitureRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class VoitureController extends AbstractController
{
    #[Route('/voitures', name: 'voitures_index')]
    public function index(VoitureRepository $repo): Response
    {
        $voitures = $repo->findAll();
        return $this->render('voiture/index.html.twig', [
            'voitures' => $voitures,
        ]);
    }

    // #[Route('/voitures/{slug}', name: "voitures_show")]
    // public function show(string $slug, VoitureRepository $repo): Response
    // {
    //     $voiture = $repo->findOneBy(["slug"=>$slug]);

    //     return $this->render("voiture/show.html.twig",[
    //         'voiture' => $voiture
    //     ]);
    // }

    /**
     * Permet de créer une annonce
     *
     * @param Request $request
     * @param EntityManagerInterface $manager
     * @return Response
     */
    #[Route("/voitures/new", name: "voitures_create")]
    public function create(Request $request, EntityManagerInterface $manager): Response
    {
        $voiture = new Voiture();
        // php bin/console make:form VoitureType => association avec Voiture
        $form = $this->createForm(VoitureType::class,$voiture);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
        
            // gestion des images
            foreach( $voiture->getImages() as $image ){
                $image->setVoiture($voiture);
                $manager->persist($image);
            }

            $manager->persist($voiture);
            $manager->flush();

            $this->addFlash(
    'success',
    "La voiture <strong>".$voiture->getMarque()->getNom()."</strong> a bien été enregistrée"
);
            return $this->redirectToRoute('voitures_show',[
                "slug" => $voiture->getSlug()
            ]);
        }

        return $this->render("voiture/new.html.twig",[
            'myForm' => $form->createView()
        ]);
    }
    /**
     * * Permet de modifier une annonce
     * 
     * @param Voiture $voiture
     * @param Request $request
     * @param EntityManagerInterface $manager
     * @return Response
     * mais actuellement ne fonctionne pas car j ai pa fini l édit
     */
    #[Route("/voitures/{slug}/edit", name:"voitures_edit")]
    public function edit(
          #[MapEntity(mapping: ['slug' => 'slug'])] Voiture $voiture,
          Request $request, EntityManagerInterface $manager  
    ): Response
    {
        $form = $this->createForm(VoitureType::class,$voiture);
        $form->handleRequest($request);

        if($form->isSubmitted() && $form->isValid())
        {
             // gestion des images
            foreach( $voiture->getImages() as $image ){
                $image->setVoiture($voiture);
                $manager->persist($image);
            }
            $manager->persist($voiture);
            $manager->flush();

            $this->addFlash(
                "warning",
                "La voiture <strong>".$voiture->getMarque()->getNom()."</strong> a bien été modifiée"
            );

            return $this->redirectToRoute("voitures_show",[
                'slug' => $voiture->getSlug()
            ]);
        }

        return $this->render("voiture/edit.html.twig",[
            "voiture" => $voiture,
            "myForm" => $form->createView()
        ]);
    }


    #[Route('/voitures/{slug}', name: "voitures_show")]
    public function show(
      #[MapEntity(mapping: ['slug' => 'slug'])] Voiture $voiture): Response
    {
        return $this->render("voiture/show.html.twig",[
            'voiture' => $voiture
        ]);
    }
    
 
    
}