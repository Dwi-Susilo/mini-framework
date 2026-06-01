<?php
namespace app\controllers;

use app\models\ContactForm;
use dwi\core\Application;
use dwi\core\Controller;
use dwi\core\Request;
use dwi\core\Response;

class SiteController extends Controller
{

    public function home(Request $request, Response $response)
    {
        return $this->render('home');

    }

    public function about(Request $request, Response $response)
    {
        return $this->render('about');

    }

    public function contact(Request $request, Response $response)
    {
        $contact = new ContactForm();

        if ($request->isPost()) {
            $contact->loadData($request->getBody());

            if ($contact->validate() && $contact->send()) {
                Application::$app->session->setFlash('success', 'Thanks for contacting us');
                return $response->redirect('/contact');
            }

            return $this->render('contact', [
                'model' => $contact,
            ]);
        }

        return $this->render('contact', [
            'model' => $contact,
        ]);

    }

}
