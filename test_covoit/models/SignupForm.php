<?php

namespace app\models;

use Yii;
use yii\base\Model;

/**
 * Form model pour l'inscription
 */
class SignupForm extends Model
{
    public $pseudo;
    public $pass;
    public $password_repeat;
    public $nom;
    public $prenom;
    public $mail;
    public $permis;
    public $photo;
    
    // Pour l'upload de photo
    public $photoFile;

    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            [['pseudo', 'pass', 'password_repeat', 'nom', 'prenom', 'mail'], 'required'],
            ['pseudo', 'unique', 'targetClass' => '\app\models\Internaute', 'message' => 'Ce pseudo est déjà utilisé.'],
            ['mail', 'unique', 'targetClass' => '\app\models\Internaute', 'message' => 'Cet email est déjà utilisé.'],
            ['mail', 'email'],
            ['pass', 'string', 'min' => 4, 'message' => 'Le mot de passe doit contenir au moins 4 caractères.'],
            ['password_repeat', 'compare', 'compareAttribute' => 'pass', 'message' => 'Les mots de passe ne correspondent pas.'],
            [['nom', 'prenom', 'pseudo', 'mail', 'pass', 'permis'], 'string', 'max' => 255],
            [['photoFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg, gif'],
            ['permis', 'string', 'max' => 20],
        ];
    }

    public function attributeLabels()
    {
        return [
            'pseudo' => 'Pseudo',
            'pass' => 'Mot de passe',
            'password_repeat' => 'Confirmer le mot de passe',
            'nom' => 'Nom',
            'prenom' => 'Prénom',
            'mail' => 'Email',
            'permis' => 'Numéro de permis (optionnel)',
            'photoFile' => 'Photo de profil (optionnel)',
        ];
    }

    /**
     * Inscrit un nouvel utilisateur
     * @return bool si l'inscription a réussi
     */
    public function signup()
    {
        if (!$this->validate()) {
            return false;
        }

        $user = new Internaute();
        $user->pseudo = $this->pseudo;
        $user->pass = $this->pass; // Sera hashé dans beforeSave
        $user->nom = $this->nom;
        $user->prenom = $this->prenom;
        $user->mail = $this->mail;
        $user->permis = $this->permis ?: null;
        
        // Gérer l'upload de la photo si fournie
        if ($this->photoFile) {
            $fileName = $this->pseudo . '_' . time() . '.' . $this->photoFile->extension;
            $path = Yii::getAlias('@webroot/uploads/profiles/');
            if (!is_dir($path)) {
                mkdir($path, 0777, true);
            }
            if ($this->photoFile->saveAs($path . $fileName)) {
                $user->photo = $fileName;
            }
        }

        if ($user->save()) {
            // Connecter automatiquement l'utilisateur après inscription
            return Yii::$app->user->login($user, 3600*24*30);
        }

        return false;
    }
}