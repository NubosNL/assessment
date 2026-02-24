<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Product;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use App\Form\ProductType;

final class ProductController extends AbstractController
{
    #[Route('/', name: 'app_product')]
    public function index(EntityManagerInterface $em): Response
    {
        $producten = $em->getRepository(Product::class)->findAll();

        return $this->render('product/index.html.twig', [
            'producten' => $producten,
        ]);
    }

    #[Route('/product/create', name:'product_create')]
    public function create(EntityManagerInterface $em, Request $request): Response
    {
        $product = new Product();
        $form = $this->createFOrm(ProductType::class, $product);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em -> persist($product);
            $em -> flush();

            return $this->redirectToRoute('app_product');
        }

        return $this->render('product/create.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/product/{id}/delete', name:'product_delete')]
    public function delete(EntityManagerInterface $em, $id): Response
    {
        $product = $em -> getRepository(Product::class)->find($id);

        if ($product) {
            $em -> remove($product);
            $em -> flush();
        }

        return $this->redirectToRoute('app_product');
    }

    #[Route('/recept/{id}', name: 'product_show')]
    public function show(EntityManagerInterface $em, $id): Response
    {
        $product = $em -> getRepository(Product::class)->find($id);

        return $this->render('product/show.html.twig', [
            'product' => $product,
        ]);
    }

    #[Route('/product/{id}/update', name:'product_update')]
    public function update(EntityManagerInterface $em, $id, Request $request): Response
    {
        $product = $em -> getRepository(Product::class)->find($id);

        $form = $this -> createForm(ProductType::class, $product);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em ->flush();
            return $this->redirectToRoute('app_product');
        }

        return $this->render('product/update.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route('/product/api', name:'product_json')]
    public function productApi(EntityManagerInterface $em): Response
    {
        $product = $em ->getRepository(Product::class)->findAll();

        $data = [];
        foreach ($product as $p) {
            $data[] = [
                'id'=> $p->getId(),
                'productNaam'=> $p->getProductNaam(),
                'prijs'=>$p->getPrijs(),
                'voorraad'=>$p->getVoorraad(),
                'beschrijving'=>$p->getBeschrijving(),
            ];
        }

        return $this->json($data);
    }
}
