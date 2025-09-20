<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\Request;
final class UserController extends AbstractController
{
    #[Route('/user', name: 'app_user')]
    public function index(Request $request): Response
    {
        $vod = $request->query->get('name');
       // $userRepository = new UserRepository();
       if($vod==="")
       {
        return $this->render('user/index.html.twig', [
            'users' => (new UserRepository())-> users
        ]);
    }
    else {
        $filteruswrs=[];
        foreacf 
    }
    }
}
