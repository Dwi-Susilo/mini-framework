<?php
namespace app\controllers;

use app\models\LoginForm;
use app\models\User;
use dwi\core\Application;
use dwi\core\Controller;
use dwi\core\middlewares\AuthMiddleware;
use dwi\core\Request;
use dwi\core\Response;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->registerMiddleware(new AuthMiddleware(['profile']));
    }

    public function login(Request $request, Response $response)
    {
        $loginForm = new LoginForm();

        if ($request->isPost()) {
            $loginForm->loadData($request->getBody());

            if ($loginForm->validate() && $loginForm->login()) {
                $response->redirect('/');
                return;
            }
        }

        $this->setLayout('auth');
        return $this->render('login', [
            'model' => $loginForm,
        ]);
    }

    public function profile()
    {

        return $this->render('profile', [
            'model' => Application::$app->user,
        ]);
    }

    public function register(Request $request)
    {
        $this->setLayout('auth');
        $user = new User();

        if ($request->isPost()) {
            $user->loadData($request->getBody());

            if ($user->validate() && $user->save()) {
                Application::$app->session->setFlash('success', 'Thanks for registering');
                Application::$app->response->redirect('/');
                exit;
            }

            return $this->render('register', [
                'model' => $user,
            ]);
        }

        return $this->render('register', [
            'model' => new User(),
        ]);
    }

    public function logout(Request $request, Response $response)
    {
        Application::$app->logout();
        $response->redirect('/');
    }

}
