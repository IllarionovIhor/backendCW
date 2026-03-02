<?php

namespace controllers;
use models\User;
use models\Pet;
use core\Controller;
use models\Category;
use models\UsersPets;

class PetController extends Controller
{
    private $allowedGenders = ['female', 'male', 'unisex'];

    public function actionAdd()
    {
        $user = new User();
        if (!$user->isAdmin()) {
            return $this->redirect('/');
        }
        $categoryModel = new Category();
        $categories = $categoryModel->getAllCategory();
        if ($this->Post) {
            $image = $_FILES['image'];
            $name = isset($_POST['name']) ? $_POST['name'] : '';
            $description = isset($_POST['description']) ? $_POST['description'] : '';
            $categoryId = isset($_POST['category']) ? intval($_POST['category']) : null;
            $gender = isset($_POST['gender']) ? $_POST['gender'] : 'unisex';
            if (!in_array($gender, $this->allowedGenders, true)) {
                $gender = 'unisex';
            }
            if ($image['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/';
                $photo = $uploadDir . basename($image['name']);
                if (move_uploaded_file($image['tmp_name'], $photo)) {
                    $petModel = new Pet();
                    if ($petModel->addPet($photo, $name, $description,  $categoryId, $gender)) {
                        return $this->redirect('get');
                    }
                }
                return [
                    'Content' => $this->template->getHtml('views/pet/add.php', ['categories' => $categories]),
                    'Title' => "Add Item"
                ];
            }
        }
        return [
            'Content' => $this->template->getHtml('views/pet/add.php', ['categories' => $categories]),
            'Title' => "Add Item"
        ];
    }
    public function actionUpdate($params)
    {
        $id = isset($params[0]) ? intval($params[0]) : null;
        $user = new User();
        if (!$user->isAdmin()) {
            return $this->redirect('/');
        }
        $categoryModel = new Category();
        $categories = $categoryModel->getAllCategory();
        $petModel = new Pet();
        $pet = $petModel->getPetById($id);
        if ($this->Post) {
            $image = $_FILES['image'];
            $name = isset($_POST['name']) ? $_POST['name'] : '';
            $description = isset($_POST['description']) ? $_POST['description'] : '';
            $categoryId = isset($_POST['category']) ? intval($_POST['category']) : null;
            $gender = isset($_POST['gender']) ? $_POST['gender'] : null;
            $updateData = [];
            if ($name !== '') {
                $updateData['name'] = $name;
            }
            if ($description !== '') {
                $updateData['description'] = $description;
            }
            if ($categoryId !== null) {
                $updateData['category_id'] = $categoryId;
            }
            if ($gender !== null && in_array($gender, $this->allowedGenders, true)) {
                $updateData['gender'] = $gender;
            }
            if ($image['error'] === UPLOAD_ERR_OK) {
                $uploadDir = 'uploads/';
            }
            if (!empty($updateData)) {
                if ($petModel->updatePet($id, $updateData)) {
                    return $this->redirect('/pet/get');
                }
            }
        }
        return [
            'Content' => $this->template->getHtml('views/pet/update.php', ['categories' => $categories]),
            'Title' => "Edit Item"
        ];
    }

    public function actionGet()
    {
        $petsModel = new Pet();
        $selectedGender = isset($_GET['gender']) ? $_GET['gender'] : '';
        if (!in_array($selectedGender, $this->allowedGenders, true)) {
            $selectedGender = '';
        }
        $pets = $petsModel->getAllPets($selectedGender !== '' ? $selectedGender : null);
        return [
            'Content' => $this->template->getHtml('views/pet/get.php', ['pets' => $pets, 'selectedGender' => $selectedGender]),
            'Title' => "Items",
            'ShowButtons' => [
                ['content' => "Додати річ", 'URL' => "/pet/add"]
            ],
        ];
    }
    public function actionDelete($params)
    {
        $id = isset($params[0]) ? intval($params[0]) : null;
        $user = new User();
        if (!$user->isAdmin()) {
            return $this->redirect('/');
        }
        if ($id) {
            $petModel = new Pet();
            $petModel->getPetById($id);
            $petModel->deletePet($id);
        }
        return [
            'Content' => $this->template->getHtml(),
            'Title' => "Delete",
        ];
    }

}