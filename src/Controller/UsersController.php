<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Users Controller
 *
 * @method \App\Model\Entity\User[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 */
class UsersController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
       
        $this->loadModel("Users");
        $this->loadModel("Cars");
        $this->loadModel("Reviews");
    }

    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);
        // Configure the login action to not require authentication, preventing
        // the infinite redirect loop issue
        $this->Authentication->addUnauthenticatedActions(['login','index','add','frontview']);
    }
    public function login()
    {

        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();
        // regardless of POST or GET, redirect if user is logged in
        if ($result && $result->isValid()) {
            // redirect to /articles after login success
            $user = $this->Authentication->getIdentity();
            if ($user->status == 1) {
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Users',
                    'action' => 'profile',
                ]);
            } elseif ($user->status == 0) {
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Cars',
                    'action' => 'dashboard',
                ]);
            }


            return $this->redirect($redirect);
        }
        // display error if user submitted and authentication failed
        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error(__('Invalid username or password'));
        }

    }
    public function nexaadmin()
    {

        $this->request->allowMethod(['get', 'post']);
        $result = $this->Authentication->getResult();
        // regardless of POST or GET, redirect if user is logged in
        if ($result && $result->isValid()) {
            // redirect to /articles after login success
            $user = $this->Authentication->getIdentity();
            if ($user->status == 1) {
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Users',
                    'action' => 'profile',
                ]);
            } else{
                $redirect = $this->request->getQuery('redirect', [
                    'controller' => 'Cars',
                    'action' => 'dashboard',
                ]);
            }


            return $this->redirect($redirect);
        }
        // display error if user submitted and authentication failed
        if ($this->request->is('post') && !$result->isValid()) {
            $this->Flash->error(__('Invalid username or password'));
        }



        
        
    }
    
    public function carlisting(){

        $this->paginate = [
            'contain' => ['Users', 'Brands'],
];
$cars = $this->paginate($this->Cars);

        $cars = $this->paginate($this->Cars);

        $this->set(compact('cars'));
    }
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function listing()
    {
        $users = $this->paginate($this->Users);

        $this->set(compact('users'));
    }
    public function index()
    {
        $key = $this->request->getQuery('key');
        if ($key) {
            $query = $this->Cars->find('all')
                ->where(['Or' => ['name like' => '%' . $key . '%',  'model like' => '%' . $key . '%', 'make like' => '%' . $key . '%', 'color like' => '%' . $key . '%']]);
        } else {
            $query = $this->Cars;
        }
        $cars = $this->paginate($query);
        $this->set(compact('cars'));

        $this->paginate = [
            'contain' => ['Users', 'Cars'],
        ];
        $reviews = $this->paginate($this->Reviews);

        $this->set(compact('reviews'));
        
    }

    /**
     * View method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => [],
        ]);

        $this->set(compact('user'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $user = $this->Users->newEmptyEntity();
        if ($this->request->is('post')) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Edit method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $user = $this->Users->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $user = $this->Users->patchEntity($user, $this->request->getData());
            if ($this->Users->save($user)) {
                $this->Flash->success(__('The user has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The user could not be saved. Please, try again.'));
        }
        $this->set(compact('user'));
    }

    /**
     * Delete method
     *
     * @param string|null $id User id.
     * @return \Cake\Http\Response|null|void Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $user = $this->Users->get($id);
        if ($this->Users->delete($user)) {
            $this->Flash->success(__('The user has been deleted.'));
        } else {
            $this->Flash->error(__('The user could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }


   // in src/Controller/UsersController.php
public function logout()
{
    $result = $this->Authentication->getResult();
    // regardless of POST or GET, redirect if user is logged in
    if ($result && $result->isValid()) {
        $this->Authentication->logout();
        return $this->redirect(['controller' => 'Users', 'action' => 'login']);
    }
}

public function profile(){
    $user = $this->Authentication->getIdentity();
    $this->set(compact('user'));

}
    public $paginate = [
        'limit' => 6

    ];

    public function carStatus($id = null, $status)
    {
        $this->request->allowMethod(['post']);
        $car = $this->Cars->get($id);
        if ($status == 1)
            $car->status = 0;
        else
            $car->status = 1;
        // echo"<pre>";
        // print_r($car);die;
        if ($this->Cars->save($car)) {
            $this->Flash->success(__('The user has been Status Changed.'));
        }
        return $this->redirect(['action' => 'carlisting']);
    }
}
