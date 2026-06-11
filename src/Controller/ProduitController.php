<?php
namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ProduitController extends AbstractController {
 #[Route('/produit/{id}', name:'app_produit')]
 public function index(int $id): Response {
   $products=[
    1=>['name'=>'Maillot Milwaukee Bucks','price'=>119.99],
    2=>['name'=>'Maillot Dallas Mavericks','price'=>109.99],
    3=>['name'=>'Maillot Houston Rockets','price'=>114.99]
   ];
   return $this->render('produit/show.html.twig',['product'=>$products[$id] ?? $products[1]]);
 }
 #[Route('/panier', name:'app_panier')]
 public function panier(): Response {
   return $this->render('panier/index.html.twig');
 }
}
